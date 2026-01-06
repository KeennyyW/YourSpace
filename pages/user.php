<?php
session_start();
require 'static/func.php';
$conn = $GLOBALS['connection'];
$user_id = $_GET['id'] ?? null;

$logged_user_id = $_SESSION['user_id'] ?? null;

$is_logged_in = false;
$username = "Guest";
$profile_img = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnSSxXHLqu5lsHYkFlZkvXuo2ZamNvdqLiCg&s";
$lists = [];
$flag = false;
$success = false;
$is_friend = false;


if ($user_id) {
    $userdata = get_other_user_data($user_id);
    if ($userdata) {
        $username = $userdata['username'];
        $profile_img = $userdata['profile_img'];
        $lists = get_user_lists($user_id);
    }
}


if (isset($_SESSION['username'])) {
    $is_logged_in = true;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["add"])) {
        if ($logged_user_id && $user_id && add_friend($logged_user_id, $user_id)) {

            header("location: user.php?id=$user_id");
            $success = true;

        } else {

            $flag = true;
        }
    }
}



include "../views/user.view.php";