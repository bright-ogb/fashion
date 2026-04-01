<?php

require('connection.php');

if($_SERVER['REQUEST_METHOD'] === "POST") {
   
    $email = trim($_POST['email']);
  
    $password = $_POST['password'];
    $confirm_password = $_POST['cpassword'];

    // verifying if all fields are empty

    if(empty($email) || empty($password) || empty($confirm_password)) {
        header('location: ./register.php?error=All fields are required');
        exit();
    }

    // validating email
    
 if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('location: ./register.php?error=Email is invalid');
        exit();
    }

// check if password is matching with confirm

    if($password !== $confirm_password){
        header('location: ./register.php?error=Password mismatch');
        exit();
    }

// checking password lenght
    if (strlen($password) <6) {
        header('location: ./register.php?error=Password is too short');
        exit();
    }


    //    checking if email already exist
// prepare statement

$checkemail = $conn->prepare("SELECT email FROM admin WHERE email = ?");
$checkemail->bind_param('s', $email);
$checkemail->execute();
$result = $checkemail->get_result();

if($result->num_rows > 0) {
    header('location: ./register.php?error=Email Already Exists');
    $checkemail->close();
    exit();
}

$checkemail->close();

// hashing user password

$passwordHash = password_hash($password, PASSWORD_DEFAULT);


// inserting into our table

$stmt = $conn->prepare("INSERT INTO `admin` (`email`, `password`) VALUES( ?,?)");
$stmt->bind_param('ss', $email, $passwordHash);
$stmt->execute();
if(!$stmt){
    $stmt->close();
    header('location:./register.php?error=Registeration failed');
    exit();
}

$stmt->close();

header('location:../login.php?success=Registered Successfully');
exit();


}