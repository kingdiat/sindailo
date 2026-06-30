<html>
<meta charset='utf8'>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<head>
<script>
//const deviceWidth = screen.width; //實際程式控制window大小，設備闊度無啥作用
//const deviceHeight = screen.height;
const screenWidth = window.innerWidth;
const screenHeight = window.innerHeight;
</script>
<style>
:root {
  --bs-gutter-x: 1rem;
  --bs-body-font-size: 1.4rem;
}
@media (min-width: 384px) {
  :root {
    --bs-gutter-x: 1rem;
    --bs-h2-font-size: 1.8rem;
    --bs-body-line-height: 1.2;
  }
  p {
    margin-bottom: .3rem;
  }
}
.btn-custom {
}
</style>
</head>
<body>
<div class="container">
    <button
      type="button"
      class="btn btn-primary"
      data-bs-toggle="tooltip"
      data-bs-placement="top"
      title="這是一個頂部提示">
      頂部提示
    </button>
  <div class="row justify-content-center">
    <div class="col-md-12">
      <div class="p-4 ml-0 mr-3 mb-1 bg-white rounded shadow" style="color: lightblue; min-height: 85vh;">
        <h2 style="color: darkgreen;">推捒新台羅出力人</h2>
        <?php
        $pdo; $insert_sql;
        $db_file = __DIR__ . '/sindailo.db';
        try {
          $pdo = new PDO("sqlite:$db_file");
          $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          $query = $pdo->prepare("select * from family");
          $re; //result for execute
          if ($query->execute()) {
            $re = $query->fetchAll(PDO::FETCH_BOTH);
          }
          for ($i = 0; $i < count($re); $i++) {
              echo "<p>" . $re[$i]['name'] . " " . $re[$i]['email'] . "</p>";
          }
        }
        catch (PDOException $e) { die("failed: " . $e->getMessage()); }
        ?>
        <button
          type="button" class="btn btn-custom"
          data-bs-toggle="tooltip"
          data-bs-placement="top"
          title="這是一個頂部提示">
          頂部提示
        </button>
      </div>
    </div>

    <div class="col-md-12">
      <div class="p-4 bg-white rounded shadow" style="color:lightblue; min-height: 98vh;">
        <h2 style="color: blue;">通過新台羅綜合試驗名單</h2>
        <p>王詳彥</p>
      </div>
    </div>

  </div>
</div>


<div class="container py-5">


</div>
<script>
  // 找到所有具有 data-bs-toggle="tooltip" 屬性的元素
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  // 為每個找到的元素建立一個新的 Tooltip 實例
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  })
</script>
</body>
</html>
