<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact - Pet Clinic</title>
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


<section class="contact-section">

<div class="contact-heading">

<h1>Contact Our Pet Clinic 🐾</h1>
<p>We are here to help your pets stay healthy and happy.</p>

</div>


<div class="contact-container">

<div class="contact-info">

<h3>Clinic Information</h3>

<p><strong>📍 Address:</strong> 123 Pet Street, Animal City</p>

<p><strong>📞 Phone:</strong> +91 9876543210</p>

<p><strong>📧 Email:</strong> petclinic@email.com</p>

<p><strong>⏰ Hours:</strong> Mon - Sat (9AM - 6PM)</p>

</div>


<div class="contact-form">

<h3>Send Message</h3>

<form action="contact_backend.php" method="POST">

<input type="text" name="name" placeholder="Your Name" required>

<input type="email" name="email" placeholder="Your Email" required>

<textarea name="message" placeholder="Your Message" required></textarea>

<button type="submit">Send Message</button>


</form>

</div>

</div>

</section>

</body>
</html>