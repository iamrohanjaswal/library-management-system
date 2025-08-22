<h1 class="heading">LIBRARY MANAGEMENT SYSTEM</h1>
<?php
include 'db.php';



if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $class = $_POST['class'];
    $roll_no = $_POST['roll_no'];
    $book = $_POST['book'];
    $issue_date = $_POST['issue_date'];

    $sql = "INSERT INTO books_issue (student_name, class, roll_no, book_name, issue_date) VALUES ('$name','$class','$roll_no','$book','$issue_date')";
    if($conn->query($sql)){
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="POST">
    Name: <input type="text" name="name" required><br>
    Class: <input type="text" name="class" required><br>
    Roll No: <input type="number" min="1" name="roll_no" required><br>
    Book Name: <input type="text" name="book" required><br>
    Issue Date: <input type="date" name="issue_date" required><br>
    <input type="submit" name="submit" value="Add Record">
</form>
<link rel="stylesheet" href="styles.css">