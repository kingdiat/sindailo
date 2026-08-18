<?php
$xff = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
if ($xff != null) {
	//echo explode(',', $xff)[0];
}
//else echo $_SERVER['REMOTE_ADDR'];

$cookie_name = "sindailo";
if(!isset($_COOKIE[$cookie_name])) {
    $cookie_name = "sindailo";
    $privateKey = random_bytes(8);
    $hexPriv = bin2hex($privateKey);
    setcookie($cookie_name, $hexPriv, time() + 86400*365*10, "/");
    echo "Cookie Setted: " . $cookie_name . " = " . $hexPriv;
} else {
	echo "Cookie Read: " . $cookie_name . " = ". $_COOKIE[$cookie_name];
}
/*
$cookies = explode('; ', $_SERVER['HTTP_COOKIE']);
$allCookies = [];

foreach($cookies as $cookie) {
  $keyAndValue = explode('=', $cookie);
  $allCookies[$keyAndValue[0]] = $keyAndValue[1];
}
var_dump($allCookies);
*/
