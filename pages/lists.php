<?php
session_start();
require '../API/spotifyAPI.php';
require '../DB/db_connect.php';
//require 'static/func.php';
$list_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;
$conn = connect_local();

function add_album_to_list($conn, $album_id, $list_id,) {

    $sql = "INSERT INTO `list_albums` (`list_id`, `album_id`) VALUES ('$list_id', '$album_id')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $sign_up_check = True;
        
    }
    return $result;
}

function delete_list($conn, $list_id, $user_id) {
    $sql2 = "DELETE FROM list_albums WHERE list_id = $list_id";
    mysqli_query($conn, $sql2);

    $sql1 = "DELETE FROM list_data WHERE list_id = $list_id";
    mysqli_query($conn, $sql1);

    $sql = "DELETE FROM user_to_lists WHERE list_id = $list_id AND user_id = $user_id";
    mysqli_query($conn, $sql);

}

function getIdbyName($albumName, $artistName) {

    $query = urlencode($albumName . ' ' . $artistName);
    $data = spotify_get("search?q=" . $query . "&type=album&limit=1");
    $album = $data['albums']['items'][0] ?? null;

    return $album['id'] ?? null;
}

function update_list_data($conn, $list_id, $title, $banner_image, $description) {
        $sql = "UPDATE list_data SET title = '$title', description = '$description', banner_image = '$banner_image' WHERE list_id = '$list_id'";
        
        mysqli_query($conn, $sql);
}

function get_list_data($conn, $list_id) {
        $sql = "SELECT * FROM list_data WHERE list_id = '$list_id'";
        $result = mysqli_query($conn, $sql);
        if (!$result) return [null, null, null];

        $row = mysqli_fetch_assoc($result);
        if (!$row) {
            return [null, null, null];
        }

        return [
            $row["banner_image"] ?? null,
            $row["title"] ?? null,
            $row["description"] ?? null
        ];
}

function file_upload() {


    $filetemp = $_FILES['list-cover']['tmp_name'] ?? null;

    if ($filetemp !== null) {
        $fileSize = filesize(filename: $filetemp);
        $name = basename($_FILES['list-cover']['name']);
        $dest = 'uploads/' . $name;
    }
    else {
        $dest = '/uploads/38512bae8523f523943c6baf1509e06b.jpg';
    }
    

    move_uploaded_file($filetemp, $dest);  
    if ($filetemp === null) {
        return null;
    }
    return $dest;
}

if (isset($_SESSION['username'])) {
    $is_logged_in = True;
    $username = $_SESSION["username"];
    $email = $_SESSION["email"];

    $list_data_array = get_list_data($conn, $list_id);

    $banner_image = $list_data_array[0] ?? null;
    $title        = $list_data_array[1] ?? "My Album List";
    $description  = $list_data_array[2] ?? "Description";
    


    $sql = "INSERT INTO user_album_list (banner_image, title, description) VALUES ('$banner_image', '$title', '$description')";

    $list_title = $title;
    $list_description = $description;
    $coverPath = $banner_image;

}
else {
    $list_title = "My Album List";
    $list_description = "Description";
    $coverPath = "https://i.pinimg.com/1200x/82/b8/d8/82b8d8e52c888bfcbd675439351561ae.jpg"; 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["change"])) {

        $list_title = $_POST['list-title'] ?? "List Title";
        $list_description = $_POST['list-discription'] ?? "Description";
        $banner_image = $_POST['list-cover'];

        update_list_data($conn, $list_id, $list_title, $banner_image, $list_description);
    }

    if (isset($_POST["add"])) {
        $add_album_name  = trim($_POST['album-name']  ?? '');
        $add_artist_name = trim($_POST['artist-name'] ?? '');

        if ($add_album_name !== '' && $add_artist_name !== '') {

            $album_id = getIdbyName($add_album_name, $add_artist_name);

            if ($album_id) {
                add_album_to_list($conn, $album_id, $list_id);

            } 
            echo "not found";
        }
        echo "Enter both!";
    }

    if (isset($_POST["delete"])) {
        delete_list($conn, $list_id, $user_id);
        header("location:index.php");
    }
}    

$sql = "select album_id from list_albums where list_id = '$list_id'";
$result = mysqli_query($conn, $sql);

$idArray = [];                    

while ($row = mysqli_fetch_assoc($result)) {
    $idArray[] = $row['album_id'];   
}

$album = []; 
foreach ($idArray as $id) {

    $data = spotify_get("albums/" . urlencode($id));

    $album[] = [
        'id'     => $data['id'] ?? null,
        'name'   => $data['name'] ?? 'Album was not found',
        'artist' => $data['artists'][0]['name'] ?? 'Unknown',
        'cover'  => $data['images'][0]['url'] ?? 'https://i.pinimg.com/1200x/82/b8/d8/82b8d8e52c888bfcbd675439351561ae.jpg',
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
    <link rel="stylesheet" href="csss/index.css">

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
          top: 0; right: 0; bottom: 0; left: 0;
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
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <?php if (!$is_logged_in): ?>
                <a href="login.php" class="btn btn-primary" tabindex="-1" role="button" aria-disabled="true">Sign Up</a>
                <?php else: ?>
                <a href="me.php" class="btn btn-primary" tabindex="-1" role="button" aria-disabled="true"> See Profile</a>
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
                <li class="nav-item mx-2"><a class="nav-link" href="index.php"><h2>Music</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.php"><h2>Film</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.php"><h2>Art</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.php"><h2>Games</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.php"><h2>Books</h2></a></li>
                </ul>

                <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-dark" type="submit">Search</button>
                </form>
            </div>

            </div>
        </nav>

        <main class="container my-5 border border-secondary rounded-3 p-4 shadow">
        <div class="bg-blur" >
            <div class="d-flex justify-content-center align-items-center my-4">
                    <div class="position-relative overflow-hidden rounded-3" style="width:820px; height:312px;">
                        <img src="<?= htmlspecialchars($coverPath) ?>" alt="cover" class="position-absolute top-50 start-50 translate-middle w-100 h-100 object-fit-cover">
                    </div>
                </div>

            <div class="container my-4">
                <div class="row">
                    <div class="col">
                        <div class="border rounded-3 d-flex justify-content-center align-items-center shadow " style="backdrop-filter: blur(10px);">
                            <h1><?= htmlspecialchars($list_title)?></h1>
                            
                        </div>
                        
                        <div class="d-flex justify-content-center align-items-center my-4" >
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#idModal">
                            Edit Info
                            </button>
                        </div>
                        
                    </div>
                    <div class="col">
                    <div class="border rounded-3 p-4 shadow " style="backdrop-filter: blur(10px);">
                            <p><?= htmlspecialchars($list_description)?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">

                    <?php if ($album): ?>
                    <?php foreach ($album as $albums): ?>

                    <div class="col">
                        <div class="card h-100 cardStyle">
                            <?php if ($albums['id'] === null) : ?>
                            <?php else : ?>
                        <a href="album_item.php?id=<?= htmlspecialchars($albums['id']) ?>">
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

                    <div class="col">
                    <div class="card h-100 cardStyle d-flex flex-column justify-content-center align-items-center">
                        <div class="card-body d-flex flex-column justify-content-center align-items-center">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                Add Album
                            </button>
                        </div>
                    </div>
                </div>

                    <?php else: ?>


                    <div class="col">
                        <div class="card h-100 cardStyle d-flex flex-column">
                            <div class="ratio ratio-1x1 w-100">
                                <img src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/eb777e7a-7d3c-487e-865a-fc83920564a1/d7kpm65-437b2b46-06cd-4a86-9041-cc8c3737c6f0.jpg/v1/fit/w_800,h_800,q_70,strp/no_album_art__no_cover___placeholder_picture_by_cmdrobot_d7kpm65-414w-2x.jpg?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9ODAwIiwicGF0aCI6Ii9mL2ViNzc3ZTdhLTdkM2MtNDg3ZS04NjVhLWZjODM5MjA1NjRhMS9kN2twbTY1LTQzN2IyYjQ2LTA2Y2QtNGE4Ni05MDQxLWNjOGMzNzM3YzZmMC5qcGciLCJ3aWR0aCI6Ijw9ODAwIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmltYWdlLm9wZXJhdGlvbnMiXX0.AVmAq4npOn-VyRsSHmH-kRXy6dIWpNQ66ORwA67MWIQ" alt="">
                            </div>

                            <div class="card-body d-flex align-items-center justify-content-center">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                    Add Album
                                </button>
                            </div>
                        </div>
                    </div>

                    <?php endif; ?>
                    
                    </div>    
            </div>
        </div>
        </main>
        
        <div class="d-flex justify-content-center">
            <form method="POST" action="lists.php?id=<?= urlencode($list_id) ?>">
                <label for="delete"></label>
                <button type="submit" class="btn btn-danger btn-lg" name="delete" value="delete">Delete List</button>
            </form>
        </div>
        

        <footer class="bg-dark text-white text-center py-3 mt-auto">
            <div class="container">
                <small>&copy; 2025 YourSpace. All rights reserved.</small>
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
                            <form action="lists.php?id=<?= urlencode($list_id) ?>" enctype="multipart/form-data" method="POST">
                                <div>
                                    <label for="list-discription" class="col-form-label"></label>
                                    <input type="text" class="form-control" id="list-title" name="list-title" placeholder="List Name">
                                </div>
                                <div>
                                    <label for="list-discription" class="col-form-label"></label>
                                    <textarea class="form-control" id="list-discription"" name="list-discription" placeholder="Description"></textarea>
                                </div>
                                <div>
                                    <label for="list-cover" class="col-form-label">Image Link</label>
                                    <input type="text" class="form-control" id="list-cover" name="list-cover">
                                </div>
                                <div class="modal-footer">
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
                                            <h5 class="modal-title" id="exampleModalLabel">Enter album name and artist name</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="lists.php?id=<?= urlencode($list_id) ?>" method="POST"> 
                                            <div class="mb-3">
                                                <label for="recipient-name" class="col-form-label"></label>
                                                <input type="text" class="form-control" id="album-name1" name="album-name" placeholder="Album Name">
                                            </div>
                                            <div class="mb-3">
                                                <label for="message-text" class="col-form-label"></label>
                                                <input type="text" class="form-control" id="artist-name1" name="artist-name" placeholder="Artist Name">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>