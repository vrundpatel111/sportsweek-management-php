<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participation Form</title>
    <link rel="stylesheet" href="par.css">
</head>
<body>
    <h2>Select Event for Participation</h2>
    <form action="parti2.php" method="post">
        <label for="event">Select Event:</label>
        <select name="event" id="event">
            <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "project";

            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
           
            $sql = "SELECT eventid,gameid, eventdate, eventtime FROM events";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
               
                while ($row = $result->fetch_assoc()) {
                   if($row["gameid"]=="2"){
                    $event_id = $row["eventid"];
                    $event_date = $row["eventdate"];
                    $event_time = $row["eventtime"];
                    echo "<option value='$event_id'>$event_date - $event_time</option>";}
                    else{
                        echo "no events available for this game";
                    }
                }

            } else {
                echo "<option value='-1'>No events available</option>";
            }


            $conn->close();
            ?>
        </select>
        <br><br>
        <input type="submit" value="Submit Participation">
    </form>
</body>
</html>
