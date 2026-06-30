<?php
$files = glob('.' . "/*.png");
  foreach ($files as $file) {
      echo basename($file) . "<br>";
  }
?>
