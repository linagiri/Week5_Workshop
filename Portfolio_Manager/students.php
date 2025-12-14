<?php
require 'header.php';

if (!file_exists('students.txt')) {
    echo '<p>No students found.</p>';
    require 'footer.php';
    exit;
}

$lines = file('students.txt', FILE_IGNORE_NEW_LINES);
?>

<h2>Student List</h2>

<?php foreach ($lines as $line): ?>
    <?php list($name, $email, $skills) = explode('|', $line); ?>
    <div>
        <strong>Name:</strong> <?php echo $name; ?><br>
        <strong>Email:</strong> <?php echo $email; ?><br>
        <strong>Skills:</strong>
        <ul>
            <?php foreach (explode(',', $skills) as $skill): ?>
                <li><?php echo $skill; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <hr>
<?php endforeach; ?>

<?php require 'footer.php'; ?>