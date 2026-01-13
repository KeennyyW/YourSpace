<?php
session_start();
require 'static/func.php';
require 'static/fileUpload.php';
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


        if (isset($_FILES['profile_img'])) {

            $upload_path =  file_upload($_FILES['profile_img']);

            if ($upload_path) {
                $profile_img = $upload_path;
            }
            else {
                echo '<script>alert("There was an error uploading your image")</script>';
            }
        }

        update_user_data($username, $profile_img, $user_id);
        get_user_data($user_id);

        header("Location: me.php");
        exit();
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
