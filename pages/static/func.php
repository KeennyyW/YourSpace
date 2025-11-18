<?php
require '../DB/db_connect.php';
     = connect_local();
function get_list_data($list_id) {
        $sql = "select * from list_data where list_id='$list_id'";
        $result = mysqli_query($GLOBALS['connection'], $sql);
        $data = mysqli_fetch_assoc($result);

        $list_data_array = [$data["banner_image"], $data["title"], $data["description"]];
        
        return $list_data_array;
    }