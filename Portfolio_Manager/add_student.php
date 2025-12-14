<?php
require 'functions.php';
require 'header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = formatName($_POST['name']);
        $email = trim($_POST['email']);
        $skillsString = $_POST['skills'];

        if (empty($name) || empty($email) || empty($skillsString)) {
            throw new Exception('All fields are required.');
        }

        if (!validateEmail($email)) {
            throw new Exception('Invalid email format.');
        }

        $skillsArray = cleanSkills($skillsString);
        saveStudent($name, $email, $skillsArray);

        $message = 'Student information saved successfully.';
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
    }
}
?>

<h2>Add Student Information</h2>
<p><?php echo $message; ?></p>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    Skills (comma separated):<br>
    <textarea name="skills"></textarea><br><br>
    <input type="submit" value="Save Student">
</form>

<?php require 'footer.php'; ?>