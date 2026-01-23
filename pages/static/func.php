<?php
require __DIR__ . '/../../DB/db_connect.php';
$conn = $GLOBALS['connection'];

function add_album_to_list($conn, $album_id, $list_id)
{

    $sql = "INSERT INTO `list_albums` (`list_id`, `album_id`) VALUES ('$list_id', '$album_id')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $sign_up_check = True;

    }
    return $result;
}


function delete_list($conn, $list_id)
{
    $stmt1 = $conn->prepare("DELETE FROM list_albums WHERE list_id = ?");
    $stmt1->bind_param("i", $list_id);
    $stmt1->execute();

    $stmt2 = $conn->prepare("DELETE FROM list_data WHERE list_id = ?");
    $stmt2->bind_param("i", $list_id);
    $stmt2->execute();

    $stmt3 = $conn->prepare("DELETE FROM user_to_lists WHERE list_id = ?");
    $stmt3->bind_param("i", $list_id);
    $stmt3->execute();



}

function delete_user($conn, $user_id) {

    // delete lists
    $user_lists = get_user_list_ids($user_id, $conn);
    foreach ($user_lists as $list_id) {
        delete_list($conn, $list_id);
    }

    // delete likes
    $stmt1 = $conn->prepare("DELETE FROM list_likes WHERE user_id = ?");
    $stmt1->bind_param("i", $user_id);
    $stmt1->execute();


    // delete friends
    $stmt3 = $conn->prepare("DELETE FROM friend_request WHERE user1 = ? OR user2 = ?");
    $stmt3->bind_param("ii", $user_id, $user_id);
    $stmt3->execute();

    // delete user
    $stmt4 = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt4->bind_param("i", $user_id);

    return $stmt4->execute();

}

function delete_item($conn, $list_id, $album_id)
{
    $sql = "DELETE FROM list_albums WHERE list_id = ? AND album_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $list_id, $album_id);

    if ($stmt->execute()) {
        return true;
    }
    return false;
}

function getIdbyName($albumName, $artistName)
{

    $query = urlencode($albumName . ' ' . $artistName);
    $data = spotify_get("search?q=" . $query . "&type=album&limit=1");
    $album = $data['albums']['items'][0] ?? null;

    return $album['id'] ?? null;
}

function update_list_data($conn, $list_id, $title, $banner_image, $description)
{
    $sql = "UPDATE list_data SET title = ?, description = ?, banner_image = ? WHERE list_id = ?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sssi", $title, $description, $banner_image, $list_id);
    $stmt->execute();

}


function get_user_list_ids($user_id, $conn) {
    $sql = "SELECT list_id FROM user_to_lists WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $ids = [];
    foreach ($result as $row) {
        $ids[] = $row['list_id'];
    }
    return $ids;
}
function get_list_data($list_id, $conn) {

    // data for list
    $sql1 = "SELECT * FROM list_data WHERE list_id = ?";
    $stmt1 = $conn->prepare($sql1);
    $stmt1->bind_param("i", $list_id);
    $stmt1->execute();
    $result1 = $stmt1->get_result();
    $row1 = $result1->fetch_assoc();

    if (!$row1) {
        return [null, null, null, null, null, null, null];
    }

    // data for user
    $sql2 = "SELECT username, profile_img, users.user_id FROM users INNER JOIN user_to_lists ON users.user_id = user_to_lists.user_id WHERE list_id = ?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("i", $list_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    $row2 = $result2->fetch_assoc();

    // Fix Image Path: If it's a local image (starts with static/), prepend the project path
    $banner = $row1["banner_image"] ?? null;
    if ($banner && strpos($banner, 'static/') === 0) {
        $banner = '/yourspace/pages/' . $banner;
    }

    return [
        $banner,
        $row1["title"]        ?? null,
        $row1["description"]  ?? null,
        $row1["list_id"]      ?? null,
        $row2["username"]     ?? null,
        $row2["profile_img"]  ?? null,
        $row2["user_id"]      ?? null
    ];
}

function add_to_list($conn, $list_id, $list_name)
{
    $description = "Here you can write your own description!";
    $banner_image = "https://picsum.photos/800/300.jpg";
    
    $sql = "INSERT INTO `list_data` (`banner_image`,`title`,`description`,`list_id`) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $banner_image, $list_name, $description, $list_id);
    $stmt->execute();
}

function create_list($conn, $user_id)
{
    $sql = "INSERT INTO `user_to_lists` (`user_id`) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        return $stmt->insert_id;
    }
    return false;
}

function get_user_lists($user_id)
{
    $conn = $GLOBALS['connection'];
    $sql = "SELECT GROUP_CONCAT(list_id) AS lists
            FROM user_to_lists
            WHERE user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $csv = $row['lists'] ?? '';

    $stmt->close();

    return $csv === '' ? [] : explode(',', $csv);
}

function update_user_data($username, $profile_img, $user_id)
{
    $conn = $GLOBALS['connection'];

    $sql = "UPDATE users SET username = ?, profile_img = ? WHERE user_id = ?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ssi", $username, $profile_img, $user_id);
    $stmt->execute();

}


function get_user_data($user_id)
{
    $conn = $GLOBALS['connection'];

    $sql = "SELECT * FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $_SESSION['username'] = $row['username'];
    $_SESSION['email'] = $row['email'];
    $_SESSION['user_id'] = $user_id;
    
    $img = $row['profile_img'] ?? "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnSSxXHLqu5lsHYkFlZkvXuo2ZamNvdqLiCg&s";
    if ($img && strpos($img, 'static/') === 0) {
        $img = '/yourspace/pages/' . $img;
    }
    $_SESSION['profile_img'] = $img;

}

function get_other_user_data($user_id)
{
    $conn = $GLOBALS['connection'];
    $sql = "Select * from users where user_id= ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (isset($row['profile_img']) && strpos($row['profile_img'], 'static/') === 0) {
        $row['profile_img'] = '/yourspace/pages/' . $row['profile_img'];
    }

    return $row;

}


function friend_check($sender_id, $receiver_id)
{

    $sql = "SELECT * FROM friend WHERE (user_id1 = ? AND user_id2 = ?)";
    $stmt = $GLOBALS['connection']->prepare($sql);
    $stmt->bind_param("ii", $sender_id, $receiver_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return true;
    }
    return false;

}


function add_friend($sender_id, $receiver_id)
{
    if ($sender_id != $receiver_id) {
        if (!friend_check($sender_id, $receiver_id)) {
            $sql = "INSERT INTO friend (user_id1, user_id2) VALUES (?, ?)";
            $stmt = $GLOBALS['connection']->prepare($sql);
            $stmt->bind_param("ii", $sender_id, $receiver_id);

            if ($stmt->execute()) {
                return true;
            } else {
                return false;
            }
        }
    }

    return false;
}

function remove_friend($sender_id, $receiver_id) {
    if (friend_check($sender_id, $receiver_id)) {
        $sql = "DELETE FROM friend WHERE (user_id1 = ? AND user_id2 = ?)";
        $stmt = $GLOBALS['connection']->prepare($sql);
        $stmt->bind_param("ii",$sender_id, $receiver_id);
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }
}

function fetch_friends($user_id)
{
    $sql = "SELECT user_id2 FROM friend WHERE (user_id1 = ?)";
    $stmt = $GLOBALS['connection']->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);

    } else {
        return false;
    }
}


function popular_lists()
{
    $sql = "SELECT * FROM `user_to_lists` ORDER BY `likes` DESC LIMIT 5";
    $result = mysqli_query($GLOBALS['connection'], $sql);

    $list_data = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $list_data[] = $row["list_id"];
        }
    }
    return $list_data;

}

function like($conn, $list_id, $user_id)
{
    if ($user_id === null) {
        return;
    }

    $sql_check = "SELECT * FROM list_likes WHERE user_id = ? AND list_id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ii", $user_id, $list_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();



    if (mysqli_num_rows($result) == 0) {

        $sql_insert = "INSERT INTO list_likes (user_id, list_id) VALUES (?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("ii",$user_id, $list_id);
        $stmt_insert->execute();


        $sql_update = "UPDATE user_to_lists SET likes = likes + 1 WHERE list_id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("i", $list_id);
        $stmt_update->execute();

    }

    header("Location: list.php?id=" . $list_id);
    exit();
}


function fetch_likes($list_id, $conn) {
    $sql = "SELECT likes FROM user_to_lists WHERE list_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $list_id);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['likes'] ?? 0;
    }
    return 0;

}

function check_list_owner($conn, $list_id, $user_id)
{
    $sql = "SELECT user_id FROM user_to_lists WHERE list_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $list_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row && $row['user_id'] == $user_id) {
        return true;
    }
    return false;
}



function get_lists_by_query($query) {

    $sql = "SELECT list_id FROM list_data WHERE title LIKE ? ";

    $stmt = $GLOBALS['connection']->prepare($sql);

    $stmt->bind_param("s", $query);

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    } else {
        return false;
    }
}

function get_all_lists($conn) {
    $sql = "SELECT GROUP_CONCAT(list_id) AS lists FROM user_to_lists";


    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $csv = $row['lists'] ?? '';
    return $csv === '' ? [] : explode(',', $csv);
}

function get_all_users($conn) {
    $sql = "SELECT GROUP_CONCAT(DISTINCT user_id) AS all_users FROM user_to_lists";

    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $csv = $row['all_users'] ?? '';

    return $csv === '' ? [] : explode(',', $csv);

}
