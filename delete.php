<?php
include 'db.php';

$id = $_GET['id'];

if($conn->query("DELETE FROM books_issue WHERE id=$id")){
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>
<link rel="stylesheet" href="styles.css">