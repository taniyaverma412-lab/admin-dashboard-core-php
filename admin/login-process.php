<?php

session_start();

include_once('../config/database.php');

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "select * from admins where email=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $email);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $admin = $result->fetch_assoc();

    $db_password = $admin['password'];

    if (password_verify($password, $db_password)) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];

        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Incorrect Password";

        header("Location: login.php");
        exit();
    }
} else {
    $_SESSION['error'] = "Incorrect Email & Password";

    header("Location: login.php");
    exit();
}
