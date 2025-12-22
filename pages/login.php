
<?php
require 'static/func.php';
session_start();

$conn = $GLOBALS['connection'];
$wrongpassword = False; 
$doesnotexist = False;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = trim($_POST["username"] ?? '');
  $password = trim($_POST["password"] ?? '');

  $sql = "Select * from users where username='$username'";

  $result = mysqli_query($conn, $sql);

  $num = mysqli_num_rows($result); 



    if ($num > 0) {

      $hash = password_hash($password, PASSWORD_DEFAULT);

      $row = mysqli_fetch_assoc($result);
      
      $num = mysqli_num_rows($result);

      $databasehash = $row['password'];
      $email = $row['email'];
      $user_id = $row['user_id'];
      $username = $row['username'];
      $profile_img = $row['profile_img'] ?? "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnSSxXHLqu5lsHYkFlZkvXuo2ZamNvdqLiCg&s";
     
      
      // check if hash from entered password is the same as in db 

      if (password_verify($password, $databasehash )) {

        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;
        $_SESSION['email'] = $email;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['profile_img'] = $profile_img;

        if ($username === 'admin') {
            $is_logged_in = true;
            $_SESSION['is_logged_in'] = $is_logged_in;

          header("location:admin.php");
        }

        header( "location:index.php");
      }
      else {
        $wrongpassword = True;
      }
    }
    else {
    $doesnotexist = True;
  }

  }
  
?>


<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Signup</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>

  <body class="d-flex flex-column align-items-center justify-content-center min-vh-100 bg-body text-body">


    <div class="container" style="max-width: 400px;">
      <div class="text-center mb-5">
        <img src="https://cdn.worldvectorlogo.com/logos/myspace.svg"
             alt="YourSpace Logo"
             class="img-fluid mb-2"
             style="width: 80px; height: 80px;">
        <h1 class="text-white fw-bold">YourSpace</h1>
      </div>



    <div class="container" style="max-width: 400px;">
      <form method="POST" action="login.php" class="bg-body p-4 rounded-3 border border-secondary">

        <div class="mb-3">
          <input type="text" class="form-control rounded" id="username" name="username" placeholder="Username">
        </div>

        <div class="mb-3">
          <input type="password" class="form-control rounded" id="password" name="password" placeholder="Password">
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-bold mb-3">Login</button>

        <p class="text-center text-secondary small mb-0">
          Dont have an account?
          <a href="signup.php" class="text-primary text-decoration-none">Sign Up</a>
        </p>
      </form>
    </div>

    <?php if ($wrongpassword === True) : ?>
    <div class="alert alert-warning my-4 text-center" role="alert">
      You enterd the wrong Password!
    </div>
    <?php else : ?>
    
    <?php endif; ?>

    <?php if ($doesnotexist === True) : ?>
    <div class="alert alert-warning my-4 text-center" role="alert">
      User does not exist
    </div>
    <?php else : ?>
    
    <?php endif; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
