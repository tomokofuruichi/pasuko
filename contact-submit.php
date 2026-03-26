<?php
/**
 * お問い合わせフォーム送信先（POST のみ）
 *
 * 流れ:
 * 1. ブラウザがフォームを POST する
 * 2. ここで入力チェック → mail() でメール送信
 * 3. 結果に応じて index.html へリダイレクト（?contact=ok または err）
 *
 * 動作には PHP が動くサーバー（XAMPP / レンタルサーバー等）が必要です。
 * ローカルで PHP のみ起動している場合、mail() は届かないことが多いです。
 */
declare(strict_types=1);

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: index.html', true, 302);
    exit;
}

$configPath = __DIR__ . '/config.contact.php';
if (!is_readable($configPath)) {
    header('Location: index.html?contact=err&reason=config#contact-heading', true, 302);
    exit;
}
require $configPath;

// スパム対策：人間には見えないフィールド。入力されていたらボット扱いでそのまま成功に見せる
if (trim((string)($_POST['website'] ?? '')) !== '') {
    header('Location: index.html?contact=ok#contact-heading', true, 302);
    exit;
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$tel = trim((string)($_POST['tel'] ?? ''));

// お名前の長さ
if (mb_strlen($name) > 100) {
    header('Location: index.html?contact=err&reason=name#contact-heading', true, 302);
    exit;
}

// メールまたは電話のどちらか必須（LP の仕様に合わせる）
if ($email === '' && $tel === '') {
    header('Location: index.html?contact=err&reason=required#contact-heading', true, 302);
    exit;
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.html?contact=err&reason=email#contact-heading', true, 302);
    exit;
}

if ($tel !== '' && !preg_match('/^[\d\-+()\s]{6,22}$/', $tel)) {
    header('Location: index.html?contact=err&reason=tel#contact-heading', true, 302);
    exit;
}

$to = CONTACT_TO_EMAIL;
if ($to === '' || $to === 'your-email@example.com') {
    header('Location: index.html?contact=err&reason=config#contact-heading', true, 302);
    exit;
}

$from = CONTACT_FROM_EMAIL !== '' ? CONTACT_FROM_EMAIL : $to;

$body = "採用LPのお問い合わせフォームから送信されました。\n\n";
$body .= "お名前: {$name}\n";
$body .= "メールアドレス: {$email}\n";
$body .= "電話番号: {$tel}\n";
$body .= "\n--\n送信日時: " . date('Y-m-d H:i:s') . "\n";

$subject = defined('CONTACT_MAIL_SUBJECT') ? CONTACT_MAIL_SUBJECT : '【採用LP】お問い合わせ';

$headers = [
    'From: ' . $from,
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
];

$sent = @mail($to, $subject, $body, implode("\r\n", $headers));

if ($sent) {
    header('Location: index.html?contact=ok#contact-heading', true, 302);
} else {
    header('Location: index.html?contact=err&reason=send#contact-heading', true, 302);
}
exit;
