<?php

function spotify_get_token() {
    $cache_file = __DIR__ . '/token_cache.json';


    if (file_exists($cache_file)) {
        $cache = json_decode(file_get_contents($cache_file), true);


        if (isset($cache['access_token']) && isset($cache['expires_at']) && $cache['expires_at'] > time()) {
            return $cache['access_token'];
        }
    }

    $client_id = ''; // Replace with your client ID
    $client_secret = ''; // Replace with your client secret

    $ch = curl_init('https://accounts.spotify.com/api/token');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);

    $authHeader = 'Authorization: Basic ' . base64_encode($client_id . ':' . $client_secret);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        $authHeader,
        'Content-Type: application/x-www-form-urlencoded'
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response, true);

    if ($http_code !== 200 || !isset($data['access_token'])) {

        return null;
    }


    $data['expires_at'] = time() + ($data['expires_in'] ?? 3600) - 60;
    file_put_contents($cache_file, json_encode($data));

    return $data['access_token'];
}


function spotify_get($endpointWithQuery) {
    $token = spotify_get_token();

    if (!$token) {
        return ['error' => 'Could not authenticate with Spotify'];
    }

    $url = "https://api.spotify.com/v1/" . $endpointWithQuery;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$token}"
    ]);

    $res = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code !== 200) {
        return ['error' => "API returned status code $http_code"];
    }

    return json_decode($res, true);
}