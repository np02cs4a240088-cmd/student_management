<?php
require 'header.php';

if (file_exists('students.txt')) {
    $students = file('students.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    echo "<h1>Students List</h1>";
    foreach ($students as $student) {
        list($name, $email, $skills) = explode(', ', $student);
        echo "<div>";
        echo "<h2>$name</h2>";
        echo "<p>Email: $email</p>";
        echo "<p>Skills: " . implode(', ', explode(';', $skills)) . "</p>";
        echo "</div>";
    }
} else {
    echo "<h1>No students found.</h1>";
}

require 'footer.php';
?>