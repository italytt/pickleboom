<?php
declare(strict_types=1);

// The access key lives outside the webroot and outside version control:
// create pickleboom-submissions/access-key.txt containing a long random key.
$keyFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . "pickleboom-submissions" . DIRECTORY_SEPARATOR . "access-key.txt";
$accessKey = is_file($keyFile) ? trim((string)file_get_contents($keyFile)) : "";
$providedKey = (string)($_GET["key"] ?? "");

if ($accessKey === "" || !hash_equals($accessKey, $providedKey)) {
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
