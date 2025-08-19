<?php
// about.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>About - Sasta Netflix</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Footer styling */
        footer {
            background: #222;
            color: #eee;
            text-align: center;
            padding: 20px 10px;
            margin-top: 40px;
        }
        footer p {
            margin: 5px 0;
            font-size: 14px;
        }
        footer strong {
            color: #ff6b35;
        }

        /* About page styling */
        main.container {
            line-height: 1.7;
            max-width: 900px;
            margin: auto;
        }
        h2, h3 {
            margin-top: 25px;
            color: #ff6b35;
        }
        ul {
            margin: 10px 0 20px 20px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include 'header.php'; ?>

    <!-- About Content -->
    <main class="container">
        <h2>About Us</h2>
        <p>
            <strong>Sasta Netflix</strong> is your simple and reliable platform for online entertainment.  
            We bring together the best of Bollywood blockbusters, timeless classics, and trending hits  
            — all in one place. No subscriptions, no complications, just movies made easy.
        </p>

        <h3>📌 What We Offer</h3>
        <ul>
            <li>A wide variety of movies across genres like comedy, drama, romance, and action</li>
            <li>Quick and easy search to find your favorites instantly</li>
            <li>One-click streaming with smooth playback</li>
            <li>A clean, user-friendly design made for everyone</li>
        </ul>

        <h3>🎥 Our Vision</h3>
        <p>
            Movies are more than just stories — they create memories, emotions, and connections.  
            Our vision is to make cinema accessible to everyone, anytime and anywhere, while  
            keeping the experience fun and effortless.
        </p>

        <h3>👨‍💻 Credits</h3>
        <p>
            This platform is proudly built and developed by <strong>Hamid Noorani</strong>.
        </p>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Sasta Netflix — All Rights Reserved</p>
            <p>💻 Made with ❤️ by <strong>Hamid Noorani</strong></p>
        </div>
    </footer>
</body>
</html>
