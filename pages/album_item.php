
<?php
require '../API/spotifyAPI.php';

$albumId = $_GET['id'] ?? null;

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


// doesnt work yet

// foreach ($album['tracks']['items'] as $track) {

//     $albumTrack = $track['name'];
// }

?>


<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Music</title>
     <link rel="icon" type="image/x-icon" href="https://picsum.photos/17/17">   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/index.css">
  </head>
  <body>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <a href="signup.php" class="btn btn-primary" tabindex="-1" role="button" aria-disabled="true">Sign Up</a>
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
                <li class="nav-item mx-2"><a class="nav-link" href="album_item.php"><h2>Music</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="film_item.php"><h2>Film</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="art_item.php"><h2>Art</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="games_item.php"><h2>Games</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="books_item.php"><h2>Books</h2></a></li>
                </ul>

                <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-dark" type="submit">Search</button>
                </form>
            </div>

            </div>
        </nav>

        <main class="container my-5 border border-secondary rounded-3 p-4">
            <div class="container my-4">
                <div class="d-flex justify-content-center ">
                    <img src="<?= htmlspecialchars($coverUrl) ?>" alt="example image" class="rounded-3 shadow " style="width: 60%;">
                </div>
            </div>
                

            <div class="container my-4">
                <div class="row">
                    <div class="col">
                        <div class="border rounded-3 d-flex justify-content-center align-items-center">
                            <h1><?= htmlspecialchars($albumName) ?></h1>
                            
                        </div>
                    </div>
                    
                </div>
            </div>

            <div class="container my-4">
                <div class="row">
                    <div class="col">
                        <div class="border rounded-3 d-flex justify-content-center align-items-center">
                            <h1><?= htmlspecialchars($artistName)?></h1>
                        </div>
                    </div>
                    
                </div>
                <div class="row my-4">
                    <div class="col">
                        <div class="border rounded-3 d-flex justify-content-center align-items-center">
                            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
                            <div class="col-md-6">
                                <div class="rating-card p-4 d-flex justify-content-center align-items-center">
                                    <div class="star-rating animated-stars">
                                        <input type="radio" id="star5" name="rating" value="5">
                                        <label for="star5" class="bi bi-star-fill"></label>
                                        <input type="radio" id="star4" name="rating" value="4">
                                        <label for="star4" class="bi bi-star-fill"></label>
                                        <input type="radio" id="star3" name="rating" value="3">
                                        <label for="star3" class="bi bi-star-fill"></label>
                                        <input type="radio" id="star2" name="rating" value="2">
                                        <label for="star2" class="bi bi-star-fill"></label>
                                        <input type="radio" id="star1" name="rating" value="1">
                                        <label for="star1" class="bi bi-star-fill"></label>
                                    </div>
                                    
                                </div>
                            </div>

                            <style>
                                .star-rating {
                                    direction: rtl;
                                    display: inline-block;
                                    cursor: pointer;
                                }

                                .star-rating input {
                                    display: none;
                                }

                                .star-rating label {
                                    color: #ddd;
                                    font-size: 24px;
                                    padding: 0 2px;
                                    cursor: pointer;
                                    transition: all 0.2s ease;
                                }

                                .star-rating label:hover,
                                .star-rating label:hover~label,
                                .star-rating input:checked~label {
                                    color: #ffc107;
                                }
                            </style>

                            <script>
                                document.querySelectorAll('.star-rating:not(.readonly) label').forEach(star => {
                                    star.addEventListener('click', function() {
                                        this.style.transform = 'scale(1.2)';
                                        setTimeout(() => {
                                            this.style.transform = 'scale(1)';
                                        }, 200);
                                    });
                                });
                            </script>
                        </div>
                    </div>
                    
                </div>
            </div>

            <div>
                <div class="container-lg border rounded-3 d-flex justify-content-center align-items-center">
                    <div class="card my-4" style="width: 50rem;">
                        <div class="card-header">
                            <h3><?= htmlspecialchars($albumName) ?> Song List</h1>
                        </div>
                        <ul class="list-group list-group-flush">
                            
                            <?php foreach ($tracks as $trackName): ?>
                                <li class="list-group-item"><?= htmlspecialchars($trackName) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
            </div>
            <iframe data-testid="embed-iframe" style="border-radius:12px" src="https://open.spotify.com/embed/album/<?= htmlspecialchars($albumId)?>?utm_source=generator" width="100%" height="352" frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy" class="my-4 "></iframe>
        </main>
        <footer class="bg-dark text-white text-center py-3 mt-auto">
            <div class="container">
                <small>&copy; 2025 YourSpace. All rights reserved.</small>
            </div>
        </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>

