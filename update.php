<?php
// Include config file
require_once "config.php";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if ID is set and not empty
    if (isset($_POST["id"]) && !empty($_POST["id"])) {
        // Get hidden input value
        $id = $_POST["id"];

        // Trim and sanitize input data
        $input_username = trim($_POST["username"]);
        $username = $input_username;

        $input_name = trim($_POST["name"]);
        $name = $input_name;

        $input_gmail = trim($_POST["gmail"]);
        $gmail = $input_gmail;

        $input_password = trim($_POST["password"]);
        $password = $input_password;

        // Prepare an update statement
        $sql = "UPDATE student_info SET username=?, name=?, gmail=?, password=? WHERE student_id=?";

        if ($stmt = mysqli_prepare($link, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "ssssi", $username, $name, $gmail, $password, $id);

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Records updated successfully. Redirect to landing page
                header("location: index.php");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }

        // Close connection
        mysqli_close($link);
    } else {
        // ID parameter is missing or empty, redirect to error page
        header("location: error.php");
        exit();
    }
} else {
    // Check existence of id parameter before processing further
    if (isset($_GET["student_id"]) && !empty(trim($_GET["student_id"]))) {
        // Get URL parameter
        $id = trim($_GET["student_id"]);

        // Prepare a select statement
        $sql = "SELECT * FROM student_info WHERE student_id = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "i", $id);

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                $result = mysqli_stmt_get_result($stmt);

                if (mysqli_num_rows($result) == 1) {
                    // Fetch result row as an associative array
                    $row = mysqli_fetch_assoc($result);

                    // Retrieve individual field values
                    $username = $row["username"];
                    $name = $row["name"];
                    $gmail = $row["gmail"];
                    $password = $row["password"];
                } else {
                    // No record found with the given ID, redirect to error page
                    header("location: error.php");
                    exit();
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }

        // Close connection
        mysqli_close($link);
    } else {
        // URL doesn't contain student_id parameter, redirect to error page
        header("location: error.php");
        exit();
    }
}
?>

<h2>Update Record</h2>
<p>Please edit the input values and submit to update the record.</p>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label>Username</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>">
    <label>Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    <label>Gmail</label>
    <input type="text" name="gmail" value="<?php echo htmlspecialchars($gmail); ?>">
    <label>Password</label>
    <input type="text" name="password" value="<?php echo htmlspecialchars($password); ?>">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
    <input type="submit" value="Submit">
    <a href="index.php">Cancel</a>
</form>
