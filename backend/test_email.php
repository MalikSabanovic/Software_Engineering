<?php

require_once __DIR__ . '/forms/emailUtil.php';

header('Content-Type: text/plain');

$email = $_GET['email'] ?? '';

if (!$email) {
    echo "Add ?email=your_email@example.com to the URL";
    exit;
}

$result = EmailUtil::sendEmailVerification($email, 'Test User', bin2hex(random_bytes(16)));

if ($result) {
    echo "Email sent successfully.";
} else {
    echo "Email failed. Check Apache/PHP error logs.";
}