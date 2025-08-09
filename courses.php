<?php
include 'db.php';

// Simulated logged-in user (replace with actual session check)
$loggedInUserId = 1;

// Fetch all courses
$result = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>
    <h2>Available Courses</h2>
    <?php while($row = $result->fetch_assoc()): ?>
        <div style="border:1px solid #ccc; padding:10px; margin:10px;">
            <h3><?= htmlspecialchars($row['title']) ?></h3>
            <p><?= htmlspecialchars($row['description']) ?></p>
            <form action="enroll.php" method="post">
                <input type="hidden" name="course_id" value="<?= $row['id'] ?>">
                <button type="submit">Enroll Now</button>
            </form>
        </div>
    <?php endwhile; ?>
</body>
</html>
