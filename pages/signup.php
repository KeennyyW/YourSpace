
<?php
require 'static/func.php';

$conn = $GLOBALS['connection'];
$sign_up_check = False;
if ($_SERVER["REQUEST_METHOD"] == "POST") {


  $username = $_POST["username"];
  $email = $_POST["email"];
  $password1 = $_POST["password1"];
  $password2 = $_POST["password2"];
  $profile_img = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnSSxXHLqu5lsHYkFlZkvXuo2ZamNvdqLiCg&s";

  $sql = "Select * from users where username='$username'";

  $result = mysqli_query($conn, $sql);
  
  $num = mysqli_num_rows($result); 


  if ($password1 == $password2) {


    if ($num == 0) {

      $hash = password_hash($password1, PASSWORD_DEFAULT);

      $sql = "INSERT INTO `users` ( `username`, `email`,
                `password`, `profile_img` ) VALUES ('$username', '$email',
                '$hash', '$profile_img')";

      $result = mysqli_query($conn, $sql);

      if ($result) {
        $sign_up_check = True;
      }
    }
  }

  else {
    echo "Passwords must be the same";
  }

  if ($num > 0) {
    echo "username already exists";
  }
}

include "../views/signup.view.php";

?>
