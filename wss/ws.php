<?php
require __DIR__ . '/vendor/autoload.php';

use Workerman\Worker;

$ws = new Worker("websocket://0.0.0.0:8080");
$ws->count = 4; // worker 數量：可設為 CPU 核心數

$ws->onConnect = function($connection) {
    echo "connect\n";
};

$ws->onMessage = function($connection, $data) {
    // $data 可是文字或 binary（錄音 chunk 常是 binary bytes）
    $connection->send("ok"); // 回一個訊息（可選）
};

$ws->onClose = function($connection) {
    echo "close\n";
};

Worker::runAll();

