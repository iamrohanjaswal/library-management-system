<?php
include 'db.php';
$result = $conn->query("SELECT * FROM books_issue");
?>

<h1 class="heading">LIBRARY MANAGEMENT SYSTEM</h1>
<a href="add.php" class="btn">Add New Record</a>
<table border="3">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Class</th>
    <th>Roll No</th>
    <th>Book Name</th>
    <th>Issue Date</th>
    <th>Return Date</th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['student_name'] ?></td>
    <td><?= $row['class'] ?></td>
    <td><?= $row['roll_no'] ?></td>
    <td><?= $row['book_name'] ?></td>
    <td><?= $row['issue_date'] ?></td>
    <td><?= $row['return_date'] ?? '-' ?></td>
    <td>
        <?php if($row['return_date']): ?>
            Returned (Rs <?= $row['fine_amount'] ?>)
        <?php else: ?>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> | 
            <a href="delete.php?id=<?= $row['id'] ?>">Delete</a> |
            <a href="return.php?id=<?= $row['id'] ?>">Return</a>
        <?php endif; ?>
    </td>
</tr>
<?php } ?>
</table>
<link rel="stylesheet" href="styles.css">