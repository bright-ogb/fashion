<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.login-card{
    max-width:450px;
    margin:auto;
    margin-top:100px;
    padding:35px;
    border-radius:10px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
    background:white;
}

.login-title{
    font-weight:600;
}

</style>

</head>
<body>

<div class="container">

<div class="login-card">

<h3 class="text-center login-title mb-4">Admin Login</h3>

<form action="./includes/logincodes.php"  method="post">

<div class="mb-3">
<label class="form-label">Email or Username</label>
<input type="email" id="email" name="email" class="form-control" placeholder="Enter email or username">
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" id="password" class="form-control" placeholder="Enter password">
</div>

<div class="d-flex justify-content-between mb-3">

<div class="form-check">
<input class="form-check-input" type="checkbox">
<label class="form-check-label">
Remember me
</label>
</div>

<a href="#" class="text-decoration-none">Forgot password?</a>

</div>

<button type="submit" class="btn btn-primary w-100">Login</button>

<p class="text-center mt-3">
Don't have an account? <a href="./register.php">Register Admin</a>
</p>

</form>

</div>

</div>

</body>
</html>