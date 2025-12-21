<?php
$GLOBALS['connection'] = connect_local();
function connect_local() {

  $servername = "localhost:3306";
  $username = "root";
  $password = "";
  $database = "yourspace";

  
  $conn = mysqli_connect($servername, $username, $password, $database);

  // Check connection
  if (!$conn)
  {
    die("Connection failed: " . mysqli_connect_error($conn));
  }

  return $conn;
}


// function connect_host() {

//     $host = 'sql305.infinityfree.com';
//     $user = 'if0_40340051';
//     $pass = '9qyIH8BaHIZ6'; 
//     $db   = 'if0_40340051_yourspace_db';

//     $conn = new mysqli($host, $user, $pass, $db);
//     if ($conn->connect_error) die('Connect failed: ' . $conn->connect_error);
//     echo "Connected.";

//     return $conn;

// }

