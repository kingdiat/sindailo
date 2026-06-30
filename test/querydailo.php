<?php
if (strlen($_GET['word']) > 4) {
    echo "<script>alert('限定一字台文字')</script>";
    return;
}
$params = [ 'lui' => 'tai_su', 'tsha' => $_GET['word'] ];
$ch = curl_init();

$query = http_build_query($params);
$url = "https://sutian.moe.edu.tw/zh-hant/tshiau/?" . $query;

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1; rv:11.0) Gecko/20100101 Firefox/11.0');
curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,true); //傳回型態是string
curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
$content = curl_exec($ch);
if (curl_errno($ch)) {
  echo 'cURL error. ' . curl_error($ch);
  exit;
}
$pattern = '/序號.*?音讀/is';
//$pattern = '/完全符合.*?序號.*?/is';
$matches = [];
preg_match_all($pattern, $content, $matches, PREG_OFFSET_CAPTURE);
$mat = [];
preg_match('/href=".*?"/', $matches[0][0][0], $mat);  //刣掉尾溜"
if (empty($mat)) {
    return;
}

$url = "https://sutian.moe.edu.tw" . substr($mat[0], 6, strlen($mat[0])-7);

$co = file_get_contents($url);
$wav_url = preg_match('/data-src=.*?wav/', $content, $mat);
$wav_url = "https://sutian.moe.edu.tw" . substr($mat[0], 17);

$dailo = [];
preg_match('/主音讀.*?</', $co, $dailo);
$dailo = substr($dailo[0], 9, strlen($dailo[0])-10);
echo $dailo;
?>


