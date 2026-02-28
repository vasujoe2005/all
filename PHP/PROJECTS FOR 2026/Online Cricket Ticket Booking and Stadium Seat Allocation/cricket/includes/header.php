<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Cricket Ticket Booking and Stadium Seat Allocation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
    :root {
        --primary-color: #1a237e; /* Deep Indigo */
        --primary-light: #534bae;
        --secondary-color: #d32f2f; /* Deep Red for accents */
        --accent-color: #ffca28; /* Amber for highlights */
        --text-color: #2c3e50;
        --bg-color: #f0f2f5;
        --card-bg: #ffffff;
        --success: #2e7d32;
        --error: #c62828;
        --seat-available: #4caf50;
        --seat-booked: #e57373;
        --seat-selected: #1976d2;
        --font-main: 'Poppins', sans-serif;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: var(--font-main);
        background-color: var(--bg-color);
        color: var(--text-color);
        line-height: 1.6;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* Header */
    header {
        background: linear-gradient(90deg, var(--primary-color) 0%, var(--primary-light) 100%);
        color: white;
        padding: 1rem 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    header .logo {
        font-size: 1.8rem;
        font-weight: 700;
        text-decoration: none;
        color: white;
        display: flex;
        align-items: center;
        gap: 10px;
        letter-spacing: -0.5px;
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 30px;
        align-items: center;
    }

    nav a {
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        position: relative;
    }

    nav a:hover {
        color: var(--accent-color);
        transform: translateY(-2px);
    }
    
    nav a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -5px;
        left: 0;
        background-color: var(--accent-color);
        transition: width 0.3s;
    }
    
    nav a:hover::after {
        width: 100%;
    }

    .container {
        width: 100%;
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 20px;
        flex: 1;
    }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 24px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .btn:active {
        transform: translateY(1px);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
        color: white;
    }

    .btn-primary:hover {
        box-shadow: 0 7px 14px rgba(0,0,0,0.15);
        transform: translateY(-2px);
        filter: brightness(110%);
    }

    .btn-secondary {
        background-color: white;
        color: var(--primary-color);
        border: 2px solid var(--primary-color);
    }
    
    .btn-secondary:hover {
        background-color: #f0f4ff;
    }

    .btn-block {
        display: flex;
        width: 100%;
    }

    /* Forms */
    .form-group {
        margin-bottom: 1.8rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.6rem;
        font-weight: 600;
        color: #444;
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1rem;
        font-family: inherit;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(26, 35, 126, 0.1);
    }

    .card {
        background: var(--card-bg);
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        padding: 2.5rem;
        margin-bottom: 2.5rem;
        transition: transform 0.3s ease;
        border: 1px solid rgba(0,0,0,0.02);
    }

    /* Auth Pages */
    .auth-container {
        max-width: 450px;
        margin: 5rem auto;
    }

    /* Stadium Map */
    .stadium-container {
        text-align: center;
        margin: 3rem 0;
        overflow-x: auto;
        padding: 20px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }

    .pitch {
        width: 320px;
        height: 160px;
        background: linear-gradient(135deg, #7cb342 0%, #558b2f 100%);
        margin: 30px auto;
        border-radius: 80px;
        border: 3px solid rgba(255,255,255,0.8);
        box-shadow: inset 0 0 20px rgba(0,0,0,0.2);
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        font-weight: 800;
        font-size: 1.2rem;
        letter-spacing: 2px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
    
    /* Pitch markings */
    .pitch::before {
        content: '';
        position: absolute;
        width: 60px;
        height: 100%;
        border-left: 2px solid rgba(255,255,255,0.6);
        border-right: 2px solid rgba(255,255,255,0.6);
    }

    .seat-map {
        display: inline-grid;
        gap: 12px;
        justify-content: center;
        margin-top: 30px;
        padding: 20px;
    }

    .seat-row {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-bottom: 12px;
    }

    .seat {
        width: 44px;
        height: 44px;
        border-radius: 12px 12px 4px 4px;
        background-color: var(--seat-available);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 3px 0 rgba(0,0,0,0.1);
        user-select: none;
    }

    .seat:hover {
        transform: translateY(-3px);
        filter: brightness(110%);
    }
    
    .seat:active {
        transform: translateY(0);
        box-shadow: none;
    }

    .seat.booked {
        background-color: var(--seat-booked);
        cursor: not-allowed;
        opacity: 0.6;
        box-shadow: none;
    }
    
    .seat.booked:hover {
        transform: none;
        filter: none;
    }

    .seat.selected {
        background-color: var(--seat-selected);
        box-shadow: 0 0 0 3px #bbdefb, 0 3px 0 rgba(0,0,0,0.2);
        transform: translateY(-2px);
    }

    .legend {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin: 30px 0;
        flex-wrap: wrap;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .dot {
        width: 18px;
        height: 18px;
        border-radius: 6px;
    }

    /* Tables */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 1.5rem 0;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e0e0e0;
    }

    table th, table td {
        padding: 16px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    table th {
        background-color: #f8f9fa;
        font-weight: 700;
        color: #555;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    
    table tr:last-child td {
        border-bottom: none;
    }
    
    table tr:hover td {
        background-color: #fafbfc;
    }

    /* Alerts */
    .alert {
        padding: 1rem 1.5rem;
        margin-bottom: 2rem;
        border-radius: 12px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-success {
        background: #e8f5e9;
        color: #2e7d32;
        border: 1px solid #c8e6c9;
    }

    .alert-error {
        background: #ffebee;
        color: #c62828;
        border: 1px solid #ffcdd2;
    }

    /* Match Card */
    .match-card {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        background: white;
        padding: 2rem;
        border-radius: 16px;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        border: 1px solid #eee;
        transition: all 0.3s;
    }
    
    .match-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }

    .teams {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .match-info {
        color: #666;
        font-size: 1rem;
        line-height: 1.6;
    }

    .zone-container {
        background: #f8f9fa;
        padding: 20px;
        margin: 15px;
        border-radius: 16px;
        border: 1px solid #eee;
    }

    .zone-title {
        font-weight: 700;
        margin-bottom: 15px;
        text-transform: uppercase;
        color: #555;
        font-size: 0.9rem;
        letter-spacing: 1px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .match-card {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }
        
        header {
            flex-direction: column;
            gap: 15px;
            padding: 1rem;
        }
        
        nav ul {
            gap: 15px;
            font-size: 0.9rem;
        }
        
        .hero h1 {
            font-size: 2rem !important;
        }
    }
    /* Stadium Layout Grid */
    .stadium-layout-grid {
        display: grid;
        grid-template-columns: 1fr 350px 1fr;
        grid-template-areas: 
            "top top top"
            "left pitch right"
            "bottom bottom bottom";
        gap: 20px;
        align-items: center;
        justify-items: center;
        margin-top: 2rem;
    }

    .pitch { 
        grid-area: pitch; 
        margin: 0 !important; /* Override previous margin */
        transform: rotate(0deg); /* Vertical pitch? or Horizontal? default is horizontal in css */
    }

    .stands-top { 
        grid-area: top; 
        width: 100%; 
        display: flex; 
        justify-content: center; 
        flex-wrap: wrap; 
        gap: 10px;
        border-bottom: 2px dashed #ddd;
        padding-bottom: 20px;
    }

    .stands-bottom { 
        grid-area: bottom; 
        width: 100%; 
        display: flex; 
        justify-content: center; 
        flex-wrap: wrap; 
        gap: 10px;
        border-top: 2px dashed #ddd;
        padding-top: 20px;
    }

    .stands-left { 
        grid-area: left; 
        height: 100%; 
        display: flex; 
        flex-direction: column; 
        justify-content: center; 
        align-items: flex-end;
        gap: 10px;
        border-right: 2px dashed #ddd;
        padding-right: 20px;
    }

    .stands-right { 
        grid-area: right; 
        height: 100%; 
        display: flex; 
        flex-direction: column; 
        justify-content: center; 
        align-items: flex-start; /* Align left to be close to pitch */
        gap: 10px;
        border-left: 2px dashed #ddd;
        padding-left: 20px;
    }

    .zone-block {
        background: rgba(0,0,0,0.02);
        padding: 10px;
        border-radius: 8px;
        text-align: center;
    }
    
    .zone-block h4 {
        margin-bottom: 10px;
        font-size: 0.9rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    @media (max-width: 900px) {
        .stadium-layout-grid {
            grid-template-columns: 1fr;
            grid-template-areas: 
                "top"
                "pitch"
                "left"
                "right"
                "bottom";
        }
        .stands-left, .stands-right {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
            border: none;
            padding: 0;
        }
        .stands-top, .stands-bottom {
            border: none;
            padding: 0;
        }
    }
    </style>
</head>
<body>
    <header>
        <a href="" class="logo">🏏 Online Cricket Ticket Booking and Stadium Seat Allocation</a>
        <nav>
            <ul>
                <?php if (isLoggedIn()): ?>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <li><a href="../admin/dashboard.php">Dashboard</a></li>
                        <li><a href="../admin/live_monitor.php">Live Monitor</a></li>
                        <li><a href="../admin/add_match.php">Add Match</a></li>
                        <li><a href="../admin/seat_layout.php">Layout</a></li>
                    <?php else: ?>
                        <li><a href="../user/dashboard.php">Dashboard</a></li>
                        <li><a href="../user/matches.php">Matches</a></li>
                    <?php endif; ?>
                    <li><a href="../auth/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="../auth/login.php">Login</a></li>
                    <li><a href="../auth/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main class="container">
