<?php 
session_start();
require '../DB/db_connect.php';
$GLOBALS['connection'] = connect_local();

if (isset($_SESSION['username'])) {
    $username = $_SESSION["username"];
    $email = $_SESSION["email"];
    $user_id = $_SESSION["user_id"];

    

    
    
    
    echo $username;
    echo $user_id;

    //$sql = "INSERT INTO `user_to_lists` (`user_id`) VALUES ('$user_id')";

    // error handling function machen


    function add_to_list($user_id, $list_name) {

        // mysqli_insert_id() So eigentlich besser statt ORDER BY `list_id` DESC LIMIT 1";

        $sql = "SELECT * FROM `user_to_lists` WHERE `user_id` = '$user_id' ORDER BY `list_id` DESC LIMIT 1";
        $result = mysqli_query($GLOBALS['connection'], $sql);

        $row = mysqli_fetch_assoc($result);
        $num = mysqli_num_rows($result);
        $list_id = $row['list_id'];
        $description = "Here you can write your own description!";

        $banner_image = "https://i.pinimg.com/1200x/82/b8/d8/82b8d8e52c888bfcbd675439351561ae.jpg";
        $sql = "INSERT INTO `list_data` (`banner_image`,`title`,`description`,`list_id`) VALUES ('$banner_image', '$list_name', 'Here you can describe your list!', '$list_id')";
        $result = mysqli_query($GLOBALS['connection'], $sql);

    }   


    

    function create_list($user_id) {
    
    $sql = "INSERT INTO `user_to_lists` ( `user_id`) VALUES ('$user_id')";
    $result = mysqli_query($GLOBALS['connection'], $sql);

    if ($result) {
        return True;
    }
    
    }



    


    

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $list_name = $_POST['list-name'];


        create_list($user_id);
        add_to_list($user_id, $list_name);
        
        //header("location:lists.php");


        
    }

    

function get_user_lists($user_id) {
    $sql = "SELECT GROUP_CONCAT(list_id) AS lists
            FROM user_to_lists
            WHERE user_id = '$user_id'";
    $result = mysqli_query($GLOBALS['connection'], $sql);
    $row = mysqli_fetch_assoc($result);
    $csv = $row['lists'] ?? '';      
          
    return $csv === '' ? [] : explode(',', $csv); 
}

function get_list_data($list_id) {
        $sql = "select * from list_data where list_id='$list_id'";
        $result = mysqli_query($GLOBALS['connection'], $sql);
        $data = mysqli_fetch_assoc($result);

        $list_data_array = [$data["banner_image"], $data["title"], $data["description"]];

        return $list_data_array;

        
}


    //echo get_user_lists($user_id);  

$lists = get_user_lists($user_id);

foreach ($lists as $list_id) {
    $data = get_list_data($list_id);
    $banner_image = $data[0];
    $title = $data[1];
    $description = $data[2];
}

    //$lists = get_user_lists($user_id, $conn);
    
    //$data = mysqli_fetch_assoc($result);

    //echo data["list_id"];

    $is_logged_in = True;
}
else {
        $is_logged_in = False;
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
  </head>
  <body>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <?php if ($is_logged_in): ?>
                <a href="me.php" class="btn btn-primary" tabindex="-1" role="button" aria-disabled="true">See Profile</a>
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
                <li class="nav-item mx-2"><a class="nav-link" href="index.html"><h2>Music</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.html"><h2>Film</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.html"><h2>Art</h2></a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="index.html"><h2>Games</h2></a></li>
                <li class="nav-item mx-2"><a classF="nav-link" href="index.html"><h2>Books</h2></a></li>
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
                    <div class="card w-100" style="width: 30rem;">
                        <a href="" class="row justify-content-center my-4 link-offset-2 link-underline link-underline-opacity-0 text-white">Trending Lists</a>
                        
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                            <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <?php foreach ($lists as $item): ?>
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.php"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title"><?= htmlspecialchars($title)?></h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach; ?>
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </section>



                <section class="col-12 col-lg-6 g-6">
                    <div class="card w-100" style="width: 30rem;">
                        <a href="" class="row justify-content-center my-4 link-offset-2 link-underline link-underline-opacity-0 text-white">My Lists</a>
                        
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px; ">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="card mb-3" style="max-width: 540px;">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                        <a href="lists.html"><img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="..."></a>
                                        </div>
                                        <div class="col-md-8">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                            <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            
                        </ul>
                    </div>
                </section>



            </div>
            <div class="col">
                        <div class="card h-100 cardStyle d-flex align-items-center justify-content-center">

                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Add List
                            </button>
                            </a>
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
                                            <form action="index.php" method="POST"> 
                                            <div class="mb-3">
                                                <label for="recipient-name" class="col-form-label"></label>
                                                <input type="text" class="form-control" id="list-name1" name="list-name" placeholder="List Name">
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
        </main>
        <footer class="bg-dark text-white text-center py-3 mt-auto">
            <div class="container">
                <small>&copy; 2025 YourSpace. All rights reserved.</small>
            </div>
        </footer>
                
        
        
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>