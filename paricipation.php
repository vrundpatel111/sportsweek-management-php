<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Game Participation</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-color: #f8f9fa; /* Change the background color */
    }

    .container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      max-width: 1200px;
      margin: 20px auto;
    }

    .section {
      width: 300px;
      margin: 20px;
      padding: 20px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    .section:hover {
      transform: translateY(-5px);
    }

    .section h1 {
      font-size: 24px;
      margin-bottom: 10px;
    }

    .section img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
    }

    .section button {
      display: block;
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      background-color: #007bff;
      color: #fff;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .section button:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="section">
    <h1>Cricket</h1>
    <img src="https://tse1.mm.bing.net/th/id/OIP.I58-jM7q1B_3mwEJoJb4OwHaFk?rs=1&pid=ImgDetMain" alt="Game 1">
    <form action="cricket.php" method="get"><button>Participate</button></form>
  </div>
  <div class="section">
    <h1>Table Tennis</h1>
    <img src="https://www.thoughtco.com/thmb/cU-dG4RwTYHtIfe5Fe_11C1TyyM=/3000x2000/filters:fill(auto,1)/GettyImages-735961119-59b40453054ad900112b41aa.jpg" alt="Game 2">
    <form action="tabletennis.php" method="get"><button>Participate</button></form>
  </div>
  <div class="section">
    <h1>Chess</h1>
    <img src="https://tse4.mm.bing.net/th/id/OIP.bXuetHCUBYhyo3bFS8sjygHaE8?rs=1&pid=ImgDetMain" alt="Game 3">
    <form action="chess.php" method="get"><button>Participate</button></form>
  </div>
  <div class="section">
    <h1>Boxing</h1>
    <img src="https://tse4.mm.bing.net/th/id/OIP.nn9NCI4ll_5sL6Wvwg7f1gHaE8?rs=1&pid=ImgDetMain" alt="Game 4">
    <form action="boxing.php" method="get"><button>Participate</button></form>
  </div>
  <div class="section">
    <h1>Football</h1>
    <img src="https://th.bing.com/th/id/R.f89244ef6664e59bcc7f75e8d60d81c2?rik=049N3sX5nRXDeQ&riu=http%3a%2f%2fsportsthenandnow.com%2fwp%2fwp-content%2fuploads%2f2020%2f08%2fsoccer-kicking-1024x683.jpg&ehk=EDzGyt6OmbgLFvmggbJWxWk%2bB%2bjv5KZNxmIHjz1hTxU%3d&risl=&pid=ImgRaw&r=0" alt="Game 5">
    <form action="football.php" method="get"><button>Participate</button></form>
  </div>
  <div class="section">
    <h1>some other games</h1>
    <img src="https://th.bing.com/th/id/R.f89244ef6664e59bcc7f75e8d60d81c2?rik=049N3sX5nRXDeQ&riu=http%3a%2f%2fsportsthenandnow.com%2fwp%2fwp-content%2fuploads%2f2020%2f08%2fsoccer-kicking-1024x683.jpg&ehk=EDzGyt6OmbgLFvmggbJWxWk%2bB%2bjv5KZNxmIHjz1hTxU%3d&risl=&pid=ImgRaw&r=0" alt="Game 5">
    <form action="home.php" method="get">
    <label for="games">Select games:</label>
        <select name="games" id="games">
    <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "project";

            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
           
            $sql = "SELECT gameid, gamename FROM games";
            $result = $conn->query($sql);
      
            if ($result->num_rows > 0) {
              
                while ($row = $result->fetch_assoc()) {
                    $gameid = $row["gameid"];
                    $gamename = $row["gamename"];
                   if($gameid==1 || $gameid== 2|| $gameid== 3|| $gameid== 4|| $gameid== 5){}
                   else{ 
                    echo "<option value='$gameid'>$gamename</option>";}
                   
                        
                   }
                

            } else {
                echo "<option value='-1'>No events available</option>";
            }


            $conn->close();
            

            $conn = new mysqli($servername, $username, $password, $dbname);
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
           
            $sql = "SELECT eventid,gameid, eventdate, eventtime FROM events";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
               
                while ($row = $result->fetch_assoc()) {
                   if($row["gameid"]=="$gameid"){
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
        <button>Participate</button>
      </form>
  </div>
</div>

</body>
</html>
