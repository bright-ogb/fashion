<?php

session_start();

require('connection.php');

if($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // check if values are empty

    if(empty($email) || empty($password)) {
        header('location: ./login.php?error=All fields are required');
        exit();
    }

    // fetching admin

    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();

    // fetching results

    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if (!$admin) {
        $stmt->close();
        header('location: ../login.php?error=Email not found');
    }

    // verifying password

if(!password_verify($password, $admin['password'])) {
    $stmt->close();
    header('location: ./login.php?error=Incorrect Password');
    exit();
}


$_SESSION['adminid'] = $admin['admin_id'];
$_SESSION['email'] = $admin['email'];


$stmt->close();

header('location: ../admindashboard.php?success=Login Successful');
exit();

}