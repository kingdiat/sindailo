<?php
$cookie_name = "sindailo";

if(isset($_COOKIE[$cookie_name])) {
    echo "來過矣";
    $cookies = explode('; ', $_SERVER['HTTP_COOKIE']);
    $allCookies = [];

    foreach($cookies as $cookie) {
        $keyAndValue = explode('=', $cookie);
        $allCookies[$keyAndValue[0]] = $keyAndValue[1];
    }
//var_dump($allCookies);
    echo count($allCookies);
} else {
    $privateKey = random_bytes(8);
    $hexPriv = bin2hex($privateKey);
    $prefix = '80';
    $compressed = true;
    $data = $prefix . $hexPriv . ($compressed ? '01': '');
    $checksum = substr(hash('sha256', hex2bin(hash('sha256', hex2bin($data)))), 0, 8);
    $wifHex = $data . $checksum;
    //echo $hexPriv;
    $cookie_value = $hexPriv;
    setcookie($cookie_name, $cookie_value, time() + 600, "/");
}

//header('location: /index.html');

 
