<?php
// Include config file
require_once "config.php";

// Define variables and initialize with empty values
$username = $password = $email = $name = $role = "";
$errors = [];

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validate username
    $input_username = trim($_POST["username"]);
    if (empty($input_username)) {
        $errors['username'] = "Please enter a username.";
    } else {
        $username = $input_username;
    }

    // Validate password
    $input_password = trim($_POST["password"]);
    if (empty($input_password)) {
        $errors['password'] = "Please enter a password.";
    } else {
        $password = $input_password;
    }

    // Validate email
    $input_email = trim($_POST["email"]);
    if (empty($input_email)) {
        $errors['email'] = "Please enter an email.";
    } elseif (!filter_var($input_email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email.";
    } else {
        $email = $input_email;
    }

    // Validate name
    $input_name = trim($_POST["name"]);
    if (empty($input_name)) {
        $errors['name'] = "Please enter your name.";
    } else {
        $name = $input_name;
    }

    // Validate role
    $input_role = trim($_POST["role"]);
    if (empty($input_role)) {
        $errors['role'] = "Please select a role.";
    } else {
        $role = $input_role;
    }

    // Check if all fields are filled and error-free
    if (empty($errors)) {
        // Hash the password
      

        // Prepare an insert statement
        $sql = "INSERT INTO users (username, password, email, name, role) VALUES (?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "sssss", $username, $password, $email, $name, $role);

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Records created successfully. Redirect to home page
                header("location: home.php");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
    }

    // Close connection
    mysqli_close($link);
}
?>
