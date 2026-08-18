<?php
$cookie_name = "sindailo";
if(!isset($_COOKIE[$cookie_name])) {
    echo "Cookie named '" . $cookie_name . "' is not set!";
} else {
    echo "Cookie '" . $cookie_name . "' is set!<br>";
    echo "Value is: " . $_COOKIE[$cookie_name];
}
$cookies = explode('; ', $_SERVER['HTTP_COOKIE']);
$allCookies = [];

foreach($cookies as $cookie) {
  $keyAndValue = explode('=', $cookie);
  $allCookies[$keyAndValue[0]] = $keyAndValue[1];
}
var_dump($allCookies);


