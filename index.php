<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if (isset($_SESSION['user_id'])) {
    echo '<a href="logout.php" class="nav-item nav-link">Logout</a>';
} else {
    echo '<a href="login.html" class="nav-item nav-link"><i class="fa fa-user"></i></a>';
}
?>