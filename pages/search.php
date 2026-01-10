<?php
session_start();
require 'static/func.php';
$conn = $GLOBALS['connection'];
$is_logged_in = false;
$searchTerm = $_GET['query'] ?? '';
$sqlWildcard = "%$searchTerm%";

$lists = get_lists_by_query($sqlWildcard);

if (isset($_SESSION['username'])) {
    $is_logged_in = true;

}





include "../views/search.view.php";