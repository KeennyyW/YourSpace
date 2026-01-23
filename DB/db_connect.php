<?php
$GLOBALS['connection'] = connect_local();
function connect_local() {

  $servername = "localhost:3306";
  $username = "root";
  $password = "";
  $database = "yourspace";


  $conn = mysqli_connect($servername, $username, $password, $database);


  if (!$conn)
  {
    die("Connection failed: " . mysqli_connect_error($conn));
  }

  return $conn;
}


