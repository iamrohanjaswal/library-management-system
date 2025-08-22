<h1 class="heading">LIBRARY MANAGEMENT SYSTEM</h1>

<?php
include 'db.php';

$id = $_GET['id'];
$record = $conn->query("SELECT * FROM books_issue WHERE id=$id")->fetch_assoc();

if(isset($_POST['return'])){
    $return_date = $_POST['return_date'];
    $issue_date = $record['issue_date'];
    $diff = (strtotime($return_date) - strtotime($issue_date)) / (60*60*24);

    if($diff <= 20){
        $fine = 50;
    } else {
        $fine = 50 + ($diff - 20)*10;
    }

    // Update return date and fine
    $conn->query("UPDATE books_issue SET return_date='$return_date', fine_amount='$fine' WHERE id=$id");

    // Redirect back to table
    header("Location: index.php");
    exit;
}
?>

<form method="POST">
    Return Date: <input type="date" name="return_date" required>
    <input type="submit" name="return" value="Return Book">
</form>
<link rel="stylesheet" href="styles.css">