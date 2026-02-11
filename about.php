<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>BeX</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
</head>

<body>

<nav class="navbar navbar-expand-sm navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Home</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mynavbar">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>
        <?php if (isset($_SESSION["email"])): ?>
        <li class="nav-item">
          <a class="nav-link" href="addbook.php">Add a book</a>
        </li>
        <?php endif; ?>
      </ul>
      
    </div>
  </div>
</nav>
<div class="w3-content w3-padding" style="max-width:1800px">
  <div class="container mt-3" style="text-align: center">
      <h2>How this project started</h2>
      <p>I, with a group of volunteers, started the "book exchange" website consisting of enabling reading enthusiasts to be able to share/lend/sell books using our friendly UI</p>
      <p>Each user is verified by the site administrator. You, as an user, can add book ads, contact others and see available announcements around your area.</p>
      <p>We have multiple features: Seeing newly added books, searching a book either by name in the top bar or by section and name in the main page. To add a book you have to be logged in!</p>
      <p>If you want to become an associate/volunteer that can help, feel free to contact us!</p>
      <p>For this website, i used HTML, CSS, PHP and SQL databases. I hosted this website on localhost using XAMPP</p>
      <div class="row" style="padding:30px;">
      <div class="col">
          <img src="images/admin.png" class="category_image">
      </div>
      <div class="col">
          <br><br>
          <h4>Site administrator</h4>
          <p>Name: Draghici Paul</p>
          <p>Phone: +40785805315</p>
          <p>Occupation: student</p>
      </div>
      </div>
      <div class="row" style="padding:30px;">
        <div class="col">
          <img src="images/customers.jpg" class="category_image">
        </div>
        <div class="col">
          <br><br><br><br>
          <p>A photo of our satisfied customers</p>
        </div>
      </div>
  </div>

  <div class="w3-container w3-padding-32" id="projects">
      <h2 class="w3-border-bottom w3-border-light-grey w3-padding-16">Contact</h2>
    </div>
    <div class="container-fluid mt-3" style="padding:15px">
      <div class="row">
        <div class="col">
          <h3>Contact us at</h3>
          <p>Street: Duetului</p>
          <p>Bucharest, Romania</p>
          <p>ZIP code: 013414</p>
        </div>
        <div class="col" >
          <iframe width="760" height="380" style="float:right" src="https://www.openstreetmap.org/export/embed.html?bbox=26.02947592735291%2C44.489653956890415%2C26.056319475173954%2C44.497062272692354&amp;layer=mapnik" style="border: 1px solid black"></iframe><br><br>
        </div>  
      </div>
    </div>
  </div>
</div>
<footer class="w3-center w3-black w3-padding-16">
  <p>Brought to you by Draghici Paul </p>
</footer>

</body>
</html>