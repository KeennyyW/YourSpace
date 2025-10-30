<?php
require 'spotifyAPI.php';


// random album IDs
$idList = [
  '674hSR0oJq5jQeVOmiVGbw',   
  '4mwrMLVKo940qLFXEIef4w',   
  '0ETFjACtuP2ADo6LFhL6HN',   
  '4yP0hdKOZPNshxUOjY0cZj',   
  '3T4tUhGYeRNVUGevb0wThu',   
  '1A2GTWGtFfWp7KSQTwWOyo',   
  '1vANZV20H5B4Fk6yf7Ot9a',   
  '5zi7WsKlIiUXv09tbGLKsE',   
  '4SZko61aMnmgvNhfhgTuD3',   
  '382ObEPsp2rxGrnsizN5TX',   
  '2ODvWsOgouMbaA5xf0RkJe',   
  '1ATL5GLyefJaxhQzSPVrLX',   
];
$album = [];

foreach ($idList as $id) {
    // direkt nach ID
    $data = spotify_get("albums/" . urlencode($id));



    $album[] = [
        'id'     => $data['id'],
        'name'   => $data['name'],
        'artist' => $data['artists'][0]['name'] ?? 'Unknown',
        'cover'  => $data['images'][0]['url'] ?? 'https://placehold.co/200x200',
    ];
}


?>

<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/index.css">

    <style>
        .cardStyle {
        transition: transform 0.2s ease;
}
        .cardStyle:hover {
            transform: scale(1.025);
        }
    </style>
  </head>
  <body>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <a href="login.html" class="btn btn-primary" tabindex="-1" role="button" aria-disabled="true">Sign Up</a>
                <button class="navbar-toggler ms-auto" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNav"
                    aria-controls="mainNav"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav flex-row mx-auto">
                <li class="nav-item mx-2"><a class="nav-link" href="index.html"><h2>Music</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.html"><h2>Film</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.html"><h2>Art</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.html"><h2>Games</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.html"><h2>Books</h2></a></li>
                </ul>

                <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-dark" type="submit">Search</button>
                </form>
            </div>

            </div>
        </nav>

        <main class="container my-5 border border-secondary rounded-3 p-4">
                <div class="d-flex justify-content-center ">
                    <img src="https://placehold.co/820x312" alt="example image" class="rounded-3" style="width: 80%;">
                </div>

            <div class="container my-4">
                <div class="row">
                    <div class="col">
                        <div class="border rounded-3 d-flex justify-content-center align-items-center">
                            <h1>List Titel</h1>
                        </div>
                    </div>
                    <div class="col">
                    <div class="border rounded-3 p-4">
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Facilis sint eius vero odio eaque, delectus consequuntur praesentium deserunt, ad, enim reiciendis repellat accusantium optio unde autem consequatur sunt ea dolor!</p>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php foreach ($album as $albums): ?>
                    <div class="col">
                        <div class="card h-100 cardStyle">
                        <a href="album_item.php?id=<?= htmlspecialchars($albums['id']) ?>">
                            <img src="<?= htmlspecialchars($albums['cover']) ?>" class="card-img-top" alt="...">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($albums['name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($albums['artist']) ?></p>
                        </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    </div>
        </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>