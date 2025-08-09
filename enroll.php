<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $course = $_POST['course'];

    if (!empty($name) && !empty($course)) {
        $stmt = $conn->prepare("INSERT INTO enrollments (name, course) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $course);

        if ($stmt->execute()) {
            echo "<script>
                alert('Enrolled successfully!');
                window.location.href = 'index.html';
            </script>";
        } else {
            echo "<script>
                alert('Enrollment failed: " . addslashes($stmt->error) . "');
                window.location.href = 'index.html';
            </script>";
        }

        $stmt->close();
    } else {
        echo "<script>
            alert('Please fill in all fields.');
            window.location.href = 'index.html';
        </script>";
    }

    $conn->close();
} else {
    header("Location: index.html");
    exit();
}
?>
