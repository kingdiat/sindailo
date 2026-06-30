<?php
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
    try {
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
    }
    catch (PDOException $e) {
        echo 'failed ' . $e->getMessage();
    }
//}

/*if (preg_match($mobile, $agent)) {
    echo '手機';
}
else echo '桌機';*/

?>
