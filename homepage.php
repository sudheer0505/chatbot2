<?php
session_start();
if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']==true){
    header("location: homepage.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Welcome to AVG Free Fire Tournament</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header class="header">
            <h1>🔥AVG Free Fire Tournament</h1>
            <p>Register your squad and compete for glory!</p>
            <nav>
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            </nav>
        </header>
        <section class="welcome">
            <h2>Welcome to the AVG Free Fire Tournament!</h2>
            <p>Join us for an exciting competition where teams battle it out for the championship title and a grand prize of ₹1000! Whether you're a seasoned player or new to the game, this tournament is open to all mobile players. Form your team, register now, and get ready for an adrenaline-pumping experience!</p>
        </section>
    </body>
</html>




