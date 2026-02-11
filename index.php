<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
$categ = "";
$servername = "localhost";
$username = "paul";
$password = "Primavara3#";
$dbname = "books";

$conn1 = new mysqli($servername, $username, $password, $dbname);

if ($conn1->connect_error) {
    die("Connection failed: " . $conn1->connect_error);
}

mysqli_report(MYSQLI_REPORT_OFF);

$comm = $conn1 ->prepare("SELECT id, book_name, author FROM book_info ORDER BY id DESC LIMIT 4");
if (!$comm) {
  die("Prepare failed: (" . $conn1->errno . ") " . $conn1->error);
}
$comm->execute();
$result = $comm ->get_result();
while ($row = $result->fetch_assoc()) {
  $books[] = $row;
}
$conn1 ->close();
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
  <div class="p-5 back" >
    <div class="row">
        <div class="col-md-4">
            <img src="images/bexlogowithwriting 1.png" class="img-fluid img-thumbnail" style="max-width: 50%; height: auto;">
        </div>
        <div class="col-md-8" style="text-align: center; padding:50px; color:white">
            <h2 style="font-size: 2.5vw;">Join us in providing education</h2>
        </div>
    </div>
  </div>
  <div class="container-fluid mt-3" style="padding:15px">
    <div class="row border border-2" >
      <div class="col-md-6" style="padding:50px">
        <div style="padding:50px; background-color:rgb(223, 212, 212);">
          <form action="search.php" method="POST">
            <h2>Search by category</h2>
            <div class="mb-3 mt-3 ">
              <label for="book">Keywords:</label>
              <input type="bookName" class="form-control" id="bookName" placeholder="Enter book name" name="bookName" required>
            </div>
            <label for="sel1" class="form-label">Book category (select one):</label>
            <select class="form-select" id="sel1" name="sellist1" required>
              <option>Science&Technology</option>
              <option>Biography</option>
              <option>History</option>
              <option>Fantasy</option>
              <option>Self-help</option>
              <option>Thriller</option>
              <option>Classic</option>
            </select>
            <br><br>
            <button type="submit" class="btn btn-light">Search</button>
          
          </form>
        </div>
      
      </div>
      <div class="col-md-2"></div>
      <div class="col-md-4" style="padding:50px">

        <?php if (isset($_SESSION['email'])): ?>
          <div style="padding:50px; background-color:rgb(223, 212, 212);">
            <h3>Welcome back, <?php echo htmlspecialchars($_SESSION['email']); ?>!</h3>
            <p>You are logged in.</p>
            <a href="logout.php" class="btn btn-danger">Log out</a>
          </div>

        <?php else: ?>

          <div style="padding:50px; background-color:rgb(223, 212, 212);">
            <form action="login.php" method="POST">
              <h2>Log in here</h2>
              <div class="mb-3 mt-3 ">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required>
              </div>
              <div class="mb-3">
                <label for="pwd">Password:</label>
                <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd" required>
              </div>
              <?php if(isset($_GET["Message"])) {
                $message = urldecode($_GET["Message"]);
                echo "<p>$message</p>";
              } ?>
              <br>
              <button type="submit" class="btn btn-light">Submit</button> 
              <a href="register.php">Don't have an account?</a>
            </form>
          </div>

        <?php endif; ?>
      </div>
    </div>
  </div>

  
  <div class="w3-container w3-padding-32" id="projects">
    <h2 class="w3-border-bottom w3-border-light-grey w3-padding-16">See books in each category</h2>
  </div>

  <div class="w3-row-padding">
    <div class="w3-col l3 m6 w3-margin-bottom">
      <a href="search.php?categ=Science&Technology" style="text-decoration: none; color: inherit;">
        
        <div class="w3-display-container">
          <div class="w3-display-topleft w3-black w3-padding">Science&Technology</div>
          <img src="images\shutterstock_2416634415.2e16d0ba.fill-1600x750-c100.jpg" alt="" style="width:99%" class="category_image">
        </div>
      </a>
    </div>
    <div class="w3-col l3 m6 w3-margin-bottom">
      <div class="w3-display-container">
        <a href="search.php?categ=Biography" style="text-decoration: none; color: inherit;">
        
          <div class="w3-display-topleft w3-black w3-padding">Biography</div>
          <img src="images\jobsfull.jpg" alt="" style="width:99%" class="category_image">
        </a>
      </div>
    </div>
    <div class="w3-col l3 m6 w3-margin-bottom">
      <a href="search.php?categ=History" style="text-decoration: none; color: inherit;">
        
        <div class="w3-display-container">
          <div class="w3-display-topleft w3-black w3-padding">History</div>
          <img src="images\premium_photo-1661963952208-2db3512ef3de.jpeg" alt="" style="width:99% " class="category_image">
        </div>
      </a>
    </div>
    <div class="w3-col l3 m6 w3-margin-bottom">
      <a href="search.php?categ=Fantasy" style="text-decoration: none; color: inherit;">
        
        <div class="w3-display-container">
          <div class="w3-display-topleft w3-black w3-padding">Fantasy</div>
          <img src="images\a-fantasy-world-in-alien-landscape-surreal-ultra-detailed-stunning-colorful-digital-art-creative-generative-ai-photo.jpeg" alt="House" style="width:99%" class="category_image">
        </div>
      </a>
    </div>
    
  </div>
  <div class="w3-row-padding">
    <div class="w3-col l3 m6 w3-margin-bottom">
      <a href="search.php?categ=Self-help" style="text-decoration: none; color: inherit;">
        
        <div class="w3-display-container">
          <div class="w3-display-topleft w3-black w3-padding">Self help</div>
          <img src="images\canstockphoto31262597.jpg" alt="" style="width:99%" class="category_image">
        </div>
      </a>
    </div>
    <div class="w3-col l3 m6 w3-margin-bottom">
      <a href="search.php?categ=Thriller" style="text-decoration: none; color: inherit;">
        
        <div class="w3-display-container">
          <div class="w3-display-topleft w3-black w3-padding">Thriller</div>
          <img src="images\the-prestige.jpg" alt="" style="width:99%" class="category_image">
        </div>
      </a>
    </div>
    <div class="w3-col l3 m6 w3-margin-bottom">
      <a href="search.php?categ=Classic" style="text-decoration: none; color: inherit;">
        
        <div class="w3-display-container">
          <div class="w3-display-topleft w3-black w3-padding">Classics</div>
          <img src="images\ShelfofNALit.jpg" alt="" style="width:99%" class="category_image">
        </div>
      </a>
    </div>
  </div>

  <div class="w3-container w3-padding-32" id="projects">
    <h2 class="w3-border-bottom w3-border-light-grey w3-padding-16">Newly added books</h2>
  </div>

  <div class="w3-row-padding w3-padding-16 w3-center" id="recentBooks">
    <?php if(!empty($books)): ?>
      <?php foreach( $books as $book ): ?>
        <div class="w3-quarter">
          <a href="book_model.php?id=<?php echo $book['id']?>" style="text-decoration: none; color: inherit;">
            <img src="image.php?id=<?php echo $book['id']; ?>" alt="Bookcover" class="recent_image">
          
          <h3><?php echo htmlspecialchars($book['book_name']); ?></h3>
          <p><?php echo htmlspecialchars($book['author']); ?></p>
          </a>
        </div>
      <?php endforeach; ?>
      <?php endif; ?>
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
<footer class="w3-center w3-black w3-padding-16">
  <p>Brought to you by Draghici Paul </p>
</footer>
</body>
</html>
