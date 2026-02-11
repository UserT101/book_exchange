<?php
session_start();
$addMessage = "";

$servername = "localhost";
$username = "";
$password = "";
$dbname = "books";

$conn1 = new mysqli($servername, $username, $password, $dbname);

if ($conn1->connect_error) {
    die("Connection failed: " . $conn1->connect_error);
}

mysqli_report(MYSQLI_REPORT_OFF);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bookname = $_POST["bookName"];
    $author = $_POST["author"];
    $desc = $_POST["pub"];
    $year = (int)$_POST["year"];
    $option = $_POST["sellist1"];
    $imageData = null;

    if (isset($_FILES['imag']) && $_FILES['imag']['error'] === UPLOAD_ERR_OK) {
        $imageData = file_get_contents($_FILES['imag']['tmp_name']);
    }
    
    $stmt = $conn1->prepare("INSERT INTO book_info (book_name, author, publisher, year, file, category) VALUES (?, ?, ?, ?, ?, ?)");
    
    $null = NULL;

    $stmt->bind_param("sssibs", $bookname, $author, $desc, $year, $null, $option);
    if ($imageData !== null) {
        $stmt->send_long_data(4, $imageData);
    }

    if ($stmt->execute()) {
        $addMessage = "<div class='alert alert-success'> Book added successfully </div>";
    } else {
        $addMessage = "<div class='alert alert-danger'> Something went wrong: " . htmlspecialchars($stmt->error) . "</div>";
    }

    $stmt->close();
    $conn1->close();
}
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

<div class="container mt-5" style="padding:60px">
    <form action="addbook.php" method="POST" enctype="multipart/form-data">
    <h2>Add a book here</h2>
    
    <label for="bookName">Book Name:</label>
    <input type="text" name="bookName" class="form-control" placeholder="Book Name" required>
    <br>
    
    <label for="author">Author:</label>
    <input type="text" name="author" class="form-control" placeholder="Author" required>
    <br>
            
    <label for="year">Approximate year of publication:</label>
    <input type="number" name="year" class="form-control" placeholder="Year" required>
    <br>
    
    <label for="imag">Image of the cover:</label>
    <input type="file" name="imag" class="form-control" accept="image/*" required>
    <br>
    
    <label for="sel1" class="form-label">Book category (select one):</label>
    <select class="form-select" id="sel1" name="sellist1">
        <option>Science&Technology</option>
        <option>Biography</option>
        <option>History</option>
        <option>Fantasy</option>
        <option>Self-help</option>
        <option>Thriller</option>
        <option>Classic</option>
    </select>
    <br>
    
    <label for="pub">Description:</label>
    <textarea name="pub" class="form-control" required>Put here a brief description of the book and how the client can contact you</textarea>
    <br>
    
    <button type="submit" class="btn btn-light">Add</button>
    </form>
    <br>
    <?php echo $addMessage; ?>
</div>

</body>
</html>