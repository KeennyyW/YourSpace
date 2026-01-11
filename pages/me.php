<?php
session_start();
require 'static/func.php';
$conn = $GLOBALS['connection'];

$is_logged_in = false;
$username = "Guest";
$lists = [];

if (isset($_SESSION['username'])) {

    $sql =
    $is_logged_in = true;
    $username = $_SESSION["username"];
    $user_id = $_SESSION["user_id"];
    $email = $_SESSION["email"];
    $profile_img = $_SESSION['profile_img'];
    $lists = get_user_lists($user_id);
}
$friends = NULL;
if (fetch_friends($user_id)) {
    $friends = fetch_friends($user_id);
}





if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["change"])) {
        if ($_POST['username'] == "") {
            $username = $username;
        }
        else {
            $username = $_POST['username'] ?? "$username";
        }
        $profile_img = $_POST['profile_img'] ?? "$profile_img";

        update_user_data($username, $profile_img, $user_id);
        get_user_data($user_id);

    }

    if (isset($_POST["add"])) {
        $list_name = $_POST['list-name'];
        if ($list_name) {
            create_list($user_id);
            add_to_list($user_id, $list_name);
        }

    }
}

include '../views/me.view.php';

?>
