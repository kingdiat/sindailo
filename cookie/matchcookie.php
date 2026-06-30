<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://sutian.moe.edu.tw/zh-hant/huliok/miasenn/");
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; rv:11.0) Gecko/20100101 Firefox/11.0');
//curl_setopt($ch, CURLOPT_HEADER  ,1);
//curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);
//curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_exec($ch);
curl_close($ch);
?>
