<?php
session_start();
require 'pages/static/func.php';

$conn = $GLOBALS['connection'];

$popular_lists = popular_lists();

if (isset($_POST["logout"])) {

    session_destroy();
    header("location:/YourSpace/index.php");
    exit();
}

if (isset($_SESSION['username'])) {

    $is_logged_in = True;
    $username = $_SESSION["username"];
    $email = $_SESSION["email"];
    $user_id = $_SESSION["user_id"];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $list_name = $_POST['list-name'];
        if ($list_name) {

            $new_list_id = create_list($conn, $user_id);
            if ($new_list_id) {
                add_to_list($conn, $new_list_id, $list_name);
            }
        }
        header("location:/YourSpace/index.php");
        exit();
    }
    $lists = get_user_lists($user_id);

} else {

    $is_logged_in = False;
    $lists = [];

}

include "views/home.view.php";
?>