<?php
// plastic.php
session_start();

// If not logged in, redirect to login
if(!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plastic Pollution - OceanGuard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f9fe;
        }
        
        .navbar {
            background: #0b2b3b;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #7ad0e8;
        }
        
        .logo i {
            margin-right: 10px;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }
        
        .nav-links a:hover {
            color: #6fd9f0;
        }
        
        .page-header {
            background: linear-gradient(135deg, #0b2b3b, #1f9ab0);
            padding: 60px 20px;
            text-align: center;
            color: white;
        }
        
        .page-header h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }
        
        .two-column {
            display: flex;
            gap: 50px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .two-column > div {
            flex: 1;
        }
        
        .two-column img {
            width: 100%;
            border-radius: 20px;
        }
        
        .fact-box {
            background: #e8f5e9;
            padding: 30px;
            border-radius: 20px;
            margin: 40px 0;
            text-align: center;
            border-left: 5px solid #4caf50;
        }
        
        footer {
            background: #031a24;
            color: #bbd4e9;
            text-align: center;
            padding: 40px;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            .nav-links a {
                margin: 0 10px;
            }
            .two-column {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo"><i class="fas fa-water"></i> OceanGuard</div>
        <div class="nav-links">
            <a href="home.php">Home</a>
            <a href="plastic.php">Plastic Pollution</a>
            <a href="industrial.php">Industrial Runoff</a>
            <a href="impact.php">Impacts</a>
            <a href="solutions.php">Solutions</a>
            <a href="action.php">Take Action</a>
            <a href="signout.php">Sign Out</a>
        </div>
    </div>
    
    <div class="page-header">
        <h1>Plastic Pollution Crisis</h1>
        <p>The ever-growing plastic tide is choking our oceans</p>
    </div>
    
    <div class="container">
        <div class="two-column">
            <div>
                <h2>Why Plastic is a Problem</h2>
                <p>Over 300 million tons of plastic are produced annually, half for single-use. Up to 12 million tons end up in the ocean — equivalent to a garbage truck every minute.</p>
                <p>Plastics break into microplastics, entering food chains and harming marine life. Animals mistake plastic for food, leading to starvation and death.</p>
                <p>Microplastics have been found in human blood and organs, showing the direct impact on our health.</p>
            </div>
            <div>
                <img src="images/platsic.jpg" alt="Plastic pollution" onerror="this.src='https://placehold.co/600x400/1e2a3a/white?text=Plastic+Pollution'">
            </div>
        </div>
        
        <div class="fact-box">
            <i class="fas fa-recycle" style="font-size: 30px; color: #4caf50;"></i>
            <p style="margin-top: 15px; font-size: 18px;"><strong>Did you know?</strong> By 2050, there could be more plastic than fish in the ocean (by weight).</p>
        </div>
        
        <div class="two-column">
            <div>
                <img src="images/tu.avif" alt="Turtle with plastic" onerror="this.src='https://placehold.co/600x400/1e2a3a/white?text=Sea+Turtle'">
            </div>
            <div>
                <h2>The Microplastic Threat</h2>
                <p>Microplastics are tiny plastic particles less than 5mm in size. They come from the breakdown of larger plastics, microbeads in cosmetics, and synthetic clothing fibers.</p>
                <p>These particles are ingested by marine life and work their way up the food chain — eventually reaching humans. Studies have found microplastics in human blood, lungs, and even placentas.</p>
                <a href="action.php" style="display: inline-block; margin-top: 20px; background: #1f9ab0; color: white; padding: 10px 25px; border-radius: 25px; text-decoration: none;">Take Action →</a>
            </div>
        </div>
    </div>
    
    <footer>
        <p>&copy; 2025 OceanGuard - Protecting Our Oceans</p>
    </footer>
</body>
</html>