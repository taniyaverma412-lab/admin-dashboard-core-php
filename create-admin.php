<?php

include_once('config/database.php');

$name = "Admin";
$email = "developer@investadvise.in";
$password = password_hash("Admin@1122", PASSWORD_DEFAULT);


$sql = "INSERT INTO admins(name, email, password, status) VALUES(?, ?, ?, 'N')";

$stmt = $conn->prepare($sql);

$stmt->bind_param("sss", $name, $email, $password);


if ($stmt->execute()) {
    echo "Admin Created Successfully";
} else {
    echo "Admin Creation Failed";
}

$stmt->close();
$conn->close();
