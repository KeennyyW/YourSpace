<?php


// get token from Spotify
function spotify_get_token() {
    // cache in static var so we don't request twice in one run
    static $token = null;
    if ($token !== null) {
        return $token;
    }

    $client_id = 'd6fd94b6d75a4d46b71a10914441fd2b'; // das sind meine API keys sollten nicht public sein
    $client_secret = '855c697f3ab04c829825536a28b59d7a'; // vorallem der hier

    $ch = curl_init('https://accounts.spotify.com/api/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);   

    $authHeader = 'Authorization: Basic ' . base64_encode($client_id . ':' . $client_secret);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        $authHeader,
        'Content-Type: application/x-www-form-urlencoded'
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');

    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);

    if (!isset($data['access_token'])) {
        die('Could not get token from Spotify');
    }

    $token = $data['access_token'];
    return $token;
}

// fetch data from Spotify API 
function spotify_get($endpointWithQuery) {
    
    $token = spotify_get_token();

    $url = "https://api.spotify.com/v1/" . $endpointWithQuery;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$token}"
    ]);

    $res = curl_exec($ch);
    curl_close($ch);

    return json_decode($res, true);
}

