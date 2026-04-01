<?php

require('connection.php');



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = $_POST['email'];
    $phonenumber = trim($_POST['phonenumber']);
    $message = trim($_POST['address']);

    // check if fields are empty

    if (empty($name) || empty($email) || empty($phonenumber) || empty($message)) {
        header('location: ../appointments.php?error=All fields are required');
        exit();
    }

    // inserting into our table

    $stmt = $conn->prepare("INSERT INTO appointments(name, email, phonenumber, message) VALUES (?,?,?,?)");
    $stmt->bind_param('sssi', $firstname, $lastname, $dateofbirth, $gender, $email, $selectclass, $password, $phonenumber, $address);
    $stmt->execute();

    
}