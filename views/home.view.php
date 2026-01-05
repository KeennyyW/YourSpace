
<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>YourSpace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <?php if ($is_logged_in): ?>
            <a href="me.php" class="btn btn-primary" role="button">See Profile</a>
            <form action="home.php" method="post" class="d-inline">
                <button type="submit" name="logout" class="btn btn-primary mx-2" value="logout">Logout</button>
            </form>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary" role="button">Login</a>
        <?php endif; ?>

        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav flex-row mx-auto">
                <li class="nav-item mx-2"><a class="nav-link" href="home.php"><h2>Music</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="home.php"><h2>Film</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="home.php"><h2>Art</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="home.php"><h2>Games</h2></a></li>
            </ul>

            <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-dark" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>

<main class="container my-5">
    <div class="row justify-content-center g-6">

        <section class="col-12 col-lg-6">
            <div class="card w-100">
                <h4 class="text-center my-4 text-white">My Lists</h4>

                <ul class="list-group list-group-flush">
                    <?php if (!empty($lists)): ?>
                        <?php foreach ($lists as $list_id): ?>
                            <?php
                            $data = get_list_data($list_id, $conn);
                            $banner_image = $data[0] ?? "https://www.stellarinfo.co.in/blog/wp-content/uploads/2023/01/error-loading-mediaa.png";
                            $title = $data[1] ?? "Untitled";
                            $description = $data[2] ?? "";
                            ?>
                            <li class="list-group-item">
                                <div class="card mb-3 mx-auto border-0" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-4">
                                            <a href="list.php?id=<?= htmlspecialchars($list_id) ?>">
                                                <img src="<?= htmlspecialchars($banner_image) ?>" class="img-fluid rounded-start w-100 h-100 object-fit-cover" alt="Banner">
                                            </a>
                                        </div>
                                        <div class="col-8">
                                            <div class="card-body">
                                                <h5 class="card-title"><a href="list.php?id=<?= htmlspecialchars($list_id)?>" class="text-decoration-none link-light"><?= htmlspecialchars($title)?></a></h5>
                                                <p class="card-text text-truncate"><?= htmlspecialchars($description)?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-center p-5">
                            <p class="mb-0">You don’t have any lists yet.</p>
                        </li>
                    <?php endif; ?>

                    <?php if (!$is_logged_in): ?>
                        <li class="list-group-item d-flex justify-content-center p-3">
                            <a href="login.php" class="btn btn-primary" role="button">You need to Log In to add a list!</a>
                        </li>
                    <?php else: ?>
                        <li class="list-group-item d-flex justify-content-center p-3">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                Add List
                            </button>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </section>

        <section class="col-12 col-lg-6 mt-4 mt-lg-0">
            <div class="card w-100">
                <h4 class="text-center my-4 text-white">Trending Lists</h4>

                <ul class="list-group list-group-flush">
                    <?php foreach ($popular_lists as $popular_list): ?>
                        <?php

                        $data = get_list_data($popular_list, $conn);
                        $banner_image = $data[0] ?? "https://www.stellarinfo.co.in/blog/wp-content/uploads/2023/01/error-loading-mediaa.png";
                        $title = $data[1] ?? "Unknown";
                        $description = $data[2] ?? "";
                        $username = $data[4] ?? "Unknown";
                        $user_id = $data[6] ?? NULL;
                        ?>

                        <li class="list-group-item">
                            <div class="card mb-3 mx-auto border-0" style="max-width: 540px;">
                                <div class="row g-0">
                                    <div class="col-4">
                                        <a href="list.php?id=<?= htmlspecialchars($popular_list) ?>">
                                            <img src="<?= htmlspecialchars($banner_image) ?>" class="img-fluid rounded-start w-100 h-100 object-fit-cover" alt="Banner">
                                        </a>
                                    </div>
                                    <div class="col-8">
                                        <div class="card-body">
                                            <h5 class="card-title"><a href="list.php?id=<?= htmlspecialchars($popular_list)?>" class="text-decoration-none link-light"><?= htmlspecialchars($title)?></a></h5>
                                            <p class="card-text text-truncate"><?= htmlspecialchars($description)?></p>
                                            <p class="card-text text-truncate"> <a href="user.php?id=<?= htmlspecialchars($user_id)?>">
                                                    Made by: <?= htmlspecialchars($username)?> </a> </p>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

        </section>

    </div>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-add_friend($logged_user_id, $user_id);">
                    <h5 class="modal-title">Create New List</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="home.php" method="POST">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="list-name" placeholder="List Name" required>
                        </div>
                        <div class="modal-footer px-0 pb-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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