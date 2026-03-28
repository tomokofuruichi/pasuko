<?php
declare(strict_types=1);

/**
 * 同一IPからの連続送信を制限（ファイルベース・10分窓で最大5回）
 */
function contact_client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function contact_rate_limit_file(string $ip): string
{
    $hash = hash('sha256', $ip);
    return sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'pasuko_contact_rl_' . $hash . '.txt';
}

function contact_rate_limit_ok(string $ip): bool
{
    $file = contact_rate_limit_file($ip);
    $now = time();
    $window = 600;
    $max = 5;
    $timestamps = [];
    if (is_readable($file)) {
        $raw = @file_get_contents($file);
        if ($raw !== false && $raw !== '') {
            foreach (explode(',', $raw) as $t) {
                $t = (int) trim($t);
                if ($t > 0 && ($now - $t) < $window) {
                    $timestamps[] = $t;
                }
            }
        }
    }
    return count($timestamps) < $max;
}

function contact_rate_limit_record(string $ip): void
{
    $file = contact_rate_limit_file($ip);
    $now = time();
    $window = 600;
    $timestamps = [];
    if (is_readable($file)) {
        $raw = @file_get_contents($file);
        if ($raw !== false && $raw !== '') {
            foreach (explode(',', $raw) as $t) {
                $t = (int) trim($t);
                if ($t > 0 && ($now - $t) < $window) {
                    $timestamps[] = $t;
                }
            }
        }
    }
    $timestamps[] = $now;
    @file_put_contents($file, implode(',', $timestamps), LOCK_EX);
}
