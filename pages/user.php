<?php
session_start();
require 'static/func.php';
$conn = $GLOBALS['connection'];
$page_user_id = $_GET['id'] ?? null;

$logged_user_id = $_SESSION['user_id'] ?? null;

$is_logged_in = false;
$username = "Guest";
$profile_img = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnSSxXHLqu5lsHYkFlZkvXuo2ZamNvdqLiCg&s";
$lists = [];
$flag = false;
$add_success = false;
$remove_success = false;
$is_friend = false;


if ($page_user_id) {
    $userdata = get_other_user_data($page_user_id);
    if ($userdata) {
        $username = $userdata['username'];
        $profile_img = $userdata['profile_img'];
        $lists = get_user_lists($page_user_id);
    }
}


if (isset($_SESSION['username'])) {
    $is_logged_in = true;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["add"])) {
        if ($logged_user_id && $page_user_id && add_friend($logged_user_id, $page_user_id)) {

            $_SESSION['toast_msg'] = "Successfully added as friend!";
            header("location: user.php?id=$page_user_id");
            exit();

        } else {
            $flag = true;
        }
    }
    if (isset($_POST["remove"])) {
        if ($logged_user_id && $page_user_id && remove_friend($logged_user_id, $page_user_id)) {

            $_SESSION['toast_msg'] = "Successfully removed friend!";
            header("location: user.php?id=$page_user_id");
            exit();

        }
    }
}

$is_friend = false;
if (friend_check($logged_user_id, $page_user_id)) {
    $is_friend = true;
}





include "../views/user.view.php";