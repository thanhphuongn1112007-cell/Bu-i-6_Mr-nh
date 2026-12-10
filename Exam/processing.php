<?php
interface Notification
{
    public function send(string $recipient): void;
}

class EmailNotification implements Notification
{
    public function send(string $recipient): void
    {
        echo 'Gửi Email đến: ' . htmlspecialchars($recipient, ENT_QUOTES, 'UTF-8');
    }
}

class SMSNotification implements Notification
{
    public function send(string $recipient): void
    {
        echo 'Gửi SMS đến: ' . htmlspecialchars($recipient, ENT_QUOTES, 'UTF-8');
    }
}

$msg = trim($_POST['msg'] ?? '');
$loi = '';
$notification = null;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    require __DIR__ . '/InterFace.php';
    exit;
}

if ($msg === '') {
    $loi = 'Please Enter Information';
    require __DIR__ . '/InterFace.php';
    exit;
}

if (filter_var($msg, FILTER_VALIDATE_EMAIL)) {
    $notification = new EmailNotification();
} elseif (
    preg_match('/^\+?[0-9][0-9\s().-]*$/', $msg) === 1
    && strlen(preg_replace('/\D/', '', $msg)) >= 7
    && strlen(preg_replace('/\D/', '', $msg)) <= 15
) {
    $notification = new SMSNotification();
} else {
    $loi = 'Please enter a valid email address or phone number.';
    require __DIR__ . '/InterFace.php';
    exit;
}

require __DIR__ . '/Result.php';
