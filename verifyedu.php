<?php

$host = 'ssl://mail.edu.tw';
$port = 995;

$username = 'chencjer@mail.edu.tw';
$password = 'Efun@ccu5';

$fp = fsockopen($host, $port, $errno, $errstr, 10);

if (!$fp) {
    die("連線失敗：$errno $errstr\n");
}

// 取得 Mail Server 連線後的 greeting
$response = fgets($fp, 512);
echo "SERVER: " . $response;

// USER
fwrite($fp, "USER $username\r\n");
$response = fgets($fp, 512);
echo "USER response: " . $response;

if (strncmp($response, '+OK', 3) !== 0) {
    fclose($fp);
    die("USER 驗證失敗\n");
}

// PASS
fwrite($fp, "PASS $password\r\n");
$response = fgets($fp, 512);
if ($response === false) {
    echo "PASS response: No Server response";
    $meta = stream_get_meta_data($fp);
    echo "<pre>";
    print_r($meta);
    echo "</pre>";
    fclose($fp);
    exit;
}

echo "PASS response: " . $response;


if (strncmp($response, '+OK', 3) === 0) {
    echo "POP3 登入成功\n";
} else {
    echo "POP3 登入失敗\n";
}

// 結束
fwrite($fp, "QUIT\r\n");
$response = fgets($fp, 512);
echo "QUIT response: " . $response;

fclose($fp);
?>