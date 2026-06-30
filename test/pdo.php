<?php
$pdo; $insert_sql;
$db_file = __DIR__ . '/sindailo.db';
echo $db_file;
try {
  $pdo = new PDO("sqlite:$db_file");
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $query = $pdo->prepare("select * from family");
  echo "sqlite command success.";
  if ($query->execute()) {
    print_r($query->fetchAll(PDO::FETCH_BOTH));
  }
}
catch (PDOException $e) { die("failed: " . $e->getMessage()); }

//print_r($query);
//$re = $query->execute();
?>
