<?php
session_start();
$servername = "localhost";
#has to be completed with specific dates
$username = "";
$password = "";
$dbname = "books";

$conn1 = new mysqli($servername, $username, $password, $dbname);

if ($conn1->connect_error) {
    die("Connection failed: " . $conn1->connect_error);
}

mysqli_report(MYSQLI_REPORT_OFF);
$books = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST["sellist1"];
    $bookName = $_POST["bookName"];

    $command = $conn1->prepare("SELECT * FROM book_info WHERE category = ? AND book_name = ?");
    $command->bind_param("ss", $category, $bookName);
    $command->execute();
    $result = $command->get_result();

    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }

    $command->close();
} else {
    if (isset($_GET["categ"])) {
        $_SESSION["categ"] = $_GET["categ"];
    }
    $categ = $_SESSION["categ"];

    $command = $conn1->prepare("SELECT * FROM book_info WHERE category = ?");
    $command->bind_param("s", $categ);
    $command->execute();
    $result = $command->get_result();

    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
    
    $command->close();
}

$conn1->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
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
  
  <div class="w3-row-padding w3-padding-32 w3-center" id="recentBooks">
    <?php if (!empty($books)): ?>
        <?php foreach ($books as $book): ?>
          <div class="w3-quarter">
            <a href="book_model.php?id=<?php echo $book['id'] ?> " style="text-decoration: none; color: inherit;">
            <img src="image.php?id=<?php echo $book['id']; ?>" alt="BookCover" class="recent_image">
            <h3><?php echo htmlspecialchars($book['book_name']); ?></h3>
            <p><?php echo htmlspecialchars($book['author']); ?></p>
            </a>
          </div>
          
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center">No books found in this category.</p>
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



</body>
</html>