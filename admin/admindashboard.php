<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Darcel Couture Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#63a9d8;
}

/* Sidebar */

.sidebar{
height:100vh;
background:rgb(58, 25, 206);
color:white;
position:fixed;
width:230px;
}

.sidebar a{
color:rgb(255, 255, 255);
display:block;
padding:15px;
text-decoration:none;
}

.sidebar a:hover{
background:#333;
}

/* Main content */

.main{
margin-left:230px;
padding:30px;
}

.card{
border:none;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

</style>

</head>
<body>

<!-- Sidebar -->

<div class="sidebar">

<h4 class="text-center mt-4">Darcel Admin</h4>

<a href="#">Dashboard</a>
<a href="#">Upload Item</a>
<a href="../appointments.php">Appointments</a>
<a href="#">Contact Details</a>
<a href="#">Add Admin</a>
<a href="../logout.php">Logout</a>

</div>


<!-- Main Content -->

<div class="main">

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row">

<div class="col-md-4">
<div class="card p-4">
<h5>Total Products</h5>
<h2>24</h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-4">
<h5>Appointments</h5>
<h2>7</h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-4">
<h5>Pending Orders</h5>
<h2>3</h2>
</div>
</div>

</div>

<br><br>

<h4>Upload New Fashion Item</h4>

<div class="card p-4">

<form>

<div class="row">

<div class="col-md-6">
<label>Item Name</label>
<input type="text" class="form-control">
</div>

<div class="col-md-6">
<label>Category</label>
<select class="form-control">
<option>Dresses</option>
<option>Tops</option>
<option>Jumpsuits</option>
</select>
</div>

</div>

<br>

<label>Price</label>
<input type="text" class="form-control">

<br>

<label>Upload Image</label>
<input type="file" class="form-control">

<br>

<label>Description</label>
<textarea class="form-control"></textarea>

<br>

<button class="btn btn-dark">Upload Item</button>

</form>

</div>

<br><br>

<h4>Appointment Bookings</h4>

<div class="card p-3">

<table class="table">

<thead>
<tr>
<th>Name</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<tr>
<td>Jane Doe</td>
<td>22 Feb</td>
<td>2:00 PM</td>
<td><span class="badge bg-warning">Pending</span></td>
<td>
<button class="btn btn-success btn-sm">Confirm</button>
<button class="btn btn-danger btn-sm">Cancel</button>
</td>
</tr>

<tr>
<td>Ada Grace</td>
<td>23 Feb</td>
<td>10:00 AM</td>
<td><span class="badge bg-warning">Pending</span></td>
<td>
<button class="btn btn-success btn-sm">Confirm</button>
<button class="btn btn-danger btn-sm">Cancel</button>
</td>
</tr>

</tbody>

</table>

</div>

</div>

</body>
</html>