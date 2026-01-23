<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="/yourspace/css/index.css">

    <style>
        .cardStyle {
            transition: transform 0.2s ease;
        }

        .cardStyle:hover {
            transform: scale(1.025);
        }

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
            background-image: url('<?= htmlspecialchars($coverPath) ?>');
            background-size: cover;
            background-position: center;
            filter: blur(20px) brightness(0.6);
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
<main class="container my-5 border border-secondary rounded-3 p-4 shadow">
    <div class="bg-blur">
        <div class="d-flex justify-content-center align-items-center my-4">
            <div class="position-relative overflow-hidden rounded-3" style="width:820px; height:312px;">
                <img src="<?= htmlspecialchars($coverPath) ?>" alt="cover"
                     class="position-absolute top-50 start-50 translate-middle w-100 h-100 object-fit-cover">
            </div>
        </div>

        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8">

                    <div class="border rounded-3 p-4 mb-4 shadow text-center" style="backdrop-filter: blur(10px);">
                        <h1 class="mb-0"><?= htmlspecialchars($list_title) ?></h1>
                    </div>

                    <div class="text-center mb-4">
                        <?php if ($is_owner): ?>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#idModal">
                                    Edit Info
                                </button>
                                <span class="btn  disabled">
                                    <?= htmlspecialchars($likes) ?> Likes
                                </span>
                            </div>
                        <?php else: ?>
                            <form method="POST" action="list.php?id=<?= urlencode($list_id) ?>" class="d-inline">
                                <div class="btn-group" role="group">
                                    <button type="submit" class="btn btn-primary" name="like" value="like">
                                        Like List
                                    </button>
                                    <span class="btn disabled">
                                        <?= htmlspecialchars($likes) ?>
                                    </span>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>

                    <div class="border rounded-3 p-4 shadow mb-5 text-center" style="backdrop-filter: blur(10px);">
                        <p class="mb-0"><?= htmlspecialchars($list_description) ?></p>
                    </div>

                </div>
            </div>
        </div>

        <div>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">

                <?php if ($album): ?>
                    <?php foreach ($album as $albums): ?>

                        <div class="col">
                            <div class="card h-100 cardStyle position-relative">
                                <?php if ($is_owner): ?>

                                    <label for="delete_entry"></label>
                                    <form action="list.php?id=<?= urlencode($list_id) ?>" method="POST"
                                          class="position-absolute top-0 end-0 m-2" style="z-index: 10;">
                                        <input type="hidden" name="album_id"
                                               value="<?= htmlspecialchars($albums['id']) ?>">
                                        <button type="submit" class="btn btn-danger" name="delete_entry"
                                                value="delete_entry">Remove
                                        </button>
                                    </form>

                                <?php endif; ?>
                                <?php if ($albums['id'] === null) : ?>
                                <?php else : ?>

                                <a href="album.php?id=<?= htmlspecialchars($albums['id']) ?>">
                                    <?php endif; ?>

                                    <img src="<?= htmlspecialchars($albums['cover']) ?>" class="card-img-top" alt="...">
                                </a>
                                <div class="card-body shadow ">
                                    <h5 class="card-title"><?= htmlspecialchars($albums['name']) ?></h5>
                                    <p class="card-text"><?= htmlspecialchars($albums['artist']) ?></p>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>

                    <?php if ($is_owner): ?>
                        <div class="col">
                            <div class="card h-100 cardStyle d-flex flex-column justify-content-center align-items-center">
                                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#exampleModal">
                                        Add Album
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php else: ?>

                    <?php if ($is_owner): ?>
                        <div class="col">
                            <div class="card h-100 cardStyle d-flex flex-column">
                                <div class="ratio ratio-1x1 w-100">
                                    <img src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/eb777e7a-7d3c-487e-865a-fc83920564a1/d7kpm65-437b2b46-06cd-4a86-9041-cc8c3737c6f0.jpg/v1/fit/w_800,h_800,q_70,strp/no_album_art__no_cover___placeholder_picture_by_cmdrobot_d7kpm65-414w-2x.jpg"
                                         alt="">
                                </div>

                                <div class="card-body d-flex align-items-center justify-content-center">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#exampleModal">
                                        Add Album
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

            </div>
        </div>
    </div>
</main>

<?php if ($is_owner): ?>
    <div class="d-flex justify-content-center">
        <label for="delete"></label>
        <form method="POST" action="list.php?id=<?= urlencode($list_id) ?>">
            <label for="delete"></label>
            <button type="submit" class="btn btn-danger btn-lg" name="delete" value="delete">Delete List</button>
        </form>
    </div>
<?php endif; ?>


<footer class="bg-dark text-white text-center py-3 mt-auto">
    <div class="container">
        <small>&copy; 2025 YourSpace. All rights reserved.</small>
    </div>
</footer>

<?php if ($is_owner): ?>
    <div class="modal fade" id="idModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Info</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" method="POST">
                    <form action="list.php?id=<?= urlencode($list_id) ?>" enctype="multipart/form-data" method="POST">
                        <div>
                            <label for="list-discription" class="col-form-label"></label>
                            <input type="text" class="form-control" id="list-title" name="list-title"
                                   placeholder="List Name" value="<?= htmlspecialchars($list_title) ?>">
                        </div>
                        <div>
                            <label for="list-discription" class="col-form-label"></label>
                            <textarea class="form-control" id="list-discription" name="list-discription"
                                      placeholder="Description"><?= htmlspecialchars($list_description) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="list_image" class="form-label"></label>

                            <input type="file" class="form-control" name="list_image" id="list_image" accept="image/*">

                            <div class="form-text">Supported: JPG, PNG, GIF. Max: 5MB.</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="change" class="btn btn-primary" value="change">Save changes
                            </button>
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
                    <h5 class="modal-title" id="exampleModalLabel">Enter album name and artist name</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="list.php?id=<?= urlencode($list_id) ?>" method="POST">
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label"></label>
                            <input type="text" class="form-control" id="album-name1" name="album-name"
                                   placeholder="Album Name">
                        </div>
                        <div class="mb-3">
                            <label for="message-text" class="col-form-label"></label>
                            <input type="text" class="form-control" id="artist-name1" name="artist-name"
                                   placeholder="Artist Name">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="add" class="btn btn-primary" value="add">Save</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>
</html>