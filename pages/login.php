
<?php
  $servername = "localhost:3306";
  $username = "root";
  $password = "";

  $database = "yourspace";

  // Create connection
  $conn = mysqli_connect($servername, $username, $password, $database);

  // Check connection
  if (!$conn)
  {
    die("Connection failed: " . mysqli_connect_error($conn));
  }
  else
  {
    echo "Connected successfully";
    echo "<br>";
    
  }


if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $username = $_POST["username"];
  $password = $_POST["password"];


  $sql = "Select * from users where username='$username'";

  $result = mysqli_query($conn, $sql);
  
  $num = mysqli_num_rows($result); 


  if ($password1 == $password2) {


    if ($num == 0) {

      $hash = password_hash($password1, PASSWORD_DEFAULT);

      $sql = "INSERT INTO `users` ( `username`, 
                `password`) VALUES ('$username', 
                '$hash')";

      $result = mysqli_query($conn, $sql);

      if ($result) {
        echo "Passt";
      }
    }

  }
  else {
    echo "Passwords must be the sanme";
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
          <input type="email" class="form-control rounded" id="username" name="username" placeholder="Usermame">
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
    <?= if ($password1 == $password2) {
        echo "password must be the same"
    }
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
