<?php
require_once 'vendor/autoload.php';

use Twilio\Rest\Client;

$sid    = "";
$token  = ""; // paste after clicking "Show"
$twilio_number = "";

$client = new Client($sid, $token);

$message = $client->messages->create(
    "", // 🔥 Must be a verified phone in your trial
    [
        'from' => $twilio_number,
        'body' => 'Hey Dharani! This is your medication reminder 💊.'
    ]
);

echo "Message sent successfully!";
?>
