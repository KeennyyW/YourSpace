<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/index.css">

    <style>

        main {
            position: relative;
            overflow: hidden;
        }

        main::before {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background-image: url('<?= htmlspecialchars($coverUrl) ?>');
            background-size: cover;
            background-position: center;
            filter: blur(20px) brightness(0.4);
            z-index: 0;
        }

        main > * {
            position: relative;
            z-index: 1;
        }
    </style>

</head>
<body>
<?php include "../views/nav.view.php"; ?>
<main class="container my-5 border border-secondary rounded-3 p-4">
    <div class="container my-4">
        <div class="d-flex justify-content-center ">
            <img src="<?= htmlspecialchars($coverUrl) ?>" alt="example image" class="rounded-3 shadow "
                 style="width: 60%;">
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
                    <h1><?= htmlspecialchars($artistName) ?></h1>
                </div>
            </div>

        </div>
        <div class="row my-4">
            <div class="col">

            </div>

        </div>
    </div>

    <div>
        <div class="container-lg border rounded-3 d-flex justify-content-center align-items-center">
            <div class="card my-4" style="width: 50rem;">
                <div class="card-header">
                    <h3><?= htmlspecialchars($albumName) ?> Song List</h3>
                </div>
                <ul class="list-group list-group-flush">

                    <?php foreach ($tracks as $trackName): ?>
                        <li class="list-group-item"><?= htmlspecialchars($trackName) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

        </div>
        <iframe data-testid="embed-iframe" style="border-radius:12px"
                src="https://open.spotify.com/embed/album/<?= htmlspecialchars($albumId) ?>?utm_source=generator"
                width="100%" height="352" frameBorder="0" allowfullscreen=""
                allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"
                class="my-4 "></iframe>
</main>
<footer class="bg-dark text-white text-center py-3 mt-auto">
    <div class="container">
        <small>&copy; 2025 YourSpace. All rights reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>
</html>

