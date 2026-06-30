<?php
if (strlen($_GET['mia']) > 4) {
    echo "<script>alert('限定一字台文字')</script>";
    return;
}
$params = [ 'mia' => $_GET['mia'] ];
$ch = curl_init();

$query = http_build_query($params);
$url = "https://sutian.moe.edu.tw/zh-hant/huliok/miasenn/?" . $query;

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

$pattern = '/播放姓名.*?</is';
//$pattern = '/完全符合.*?序號.*?/is';
$matches = [];
preg_match_all($pattern, $content, $matches, PREG_OFFSET_CAPTURE);
//print_r($matches[0][0][0]); echo strlen($matches[0][0][0]);
echo "<br>";
$hui = substr($matches[0][0][0], 12, strlen($matches[0][0][0])-13);

$url = "https://hapsing.ithuan.tw/taiuanue.mp3?taibun=" . $hui;
//echo 'wav url: ' . $url;

if (strpos($hui, 'tsh') === 0  || strpos($hui, 'Tsh')===0)
    $hui = 'ch' . substr($hui, 3);
else if (strpos($hui, 'ts') === 0 || strpos($hui, 'Ts')===0)
    $hui = 'ts' . substr($hui, 2);
else if (strpos($hui, 'th') === 0 || strpos($hui, 'Th')===0)
    $hui = 't' . substr($hui, 2);
else if (strpos($hui, 't') === 0 || strpos($hui, 'T')===0)
    $hui = 'd' . substr($hui, 1);
else if (strpos($hui, 'kh') === 0 || strpos($hui, 'Kh')===0)
    $hui = 'k' . substr($hui, 2);
else if (strpos($hui, 'k') === 0 || strpos($hui, 'K')===0)
    $hui = 'kg' . substr($hui, 1);
else if (strpos($hui, 'ph') === 0 || strpos($hui, 'Ph')===0)
    $hui = 'p' . substr($hui, 2);
else if (strpos($hui, 'p') === 0 || strpos($hui, 'P')===0)
    $hui = 'bp' . substr($hui, 1);
else if (strpos($hui, 'j') === 0 || strpos($hui, 'J')===0)
    $hui =  'z' . substr($hui, 1);
else if (strpos($hui, 'A') === 0)
    $hui = 'a' . substr($hui, 1);
else if (strpos($hui, 'E') === 0)
    $hui = 'e' . substr($hui, 1);
else if (strpos($hui, 'O') === 0)
    $hui = 'o' . substr($hui, 1);
else if (strpos($hui, 'I') === 0)
    $hui = 'i' . substr($hui, 1);
else if (strpos($hui, 'U') === 0)
    $hui = 'u' . substr($hui, 1);
else {
    $hui = strtolower(substr($hui,0, 1)) . substr($hui, 1);
}
?>
<html>
<meta charset="utf8">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<style>
input {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
}
</style>
<body style="font-size: 1.5em">
<br><br>
<center>
  <form action="querymia.php" method="get">
    <label> 台文字[限定一字]</label>
    <input type="text" size="2" name="mia">
    <button type="submit" class="btn btn-primary">揣台羅音</button>
  </form>
<br><br>
<div id='hanzi' style="color:darkgreen; font-size:1.5em;"></div>
<div id="hui" style="color:orange"></div><br>
<audio id="wav_href" controls src="<?php echo $url; ?>"></audio>
</center>

<script>
var url = `<?php echo $url; ?>`;
var hanzi = `<?php echo $params['mia']; ?>`;
var hui  = `<?php echo $hui; ?>`;

document.getElementById('hanzi').innerHTML = hanzi;
document.getElementById("hui").innerHTML = hui;
</script>
</body>
