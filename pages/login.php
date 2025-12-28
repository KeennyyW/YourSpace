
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

        header( "location:home.php");
      }
      else {
        $wrongpassword = True;
      }
    }
    else {
    $doesnotexist = True;
  }

  }

require '../views/login.view.php';
  
?>



