<?php

$acceptLanguage = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';

// 輸出原始值
echo "Accept-Language: " . $acceptLanguage;

// 解析主要的語言偏好
// 例如："en-US,en;q=0.9,zh-CN;q=0.8"
$languages = explode(',', $acceptLanguage);

// 取得第一個語言（用戶最偏好的語言）
$primaryLanguage = $languages[0];

echo "主要語言偏好: " . $primaryLanguage;

?>

