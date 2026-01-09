<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>YourSpace - Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <?php if ($is_logged_in): ?>
            <a href="me.php" class="btn btn-primary" tabindex="-1" role="button" aria-disabled="true">See Profile</a>
            <form action="home.php" method="post" class="d-inline">
                <label for="logout"></label>
                <button type="submit" name="logout" class="btn btn-primary mx-2" value="logout">Logout</button>
            </form>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary" tabindex="-1" role="button" aria-disabled="true">Login</a>
        <?php endif; ?>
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
    <div class="row g-4 mb-5">
        <div class="col-lg-4">
            <div class="card profile-card h-100 shadow-sm">
                <div class="card-body text-center d-flex flex-column align-items-center justify-content-center py-4">
                    <img src="<?= htmlspecialchars($profile_img) ?>" alt="User Profile"
                         class="rounded-circle profile-img mb-3 border border-3 border-primary"
                         style="width: 140px; height: 140px; object-fit: cover;">
                    <h3 class="card-title mb-1"><?= htmlspecialchars($username) ?></h3>
                    <p class="text-muted small mb-3">Email: <?= htmlspecialchars($email) ?> </p>
                    <div class="social-icons mb-4">
                        <a href="#" class="me-3 link-light fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="link-light fs-5"><i class="bi bi-instagram"></i></a>
                    </div>
                    <button class="btn btn-outline-primary btn-sm px-4" data-bs-toggle="modal"
                            data-bs-target="#idModal">Change Profile
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <h4 class="border-bottom pb-2 mb-4">Your Lists</h4>
            <div class="row row-cols-1 g-3">
                <?php if (!empty($lists)): ?>
                    <?php foreach ($lists as $list_id):
                        $data = get_list_data($list_id, $conn);
                        $banner_image = $data[0] ?? "";
                        $title = $data[1] ?? "";
                        $description = $data[2] ?? "";
                        ?>
                        <div class="col">
                            <div class="card h-100 shadow-sm overflow-hidden">
                                <div class="row g-0 h-100">
                                    <div class="col-4">
                                        <a href="list.php?id=<?= htmlspecialchars($list_id) ?>">
                                            <img src="<?= htmlspecialchars($banner_image) ?>"
                                                 class="img-fluid h-100 w-100 object-fit-cover"
                                                 alt="<?= htmlspecialchars($description) ?>" style="min-height: 120px;">
                                        </a>
                                    </div>
                                    <div class="col-8">
                                        <div class="card-body">
                                            <h5 class="card-title">
                                                <a href="list.php?id=<?= htmlspecialchars($list_id) ?>"
                                                   class="text-decoration-none link-light stretched-link"><?= htmlspecialchars($title) ?></a>
                                            </h5>
                                            <p class="card-text text-truncate-2 small text-secondary"><?= htmlspecialchars($description) ?></p>
                                            <p class="card-text mt-auto"><small class="text-body-secondary">Last updated
                                                    3 mins ago</small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col">
                        <div class="card card-body text-center py-5 border-dashed">
                            <p class="text-muted mb-0">You haven't created any lists yet.</p>
                        </div>
                    </div>
                <?php endif; ?>
                <li class="list-group-item d-flex justify-content-center">
                    <div class="card mb-3 my-4 d-flex justify-content-center" style="max-width: 540px;">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#exampleModal">
                            Add List
                        </button>
                    </div>
                </li>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <h4 class="border-bottom pb-2 mb-4">Friends</h4>
            <div class="vstack gap-2">
                <?php if (!empty($friends)): ?>
                    <?php foreach ($friends as $friend):
                        $friend_user_id = $friend['user_id2'];
                        $userdata = get_other_user_data($friend_user_id);
                        if ($userdata) {
                            $username = $userdata['username'];
                            $profile_img = $userdata['profile_img'];
                        }
                        ?>

                        <a href="user.php?id=<?= htmlspecialchars($friend_user_id) ?>" style="all: unset; cursor: pointer; display: inline-block;">
                        <div class="card border-0 bg-body-tertiary ">
                                <div class="card-body d-flex align-items-center p-2">
                                    <img src="<?= htmlspecialchars($profile_img) ?>" class="rounded-circle me-3" width="45"
                                         height="45">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 small fw-bold"><?= htmlspecialchars($username) ?></h6>
                                        <div class="d-flex align-items-center">
                                        <span class="bg-success rounded-circle me-1"
                                              style="width: 8px; height: 8px;"></span>
                                            <small class="text-muted" style="font-size: 0.7rem;">Online</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="d-flex align-items-center justify-content-center h-100"> You dont have any friends</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-8">
            <h4 class="border-bottom pb-2 mb-4">Friend Lists</h4>
            <div class="card border-0 bg-transparent">
                <div class="row row-cols-1 g-3">
                    <?php if (!empty($friends)): ?>
                        <?php foreach ($friends as $friend):

                            $friend_user_id = $friend['user_id2'];

                            $list_ids = get_user_list_ids($friend_user_id, $conn);

                            if (!empty($list_ids)):
                                foreach ($list_ids as $list_id):
                                    $data = get_list_data($list_id, $conn);

                                    if ($data):
                                        $banner_image = $data[0];
                                        $title = $data[1];
                                        $description = $data[2];
                                        ?>

                                        <?php if ($banner_image && $title && $description): ?>
                                        <div class="col">
                                            <div class="card shadow-sm mb-3">
                                                <div class="row g-0">
                                                    <div class="col-4">
                                                        <img src="<?= htmlspecialchars($banner_image) ?>"
                                                             class="img-fluid rounded-start h-100 w-100 object-fit-cover"
                                                             alt="<?= htmlspecialchars($title) ?>">
                                                    </div>
                                                    <div class="col-8">
                                                        <div class="card-body">
                                                            <a href="list.php?id=<?= htmlspecialchars($list_id) ?>">
                                                            <h5 class="link-light stretched-link"><?= htmlspecialchars($title) ?></h5>
                                                            </a>
                                                            <p class="card-text small"><?= htmlspecialchars($description) ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="bg-dark text-white text-center py-4 mt-5 border-top border-secondary">
    <div class="container">
        <small class="text-secondary">&copy; 2025 YourSpace. All rights reserved.</small>
    </div>
</footer>

<div class="modal fade" id="idModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Info</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" method="POST">
                <form action="me.php" enctype="multipart/form-data" method="POST">
                    <div>
                        <label for="username" class="col-form-label"></label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username">
                    </div>
                    <div>
                        <label for="profile_img" class="col-form-label"></label>
                        <input type="text" class="form-control" id="profile_img" name="profile_img"
                               placeholder="Image Link">
                    </div>
                    <div class="modal-footer my-4">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="change" class="btn btn-primary" value="change">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Enter Name of the List</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="home.php" method="POST">
                    <div class="mb-3">
                        <label for="list-name1" class="col-form-label"></label>
                        <input type="text" class="form-control" id="list-name1" name="list-name"
                               placeholder="List Name">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="add" class="btn btn-primary">Save</button>
                    </div>
                </form>
                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>