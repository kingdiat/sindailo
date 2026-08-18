<?php
if (!isset($_COOKIE['sindailo'])) {
  $expire = time() + (365*24*60*60);
  $data = [
    'set_time' => gmdate('c'),
    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    'expires' => gmdate('c', $expire),
  ];
  $cookieValue = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  setcookie('sindailo', $cookieValue, [
    'expires' => $expire,
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax',
  ]);
}
else {
  $data = json_decode($_COOKIE['sindailo'], true);
  print_r($data);
}
/*
if (!is_array($data)) {
    exit('format error.');
}
*/
echo 'time:' . htmlspecialchars($data['set_time'] ?? '') . '<br>';
echo 'ip  :' . htmlspecialchars($data['ip_address'] ?? '') . '<br>';
echo 'expire:' . htmlspecialchars($data['expires'] ?? '');

//$new_url = 'https://sindailo.tw/index.html';
//header("Location: $new_url");



