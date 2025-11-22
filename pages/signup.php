
<?php
require '../DB/db_connect.php';

$conn = connect_local();

$sign_up_check = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {


  $username = $_POST["username"];
  $email = $_POST["email"];
  $password1 = $_POST["password1"];
  $password2 = $_POST["password2"];

  $sql = "Select * from users where username='$username'";

  $result = mysqli_query($conn, $sql);
  
  $num = mysqli_num_rows($result); 


  if ($password1 == $password2) {


    if ($num == 0) {

      $hash = password_hash($password1, PASSWORD_DEFAULT);

      $sql = "INSERT INTO `users` ( `username`, `email`,
                `password`) VALUES ('$username', '$email',
                '$hash')";

      $result = mysqli_query($conn, $sql);

      if ($result) {
        $sign_up_check = True;
      }
    }

  }
  if ($num > 0) {
    echo "username already exists";
  }
}


?>


<!doctype html>
<html lang="en" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Signup</title>
    <link rel="icon" type="image/x-icon" href="https://picsum.photos/17/17"> 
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
      <form method="POST" action="signup.php" class="bg-body p-4 rounded-3 border border-secondary">
        <div class="mb-3">
          <input type="text" class="form-control rounded" id="username" name="username" placeholder="Username">
        </div>

        <div class="mb-3">
          <input type="email" class="form-control rounded" id="email" name="email" placeholder="Email">
        </div>

        <div class="mb-3">
          <input type="password" class="form-control rounded" id="password1" name="password1" placeholder="Password">
        </div>

        <div class="mb-4">
          <input type="password" class="form-control rounded" id="password2" name="password2" placeholder="Repeat Password">
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-bold mb-3">Register</button>

        <p class="text-center text-secondary small mb-0">
          Already have an account?
          <a href="login.php" class="text-primary text-decoration-none">Log In</a>
        </p>
      </form>

    </div>

    <?php if ($password1 != $password2) : ?>
    <div class="alert alert-success my-4" role="alert">
      Passwords must be the same.
    </div>
    <?php else : ?>
    <?php endif; ?>

    <?php if ($sign_up_check === True) : ?>
    <div class="alert alert-success my-4" role="alert">
      Account was created!
    </div>
    <?php else : ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
