<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribe</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <main>

<?php

$errors = [];
$inputs = [];

$request_method = strtoupper($_SERVER['REQUEST_METHOD']);

if ($request_method === 'GET') {
    // show the form
    require('get.php');
} elseif ($request_method === 'POST') {
    // handle the form submission
    require('login.php');
    // show the form if the error exists
    if (count($errors) > 0) {
        require('get.php');
    }
}
?>
</main>
</body>
</html>