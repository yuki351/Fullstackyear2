<?php
require __DIR__ . '/connect.php';
require 'auth_check.php';

$errors = [];
$title = '';
$description = '';
$image = '';
$alt = '';
$level = '';
$length = '';
$levels = ['Beginner', 'Intermediate', 'Advanced'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $alt = trim($_POST['alt'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $length = filter_var($_POST['length'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if (!in_array($level, $levels, true)) {
        $errors[] = 'Please choose a valid level.';
    }
    if ($length === false || $length < 1) {
        $errors[] = 'Length must be a whole number of 1 or more.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO Course (Title, Description, Image, Alt, Level, Length)
             VALUES (:title, :description, :image, :alt, :level, :length)'
        );
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'image' => $image,
            'alt' => $alt,
            'level' => $level,
            'length' => $length,
        ]);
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
    <title>Add Course</title>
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
                <h2>Add Course</h2>

                <?php if ($errors): ?>
                    <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form method="post">
                    <p>
                        <label for="title">Title</label><br>
                        <input type="text" id="title" name="title"
                               value="<?= htmlspecialchars($title) ?>">
                    </p>
                    <p>
                        <label for="description">Description</label><br>
                        <textarea id="description" name="description" rows="4" cols="40"><?= htmlspecialchars($description) ?></textarea>
                    </p>
                    <p>
                        <label for="image">Image path (e.g. media/html.jpg)</label><br>
                        <input type="text" id="image" name="image"
                               value="<?= htmlspecialchars($image) ?>">
                    </p>
                    <p>
                        <label for="alt">Image alt text</label><br>
                        <input type="text" id="alt" name="alt"
                               value="<?= htmlspecialchars($alt) ?>">
                    </p>
                    <p>
                        <label for="level">Level</label><br>
                        <select id="level" name="level">
                            <option value="">-- Choose --</option>
                            <?php foreach ($levels as $l): ?>
                                <option value="<?= htmlspecialchars($l) ?>"
                                    <?= $level === $l ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($l) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <p>
                        <label for="length">Length</label><br>
                        <input type="text" id="length" name="length"
                               value="<?= htmlspecialchars((string) $length) ?>">
                    </p>

                    <button type="submit">Add</button>
                </form>
            </section>
        </main>
    </div>

    <footer>
        <p>&copy; 2026 Student Learning Materials. All rights reserved.</p>
    </footer>

</body>
</html>
