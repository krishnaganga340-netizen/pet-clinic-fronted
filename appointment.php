<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Appointment</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

</head>

<body>

<header>

<div class="logo">🐾 PetCare Clinic</div>

<nav>
<a href="index.html">Home</a>
<a href="appointment.html">Appointment</a>
<a href="doctors.html">Doctors</a>
<a href="pets.html">Pets</a>
<a href="login.html">Login</a>
<a href="register.html">Register</a>
<a href="contact.html">Contact</a>
</nav>

</header>



<section class="appointment-section">

<div class="appointment-heading">

<h1>Book a Visit for Your Pet 🐶</h1>

<p>
Schedule a quick appointment with our experienced veterinarians.
Your furry friend deserves the best care.
</p>

</div>



<div class="appointment-content">

<!-- FORM LEFT -->

<div class="appointment-form">

<h2>📅 Appointment Form</h2>

<form action="appointment_backend.php" method="POST">

<input type="text" name="ownername" placeholder="Owner Name" required>

<input type="text" name="petname" placeholder="Pet Name" required>

<select name="pet_type" required>
<option value="">Select Pet Type</option>
<option value="Dog">Dog</option>
<option value="Cat">Cat</option>
<option value="Bird">Bird</option>
<option value="Rabbit">Rabbit</option>
</select>

<input type="date" name="appointment_date" required>

<input type="time" name="appointment_time" required>

<textarea name="pet_problem" placeholder="Describe Pet Problem"></textarea>

<button type="submit">Book Appointment</button>

</form>

</div>



<!-- IMAGE RIGHT -->

<div class="appointment-image">

<img src="image/pet-doctor.jpg" alt="Pet Doctor">

</div>

</div>

</section>



<footer>
<p>🐾 PetCare Clinic | We care for your pets</p>
</footer>

</body>

</html>