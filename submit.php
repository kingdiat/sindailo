<?php
$email = $_POST['email'];
$input = $_POST['ikgian'];
$wfile = fopen('./test/submit.txt', 'a');
if ($wfile) {
  fwrite($wfile, $email . ' '. $input . "\n");
  fclose($wfile);
  echo $email . ' ' . $input;
}
else {
  echo '出狀況囉，無法度寫入資料。';
}

?>
