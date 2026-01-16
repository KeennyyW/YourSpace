<?php
session_start();
require 'static/func.php';
// require '../DB/db_connect.php';

$conn = $GLOBALS['connection'];

if ($_SESSION['username'] == 'admin') {

    $lists = get_all_lists($conn);

    include "../views/admin.view.php";
}
else {
    echo "was machst du hier";



}




