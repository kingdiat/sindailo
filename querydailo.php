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
    echo "<script>alert('本字無單音')</script>";
    return;
}

$url = "https://sutian.moe.edu.tw" . substr($mat[0], 6, strlen($mat[0])-7);

$co = file_get_contents($url);
$wav_url = preg_match('/data-src=.*?wav/', $content, $mat);
$wav_url = "https://sutian.moe.edu.tw" . substr($mat[0], 17);

$dailo = [];
preg_match('/主音讀.*?</', $co, $dailo);
$dailo = substr($dailo[0], 9, strlen($dailo[0])-10);

if (strpos($dailo, 'tsh') === 0)
    $dailo = 'ch' . substr($dailo, 3);
else if (strpos($dailo, 'ts') === 0) ;
else if (strpos($dailo, 'th') === 0)
    $dailo = 't' . substr($dailo, 2);
else if (strpos($dailo, 't') === 0)
    $dailo = 'd' . substr($dailo, 1);
else if (strpos($dailo, 'kh') === 0)
    $dailo = 'k' . substr($dailo, 2);
else if (strpos($dailo, 'k') === 0)
    $dailo = 'kg' . substr($dailo, 1);
else if (strpos($dailo, 'ph') === 0)
    $dailo = 'p' . substr($dailo, 2);
else if (strpos($dailo, 'p') === 0)
    $dailo = 'bp' . substr($dailo, 1);
else if (strpos($dailo, 'j') === 0)
    $dailo =  'z' . substr($dailo, 1);
?>


<html>
<meta charset="utf8">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<style>
input {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
}
</style>
<body style="font-size: 1.2em">
<br><br>
<center>
  <form action="querydailo.php" method="get">
    <label> 台文字[限定一字]</label>
    <input type="text" size="2" name="word">
    <button type="submit" class="btn btn-primary">揣台羅音</button>
  </form>
<br><br>
<div id="newdailo"></div><br>
<audio id="wav_href" controls src="<?php echo $wav_url; ?>"></audio>
</center>
<script>
var url = `<?php echo $wav_url; ?>`;
var newdailo = `<?php echo $dailo; ?>`;
document.getElementById("newdailo").innerHTML = newdailo;
document.getElementById("wav_href").innerHTML = url;
</script>
</body>
