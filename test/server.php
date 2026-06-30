<?php
// 建立 HTTP Server，監聽 0.0.0.0:9501
$server = new Swoole\Http\Server("0.0.0.0", 9501);

// 當收到 HTTP 請求時觸發
$server->on("request", function ($request, $response) {
    $response->header("Content-Type", "text/plain");
    $response->end("Hello from Swoole!");
});

// 啟動 Server（常駐）
$server->start();

