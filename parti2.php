<!-- participation_process.php -->
<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo "Error: User not logged in";
    exit();
}

$username = $_SESSION['username'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['event'])) {
        $event_id = $_POST['event'];

        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "project";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $username = $_SESSION['username'];

        $sql = "SELECT userid FROM users WHERE username = '$username'";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
           
            $row = $result->fetch_assoc();
            $user_id = $row['userid'];
        
            
            $event_id = $_POST['event'];
        
            
            $status = 'waiting';
        
           
            $sql = "INSERT INTO participation (eventid, userid, status) VALUES ('$event_id', '$user_id', '$status')";
            if ($conn->query($sql) === TRUE) {
                echo "Participation saved successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "Error: User not found";
        }
        
        $conn->close();
    } else {
        echo "Error: Event not selected";
    }
} else {
    echo "Error: Invalid request method";
}
?>
