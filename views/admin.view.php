<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>YourSpace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
<?php include "../views/nav.view.php"; ?>
<main class="container my-5">
    <div class="row justify-content-center g-6">

        <section class="col-12 col-lg-6 mt-4 mt-lg-0">
            <div class="card w-100">
                <h4 class="text-center my-4 text-white">All lists</h4>

                <ul class="list-group list-group-flush">
                    <?php if (!empty($lists)): ?>
                        <?php foreach ($lists as $list_id): ?>
                            <?php

                            $data = get_list_data($list_id, $conn);
                            $banner_image = $data[0] ?? "https://path-to-error-img.png";
                            $title = $data[1] ?? "Untitled";
                            $description = $data[2] ?? "";
                            $username = $data[4] ?? "Unknown";
                            $user_id = $data[6] ?? null;
                            ?>

                            <li class="list-group-item card">
                                <div class="card mb-3 mx-auto " style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                            <a href="list.php?id=<?= htmlspecialchars($list_id) ?>">
                                                <img src="<?= htmlspecialchars($banner_image) ?>"
                                                     class="img-fluid rounded-start w-100 h-100 object-fit-cover"
                                                     alt="Banner">
                                            </a>
                                        </div>
                                        <div class="col-8">
                                            <div class="card-body">
                                                <h5 class="card-title"><a
                                                            href="list.php?id=<?= htmlspecialchars($list_id) ?>"
                                                            class="text-decoration-none link-light"><?= htmlspecialchars($title) ?></a>
                                                </h5>
                                                <p class="card-text text-truncate"><?= htmlspecialchars($description) ?></p>
                                                <p class="card-text text-truncate"><a
                                                            href="user.php?id=<?= htmlspecialchars($user_id) ?>">Made by: <?= htmlspecialchars($username) ?> </a></p>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="d-flex justify-content-center pb-3">
                                    <form method="POST" action="list.php?id=<?= urlencode($list_id) ?>">
                                        <button type="submit" class="btn btn-danger btn-sm px-4" name="delete" value="delete">
                                            Delete List
                                        </button>
                                    </form>
                                </div>
                            </li>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-center p-5">
                            <p class="mb-0">No lists found.</p>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

        </section>

        <section class="col-12 col-lg-6 mt-4 mt-lg-0">
            <div class="card w-100">
                <h4 class="text-center my-4 text-white">All Users</h4>

                <ul class="list-group list-group-flush">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user):
                            $userdata = get_other_user_data($user);
                            if ($userdata) {
                                $username = $userdata['username'];
                                $profile_img = $userdata['profile_img'];
                            }
                            ?>

                            <a href="user.php?id=<?= htmlspecialchars($user) ?>" style="all: unset; cursor: pointer; display: inline-block;">
                                <div class="card border-0 bg-body-tertiary ">
                                    <div class="card-body d-flex align-items-center p-2">
                                        <img src="<?= htmlspecialchars($profile_img) ?>" class="rounded-circle me-3" width="45"
                                             height="45">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 small fw-bold"><?= htmlspecialchars($username) ?></h6>
                                        </div>
                                        <div class="d-flex justify-content-center">
                                            <form method="POST" action="admin.php">
                                                <input type="hidden" name="target_user_id" value="<?= htmlspecialchars($user) ?>">
                                                <button type="submit" class="btn btn-danger btn-sm px-2" name="action" value="delete_user">
                                                    Delete User
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </a>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="d-flex align-items-center justify-content-center h-100"> There are no users</p>
                    <?php endif; ?>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>
</html>