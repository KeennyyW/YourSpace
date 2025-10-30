<?php
// get_token.php

$client_id = 'd6fd94b6d75a4d46b71a10914441fd2b';
$client_secret = '855c697f3ab04c829825536a28b59d7a';

// 1) prepare request to Spotify
$ch = curl_init('https://accounts.spotify.com/api/token');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);

// We must send client_id and client_secret as Basic Auth
$authHeader = 'Authorization: Basic ' . base64_encode($client_id . ':' . $client_secret);

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    $authHeader,
    'Content-Type: application/x-www-form-urlencoded'
]);

// We tell Spotify: "I want client_credentials"
curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');

// 2) execute
$response = curl_exec($ch);
curl_close($ch);

// 3) decode
$data = json_decode($response, true);

// 4) show token for testing
echo "<pre>";
print_r($data);
echo "</pre>";