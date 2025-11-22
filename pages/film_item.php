<?php/*
require_once('vendor/autoload.php');

$client = new \GuzzleHttp\Client();

$moveID  = 603;

$response = $client->request('GET', 'https://api.themoviedb.org/3/movie/'+$moveID+'?language=en-US', [
  'headers' => [
    'Authorization' => 'Bearer eyJhbGciOiJIUzI1NiJ9.eyJhdWQiOiI3M2M5NzNiYWFkZTZlNTc3YjUzYjMxZDViMmEwODVjYSIsIm5iZiI6MTc2MTg2Mzk2MS4wMjksInN1YiI6IjY5MDNlOTE5MDYzZTdjOWVlOGZhYTBjZCIsInNjb3BlcyI6WyJhcGlfcmVhZCJdLCJ2ZXJzaW9uIjoxfQ.J3u6wEzOKVat4mehX9F_D4SLb1zjKoabnh688yWrYXU',
    'accept' => 'application/json',
  ],
]);



echo $response->getBody();
*/?>
// I dont really know what API to use 


<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Film</title>
    <link rel="icon" type="image/x-icon" href="https://picsum.photos/17/17"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/index.css">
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
                <div class="d-flex justify-content-center ">
                    <img src="https://placehold.co/675x1000" alt="example image" class="rounded-3">
                </div>

            <div class="container">
                <div class="row my-4">
                    <div class="col">
                        <div class="border rounded-3 d-flex justify-content-center align-items-center">
                            <h1>Film Name</h1>
                        </div>
                    </div>
                    
                </div>
            </div>

            <div class="container">
                <div class="row my-4">
                    <div class="col">
                        <div class="border rounded-3 d-flex justify-content-center align-items-center">
                            <h1>director</h1>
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
                    <h4 class="my-4"> Beschreibung: Lorem ipsum dolor sit amet consectetur, adipisicing elit. Nulla quisquam minus impedit aliq
                        uam velit voluptatum expedita iusto? Id et dignissimos nostrum soluta aspernatur cum at mollitia impedit culpa vero
                        ! In!
                        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Molestiae faci
                        lis, consequatur cumque est enim, error modi dolorum suscipit eaque, prov
                        ident dolore minima non necessitatibus. Iusto natus sint praesentium asperiores alias!




                        <?= htmlspecialchars($response) ?>
                    </h4>
            </div>
        </main>
        <footer class="bg-dark text-white text-center py-3 mt-auto">
            <div class="container">
                <small>&copy; 2025 YourSpace. All rights reserved.</small>
            </div>
        </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
