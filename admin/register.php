<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title> Admin Register</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.register-card{
    max-width:600px;
    margin:auto;
    margin-top:60px;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
    background:#fff;
    
}

.register-title{
    font-weight:600;
}



</style>

</head>
<body>

<div class="container">

   
    <form action="./includes/regcode.php" method="post" class=" register-card mb-4 p-4">

        <h3 class="text-center register-title mb-4">Admin Registration</h3>

     
       
     <input type="email" class="form-control mb-3" name="email" placeholder="Enter admin email">
   
     <!-- <input type="text" class="form-control mb-3" name="username" placeholder="Create username"> -->
    
     <input type="password" class="form-control mb-3" name="password" placeholder="Enter password">
        
     <input type="password" class="form-control mb-3" name="cpassword" placeholder="Confirm password">
     

     <button class="btn btn-primary w-100 ">Register Admin</button>

     <p class="text-center mt-3">
        Already registered? <a href="../login.php">Login</a>
     </p>

    </form>

</div>

</body>
</html>