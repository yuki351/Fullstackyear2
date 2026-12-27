<?php
require 'auth_check.php';
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT Title FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Student Learning Materials</h1>
    </header>
    <nav>
        <a href="index.php">Courses</a>
        <a href="add.php">Add Course</a>
        <a href="logout.php">Logout</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <main>
            <section>
                <h2>Delete Course</h2>
                <p>Delete "<?= htmlspecialchars($record['Title']) ?>"?</p>
                <form method="post">
                    <button type="submit">Yes, delete</button>
                </form>
                <a href="index.php">Cancel</a>
            </section>
        </main>
    </div>
    <footer>
        <p>&copy; 2026 Student Learning Materials. All rights reserved.</p>
    </footer>
</body>
</html>