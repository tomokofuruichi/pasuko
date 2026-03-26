<?php
/**
 * このファイルをコピーして config.contact.php にリネームし、
 * 受信メールアドレスなどを自分の環境用に書き換えてください。
 *
 * cp config.contact.example.php config.contact.php
 */

// お問い合わせを受け取るメールアドレス（必須）
define('CONTACT_TO_EMAIL', 'your-email@example.com');

/**
 * From に使うアドレス（サーバーによっては自ドメインのメール必須）
 * 未設定なら CONTACT_TO_EMAIL と同じになります。
 */
define('CONTACT_FROM_EMAIL', '');

// メール件名
define('CONTACT_MAIL_SUBJECT', '【採用LP】お問い合わせ');
