<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Pets</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<h1>🐾 Pet Clinic Management System</h1>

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


<!-- ADD PET FORM -->

<section class="add-pet">

<h2>Add Pet Details 🐾</h2>


<form action="pets_backend.php" method="POST">

<input type="text" name="petname" placeholder="Pet Name" required>

<input type="text" name="pettype" placeholder="Pet Type" required>

<input type="number" name="petage" placeholder="Pet Age" required>

<input type="text" name="ownername" placeholder="Owner Name" required>

<button type="submit">Add Pet</button>

</form>


</section>


<hr>



<!-- PET CARDS -->

<section class="pets">

<h2>Our Pets 🐶</h2>

<div class="pet-container">


<div class="pet-card">

<img src="image/pet1.webp">

<h3>Buddy</h3>

<p>Type: Dog</p>

<p>Age: 3 Years</p>

<p>Owner: John</p>

</div>


<div class="pet-card">

<img src="image/pet2.png">

<h3>Luna</h3>

<p>Type: Cat</p>

<p>Age: 2 Years</p>

<p>Owner: Sarah</p>

</div>


<div class="pet-card">

<img src="image/pet3.png">

<h3>Charlie</h3>

<p>Type: Rabbit</p>

<p>Age: 1 Year</p>

<p>Owner: Mike</p>

</div>


</div>

</section>


</body>
</html>