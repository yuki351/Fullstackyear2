<?php
require __DIR__ . '/connect.php';
require 'auth_check.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$title = $record['Title'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE Course SET Title = :title WHERE CourseID = :id'
        );
        $stmt->execute(['title' => $title, 'id' => $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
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
        <a href="logout.php">Logout</a>
    </nav>

    <div class="container">
        <main>
            <section>
                <h2>Edit Course</h2>

                <?php if ($errors): ?>
                    <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form method="post">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title"
                           value="<?= htmlspecialchars($title) ?>">

                    <button type="submit">Save changes</button>
                </form>
            </section>
        </main>
    </div>

    <footer>
        <p>&copy; 2026 Student Learning Materials. All rights reserved.</p>
    </footer>

</body>
</html>
