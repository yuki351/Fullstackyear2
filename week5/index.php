<?php
require __DIR__ . '/connect.php';
require 'session_config.php';

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, Image, Alt
     FROM Course
     ORDER BY CourseID DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Materials</title>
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

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php">Logout</a>

        <?php else: ?>
            <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
    </nav>

    <div class="container">

        <main>

            <section id="courses">
                <h2>Available Courses</h2>
                <p>Browse through our list of available modules for this semester.</p>

                <div class="course-list">
                <?php if (!$rows): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <?php foreach ($rows as $row): ?>
                    <article>
                        <h3><?= htmlspecialchars($row['Title']) ?></h3>
                        <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>

                        <?php if (!empty($row['Image'])): ?>
                            <figure>
                                <img src="<?= htmlspecialchars($row['Image']) ?>"
                                     alt="<?= htmlspecialchars($row['Alt'] ?? '') ?>" width="300">
                            </figure>
                        <?php endif; ?>

                        <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                    </article>
                <?php endforeach; ?>
                </div>
            </section>

            <section id="materials">
                <h2>Study Materials</h2>
                <p>Download lecture notes and useful reading lists.</p>

                <ul>
                    <li><a href="#">Week 1 - Introduction to Web Development (PDF)</a></li>
                    <li><a href="#">Week 2 - CSS Basics (PDF)</a></li>
                    <li><a href="#">Python Programming Notes (PDF)</a></li>
                </ul>
            </section>

            <section id="media">
                <h2>Media Library</h2>
                <p>Watch tutorials and listen to recorded lectures.</p>

                <figure>
                    <img src="media/photo.jpg" alt="Student learning to code" width="300">
                    <figcaption>Figure 2: Learning with the Student Learning Materials platform.</figcaption>
                </figure>

                <h3>Video Tutorial</h3>
                <video controls width="400">
                    <source src="media/video.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>

                <h3>Audio Lecture</h3>
                <audio controls>
                    <source src="media/audio.mp3" type="audio/mpeg">
                    Your browser does not support the audio element.
                </audio>
            </section>

        </main>

        <aside>
            <h2>Useful Links</h2>
            <ul>
                <li><a href="https://www.w3schools.com" target="_blank">W3Schools</a></li>
                <li><a href="https://onecompiler.com/html/3x2zp2yd7" target="_blank">One Compiler</a></li>
                <li><a href="https://cssgridgarden.com" target="_blank">Grid Garden</a></li>
            </ul>
        </aside>

    </div>

    <footer>
        <p>&copy; 2026 Student Learning Materials. All rights reserved.</p>
    </footer>

</body>
</html>
