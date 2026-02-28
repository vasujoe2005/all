k<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVK Wins Local Elections - TVK News</title>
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

main {
    padding: 30px 20px;
    max-width: 1200px;
    margin: 0 auto;
    flex: 1;
}

/* Typography */
h1, h2, h3, h4, h5, h6 {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #1c5d99;
}

h1 { font-size: 2.5em; }
h2 { font-size: 2em; }
h3 { font-size: 1.75em; }
h4 { font-size: 1.5em; }
h5 { font-size: 1.25em; }
h6 { font-size: 1em; }

p {
    margin-bottom: 1rem;
}

/* Article Styles */
article {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.byline {
    font-style: italic;
    color: #6c757d;
    margin-bottom: 15px;
    font-size: 0.9em;
}

article img {
    max-width: 350px;
    height: auto;
    float: left;
    margin: 10px 20px 10px 0;
    border-radius: 4px;
}

/* Button Styles */
button {
    background-color: #1c5d99;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #15406a;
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
            <h1>Political Membership Portal</h1>
        </div>
        <a href="login.php" class="login-btn">Login</a>
    </header>
    <main>
        <article>
            <h2>TVK Wins Local Elections</h2>
            <div class="byline">By TVK News Team | December 17, 2024</div>
            <img src="https://m.media-amazon.com/images/I/41Ewz9+JIrL.jpg" alt="TVK Election Victory">
            <p>Tamilaga Vettri Kazhagam (TVK) has achieved a significant victory in the recent local elections across Tamil Nadu. The party secured a majority in several key municipalities and panchayats, marking a strong comeback in grassroots politics.</p>
            <p>The election results reflect the growing support for TVK's vision of inclusive development and transparent governance. Party candidates focused on issues like infrastructure improvement, education, and healthcare, resonating with voters at the local level.</p>
            <p>Party leader Vijay expressed his gratitude to the voters and emphasized the importance of local governance. "This victory is a testament to the people's faith in our commitment to serve the community. We will work tirelessly to fulfill our promises and bring positive change to every village and town," he stated.</p>
            <p>Analysts note that TVK's success in local elections could pave the way for stronger performance in upcoming state-level polls. The party plans to build on this momentum by strengthening its organizational structure and engaging more with local communities.</p>
        </article>
        <button onclick="window.location.href='index.php'">Back to Home</button>
    </main>
</body>
</html>
