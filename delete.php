<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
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
        <a href="index.php#materials">Study Materials</a>
        <a href="index.php#media">Media Library</a>
    </nav>

    <div class="container">
        <main>
            <section>
                <h2>Delete Course</h2>

                <?php if ($error): ?>
                    <p class="error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                <p>Are you sure you want to delete
                   <strong><?= htmlspecialchars($record['Title']) ?></strong>?</p>
                <form method="post">
                    <button type="submit">Yes, delete</button>
                    <a href="index.php">Cancel</a>
                </form>
            </section>
        </main>
    </div>

    <footer>
        <p>&copy; 2026 Student Learning Materials. All rights reserved.</p>
    </footer>

</body>
</html>
