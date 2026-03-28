<?php
/**
 * お問い合わせフォーム送信（POST のみ）
 * CSRF・レート制限・サーバー側バリデーション・件名 MIME エンコード
 */
declare(strict_types=1);

session_start();
mb_internal_encoding('UTF-8');

require_once __DIR__ . '/inc/contact-security.php';

function contact_redirect(string $query = ''): void
{
    $url = './' . $query . '#contact-heading';
    header('Location: ' . $url, true, 303);
    exit;
}

function contact_set_errors(array $fieldErrors, string $globalError, array $old): void
{
    $_SESSION['contact_field_errors'] = $fieldErrors;
    $_SESSION['contact_global_error'] = $globalError;
    $_SESSION['contact_old_input'] = $old;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    contact_redirect();
}

$configPath = __DIR__ . '/config.contact.php';
if (!is_readable($configPath)) {
    contact_set_errors([], 'フォームの設定が完了していません。管理者にお問い合わせください。', []);
    contact_redirect();
}
require $configPath;

$old = [
    'name' => trim((string) ($_POST['name'] ?? '')),
    'email' => trim((string) ($_POST['email'] ?? '')),
    'tel' => trim((string) ($_POST['tel'] ?? '')),
];

// CSRF
$tokenIn = (string) ($_POST['csrf_token'] ?? '');
$tokenSession = (string) ($_SESSION['contact_csrf_token'] ?? '');
if ($tokenSession === '' || !hash_equals($tokenSession, $tokenIn)) {
    contact_set_errors([], 'セッションの有効期限が切れたか、不正な送信です。ページを再読み込みしてから再度お試しください。', $old);
    contact_redirect();
}

// レート制限
$ip = contact_client_ip();
if (!contact_rate_limit_ok($ip)) {
    contact_set_errors([], '短時間に送信が集中しています。しばらく時間をおいてから再度お試しください。', $old);
    contact_redirect();
}

// ハニーポット
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    $_SESSION['contact_success'] = true;
    unset($_SESSION['contact_old_input'], $_SESSION['contact_field_errors'], $_SESSION['contact_global_error']);
    $_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
    contact_redirect();
}

$name = $old['name'];
$email = $old['email'];
$tel = $old['tel'];

$fieldErrors = [];

if ($name === '') {
    $fieldErrors['name'] = 'お名前を入力してください。';
} elseif (mb_strlen($name) > 100) {
    $fieldErrors['name'] = 'お名前は100文字以内で入力してください。';
}

if ($email === '' && $tel === '') {
    $fieldErrors['email'] = 'メールアドレスまたは電話番号のどちらかを入力してください。';
    $fieldErrors['tel'] = 'メールアドレスまたは電話番号のどちらかを入力してください。';
}

if ($email !== '' && mb_strlen($email) > 254) {
    $fieldErrors['email'] = 'メールアドレスが長すぎます。';
} elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $fieldErrors['email'] = 'メールアドレスの形式をご確認ください。';
}

if ($tel !== '' && mb_strlen($tel) > 22) {
    $fieldErrors['tel'] = '電話番号は22文字以内で入力してください。';
} elseif ($tel !== '' && !preg_match('/^[\d\-+()\s]{6,22}$/u', $tel)) {
    $fieldErrors['tel'] = '電話番号の形式をご確認ください。';
}

if ($fieldErrors !== []) {
    $global = '入力内容に誤りがあります。各項目をご確認ください。';
    contact_set_errors($fieldErrors, $global, $old);
    contact_redirect();
}

$to = CONTACT_TO_EMAIL;
if ($to === '' || $to === 'your-email@example.com') {
    contact_set_errors([], 'フォームの設定が完了していません。管理者にお問い合わせください。', $old);
    contact_redirect();
}

$from = CONTACT_FROM_EMAIL !== '' ? CONTACT_FROM_EMAIL : $to;

$body = "採用LPのお問い合わせフォームから送信されました。\r\n\r\n";
$body .= "お名前: {$name}\r\n";
$body .= "メールアドレス: {$email}\r\n";
$body .= "電話番号: {$tel}\r\n";
$body .= "\r\n--\r\n送信日時: " . date('Y-m-d H:i:s') . "\r\n";

$subjectRaw = defined('CONTACT_MAIL_SUBJECT') ? CONTACT_MAIL_SUBJECT : '【採用LP】お問い合わせ';
$subject = mb_encode_mimeheader($subjectRaw, 'UTF-8', 'B', "\r\n");

$headers = [
    'From: ' . $from,
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
];
if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $headers[] = 'Reply-To: ' . $email;
}

$sent = @mail($to, $subject, $body, implode("\r\n", $headers));

if (!$sent) {
    contact_set_errors([], '送信に失敗しました。時間をおいて再度お試しください。', $old);
    contact_redirect();
}

// メールアドレス入力時のみ、自動返信メールを送信する。
if ($email !== '') {
    $replySubjectRaw = '【株式会社パスコ】お問い合わせありがとうございます';
    $replySubject = mb_encode_mimeheader($replySubjectRaw, 'UTF-8', 'B', "\r\n");
    $replyBody = "{$name} 様\r\n\r\n";
    $replyBody .= "このたびはお問い合わせいただき、ありがとうございます。\r\n";
    $replyBody .= "内容を確認のうえ、担当者よりご連絡いたします。\r\n\r\n";
    $replyBody .= "※このメールは自動送信です。\r\n";
    $replyBody .= "※本メールに心当たりがない場合は、本メールを破棄してください。\r\n\r\n";
    $replyBody .= "----------------------------------------\r\n";
    $replyBody .= "株式会社パスコ\r\n";
    $replyBody .= "採用担当\r\n";
    $replyBody .= "----------------------------------------\r\n";

    $replyHeaders = [
        'From: ' . $from,
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];

    // 自動返信失敗でフォーム送信全体を失敗扱いにすると二重送信を誘発しやすいため、ここは非ブロッキング。
    @mail($email, $replySubject, $replyBody, implode("\r\n", $replyHeaders));
}

// 成功：セッションの入力・エラー・旧CSRFを破棄し、新トークン発行（二重送信・戻る対策の一部）
contact_rate_limit_record($ip);
unset(
    $_SESSION['contact_old_input'],
    $_SESSION['contact_field_errors'],
    $_SESSION['contact_global_error'],
    $_SESSION['contact_csrf_token']
);
$_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
$_SESSION['contact_success'] = true;

header('Location: ./#contact-heading', true, 303);
exit;
