<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>On-Demand Workforce Booking Platform</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero {
            text-align: center;
            color: white;
            max-width: 600px;
            padding: 40px;
        }
        h1 {
            font-size: 3rem;
            font-weight: 300;
            margin-bottom: 20px;
            letter-spacing: 2px;
        }
        .subtitle {
            font-size: 1.2rem;
            margin-bottom: 40px;
            opacity: 0.9;
            line-height: 1.6;
        }
        .role-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }
        .role-button {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        .role-button:hover {
            background: white;
            color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .register-links {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        .register-links a {
            color: white;
            text-decoration: underline;
            margin: 0 10px;
        }
        .register-links a:hover {
            opacity: 0.7;
        }
        @media (max-width: 768px) {
            h1 {
                font-size: 2.5rem;
            }
            .hero {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="hero">
        <h1>On-Demand Workforce Booking Platform</h1>
        <p class="subtitle">Connect with skilled professionals for all your service needs</p>
        <div class="role-buttons">
            <a href="login.php?role=admin" class="role-button">Admin Portal</a>
            <a href="login.php?role=worker" class="role-button">Worker Login</a>
            <a href="login.php?role=client" class="role-button">Client Login</a>
        </div>
        <div class="register-links">
            New here? <a href="register.php?role=worker">Join as Worker</a> or <a href="register.php?role=client">Register as Client</a>
        </div>
    </div>
</body>
</html>
