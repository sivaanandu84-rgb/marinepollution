<?php
// home.php - Main Homepage (Protected)
session_start();

// If not logged in, redirect to login page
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
    <title>OceanGuard - Home</title>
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
        
        /* Navbar Styles */
        .navbar {
            background: #0b2b3b;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #7ad0e8;
        }
        
        .logo i {
            margin-right: 10px;
        }
        
        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            transition: all 0.3s;
            border-radius: 5px;
        }
        
        .nav-links a:hover {
            background: #1f9ab0;
            color: white;
        }
        
        .user-info {
            background: #1f9ab0;
            padding: 8px 15px;
            border-radius: 25px;
            color: white;
            font-size: 14px;
        }
        
        .user-info i {
            margin-right: 5px;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(8,28,48,0.7), rgba(8,28,48,0.7)), url('images/ocean.jpg');
            background-size: cover;
            background-position: center;
            padding: 100px 20px;
            text-align: center;
            color: white;
        }
        
        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            margin: 0 10px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #1f9ab0;
            color: white;
        }
        
        .btn-primary:hover {
            background: #147c8f;
            transform: translateY(-2px);
        }
        
        .btn-outline {
            border: 2px solid white;
            color: white;
        }
        
        .btn-outline:hover {
            background: white;
            color: #0b2b3b;
            transform: translateY(-2px);
        }
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }
        
        .section-title {
            text-align: center;
            font-size: 32px;
            color: #0b2b3b;
            margin-bottom: 40px;
        }
        
        /* Stats Section */
        .stats-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            flex: 1;
            min-width: 200px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card i {
            font-size: 45px;
            color: #1f9ab0;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 800;
            color: #0a4b5e;
        }
        
        /* Issues Section */
        .issues-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }
        
        .issue-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            width: 320px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .issue-card:hover {
            transform: translateY(-5px);
        }
        
        .issue-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .issue-card h3 {
            padding: 20px 20px 10px;
            color: #0b2b3b;
        }
        
        .issue-card p {
            padding: 0 20px 20px;
            color: #666;
            line-height: 1.6;
        }
        
        .read-more {
            display: inline-block;
            margin: 0 20px 20px;
            color: #1f9ab0;
            text-decoration: none;
            font-weight: 600;
        }
        
        .read-more:hover {
            text-decoration: underline;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #0b2b3b, #1f9ab0);
            color: white;
            text-align: center;
            padding: 60px 20px;
        }
        
        .cta-section h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }
        
        .cta-section p {
            margin-bottom: 30px;
        }
        
        /* Footer */
        footer {
            background: #031a24;
            color: #bbd4e9;
            text-align: center;
            padding: 40px;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
        }
        
        .footer-col {
            flex: 1;
            min-width: 200px;
        }
        
        .footer-col h4 {
            margin-bottom: 15px;
            color: white;
        }
        
        .footer-col ul {
            list-style: none;
        }
        
        .footer-col ul li {
            margin-bottom: 10px;
        }
        
        .footer-col ul li a {
            color: #bbd4e9;
            text-decoration: none;
        }
        
        .footer-col ul li a:hover {
            color: #6fd9f0;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 1px solid #1f4b5e;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            .nav-links {
                justify-content: center;
            }
            .hero h1 {
                font-size: 32px;
            }
            .section-title {
                font-size: 28px;
            }
            .footer-content {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <div class="logo">
            <i class="fas fa-water"></i> OceanGuard
        </div>
        <div class="nav-links">
            <a href="home.php">Home</a>
            <a href="plastic.php">Plastic</a>
            <a href="industrial.php">Industrial</a>
            <a href="impact.php">Impacts</a>
            <a href="solutions.php">Solutions</a>
            <a href="action.php">Action</a>
            <a href="signout.php">Sign Out</a>
        </div>
        <div class="user-info">
            <i class="fas fa-user-circle"></i> Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        </div>
    </div>
    
    <!-- Hero Section -->
    <div class="hero">
        <h1>Protect Our Blue Heart</h1>
        <p>Every year, millions of tons of pollutants enter our oceans. Marine life is suffocating, ecosystems are collapsing. It's time to turn the tide.</p>
        <div>
            <a href="impact.php" class="btn btn-primary">Learn the Facts</a>
            <a href="action.php" class="btn btn-outline">Take Action</a>
        </div>
    </div>
    
    <!-- Statistics Section -->
    <div class="container">
        <h2 class="section-title">Ocean Pollution at a Glance</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-trash-alt"></i>
                <div class="stat-number">11M+</div>
                <p>Metric tons of plastic enter ocean yearly</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-fish"></i>
                <div class="stat-number">800+</div>
                <p>Marine species affected by pollution</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-industry"></i>
                <div class="stat-number">80%</div>
                <p>of marine pollution from land-based sources</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-dumpster-fire"></i>
                <div class="stat-number">500+</div>
                <p>Ocean dead zones worldwide</p>
            </div>
        </div>
    </div>
    
    <!-- Major Threats Section -->
    <div class="container">
        <h2 class="section-title">Major Threats to Our Oceans</h2>
        <div class="issues-grid">
            <div class="issue-card">
                <img src="images/platsic.jpg" alt="Plastic pollution" onerror="this.src='https://placehold.co/400x200/1e2a3a/white?text=Plastic+Pollution'">
                <h3>Plastic Pollution</h3>
                <p>Over 300 million tons of plastic produced annually. Microplastics are entering our food chain.</p>
                <a href="plastic.php" class="read-more">Learn More →</a>
            </div>
            <div class="issue-card">
                <img src="images/marine.webp" alt="Industrial runoff" onerror="this.src='https://placehold.co/400x200/1e2a3a/white?text=Industrial+Runoff'">
                <h3>Industrial Runoff</h3>
                <p>Toxic chemicals and heavy metals from factories poison marine ecosystems.</p>
                <a href="industrial.php" class="read-more">Learn More →</a>
            </div>
            <div class="issue-card">
                <img src="images/tu.avif" alt="Wildlife impact" onerror="this.src='https://placehold.co/400x200/1e2a3a/white?text=Wildlife+Impact'">
                <h3>Wildlife Impact</h3>
                <p>1 million seabirds and 100,000 marine mammals die from plastic each year.</p>
                <a href="impact.php" class="read-more">Learn More →</a>
            </div>
        </div>
    </div>
    
    <!-- Call to Action Section -->
    <div class="cta-section">
        <h2>Every Action Counts. Start Today.</h2>
        <p>Together we can restore ocean health. Explore solutions and become part of the change.</p>
        <a href="solutions.php" class="btn btn-outline" style="border-color: white;">Discover Solutions</a>
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <h4><i class="fas fa-water"></i> OceanGuard</h4>
                <p>Raising awareness & inspiring action against marine pollution.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="plastic.php">Plastic Pollution</a></li>
                    <li><a href="industrial.php">Industrial Runoff</a></li>
                    <li><a href="impact.php">Ecological Impact</a></li>
                    <li><a href="solutions.php">Solutions</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Get Involved</h4>
                <ul>
                    <li><a href="action.php">Take Action</a></li>
                    <li><a href="#">Beach Cleanups</a></li>
                    <li><a href="#">Reduce Plastic</a></li>
                    <li><a href="#">Donate</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <p><i class="fas fa-envelope"></i> hello@oceanguard.org</p>
                <p><i class="fas fa-globe"></i> www.oceanguard.org</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 OceanGuard — Marine Pollution Awareness Project. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>