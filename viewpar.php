<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 6px 10px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
<?php

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$database = "project";


// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_POST['confirm'])) {
    // Get the participation ID
    $participationID = $_POST['participationid'];
    
    // Update the status to 'confirmed' in the database
    $sql = "UPDATE participation SET status='confirmed' WHERE participationid=$participationID";
    if ($conn->query($sql) === TRUE) {
       //- echo "Status updated successfully";
    } else {
        echo "Error updating status: " . $conn->error;
    }
}
if (isset($_POST['waiting'])) {
    // Get the participation ID
    $participationID = $_POST['participationid'];
    
    // Update the status to 'confirmed' in the database
    $sql = "UPDATE participation SET status='waiting' WHERE participationid=$participationID";
    if ($conn->query($sql) === TRUE) {
        echo "Status updated successfully";
    } else {
        echo "Error updating status: " . $conn->error;
    }
}

// SQL query to select data from the view
$sql = "SELECT p.participationid, u.name AS UserName, g.gamename AS GameName, e.eventid, e.eventdate, e.eventtime, p.status
        FROM participation p
        JOIN users u ON p.userid = u.userid
        JOIN events e ON p.eventid = e.eventid
        JOIN games g ON e.gameid = g.gameid";

// Execute the query
$result = $conn->query($sql);

// Check if there are results
if ($result->num_rows > 0) {
    // Output data of each row
    echo "<table border='1'>
            <tr>
                <th>Participation ID</th>
                <th>User Name</th>
                <th>Game Name</th>
                <th>Event ID</th>
                <th>Event Date</th>
                <th>Event Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["participationid"] . "</td>
                <td>" . $row["UserName"] . "</td>
                <td>" . $row["GameName"] . "</td>
                <td>" . $row["eventid"] . "</td>
                <td>" . $row["eventdate"] . "</td>
                <td>" . $row["eventtime"] . "</td>
                <td>" . $row["status"] . "</td>";
        
        // Display button only if the status is 'waiting'
        if ($row["status"] == 'waiting') {
            echo "<td>
                    <form method='post'>
                        <input type='hidden' name='participationid' value='" . $row["participationid"] . "'>
                        <input type='submit' name='confirm' value='Confirm'>
                    </form>
                </td>";
        } else {
            echo "<td>-</td>";
        }
        if ($row["status"] == 'confirmed') {
            echo "<td>
                    <form method='post'>
                        <input type='hidden' name='participationid' value='" . $row["participationid"] . "'>
                        <input type='submit' name='waiting' value='waiting'>
                    </form>
                </td>";
        } else {
            echo "<td>-</td>";
        }
        
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

// Close connection
$conn->close();

?>

    
</body>
</html>
