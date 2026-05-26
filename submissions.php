<?php
declare(strict_types=1);

$accessKey = "pb-2026-submissions-74F9";
$providedKey = (string)($_GET["key"] ?? "");

if (!hash_equals($accessKey, $providedKey)) {
    http_response_code(404);
    exit("Not found");
}

$file = dirname(__DIR__) . DIRECTORY_SEPARATOR . "pickleboom-submissions" . DIRECTORY_SEPARATOR . "submissions.csv";

header("X-Robots-Tag: noindex, nofollow", true);
header("Cache-Control: no-store, private", true);

if (!is_file($file)) {
    header("Content-Type: text/plain; charset=UTF-8");
    exit("No submissions yet.");
}

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"pickleboom-submissions.csv\"");
readfile($file);
