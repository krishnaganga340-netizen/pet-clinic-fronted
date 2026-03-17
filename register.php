<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Pet Clinic</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>

<div class="logo">🐾 PetCare</div>

<nav>
<a href="index.html">Home</a>
<a href="appointments.html">Appointments</a>
<a href="doctors.html">Doctors</a>
<a href="pets.html">Pets</a>
<a href="login.html">Login</a>
<a href="register.html">Register</a>
<a href="contact.html">Contact</a>
</nav>

</header>


<section class="register-section">

<!-- HEADING -->

<div class="register-heading">
<h1>Create Your Account 🐾</h1>
<p>Register to manage your pets and book appointments easily.</p>
</div>


<div class="register-container">

<!-- REGISTER FORM -->

<div class="register-form">

<h2>Sign Up</h2>

<form action="register_backend.php" method="POST">

<input type="text" name="full_name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="tel" name="phone" placeholder="Phone Number" required>

<input type="password" name="password" placeholder="Password" required>

<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<button type="submit">Register</button>

<p class="login-text">
Already have an account? <a href="login.html">Login</a>
</p>

</form>

<p class="login-text">
Already have an account? <a href="login.html">Login</a>
</p>

</form>

<p class="login-text">
Already have an account? <a href="login.html">Login</a>
</p>

</form>

</div>


<!-- IMAGE -->

<div class="register-image">
<img src="image/register-pet.png" alt="Pet Owner">
</div>

</div>

</section>

</body>
</html>