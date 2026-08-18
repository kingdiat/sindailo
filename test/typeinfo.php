<?php

function getClientIP(): string
{
    // 若網站有經過 Cloudflare
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        return $_SERVER['HTTP_CF_CONNECTING_IP'];
    }

    // 若有可信任的 Reverse Proxy
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // 可能是：client, proxy1, proxy2
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    }

    return $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
}

function getOS(string $ua): string
{
    $osList = [
        '/windows nt 10.0/i' => 'Windows 10/11',
        '/windows nt 6.3/i'  => 'Windows 8.1',
        '/windows nt 6.2/i'  => 'Windows 8',
        '/windows nt 6.1/i'  => 'Windows 7',
        '/iphone/i'          => 'iOS (iPhone)',
        '/ipad/i'            => 'iPadOS',
        '/android/i'         => 'Android',
        '/macintosh|mac os x/i' => 'macOS',
        '/linux/i'           => 'Linux',
        '/cros/i'            => 'ChromeOS',
    ];

    foreach ($osList as $pattern => $name) {
        if (preg_match($pattern, $ua)) {
            return $name;
        }
    }

    return 'Unknown';
}

function getBrowser(string $ua): string
{
    // 順序很重要，Edge/Opera 必須放 Chrome 前面
    if (preg_match('/Edg\/([0-9.]+)/i', $ua, $m)) {
        return 'Microsoft Edge ' . $m[1];
    }

    if (preg_match('/OPR\/([0-9.]+)/i', $ua, $m)) {
        return 'Opera ' . $m[1];
    }

    if (preg_match('/CriOS\/([0-9.]+)/i', $ua, $m)) {
        return 'Chrome iOS ' . $m[1];
    }

    if (preg_match('/Chrome\/([0-9.]+)/i', $ua, $m)) {
        return 'Google Chrome ' . $m[1];
    }

    if (preg_match('/FxiOS\/([0-9.]+)/i', $ua, $m)) {
        return 'Firefox iOS ' . $m[1];
    }

    if (preg_match('/Firefox\/([0-9.]+)/i', $ua, $m)) {
        return 'Mozilla Firefox ' . $m[1];
    }

    // Safari 必須排在 Chrome 後面，因為 Chrome UA 也含 Safari
    if (
        preg_match('/Version\/([0-9.]+).*Safari/i', $ua, $m) &&
        !preg_match('/Chrome|CriOS|Edg|OPR/i', $ua)
    ) {
        return 'Safari ' . $m[1];
    }

    return 'Unknown';
}

function getDeviceType(string $ua): string
{
    if (preg_match('/ipad|tablet|kindle|silk/i', $ua)) {
        return 'Tablet';
    }

    if (preg_match('/mobile|iphone|ipod|android.*mobile|windows phone/i', $ua)) {
        return 'Mobile';
    }

    return 'Desktop';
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
        // 嘗試抓 Android 型號
        if (preg_match('/Android[^;]*;\s*([^;)]+)(?:\s+Build\/|\))/i', $ua, $m)) {
            return trim($m[0]);
        }

        return 'Android device';
    }

    if (preg_match('/Macintosh/i', $ua)) {
        return 'Mac';
    }

    if (preg_match('/Windows/i', $ua)) {
        return 'Windows PC';
    }

    return 'Unknown';
}


$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

$data = [
    'ip'          => getClientIP(),
    'os'          => getOS($ua),
    'browser'     => getBrowser($ua),
    'device_type' => getDeviceType($ua),
    'device'      => getDevice($ua),
    'user_agent'  => $ua,
];

header('Content-Type: application/json; charset=utf-8');

echo json_encode(
    $data,
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);


/*
//*session_start();
$agent = $_SERVER['HTTP_USER_AGENT'];
$mobile = '/Mobile/i';
$db_file; $pdo; $insert_sql;

/*
$options = [
    'expires' => time() + (86400 * 365), // Cookie 1冬後過期 (86400 秒 = 1 天)
    'path' => '/',                      // Cookie 在整個網站都可用
    'domain' => 'sindailo.tw',  // 替換成你的網站網域
    'secure' => true,                   // 只透過 HTTPS 連線傳送
    'httponly' => true,                 // 只能透過 HTTP 協定存取，JavaScript 無法讀取
    'samesite' => 'Lax'                 // 設定 SameSite 屬性以防止 CSRF 攻擊
];

if (isset($_COOKIE['sindailo_first_time'])) {
    echo '你來過矣！';
    echo '第一遍：' . $_COOKIE['sindailo_first_time'];
    $last_time = (int)$_COOKIE['sindailo_last_time'];
    echo '頂一遍：' . $_COOKIE['sindailo_last_time'];
    $count = (int)$_COOKIE['sindailo_count'];
    echo '來次：' . ($count+1);
    $time = time();
    if ($time - $last_time > 90) {  //一工以上
        setcookie('sindailo_last_time', $time, $options);
        setcookie('sindailo_count', $count + 1, $options);
        echo '有執行著';
    }

    //$sql = 'update users set login_time = :login_time, count = :count where '
    //}
}
else {
    $first_time = time();
    setcookie('sindailo_first_time', $first_time, $options);
    setcookie('sindailo_last_time', $first_time, $options);
    setcookie('sindailo_count', 1, $options);
    echo '你無來過';
    echo 'set first cookie:' . $first_time;
    echo 'ip:' . $_SERVER['REMOTE_ADDR'] . $first_time;
*/
/*    try {
        $db_file = __DIR__ . '/sindailo.db';
        echo $db_file;
        $pdo = new PDO('sqlite:$db_file');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$query = $pdo->prepare('select * from users');
$re = $query->execute();
echo $re;        
/*
        $insert_sql = 'insert into users (first_time, count) values (:first_time, :count)';
        $stmt = $pdo->prepare($insert_sql);
        print_r($stmt);
        $stmt->bindParam(':first_time', time());
        $stmt->bindParam(':count', 1);
        $stmt->execute();
*/
 /*   }
    catch (PDOException $e) {
        echo 'failed ' . $e->getMessage();
    }
//}

/*if (preg_match($mobile, $agent)) {
    echo '手機';
}
else echo '桌機';*/

?>
