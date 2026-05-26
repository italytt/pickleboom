<?php
declare(strict_types=1);

function clean_value(string $value): string {
    $value = trim($value);
    $value = str_replace(["\r", "\0"], "", $value);
    return substr($value, 0, 1200);
}

function clean_header_value(string $value): string {
    return str_replace(["\r", "\n", "\0"], "", clean_value($value));
}

function redirect_to(string $path): void {
    header("Location: " . $path, true, 303);
    exit;
}

function save_submission(array $row): bool {
    $dir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "pickleboom-submissions";
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return false;
    }

    $file = $dir . DIRECTORY_SEPARATOR . "submissions.csv";
    $isNew = !file_exists($file);
    $handle = fopen($file, "ab");
    if ($handle === false) {
        return false;
    }

    if (flock($handle, LOCK_EX)) {
        if ($isNew) {
            fputcsv($handle, ["submitted_at", "form_type", "name", "email", "interest", "message", "ip"]);
        }
        fputcsv($handle, $row);
        fflush($handle);
        flock($handle, LOCK_UN);
    }

    fclose($handle);
    return true;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect_to("location-contact.html#enquiry");
}

if (!empty($_POST["website"] ?? "")) {
    redirect_to("thank-you.html");
}

$to = "support@pickleboom.com.au";
$backupTo = "pt_john@live.cn";
$from = "no-reply@pickleboom.com.au";
$formType = clean_value((string)($_POST["formType"] ?? "Website enquiry"));
$name = clean_header_value((string)($_POST["name"] ?? ""));
$email = filter_var((string)($_POST["email"] ?? ""), FILTER_VALIDATE_EMAIL);
$interest = clean_value((string)($_POST["interest"] ?? ""));
$message = clean_value((string)($_POST["message"] ?? ""));

if ($name === "" || !$email) {
    redirect_to("location-contact.html#enquiry");
}

$subject = $formType === "Opening list"
    ? "PickleBoom opening list signup"
    : "PickleBoom website enquiry";

$lines = [
    "Form: " . $formType,
    "Name: " . $name,
    "Email: " . $email,
];

if ($interest !== "") {
    $lines[] = "Interest: " . $interest;
}

if ($message !== "") {
    $lines[] = "";
    $lines[] = "Message:";
    $lines[] = $message;
}

$lines[] = "";
$lines[] = "Source: pickleboom.com.au";
$body = implode("\n", $lines);

save_submission([
    gmdate("Y-m-d H:i:s") . " UTC",
    $formType,
    $name,
    (string)$email,
    $interest,
    $message,
    clean_value((string)($_SERVER["REMOTE_ADDR"] ?? "")),
]);

$headers = [
    "From: PickleBoom Website <" . $from . ">",
    "Reply-To: " . $name . " <" . $email . ">",
    "Bcc: " . $backupTo,
    "Content-Type: text/plain; charset=UTF-8",
    "X-Mailer: PickleBoom Website Form",
];

$sent = mail($to, $subject, $body, implode("\r\n", $headers), "-f" . $from);
error_log("PickleBoom form submission saved. Mail sent: " . ($sent ? "yes" : "no"));
redirect_to("thank-you.html");
