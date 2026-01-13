<?php

function file_upload($file)
{
    if (!isset($file))
    {
        return false;
    }

    $target_dir = "static/images/";

    $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newFileName = uniqid('image_', true) . "." . $fileExt;
    $target_file = $target_dir . $newFileName;

    $check = getimagesize($file['tmp_name']);

    if ($check === false) {
        echo '<script>alert("File is not an image.")</script>';
        return false;
    }

    if ($file["size"] > 5000000) {
        echo '<script>alert("File is too large.")</script>';
        return false;
    }

    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if(!in_array($fileExt, $allowed_types)) {
        echo '<script>alert("Only JPG, JPEG, PNG & GIF files are allowed.")</script>';
        return false;
    }

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $target_file;
    } else {
        echo '<script>alert("There was an error uploading your file.")</script>';
        return false;
    }

}