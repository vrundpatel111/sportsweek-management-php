<?php

const PASS_REQUIRED = 'Please enter your password';
const EMAIL_REQUIRED = 'Please enter your email';
const EMAIL_INVALID = 'Please enter a valid email';


$pass = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);
$inputs['password'] = $pass;

if ($pass) {
    $pass = trim($pass);
    if ($pass === '') {
        $errors['password'] = PASS_REQUIRED;
    }
} else {
    $errors['password'] = PASS_REQUIRED;
}



$username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
$inputs['username'] = $username;
if ($username) {
 
    $username = filter_var($username, FILTER_SANITIZE_STRING);
    if ($username === false) {
        $errors['username'] = EMAIL_INVALID;
    }
} else {
    $errors['username'] = EMAIL_REQUIRED;
}


?>

<?php if (count($errors) === 0) : ?>
   
<?php
session_start();



if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (isset($_POST["username"]) && isset($_POST["username"])) {
        $username = $_POST["username"];
        $password = $_POST["password"];
        $role = $_POST["role"];
    define('DB_SERVER', 'localhost');
    define('DB_USERNAME', 'root');
    define('DB_PASSWORD', ''); 
    define('DB_NAME', 'project');
    $link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    if ($link === false) {
        die("ERROR: Could not connect. " . mysqli_connect_error());
    }
    
    else {
        $sql = "SELECT * FROM users";
        $result = mysqli_query($link, $sql);

        if ($result) {
           
            if (mysqli_num_rows($result) > 0) {
                $authenticated = false;
                
                while ($row = mysqli_fetch_assoc($result)) {
                   
                    if ($username == $row['username'] && $password == $row['password']) {
                        $_SESSION['username'] = $row['username'];
                        $_SESSION['role'] =   $role;
                        $param = urlencode(base64_encode($_SESSION['username']));
                        header("Location: home.php?uname=$param");
                        exit(); 
                    }
                }
                echo "<h1>Incorrect username and/or password. Please retry.</h1>";
                echo "You can click to <a href='index.php'>login agian</a> here. <br/>";
            }
        }
        mysqli_close($link);
    }
        
}
}
?>


<?php endif ?>
