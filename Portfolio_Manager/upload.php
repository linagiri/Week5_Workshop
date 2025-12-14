<?php
require 'functions.php';
require 'header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $fileName = uploadPortfolioFile($_FILES['portfolio']);
        $message = 'File uploaded successfully: ' . $fileName;
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
    }
}
?>

<h2>Upload Portfolio File</h2>
<p><?php echo $message; ?></p>

<form method="post" enctype="multipart/form-data">
    Select file (PDF/JPG/PNG, max 2MB):<br>
    <input type="file" name="portfolio"><br><br>
    <input type="submit" value="Upload">
</form>

<?php require 'footer.php'; ?>