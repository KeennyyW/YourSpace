<?php

session_start();
require '../API/spotifyAPI.php';
require 'static/func.php';
require 'static/fileUpload.php';

$conn = $GLOBALS['connection'];
$list_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'] ?? null;
$is_owner = false;
$is_logged_in = false;

if (isset($_POST["logout"])) {
    session_destroy();
    header("location:list.php?id=" . urlencode($list_id));
}

if (isset($_SESSION['username'])) {

    $is_logged_in = True;
    $is_owner = check_list_owner($conn, $list_id, $user_id);

    $username = $_SESSION["username"];
    $email = $_SESSION["email"];

    $list_data_array = get_list_data($list_id, $conn);

    $banner_image = $list_data_array[0] ?? null;
    $title        = $list_data_array[1] ?? "My Album List";
    $description  = $list_data_array[2] ?? "Description";
    $list_id      = $list_data_array[3];

    $sql = "INSERT INTO user_album_list (banner_image, title, description) VALUES ('$banner_image', '$title', '$description')";
    mysqli_query($conn, $sql);

    $list_title = $title;
    $list_description = $description;
    $coverPath = $banner_image;

} else {
    $list_title = "My Album List";
    $list_description = "Description";
    $coverPath = "https://i.pinimg.com/1200x/82/b8/d8/82b8d8e52c888bfcbd675439351561ae.jpg";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($is_owner && isset($_POST["change"])) {

        $list_title = $_POST['list-title'] ?? "List Title";
        $list_description = $_POST['list-discription'] ?? "Description";

        $current_list_data = get_list_data($list_id, $conn);
        $banner_image = $current_list_data[0] ?? null;

        if (isset($_FILES['list_image'])) {

            $upload_path =  file_upload($_FILES['list_image']);

            if ($upload_path) {
                $banner_image = $upload_path;
            }
            else {
                echo '<script>alert("There was an error uploading your image")</script>';
            }
        }



        update_list_data($conn, $list_id, $list_title, $banner_image, $list_description);

        header("Location: list.php?id=$list_id");
        exit();
    }

    if ($is_owner && isset($_POST["add"])) {
        $add_album_name  = trim($_POST['album-name']  ?? '');
        $add_artist_name = trim($_POST['artist-name'] ?? '');

        if ($add_album_name !== '' && $add_artist_name !== '') {
            $album_id = getIdbyName($add_album_name, $add_artist_name);
            if ($album_id) {
                add_album_to_list($conn, $album_id, $list_id);

                header("Location: list.php?id=$list_id");
                exit();
            }
        }

    }

    if (isset($_POST["like"])) {

        if ($user_id) {
            like($conn, $list_id, $user_id);
        } else {
            header("Location: login.php");
            exit();
        }
    }

    if ($is_owner && isset($_POST["delete"])) {
        delete_list($conn, $list_id, $user_id);
        header("location:home.php");
        exit();
    }

    if ($is_owner && isset($_POST["delete_entry"])) {
        $album_id = $_POST['album_id'];
        if (delete_item($conn, $list_id, $album_id)) {
            header("Location: list.php?id=$list_id");
            exit();

        }
        echo '<script>alert("There was an error")</script>';

    }
    echo '<script>alert("There was an error")</script>';
}

$sql = "select album_id from list_albums where list_id = '$list_id'";
$result = mysqli_query($conn, $sql);

$idArray = [];

while ($row = mysqli_fetch_assoc($result)) {
    $idArray[] = $row['album_id'];
}

$album = [];
foreach ($idArray as $id) {
    $data = spotify_get("albums/" . urlencode($id));
    $album[] = [
        'id'     => $data['id'] ?? null,
        'name'   => $data['name'] ?? 'Album was not found',
        'artist' => $data['artists'][0]['name'] ?? 'Unknown',
        'cover'  => $data['images'][0]['url'] ?? 'https://i.pinimg.com/1200x/82/b8/d8/82b8d8e52c888bfcbd675439351561ae.jpg',
    ];
}

include "../views/list.view.php";
?>