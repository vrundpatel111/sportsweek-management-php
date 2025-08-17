<?php 

session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Falicipic Week</title>
    <link rel="stylesheet" href="styles.css">
    <style>
     
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* General styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f2f2f2;
    margin-top: 80px; /* Adjusting for fixed header */
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Header styles */
header {
    background-color: #333;
    color: #fff;
    padding: 20px 0;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
}

.logo {
    font-size: 24px;
}

.nav-links {
    list-style-type: none;
    float: inline-end;
}

.nav-links li {
    display: inline;
    margin-left: 20px;
}

.nav-links li a {
    color: #fff;
    text-decoration: none;
}

/* Footer styles */
footer {
    background-color: #333;
    color: #fff;
    text-align: center;
    padding: 20px 0;
    
    bottom: 0;
    left: 0;
    width: 100%;
}

/* Hero section styles */
.hero {
    padding: 120px 0;
    text-align: center;
}

.hero h1 {
    font-size: 48px;
    margin-bottom: 20px;
}

.hero p {
    font-size: 20px;
}

/* Game section styles */
.game-details {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    margin-top: 50px;
}

.game {
    width: 300px;
    margin-bottom: 30px;
    text-align: left;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.game:hover {
    transform: translateY(-5px);
}

.game img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px 8px 0 0;
}

.game h3 {
    margin-top: 10px;
    padding: 10px;
    background-color: #333;
    color: #fff;
    border-radius: 0 0 8px 8px;
}

/* Social media icons */
.social-media {
    margin-top: 20px;
}

.social-media a {
    display: inline-block;
    margin-right: 10px;
}

.social-media img {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background-color: #fff;
    padding: 5px;
    transition: transform 0.3s ease;
}

.social-media img:hover {
    transform: scale(1.2);
}


.logout{
    color: red;
}
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1 class="logo">Falicipic Week</h1>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li>               
                        <a href="paricipation.php"> pariticipation </a>          
               <li>
                                       
<?php

if (isset($_SESSION['username'])) {
    
    echo $_SESSION['username'];
    
  if(isset($_SESSION['role']))
 {  
    echo "   ";
    echo $_SESSION['role'];
    if($_SESSION['role']=="admin"){
        echo "<li><a href='viewpar.php' class='viewpar' >view</a></li>";
   }

   

}
    
    echo "<li><a href='logout.php' class='logout' >logout</a></li>";
}
else{
echo "<li><a href='index.php' >      login</a></li>  <li><a href='signup.php' >Sign Up</a></li>    " ;
}
            


?>

                </ul>
            </nav>
        </div>
    </header>
    <section class="hero">
        <div class="container">
            <h1>Welcome to Falicipic Week</h1>
            <p>This is a program where you can participate in various games and activities, including cricket, football, chess, table tennis, and many more!</p>
            <div class="game-details">
                <div class="game">
                    <img src="https://tse1.mm.bing.net/th/id/OIP.I58-jM7q1B_3mwEJoJb4OwHaFk?rs=1&pid=ImgDetMain" alt="Cricket">
                    <h3>Cricket</h3>
                    <p>A popular sport involving bat and ball, played between two teams of eleven players on a field.</p>
                </div>
                <div class="game">
                    <img src="https://th.bing.com/th/id/R.f89244ef6664e59bcc7f75e8d60d81c2?rik=049N3sX5nRXDeQ&riu=http%3a%2f%2fsportsthenandnow.com%2fwp%2fwp-content%2fuploads%2f2020%2f08%2fsoccer-kicking-1024x683.jpg&ehk=EDzGyt6OmbgLFvmggbJWxWk%2bB%2bjv5KZNxmIHjz1hTxU%3d&risl=&pid=ImgRaw&r=0" alt="Football">
                    <h3>Football</h3>
                    <p>A team sport played with a spherical ball between two teams of eleven players.</p>
                </div>
                <div class="game">
                    <img src="https://tse4.mm.bing.net/th/id/OIP.bXuetHCUBYhyo3bFS8sjygHaE8?rs=1&pid=ImgDetMain" alt="Chess">
                    <h3>Chess</h3>
                    <p>A strategic board game played between two players. It is often called the game of kings.</p>
                </div>
                <div class="game">
                    <img src="https://www.thoughtco.com/thmb/cU-dG4RwTYHtIfe5Fe_11C1TyyM=/3000x2000/filters:fill(auto,1)/GettyImages-735961119-59b40453054ad900112b41aa.jpg" alt="Table Tennis">
                    <h3>Table Tennis</h3>
                    <p>Also known as ping pong, it is a sport in which two or four players hit a lightweight ball back and forth across a table using small bats.</p>
                </div>
                <!-- Add more games as needed -->
            </div>
            <div>
                <form action="read.php" method="get">
                       <button>read</button>
                </form>
            </div>
        </div>
    </section>
    <footer>
        <div class="container">
            <div class="contact-details">
                <h2>Contact Us</h2>
                <p>Email: info@falicipicweek.com</p>
                <p>Phone: +1234567890</p>
                <div class="social-media">
                    <a href="#"><img src="https://tse3.mm.bing.net/th/id/OIP.-ZirgQE5pr8e7htQWowJIgHaHa?rs=1&pid=ImgDetMain" alt="Instagram"></a>
                    <a href="#"><img src="https://tse1.mm.bing.net/th/id/OIP.sP-k7ogPJ6RmKxRQ3Klz-QAAAA?w=200&h=200&rs=1&pid=ImgDetMain" alt="Twitter"></a>
                    <!-- Add more social media icons as needed -->
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
