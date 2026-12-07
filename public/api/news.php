<?php
require_once __DIR__ . '/../../src/classes/news.class.php';

header("Content-Type: application/json; charset=utf-8");

$feed = filter_input(INPUT_GET, "feed") ?? "";

try {
    $news = new News();
    echo json_encode($news->getFeed($feed), JSON_UNESCAPED_UNICODE);
} catch (InvalidArgumentException $e) {
    http_response_code(404);
    echo json_encode(["message" => $e->getMessage()]);
} catch (RuntimeException $e) {
    http_response_code(502);
    echo json_encode(["message" => $e->getMessage()]);
}