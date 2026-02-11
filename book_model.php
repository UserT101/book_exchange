<?php
session_start();
$servername = "localhost";
$username = "";
$password = "";
$dbname = "books";

$conn1 = new mysqli($servername, $username, $password, $dbname);

if ($conn1->connect_error) {
    die("Connection failed: " . $conn1->connect_error);
}
$myid = intval($_GET['id']);
mysqli_report(MYSQLI_REPORT_OFF);

$comm = $conn1 ->prepare("SELECT id, book_name, author, publisher, year, category FROM book_info WHERE id = ?");
$comm ->bind_param("i", $myid);
$comm -> execute();
$result = $comm ->get_result();
$book = $result ->fetch_assoc();

$conn1 ->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

<div class="container mt-5">
    <div class="card">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="image.php?id=<?php echo $book['id'] ?>" class="img-fluid rounded-start " alt="Book Title">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title">Book title: <?php echo htmlspecialchars($book["book_name"] ?? 'No title provided'); ?></h5>
                    <h5 class="card-title">Author: <?php echo htmlspecialchars($book["author"] ?? 'No title provided'); ?></h5>
                    <h5 class="card-title">Year of publication: <?php echo htmlspecialchars($book["year"] ?? 'No title provided'); ?></h5>
                    <h5 class="card-title">Category: <?php echo htmlspecialchars($book["category"] ?? 'No title provided'); ?></h5>
                    <p class="card-text">Description and contact details: <?php echo htmlspecialchars($book["publisher"] ?? 'No description available'); ?></p>
                </div>
            </div>
        </div>
    </div>
    
</div>

</body>
</html>