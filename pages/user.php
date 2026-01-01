<?php
session_start();
require 'static/func.php';
$conn = $GLOBALS['connection'];
$user_id = $_GET['id'];

$logged_user_id = $_SESSION['user_id'];

$is_logged_in = false;
$username = "Guest";
$lists = [];

$userdata = get_other_user_data($user_id);
$username = $userdata['username'];
$profile_img = $userdata['profile_img'];
$lists = get_user_lists($user_id);




if (isset($_SESSION['username'])) {
    $is_logged_in = true;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["add"])) {
        if (add_friend($logged_user_id, $user_id)) {
            header("Refresh:0");
        }

    }
}



include "../views/user.view.php";