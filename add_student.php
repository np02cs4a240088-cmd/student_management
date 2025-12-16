<?php
// Util functions
function formatName($name) {
    return ucfirst(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function cleanSkills($string) {
    return array_map('trim', explode(',', $string));
}

function saveStudent($name, $email, $skillsArray) {
    $data = "$name, $email, " . implode(';', $skillsArray) . PHP_EOL;
    file_put_contents('students.txt', $data, FILE_APPEND);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skillsString = $_POST['skills'];

        if (!validateEmail($email)) {
            throw new Exception('Invalid email format.');
        }

        $skillsArray = cleanSkills($skillsString);
        
        saveStudent($name, $email, $skillsArray);
        echo "Student information saved successfully!";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<h1>Add Student Info</h1>
<?php if ($error): ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php endif; ?>
<form method="POST">
    <label>Name: <input type="text" name="name" required></label><br>
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Skills (comma-separated): <input type="text" name="skills" required></label><br>
    <button type="submit">Submit</button>
</form>