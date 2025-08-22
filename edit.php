<h1 class="heading">LIBRARY MANAGEMENT SYSTEM</h1>

<?php
include 'db.php';

$id = $_GET['id'];
$record = $conn->query("SELECT * FROM books_issue WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $class = $_POST['class'];
    $roll_no = $_POST['roll_no'];
    $book = $_POST['book'];
    $issue_date = $_POST['issue_date'];

    $sql = "UPDATE books_issue SET 
            student_name='$name',
            class='$class',
            roll_no='$roll_no',
            book_name='$book',
            issue_date='$issue_date'
            WHERE id=$id";

    if($conn->query($sql)){
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="POST">
    Name: <input type="text" name="name" value="<?= $record['student_name'] ?>" required><br>
    Class: <input type="text" name="class" value="<?= $record['class'] ?>" required><br>
    Roll No: <input type="number" name="roll_no" value="<?= $record['roll_no'] ?>" required><br>
    Book Name: <input type="text" name="book" value="<?= $record['book_name'] ?>" required><br>
    Issue Date: <input type="date" name="issue_date" value="<?= $record['issue_date'] ?>" required><br>
    <input type="submit" name="update" value="Update Record">
</form>
<link rel="stylesheet" href="styles.css">