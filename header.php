<?php
// includes/header.php - Fixed with login at top
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | OceanGuard' : 'OceanGuard - Marine Pollution Awareness'; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Navigation Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f9fe;
            color: #1e2f3e;
            line-height: 1.5;
        }
        
        .container {
            width: 90%;
            max-width: 1280px;
            margin: 0 auto;
        }
        
        header {
            background: #0b2b3b;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            color: #7ad0e8;
        }
        
        .logo i {
            margin-right: 8px;
            color: #3bc0e0;
        }
        
        .nav-links {
            display: flex;
            gap: 1.5rem;
            list-style: none;
            align-items: center;
        }
        
        .nav-links li {
            list-style: none;
        }
        
        .nav-links a {
            color: #eef4fc;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            padding: 0.5rem 0;
        }
        
        .nav-links a:hover, 
        .nav-links a.active {
            color: #6fd9f0;
            border-bottom: 2px solid #6fd9f0;
        }
        
        /* User Menu Styles */
        .user-menu {
            position: relative;
        }
        
        .user-menu .user-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 8px 12px;
            background: rgba(255,255,255,0.1);
            border-radius: 25px;
        }
        
        .user-menu .dropdown {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            min-width: 180px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 1000;
            margin-top: 10px;
        }
        
        .user-menu:hover .dropdown {
            display: block;
        }
        
        .user-menu .dropdown li {
            list-style: none;
        }
        
        .user-menu .dropdown li a {
            display: block;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid #eee;
        }
        
        .user-menu .dropdown li a:hover {
            background: #f0f7fc;
            color: #1f9ab0;
        }
        
        .user-menu .dropdown li:last-child a {
            border-bottom: none;
        }
        
        /* Auth Buttons */
        .auth-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .auth-btn {
            padding: 8px 18px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .auth-btn.login {
            background: transparent;
            border: 2px solid #6fd9f0;
            color: #6fd9f0;
        }
        
        .auth-btn.login:hover {
            background: #6fd9f0;
            color: #0b2b3b;
            transform: translateY(-2px);
        }
        
        .auth-btn.signup {
            background: #1f9ab0;
            color: white;
        }
        
        .auth-btn.signup:hover {
            background: #147c8f;
            transform: translateY(-2px);
        }
        
        .hamburger {
            display: none;
            font-size: 1.8rem;
            color: white;
            cursor: pointer;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .nav-links {
                gap: 1rem;
            }
        }
        
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
            }
            
            .nav-links {
                display: none;
                flex-direction: column;
                width: 100%;
                text-align: center;
                padding: 1rem 0;
                gap: 1rem;
            }
            
            .nav-links.show {
                display: flex;
            }
            
            .hamburger {
                display: block;
                position: absolute;
                top: 20px;
                right: 20px;
            }
            
            .logo {
                margin-bottom: 10px;
            }
            
            .auth-buttons {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="container nav-container">
        <div class="logo">
            <i class="fas fa-water"></i> OceanGuard
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php" <?php echo $current_page == 'index.php' ? 'class="active"' : ''; ?>>Home</a></li>
                <li><a href="plastic.php" <?php echo $current_page == 'plastic.php' ? 'class="active"' : ''; ?>>Plastic Pollution</a></li>
                <li><a href="industrial.php" <?php echo $current_page == 'industrial.php' ? 'class="active"' : ''; ?>>Industrial Runoff</a></li>
                <li><a href="impact.php" <?php echo $current_page == 'impact.php' ? 'class="active"' : ''; ?>>Impacts</a></li>
                <li><a href="solutions.php" <?php echo $current_page == 'solutions.php' ? 'class="active"' : ''; ?>>Solutions</a></li>
                <li><a href="action.php" <?php echo $current_page == 'action.php' ? 'class="active"' : ''; ?>>Take Action</a></li>
                
                <!-- LOGIN/SIGNUP BUTTONS - SHOWING AT TOP RIGHT -->
                <?php if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
                <li class="user-menu">
                    <a href="#" class="user-btn">
                        <i class="fas fa-user-circle"></i> 
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown">
                        <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                        <li><a href="my-pledges.php"><i class="fas fa-hand-peace"></i> My Pledges</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Sign Out</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="auth-buttons">
                    <a href="signin.php" class="auth-btn login"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php" class="auth-btn signup"><i class="fas fa-user-plus"></i> Sign Up</a>
                </li>
                <?php endif; ?>
            </ul>
            <div class="hamburger">
                <i class="fas fa-bars"></i>
            </div>
        </nav>
    </div>
</header>

<main>