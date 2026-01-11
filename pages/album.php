
<?php
require '../API/spotifyAPI.php';

$albumId = $_GET['id'] ?? null;
$is_logged_in = false;
if (isset($_SESSION['username'])) {
    $is_logged_in = true;
}

// get album via the album endpoint 

$q = $_GET['id'] ?? $albumId;
$data = spotify_get("albums/" . urlencode($albumId));


$coverUrl = $data['images'][0]['url'];
$artistName = $data['artists'][0]['name'];
$albumName = $data['name'];


$tracks = [];

foreach ($data['tracks']['items'] as $track) {
    $tracks[] = $track['name'];
}

include "../views/album.view.php";

?>

