<?php
session_start();
require '../API/spotifyAPI.php';
require '../DB/db_connect.php';
//require 'static/func.php';
$list_id = $_GET['id'] ?? null;


$conn = connect_local();

if (isset($_SESSION['username'])) {
    $username = $_SESSION["username"];
    $email = $_SESSION["email"];



 function get_list_data($list_id) {
        $sql = "select * from list_data where list_id='$list_id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        //$num = mysqli_num_rows($result);

        $list_data_array = [$row["banner_image"], $row["title"], $row["description"]];
        return $list_data_array;
    }

        $list_data_array = get_list_data($conn, $list_id);




    function update_list_data($conn, $list_id, $title, $banner_image, $description) {
        $sql = "UPDATE list_data 
        SET title = '$title',
            description = '$description',
            banner_image = '$banner_image'
        WHERE list_id = '$list_id'";

        $result = mysqli_query($conn, $sql);

    }

    // dummy data
    $banner_image = $list_data_array[0] ;
    $title = $list_data_array[1];
    $description = $list_data_array[1];
    

    $is_logged_in = True;


    $sql = "INSERT INTO user_album_list (banner_image, title, description)
        VALUES ('$banner_image', '$title', '$description')";

    //$result = mysqli_query($conn, $sql);    
    
    // if ($result) {
    //     echo"passt";
    // }

    // $sql = "Select user_id from users where username='$username'";
    $list_title = $title;
    $list_description = $description;
    $coverPath = $banner_image;

}
else {
    $list_title = "My Album List";
    $list_description = "Description";
    $coverPath = "https://i.pinimg.com/1200x/82/b8/d8/82b8d8e52c888bfcbd675439351561ae.jpg"; 
}



// test ids
$idArray = array(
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
  '1ATL5GLyefJaxhQzSPVrLX',  );

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $add_album_name = $_POST['album-name'] ?? null;
    $add_artist_name = $_POST['artist-name'] ?? null; 

    $list_title = $_POST['list-title'] ?? "List Title";
    $list_description = $_POST['list-discription'] ?? "Description";
    $banner_image = $_POST['list-cover'];

    update_list_data($conn, $list_id, $list_title, $banner_image, $list_description);
    
        $album = [];

        if ($add_album_name != '' || $add_album_name != '') {
        
        // istead of an array, data will be saved to a database in the future

        $idArray[] = getIdbyName($add_album_name, $add_artist_name);

    
}

}


function getIdbyName($albumName, $artistName) {
    $query = urlencode($albumName . ' ' . $artistName);
    $data = spotify_get("search?q=" . $query . "&type=album&limit=1");
    
    $album = $data['albums']['items'][0] ?? null;
    return $album['id'] ?? null;
    
    }


foreach ($idArray as $id) {
    
    $data = spotify_get("albums/" . urlencode($id));



    $album[] = [
        'id'     => $data['id'] ?? null,
        'name'   => $data['name'] ?? 'Album was not found',
        'artist' => $data['artists'][0]['name'] ?? 'Unknown',
        'cover'  => $data['images'][0]['url'] ?? 'https://i.pinimg.com/1200x/82/b8/d8/82b8d8e52c888bfcbd675439351561ae.jpg',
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
                        <div class="card h-100 cardStyle d-flex align-items-center justify-content-center">

                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Add Album
                            </button>
                            </a>
                        </div>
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

        <div class="modal fade" id="idModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Info</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" method="POST">
                            <form action="lists.php" enctype="multipart/form-data" method="POST">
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
                                    <button type="submit" class="btn btn-primary">Save changes</button>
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
                                            <form action="lists.php" method="POST"> 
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
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                            </form>
                                        </div>
                                        
                                    </div>
                            </div>
                    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
