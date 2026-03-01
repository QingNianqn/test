<?php
// 这里密钥必须和 shell 里一样
$valid_key = 'abc123456';

// 只允许POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('forbidden');
}

// 验证密钥
$key = $_POST['key'] ?? '';
if ($key !== $valid_key) {
    exit('invalid key');
}

// 接收数据
$base64 = $_POST['data'] ?? '';
if (empty($base64)) {
    exit('no data');
}

$data = base64_decode($base64);

// 保存日志
$file = 'device_log.txt';
file_put_contents($file, "===== " . date('Y-m-d H:i:s') . " =====\n" . $data . "\n\n", FILE_APPEND);

echo 'success';
?>

