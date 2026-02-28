<?php
// Static TVK news data
$tvkNews = [
    [
        'title' => 'TVK Launches New Membership Drive',
        'description' => 'Tamilaga Vettri Kazhagam announces a nationwide membership drive to empower youth and bring change.',
        'image' => 'https://m.media-amazon.com/images/I/41Ewz9+JIrL.jpg',
        'url' => 'article1.php'
    ],
    [
        'title' => 'Vijay Visits Rural Areas',
        'description' => 'Party leader Vijay conducts meetings in rural Tamil Nadu to address local issues.',
        'image' => 'https://pbs.twimg.com/profile_images/1837200576779563009/EcHkTM-M_400x400.jpg',
        'url' => 'article2.php'
    ],
    [
        'title' => 'TVK Wins Local Elections',
        'description' => 'Tamilaga Vettri Kazhagam (TVK) has achieved a significant victory in the recent local elections across Tamil Nadu.',
        'image' => 'https://m.media-amazon.com/images/I/41Ewz9+JIrL.jpg',
        'url' => 'article3.php'
    ],
    [
        'title' => 'Political Reforms Proposed',
        'description' => 'TVK proposes key political reforms to strengthen democracy and fight corruption.',
        'image' => 'https://pbs.twimg.com/profile_images/1837200576779563009/EcHkTM-M_400x400.jpg',
        'url' => 'article4.php'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POLITICAL MEMBERSHIP PORTAL - TVK</title>
    <style>
/* Government Website Inspired Styles */

/* General Styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f8f9fa;
    color: #212529;
    line-height: 1.6;
    font-size: 16px;
}

header {
    background-color: #1c5d99; /* Dark blue for government feel */
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.logo {
    display: flex;
    align-items: center;
}

.logo img {
    width: 60px;
    height: 60px;
    margin-right: 15px;
    border-radius: 4px;
}

.logo h1 {
    margin: 0;
    font-size: 1.5em;
    font-weight: 600;
}

.login-btn, .back-btn, .logout-btn {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 4px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

.login-btn:hover, .back-btn:hover, .logout-btn:hover {
    background-color: #0056b3;
}

nav {
    display: flex;
    align-items: center;
    gap: 20px;
}

.nav-link {
    color: white;
    text-decoration: none;
    font-weight: 500;
    padding: 10px 15px;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

.nav-link:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

main {
    padding: 30px 20px;
    max-width: 1200px;
    margin: 0 auto;
    flex: 1;
}

footer {
    background-color: #343a40;
    color: white;
    text-align: center;
    padding: 20px;
    font-size: 0.9em;
}

/* Typography */
h1, h2, h3, h4, h5, h6 {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #1c5d99;
}

h1 { font-size: 2.5em; color:#000}
h2 { font-size: 2em; }
h3 { font-size: 1.75em; }
h4 { font-size: 1.5em; }
h5 { font-size: 1.25em; }
h6 { font-size: 1em; }

p {
    margin-bottom: 1rem;
}

/* Home Page */
.hero {
    background-color: white;
    padding: 40px 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 40px;
    text-align: center;
}

.hero h2 {
    color: #1c5d99;
    margin-bottom: 20px;
}

.hero p {
    font-size: 1.1em;
    color: #6c757d;
}

.news-carousel {
    margin-top: 40px;
}

.carousel {
    display: flex;
    overflow-x: auto;
    gap: 20px;
    padding-bottom: 10px;
}

.news-item {
    min-width: 320px;
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-left: 4px solid #1c5d99;
}

.news-item img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 4px;
    margin-bottom: 15px;
}

.news-item h4 {
    color: #1c5d99;
    margin-bottom: 10px;
}

.news-item a {
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
}

.news-item a:hover {
    text-decoration: underline;
}

/* Forms */
form {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    max-width: 600px;
    margin: 0 auto;
    border-top: 4px solid #1c5d99;
}

/* Features Section */
.features {
    margin-top: 40px;
    text-align: center;
}

.feature-boxes {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.feature-box {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
    border-top: 4px solid #1c5d99;
}

.feature-box h4 {
    color: #1c5d99;
    margin-bottom: 15px;
}

.feature-btn {
    display: inline-block;
    background-color: #28a745;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 4px;
    font-weight: 500;
    transition: background-color 0.3s ease;
    margin-top: 15px;
}

.feature-btn:hover {
    background-color: #218838;
}

.hero-actions {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

.feature-btn.secondary {
    background-color: #6c757d;
}

.feature-btn.secondary:hover {
    background-color: #5a6268;
}

/* Accessibility */
@media (max-width: 768px) {
    header {
        flex-direction: column;
        text-align: center;
    }

    .logo h1 {
        font-size: 1.2em;
        margin-top: 10px;
    }

    main {
        padding: 20px 10px;
    }

    .carousel {
        flex-direction: column;
    }

    .news-item {
        min-width: auto;
    }

    .feature-boxes {
        grid-template-columns: 1fr;
    }
}

/* Focus styles for accessibility */
button:focus, a:focus, input:focus, select:focus, textarea:focus {
    outline: 2px solid #1c5d99;
    outline-offset: 2px;
}
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="https://m.media-amazon.com/images/I/41Ewz9+JIrL.jpg" alt="TVK Logo">
            <h1 style="color: white;">POLITICAL MEMBERSHIP PORTAL</h1>

        </div>
        <nav>
            <a href="login.php" class="login-btn">Login</a>
        </nav>
    </header>
    <main>
        <section class="hero">
            <h2>Political Membership Portal - Tamilaga Vettri Kazhagam</h2>
            <p>Register and participate in democratic processes. Access government services and stay informed about political developments.</p>
            <div class="hero-actions">
                <a href="signup.php" class="feature-btn">Register Now</a>
                <a href="login.php" class="feature-btn secondary">Login to Dashboard</a>
            </div>
        </section>
        <section class="news-carousel">
            <h3>Latest TVK News</h3>
            <div class="carousel">
                <?php foreach ($tvkNews as $news): ?>
                    <div class="news-item">
                        <img src="<?php echo $news['image']; ?>" alt="News Image">
                        <h4><?php echo $news['title']; ?></h4>
                        <p><?php echo $news['description']; ?></p>
                        <a href="<?php echo $news['url']; ?>" target="_blank">Read More</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="features">
            <h3>Join TVK Today</h3>
            <div class="feature-boxes">
                <div class="feature-box">
                    <h4>Easy Membership</h4>
                    <p>Apply for membership online and get your digital card instantly.</p>
                    <a href="signup.php" class="feature-btn">Sign Up</a>
                </div>
                <div class="feature-box">
                    <h4>Stay Updated</h4>
                    <p>Get the latest news and updates from Tamilaga Vettri Kazhagam.</p>
                    <a href="signup.php" class="feature-btn">Sign Up</a>
                </div>
                <div class="feature-box">
                    <h4>Participate in Events</h4>
                    <p>Join rallies, meetings, and events to support the party.</p>
                    <a href="signup.php" class="feature-btn">Sign Up</a>
                </div>
                <div class="feature-box">
                    <h4>Volunteer Opportunities</h4>
                    <p>Contribute to the community and make a difference.</p>
                    <a href="signup.php" class="feature-btn">Sign Up</a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
