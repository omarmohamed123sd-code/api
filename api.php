<?php

$conn = new mysqli(
    "sql200.infinityfree.com",
    "if0_41584453",
    "Omar13101993",
    "if0_41584453_Elshaf3y"
);

if ($conn->connect_error) {
    die("db_error");
}

$user = $_GET['user'];
$pass = $_GET['pass'];
$hwid = $_GET['hwid'];

$sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if ($row['hwid'] == "" || $row['hwid'] == NULL) {
        $conn->query("UPDATE users SET hwid='$hwid' WHERE username='$user'");
        echo "success";
    }
    else if ($row['hwid'] == $hwid) {
        echo "success";
    }
    else {
        echo "hwid_error";
    }
} else {
    echo "fail";
}

$conn->close();
?>
