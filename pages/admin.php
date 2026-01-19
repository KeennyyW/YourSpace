<?php
session_start();
require 'static/func.php';
// require '../DB/db_connect.php';

$conn = $GLOBALS['connection'];
$is_logged_in = false;

if ($_SESSION['username'] == 'admin') {
    $is_logged_in = true;


    $lists = get_all_lists($conn);
    $users = get_all_users($conn);


    if ($_SESSION['username'] == 'admin' && $_SERVER["REQUEST_METHOD"] == "POST") {
        $target_user_id = $_POST["target_user_id"];
        if (delete_user($conn, $target_user_id)) {
            header("Location: admin.php");
            exit();
        }
        else {
            echo '<script>alert("Something went wrong")</script>';
        }
    }

    include "../views/admin.view.php";
}
else {
    echo "was machst du hier";



}




