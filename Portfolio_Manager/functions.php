<?php
function formatName($name) {
    return ucwords(trim(strtolower($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(',', $string);
    $clean = [];
    foreach ($skills as $skill) {
        $skill = trim($skill);
        if (!empty($skill)) {
            $clean[] = ucfirst(strtolower($skill));
        }
    }
    return $clean;
}

function saveStudent($name, $email, $skillsArray) {
    $line = $name . '|' . $email . '|' . implode(',', $skillsArray) . PHP_EOL;
    file_put_contents('students.txt', $line, FILE_APPEND);
}

function uploadPortfolioFile($file) {
    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if ($file['error'] !== 0) {
        throw new Exception('File upload error.');
    }

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Invalid file type.');
    }

    if ($file['size'] > $maxSize) {
        throw new Exception('File size exceeds 2MB.');
    }

    if (!is_dir('uploads')) {
        throw new Exception('Uploads directory not found.');
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = 'portfolio_' . time() . '.' . $ext;
    $destination = 'uploads/' . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception('Failed to move uploaded file.');
    }

    return $newName;
}
?>