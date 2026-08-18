<?php

function getClientIp(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '';
}

function getBrowser(string $ua): string
{
    if (preg_match('/Edg\/([0-9.]+)/i', $ua, $m)) {
        return 'Microsoft Edge ' . $m[1];
    }

    if (preg_match('/OPR\/([0-9.]+)/i', $ua, $m)) {
        return 'Opera ' . $m[1];
    }

    if (preg_match('/Chrome\/([0-9.]+)/i', $ua, $m)) {
        return 'Google Chrome ' . $m[1];
    }

    if (
        preg_match('/Version\/([0-9.]+).*Safari/i', $ua, $m)
        && !preg_match('/Chrome|Chromium|Edg/i', $ua)
    ) {
        return 'Safari ' . $m[1];
    }

    if (preg_match('/Firefox\/([0-9.]+)/i', $ua, $m)) {
        return 'Firefox ' . $m[1];
    }

    return 'Unknown';
}

function getOS(string $ua): string
{
    if (preg_match('/Windows NT 10\.0/i', $ua)) {
        return 'Windows';
    }

    if (preg_match('/Windows NT/i', $ua)) {
        return 'Windows';
    }

    if (preg_match('/iPhone OS ([0-9_]+)/i', $ua, $m)) {
        return 'iOS ' . str_replace('_', '.', $m[1]);
    }

    if (preg_match('/iPad.*OS ([0-9_]+)/i', $ua, $m)) {
        return 'iPadOS ' . str_replace('_', '.', $m[1]);
    }

    if (preg_match('/Android ([0-9.]+)/i', $ua, $m)) {
        return 'Android ' . $m[1];
    }

    if (preg_match('/Mac OS X ([0-9_]+)/i', $ua, $m)) {
        return 'macOS ' . str_replace('_', '.', $m[1]);
    }

    if (preg_match('/Linux/i', $ua)) {
        return 'Linux';
    }

    return 'Unknown';
}

function getDevice(string $ua): string
{
    if (preg_match('/iPhone/i', $ua)) {
        return 'iPhone';
    }

    if (preg_match('/iPad/i', $ua)) {
        return 'iPad';
    }

    if (preg_match('/Android/i', $ua)) {
        if (preg_match(
            '/Android[^;]*;\s*([^;)]+)(?:\s+Build\/|\))/i',
            $ua,
            $m
        )) {
            return trim($m[1]);
        }

        return 'Android device';
    }

    if (preg_match('/Macintosh/i', $ua)) {
        return 'Mac';
    }

    if (preg_match('/Windows/i', $ua)) {
        return 'Windows PC';
    }

    if (preg_match('/Linux/i', $ua)) {
        return 'Linux PC';
    }

    return 'Unknown';
}

function getPreferredLanguage(): string
{
    $acceptLanguage = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';

    if ($acceptLanguage === '') {
        return '';
    }

    // 例如：
    // zh-TW,zh;q=0.9,en-US;q=0.8,en;q=0.7
    $parts = explode(',', $acceptLanguage);

    return trim(explode(';', $parts[0])[0]);
}

$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
$timestr = date("Y-m-d H:m:s", time());

$info = [
    'dtime'    => $timestr,
    'ip'       => getClientIp(),
    'os'       => getOS($ua),
    'browser'  => getBrowser($ua),
    'device'   => getDevice($ua),
    'language' => getPreferredLanguage(),
    'ua'       => $ua,
    'referer'  => $_SERVER['HTTP_REFERER'] ?? '',
];

try {
    $db = new PDO('sqlite:sindailo.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = "insert into visitors (dtime, ip, os,browser, device, language,
       ua) values (:dtime, :ip, :os, :browser, :device, :language, 
       :ua);";
    $sql = $db->prepare($stmt);
    $result = $sql->execute([
        ':dtime' => $info['dtime'],
        ':ip' => $info['ip'],
        ':os' => $info['os'],
        ':browser' => $info['browser'],
        ':device' => $info['device'],
        ':language' => $info['language'],
        ':ua' => $info['ua']
    ]);
    if ($result) {
        echo "good";
    }
    else echo "error";
}
catch (Exception $e) {
    echo "database error" . $e->getMessage();
}
?>
