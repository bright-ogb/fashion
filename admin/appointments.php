<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointment Dashboard Form</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }

    .form-card {
      max-width: 600px;
      margin: 50px auto;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      padding: 30px;
      background: #fff;
    }

    .form-title {
      font-weight: 600;
      text-align: center;
      margin-bottom: 10px;
    }

    .form-subtitle {
      text-align: center;
      color: #777;
      margin-bottom: 25px;
    }

    .btn-luxury {
      background-color: black;
      color: white;
      border-radius: 30px;
      padding: 10px;
      transition: 0.3s ease;
    }

    .btn-luxury:hover {
      background-color: #333;
    }
  </style>
</head>
<body>

  <div class="form-card">

    <h4 class="form-title">Darcel Couture</h4>
    <p class="form-subtitle">We're thrilled to have you here!</p>

    <form action="./includes/appointmentcode.php" method="post">

      <!-- Name -->
      <div class="mb-3">
        <label class="form-label">Your Name</label>
        <input type="text" name="yourname" class="form-control" placeholder="Enter your name" required>
      </div>

      <!-- Email -->
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>

      <!-- Phone -->
      <div class="mb-3">
        <label class="form-label">Phone Number</label>
        <input type="tel" name="phonenumber" class="form-control" placeholder="Enter your phone number" required>
      </div>

      <!-- Message -->
      <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea class="form-control" rows="4" name="message" placeholder="Write your message..." required></textarea>
      </div>

      <!-- Submit -->
      <div class="d-grid">
        <button type="submit" class="btn btn-luxury" name="save">Send Message</button>
      </div>

    </form>
  </div>

</body>
</html>