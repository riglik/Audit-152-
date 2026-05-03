<?php
// Прокси для отправки уведомлений в Telegram
// Токен хранится только на сервере — не виден в исходнике страницы

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$BOT_TOKEN = '8399759041:AAEetGxV3g3Hd7Bta7w9rZ3qMXfJWCid_nU';
$CHAT_ID   = '237127555';

$input = json_decode(file_get_contents('php://input'), true);
$text  = isset($input['text']) ? trim($input['text']) : '';

if (empty($text)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Empty message']);
    exit;
}

// Ограничение длины
$text = mb_substr($text, 0, 4096);

$url  = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";
$data = json_encode(['chat_id' => $CHAT_ID, 'text' => $text]);

$ctx = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n",
        'content' => $data,
        'timeout' => 10,
    ]
]);

$result = @file_get_contents($url, false, $ctx);

if ($result === false) {
    http_response_code(502);
    echo json_encode(['ok' => false, 'error' => 'Telegram unreachable']);
    exit;
}

echo $result;
