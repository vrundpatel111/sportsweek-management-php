<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql = "SELECT * FROM games";
$result = $conn->query($sql);
$games = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $games[] = $row;
    }
}


$event_dates = array();
for ($i = 0; $i < 7; $i++) {
    $event_dates[] = date('Y-m-d', strtotime("+$i days"));
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $gameid = $_POST["gameid"];
    $eventdate = $_POST["eventdate"];
    $eventtime = $_POST["eventtime"];
    
   
    $sql = "INSERT INTO events (gameid, eventdate, eventtime) VALUES (?, ?, ?)";
    
    
    $stmt = $conn->prepare($sql);
    
   
    $stmt->bind_param("iss", $gameid, $eventdate, $eventtime);
    $stmt->execute();
    
    // Check if insertion was successful
    if ($stmt->affected_rows > 0) {
        echo "Event created successfully!";
    } else {
        echo "Error: Unable to create event.";
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participation Form</title>
</head>
<body>
    <h2>Create Event</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="gameid">Select Game:</label>
        <select id="gameid" name="gameid" required>
            <?php foreach ($games as $game): ?>
                <option value="<?php echo $game['gameid']; ?>"><?php echo $game['gamename']; ?></option>
            <?php endforeach; ?>
        </select><br><br>
        
        <label for="eventdate">Select Date:</label>
        <select id="eventdate" name="eventdate" required>
            <?php foreach ($event_dates as $date): ?>
                <option value="<?php echo $date; ?>"><?php echo $date; ?></option>
            <?php endforeach; ?>
        </select><br><br>
        
        <label for="eventtime">Select Time:</label>
        <input type="time" id="eventtime" name="eventtime" required><br><br>
        
        <input type="submit" value="Create Event">
    </form>
</body>
</html>