a<?php
session_start();
require_once 'include/config.php';

// Handle Login
$error = '';
$isLoggedIn = isset($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($username) && !empty($password)) {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: /admin/index.php');
            exit;
        } else {
            $error = 'Invalid username or password';
        }
    } else {
        $error = 'Please fill all fields';
    }
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>K707 Analytics - Real-Time Website Analytics Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --gold: #D4AF37;
            --gold-light: #F4E4BC;
            --gold-dark: #B8960C;
            --rose: #E91E63;
            --rose-light: #FCE4EC;
            --rose-dark: #AD1457;
            --white: #FFFFFF;
            --gray-light: #F8F9FA;
            --text-dark: #333333;
            --text-gray: #666666;
            --green: #4CAF50;
            --green-light: #E8F5E9;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--white);
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        /* Header */
        .header {
            background: var(--white);
            box-shadow: 0 2px 20px rgba(212, 175, 55, 0.2);
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 3px solid var(--gold);
        }
        
        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            cursor: pointer;
        }
        
        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--rose) 0%, var(--gold) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            font-weight: bold;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--rose) 0%, var(--gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .nav-links {
            display: flex;
            gap: 25px;
            list-style: none;
            align-items: center;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
        }
        
        .nav-links a:hover {
            color: var(--rose);
        }
        
        .nav-links i {
            font-size: 14px;
            color: var(--gold);
        }
        
        .header-user {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 8px 15px;
            background: var(--green-light);
            border-radius: 25px;
            border: 2px solid var(--green);
        }
        
        .header-user .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--rose) 0%, var(--gold) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }
        
        .header-user .user-name {
            font-weight: 600;
            color: var(--green);
            font-size: 14px;
        }
        
        .header-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn-dashboard {
            padding: 8px 20px;
            background: linear-gradient(135deg, var(--rose) 0%, var(--gold) 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(233, 30, 99, 0.3);
        }
        
        .btn-logout {
            padding: 8px 15px;
            background: var(--white);
            color: var(--rose);
            text-decoration: none;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            border: 2px solid var(--rose);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-logout:hover {
            background: var(--rose);
            color: white;
        }
        
        /* Main Section */
        .main-section {
            margin-top: 80px;
            padding: 60px 0;
            min-height: calc(100vh - 80px);
        }
        
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: start;
        }
        
        /* Left Side - Login */
        .left-side {
            position: sticky;
            top: 120px;
        }
        
        .login-box {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(233, 30, 99, 0.15);
            padding: 40px;
            border: 2px solid var(--gold-light);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h2 {
            font-size: 28px;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        
        .login-header h2 i {
            color: var(--gold);
            margin-right: 10px;
        }
        
        .login-header p {
            color: var(--text-gray);
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 14px;
        }
        
        .form-group label i {
            color: var(--rose);
            margin-right: 8px;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--gold-light);
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            background: var(--white);
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--rose);
            box-shadow: 0 0 0 4px rgba(233, 30, 99, 0.1);
        }
        
        .error-msg {
            background: var(--rose-light);
            color: var(--rose-dark);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .login-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--rose) 0%, var(--gold) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.3);
        }
        
        .credentials-box {
            margin-top: 25px;
            padding: 15px;
            background: var(--gold-light);
            border-radius: 10px;
            font-size: 13px;
            border-left: 4px solid var(--gold);
        }
        
        .credentials-box strong {
            color: var(--gold-dark);
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 8px;
        }
        
        .credentials-box p {
            color: var(--text-gray);
            margin: 3px 0;
        }
        
        .credentials-box code {
            background: var(--white);
            padding: 2px 8px;
            border-radius: 4px;
            font-family: monospace;
            color: var(--rose);
        }
        
        /* Already Logged In Box */
        .logged-in-box {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(76, 175, 80, 0.2);
            padding: 40px;
            border: 2px solid var(--green);
            text-align: center;
        }
        
        .logged-in-box .success-icon {
            width: 80px;
            height: 80px;
            background: var(--green-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: var(--green);
            font-size: 36px;
        }
        
        .logged-in-box h2 {
            font-size: 24px;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        
        .logged-in-box .welcome-text {
            color: var(--text-gray);
            margin-bottom: 25px;
            font-size: 15px;
        }
        
        .logged-in-box .user-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--green-light);
            padding: 10px 20px;
            border-radius: 30px;
            margin-bottom: 25px;
        }
        
        .logged-in-box .user-badge i {
            color: var(--green);
            font-size: 18px;
        }
        
        .logged-in-box .user-badge span {
            font-weight: 600;
            color: var(--green);
        }
        
        .logged-in-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .btn-go-dashboard {
            padding: 15px 30px;
            background: linear-gradient(135deg, var(--rose) 0%, var(--gold) 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-go-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.3);
        }
        
        .btn-stay-home {
            padding: 12px 25px;
            background: var(--gray-light);
            color: var(--text-gray);
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-stay-home:hover {
            background: var(--gold-light);
            color: var(--gold-dark);
        }
        
        .btn-logout-box {
            padding: 12px 25px;
            background: var(--rose-light);
            color: var(--rose);
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        
        .btn-logout-box:hover {
            background: var(--rose);
            color: white;
        }
        
        .session-info {
            margin-top: 20px;
            padding: 15px;
            background: var(--gray-light);
            border-radius: 10px;
            font-size: 12px;
            color: var(--text-gray);
        }
        
        .session-info i {
            color: var(--gold);
            margin-right: 5px;
        }
        
        /* Right Side - Demo & Content */
        .right-side {
            padding-top: 20px;
        }
        
        .content-section {
            margin-bottom: 40px;
        }
        
        .content-section h1 {
            font-size: 38px;
            color: var(--text-dark);
            margin-bottom: 20px;
            line-height: 1.3;
        }
        
        .content-section h1 span {
            background: linear-gradient(135deg, var(--rose) 0%, var(--gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .content-section p {
            color: var(--text-gray);
            font-size: 16px;
            margin-bottom: 15px;
            text-align: justify;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 30px 0;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            background: var(--gray-light);
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .feature-item:hover {
            background: var(--rose-light);
            transform: translateX(5px);
        }
        
        .feature-item i {
            color: var(--gold);
            font-size: 18px;
        }
        
        .feature-item span {
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Analytics Demo */
        .demo-section {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(212, 175, 55, 0.15);
            padding: 25px;
            border: 2px solid var(--rose-light);
        }
        
        .demo-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gold-light);
        }
        
        .demo-header h3 {
            font-size: 18px;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .demo-header h3 i {
            color: var(--rose);
        }
        
        .live-badge {
            background: linear-gradient(135deg, var(--rose) 0%, var(--gold) 100%);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .pulse-dot {
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }
        
        .demo-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .demo-stat {
            background: var(--gray-light);
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s;
        }
        
        .demo-stat:hover {
            background: var(--gold-light);
        }
        
        .demo-stat .value {
            font-size: 28px;
            font-weight: bold;
            color: var(--rose);
        }
        
        .demo-stat .label {
            font-size: 12px;
            color: var(--text-gray);
            margin-top: 5px;
        }
        
        .demo-visitors {
            background: var(--gray-light);
            border-radius: 12px;
            padding: 15px;
        }
        
        .demo-visitors h4 {
            font-size: 14px;
            color: var(--text-gray);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .demo-visitors h4 i {
            color: var(--gold);
        }
        
        .visitor-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
            background: var(--white);
            border-radius: 8px;
            margin-bottom: 8px;
            border-left: 3px solid var(--rose);
            animation: slideIn 0.5s ease;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .visitor-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .visitor-flag {
            font-size: 20px;
        }
        
        .visitor-details {
            font-size: 13px;
        }
        
        .visitor-details strong {
            color: var(--text-dark);
        }
        
        .visitor-details span {
            color: var(--text-gray);
            font-size: 11px;
        }
        
        .visitor-page {
            font-size: 11px;
            color: var(--rose);
            background: var(--rose-light);
            padding: 3px 8px;
            border-radius: 15px;
        }
        
        /* Chart Demo */
        .demo-chart {
            margin-top: 20px;
            padding: 15px;
            background: var(--gray-light);
            border-radius: 12px;
        }
        
        .demo-chart h4 {
            font-size: 14px;
            color: var(--text-gray);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .demo-chart h4 i {
            color: var(--gold);
        }
        
        .chart-bars {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            height: 100px;
            padding: 10px 0;
        }
        
        .chart-bar {
            flex: 1;
            background: linear-gradient(180deg, var(--rose) 0%, var(--gold) 100%);
            border-radius: 5px 5px 0 0;
            animation: growUp 1s ease;
            min-height: 10px;
        }
        
        @keyframes growUp {
            from { height: 0; }
        }
        
        .chart-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
        
        .chart-labels span {
            font-size: 10px;
            color: var(--text-gray);
        }
        
        /* UTM Demo Section */
        .utm-demo {
            margin-top: 20px;
            padding: 15px;
            background: var(--gold-light);
            border-radius: 12px;
        }
        
        .utm-demo h4 {
            font-size: 14px;
            color: var(--gold-dark);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .utm-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 10px;
            background: var(--white);
            border-radius: 6px;
            margin-bottom: 6px;
            font-size: 12px;
        }
        
        .utm-item .source {
            color: var(--rose);
            font-weight: 600;
        }
        
        .utm-item .count {
            color: var(--gold-dark);
            font-weight: 600;
        }
        
        /* Footer */
        .footer {
            background: var(--text-dark);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-col h4 {
            color: var(--gold);
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .footer-col a {
            display: block;
            color: #aaa;
            text-decoration: none;
            margin-bottom: 8px;
            font-size: 14px;
            transition: color 0.3s;
        }
        
        .footer-col a:hover {
            color: var(--rose);
        }
        
        .footer-col a i {
            margin-right: 8px;
            color: var(--gold);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #444;
            color: #888;
            font-size: 13px;
        }
        
        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--rose);
            cursor: pointer;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .nav-links {
                gap: 15px;
            }
        }
        
        @media (max-width: 992px) {
            .main-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .left-side {
                position: relative;
                top: 0;
                order: 2;
            }
            
            .right-side {
                order: 1;
            }
            
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .nav-links {
                display: none;
            }
            
            .mobile-menu-btn {
                display: block;
            }
        }
        
        @media (max-width: 768px) {
            .header-container {
                padding: 0 15px;
            }
            
            .header-user {
                padding: 5px 10px;
            }
            
            .header-user .user-name {
                display: none;
            }
            
            .content-section h1 {
                font-size: 28px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .demo-stats {
                grid-template-columns: 1fr;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
            }
            
            .login-box, .logged-in-box {
                padding: 25px;
            }
            
            .main-container {
                padding: 0 15px;
            }
            
            .btn-dashboard, .btn-logout {
                padding: 6px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <a href="/" class="logo" onclick="window.location.href='/'; return false;">
                <div class="logo-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <span class="logo-text">K707 Analytics</span>
            </a>
            
            <ul class="nav-links">
                <li><a href="#features"><i class="fas fa-star"></i> Features</a></li>
                <li><a href="#demo"><i class="fas fa-play"></i> Live Demo</a></li>
                <li><a href="#about"><i class="fas fa-info-circle"></i> About</a></li>
                <li><a href="#pricing"><i class="fas fa-tags"></i> Pricing</a></li>
                <li><a href="#contact"><i class="fas fa-envelope"></i> Contact</a></li>
                <li><a href="#support"><i class="fas fa-headset"></i> Support</a></li>
            </ul>
            
            <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
            
            <?php if ($isLoggedIn): ?>
            <div class="header-buttons">
                <div class="header-user">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
                <a href="/admin/index.php" class="btn-dashboard">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="?logout" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
            <?php endif; ?>
        </div>
    </header>
    
    <!-- Main Section -->
    <section class="main-section">
        <div class="main-container">
            <!-- Left Side - Login / Already Logged In -->
            <div class="left-side">
                <?php if ($isLoggedIn): ?>
                <!-- Already Logged In Box -->
                <div class="logged-in-box">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    
                    <h2>Welcome Back!</h2>
                    <p class="welcome-text">You are already logged in to your account</p>
                    
                    <div class="user-badge">
                        <i class="fas fa-user-check"></i>
                        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </div>
                    
                    <div class="logged-in-buttons">
                        <a href="/admin/index.php" class="btn-go-dashboard">
                            <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                        </a>
                        
                        <a href="#demo" class="btn-stay-home">
                            <i class="fas fa-home"></i> Continue Browsing
                        </a>
                        
                        <a href="?logout" class="btn-logout-box">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                    
                    <div class="session-info">
                        <i class="fas fa-info-circle"></i>
                        Session Active • User ID: <?php echo $_SESSION['user_id']; ?>
                    </div>
                </div>
                <?php else: ?>
                <!-- Login Box -->
                <div class="login-box">
                    <div class="login-header">
                        <h2><i class="fas fa-shield-alt"></i> Admin Login</h2>
                        <p>Access your analytics dashboard</p>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="error-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="username"><i class="fas fa-user"></i> Username</label>
                            <input type="text" id="username" name="username" placeholder="Enter your username" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password"><i class="fas fa-lock"></i> Password</label>
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        
                        <button type="submit" name="login" class="login-btn">
                            <i class="fas fa-sign-in-alt"></i> Sign In to Dashboard
                        </button>
                    </form>
                    
                   <div class="credentials-box">
    <strong><i class="fas fa-bolt"></i> Powered by <a href="https://ahmer.tech" target="_blank" class="tech-link">MKM Technology</a></strong>
</div>

<style>
.tech-link {
    color: #dc3545;
    text-decoration: none;
    transition: color 0.3s;
}
.tech-link:hover {
    color: #c82333;
    text-decoration: underline;
}
</style>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Right Side - Content & Demo -->
            <div class="right-side">
                <!-- Content Section -->
                <div class="content-section" id="about">
                    <h1>Powerful <span>Real-Time Analytics</span> for Your Website</h1>
                    
                    <p>Welcome to K707 Analytics, the most comprehensive and powerful website analytics platform designed for modern businesses. Our cutting-edge technology provides you with real-time insights into your website traffic, user behavior, and conversion metrics. With K707 Analytics, you can make data-driven decisions that propel your business forward.</p>
                    
                    <p>Our platform tracks every aspect of your website visitors, from their geographic location and device type to their browsing patterns and engagement metrics. The intuitive dashboard presents complex data in easy-to-understand visualizations, allowing you to quickly identify trends and opportunities for optimization.</p>
                    
                    <p>K707 Analytics offers advanced UTM parameter tracking, enabling you to measure the effectiveness of your marketing campaigns across multiple channels. Whether you're running social media ads, email campaigns, or search engine marketing, our platform provides detailed attribution data to help you understand which channels drive the most valuable traffic.</p>
                    
                    <p>Security and privacy are at the core of our platform. All data is encrypted and stored securely, ensuring compliance with international data protection regulations. Our lightweight tracking script has minimal impact on your website's performance, loading asynchronously to maintain optimal page speed.</p>
                    
                    <p>Join thousands of businesses worldwide who trust K707 Analytics to monitor their web presence. From startups to enterprise organizations, our scalable solution adapts to your needs, providing actionable insights that drive growth and success in the digital landscape.</p>
                    
                    <div class="features-grid" id="features">
                        <div class="feature-item">
                            <i class="fas fa-bolt"></i>
                            <span>Real-Time Tracking</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-globe"></i>
                            <span>Country Detection</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-bullseye"></i>
                            <span>UTM Campaigns</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-mobile-alt"></i>
                            <span>Device Analytics</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-chart-pie"></i>
                            <span>Visual Reports</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-clock"></i>
                            <span>Time on Page</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-mouse-pointer"></i>
                            <span>Click Tracking</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Secure & Private</span>
                        </div>
                    </div>
                </div>
                
                <!-- Analytics Demo -->
                <div class="demo-section" id="demo">
                    <div class="demo-header">
                        <h3><i class="fas fa-chart-area"></i> Live Analytics Demo</h3>
                        <div class="live-badge">
                            <div class="pulse-dot"></div>
                            LIVE
                        </div>
                    </div>
                    
                    <div class="demo-stats">
                        <div class="demo-stat">
                            <div class="value" id="demoVisitors">1,247</div>
                            <div class="label">Today's Visitors</div>
                        </div>
                        <div class="demo-stat">
                            <div class="value" id="demoActive">23</div>
                            <div class="label">Active Now</div>
                        </div>
                        <div class="demo-stat">
                            <div class="value" id="demoViews">4,892</div>
                            <div class="label">Page Views</div>
                        </div>
                        <div class="demo-stat">
                            <div class="value" id="demoTime">3:42</div>
                            <div class="label">Avg. Time</div>
                        </div>
                    </div>
                    
                    <div class="demo-visitors">
                        <h4><i class="fas fa-users"></i> Real-Time Visitors</h4>
                        <div id="visitorsList">
                            <!-- Visitors will be dynamically added here -->
                        </div>
                    </div>
                    
                    <!-- UTM Demo -->
                    <div class="utm-demo">
                        <h4><i class="fas fa-bullseye"></i> UTM Campaign Sources</h4>
                        <div id="utmList">
                            <div class="utm-item">
                                <span class="source">google / cpc</span>
                                <span class="count">234 visitors</span>
                            </div>
                            <div class="utm-item">
                                <span class="source">facebook / social</span>
                                <span class="count">189 visitors</span>
                            </div>
                            <div class="utm-item">
                                <span class="source">newsletter / email</span>
                                <span class="count">145 visitors</span>
                            </div>
                            <div class="utm-item">
                                <span class="source">twitter / social</span>
                                <span class="count">98 visitors</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="demo-chart">
                        <h4><i class="fas fa-chart-bar"></i> Traffic Overview (Last 7 Days)</h4>
                        <div class="chart-bars" id="chartBars">
                            <!-- Bars will be dynamically added -->
                        </div>
                        <div class="chart-labels">
                            <span>Mon</span>
                            <span>Tue</span>
                            <span>Wed</span>
                            <span>Thu</span>
                            <span>Fri</span>
                            <span>Sat</span>
                            <span>Sun</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>Product</h4>
                    <a href="#features"><i class="fas fa-chevron-right"></i> Features</a>
                    <a href="#pricing"><i class="fas fa-chevron-right"></i> Pricing</a>
                    <a href="#demo"><i class="fas fa-chevron-right"></i> Live Demo</a>
                    <a href="#api"><i class="fas fa-chevron-right"></i> API Docs</a>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <a href="#about"><i class="fas fa-chevron-right"></i> About Us</a>
                    <a href="#careers"><i class="fas fa-chevron-right"></i> Careers</a>
                    <a href="#blog"><i class="fas fa-chevron-right"></i> Blog</a>
                    <a href="#press"><i class="fas fa-chevron-right"></i> Press</a>
                </div>
                <div class="footer-col">
                    <h4>Support</h4>
                    <a href="#help"><i class="fas fa-chevron-right"></i> Help Center</a>
                    <a href="#contact"><i class="fas fa-chevron-right"></i> Contact Us</a>
                    <a href="#status"><i class="fas fa-chevron-right"></i> System Status</a>
                    <a href="#community"><i class="fas fa-chevron-right"></i> Community</a>
                </div>
                <div class="footer-col">
                    <h4>Legal</h4>
                    <a href="#privacy"><i class="fas fa-chevron-right"></i> Privacy Policy</a>
                    <a href="#terms"><i class="fas fa-chevron-right"></i> Terms of Service</a>
                    <a href="#cookies"><i class="fas fa-chevron-right"></i> Cookie Policy</a>
                    <a href="#gdpr"><i class="fas fa-chevron-right"></i> GDPR</a>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 K707 Analytics. All rights reserved. | Designed with <i class="fas fa-heart" style="color: #E91E63;"></i> for better insights</p>
            </div>
        </div>
    </footer>
    
    <script>
        // Demo Data - Countries and Pages
        const countries = [
            { flag: '🇺🇸', name: 'United States', city: 'New York' },
            { flag: '🇬🇧', name: 'United Kingdom', city: 'London' },
            { flag: '🇩🇪', name: 'Germany', city: 'Berlin' },
            { flag: '🇫🇷', name: 'France', city: 'Paris' },
            { flag: '🇯🇵', name: 'Japan', city: 'Tokyo' },
            { flag: '🇨🇦', name: 'Canada', city: 'Toronto' },
            { flag: '🇦🇺', name: 'Australia', city: 'Sydney' },
            { flag: '🇮🇳', name: 'India', city: 'Mumbai' },
            { flag: '🇧🇷', name: 'Brazil', city: 'São Paulo' },
            { flag: '🇵🇰', name: 'Pakistan', city: 'Karachi' },
            { flag: '🇸🇦', name: 'Saudi Arabia', city: 'Riyadh' },
            { flag: '🇦🇪', name: 'UAE', city: 'Dubai' },
            { flag: '🇹🇷', name: 'Turkey', city: 'Istanbul' },
            { flag: '🇮🇹', name: 'Italy', city: 'Rome' },
            { flag: '🇪🇸', name: 'Spain', city: 'Madrid' }
        ];
        
        const pages = [
            '/home',
            '/products',
            '/about',
            '/contact',
            '/pricing',
            '/blog',
            '/services',
            '/demo',
            '/features',
            '/signup'
        ];
        
        const devices = ['Desktop', 'Mobile', 'Tablet'];
        
        // Generate Random Visitors
        function generateVisitor() {
            const country = countries[Math.floor(Math.random() * countries.length)];
            const page = pages[Math.floor(Math.random() * pages.length)];
            const device = devices[Math.floor(Math.random() * devices.length)];
            
            return `
                <div class="visitor-item">
                    <div class="visitor-info">
                        <span class="visitor-flag">${country.flag}</span>
                        <div class="visitor-details">
                            <strong>${country.name}</strong><br>
                            <span>${country.city} • ${device}</span>
                        </div>
                    </div>
                    <span class="visitor-page">${page}</span>
                </div>
            `;
        }
        
        // Update Visitors List
        function updateVisitors() {
            const list = document.getElementById('visitorsList');
            const visitors = [];
            const count = 3 + Math.floor(Math.random() * 3);
            
            for (let i = 0; i < count; i++) {
                visitors.push(generateVisitor());
            }
            
            list.innerHTML = visitors.join('');
        }
        
        // Update Stats
        function updateStats() {
            const visitors = document.getElementById('demoVisitors');
            const active = document.getElementById('demoActive');
            const views = document.getElementById('demoViews');
            
            let currentVisitors = parseInt(visitors.textContent.replace(/,/g, ''));
            let currentViews = parseInt(views.textContent.replace(/,/g, ''));
            
            currentVisitors += Math.floor(Math.random() * 5);
            currentViews += Math.floor(Math.random() * 12);
            
            visitors.textContent = currentVisitors.toLocaleString();
            views.textContent = currentViews.toLocaleString();
            active.textContent = 15 + Math.floor(Math.random() * 20);
        }
        
        // Generate Chart Bars
        function generateChart() {
            const chartBars = document.getElementById('chartBars');
            chartBars.innerHTML = '';
            
            for (let i = 0; i < 7; i++) {
                const height = 30 + Math.random() * 70;
                const bar = document.createElement('div');
                bar.className = 'chart-bar';
                bar.style.height = height + '%';
                chartBars.appendChild(bar);
            }
        }
        
        // Initial Load
        updateVisitors();
        generateChart();
        
        // Update every few seconds
        setInterval(updateVisitors, 3000);
        setInterval(updateStats, 2000);
        setInterval(generateChart, 5000);
        
        // Smooth scroll for hash links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const target = document.querySelector(targetId);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Mobile menu toggle
        function toggleMobileMenu() {
            const navLinks = document.querySelector('.nav-links');
            if (navLinks.style.display === 'flex') {
                navLinks.style.display = 'none';
            } else {
                navLinks.style.display = 'flex';
                navLinks.style.flexDirection = 'column';
                navLinks.style.position = 'absolute';
                navLinks.style.top = '70px';
                navLinks.style.left = '0';
                navLinks.style.right = '0';
                navLinks.style.background = 'white';
                navLinks.style.padding = '20px';
                navLinks.style.boxShadow = '0 5px 20px rgba(0,0,0,0.1)';
            }
        }
    </script>
</body>
</html>