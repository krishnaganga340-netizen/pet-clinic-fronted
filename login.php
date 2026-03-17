<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Pet Clinic</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>

<div class="logo">🐾 PetCare</div>

<nav>
<a href="index.html">Home</a>
<a href="appointments.php">Appointments</a>
<a href="doctors.html">Doctors</a>
<a href="pets.php">Pets</a>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<a href="contact.php">Contact</a>
</nav>

</header>


<section class="login-section">

<div class="login-heading">
<h1>Login to Pet Clinic 🐾</h1>
<p>Access your account to manage pets, appointments and clinic services.</p>
</div>


<div class="login-container">

<div class="login-form">

<h2>Welcome Back</h2>

<form action="login_backend.php" method="POST">

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

<p class="signup-text">
Don't have an account? <a href="register.php">Register</a>
</p>

</form>

</div>


<div class="login-image">
<img src="image/login-pet.png" alt="Pet Owner With Pet">
</div>

</div>

</section>

</body>
</html>