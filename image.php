<?php
#has to be completed with specific dates
$servername = "localhost";
$username = "";
$password = "";
$dbname = "bex_login";

$conn1 = new mysqli($servername, $username, $password, $dbname);
if ($conn1->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn1->prepare("SELECT file FROM book_info WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($image);
        $stmt->fetch();

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->buffer($image);

        header("Content-Type: $mime");
        echo $image;
    } else {
        http_response_code(404);
        echo "Image not found.";
    }

    $stmt->close();
}
$conn1->close();
?>
