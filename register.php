<?php
session_start();

$servername = "localhost";
#has to be completed with specific dates
$username = "";
$password = "";
$dbname = "bex_login";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

mysqli_report(MYSQLI_REPORT_OFF);

$registerMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = password_hash($_POST['pswd'], PASSWORD_DEFAULT); 

    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $password);
    
    if ($stmt->execute()) {
        $registerMessage = "<div class='alert alert-success'> Registration successful. <a href='index.php'>Login here</a>.</div>";
    } else {
        if($conn->errno == 1062) {
          $registerMessage = "<div class='alert alert-danger'> Error: That email is already registered.</div>";
        }
        else $registerMessage = "<div class='alert alert-danger'> An unexpected error occured</div>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Register</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="styles.css">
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
        
      </ul>
      
    </div>
  </div>
</nav>

<div class="container mt-5" style="padding:60px">
    <form action="register.php" method="POST">
    <h2>Register Here</h2>
    <label for="email">Email:</label>
    <input type="email" name="email" class="form-control" required>
    <label for="pswd">Password:</label>
    <input type="password" name="pswd" class="form-control" required>
    <br>
    <button type="submit" class="btn btn-light">Register</button>
    </form>
    <br>
    <?php
    echo $registerMessage;
    ?>
</div>

</body>
</html>