<?php
// Active page detection
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Global Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(135deg, #333333, #1a1a1a);
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transition: background 0.3s ease;
        }

        .navbar.scrolled {
            background: linear-gradient(135deg, #222222, #111111);
        }

        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .logo a {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .logo img {
            height: 50px; /* Adjusted for balance with navbar */
            transition: transform 0.3s ease; /* Smooth hover effect */
        }

        .logo a:hover img {
            transform: scale(1.05); /* Subtle zoom on hover */
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 35px;
        }

        .nav-links li a {
            color: #ffffff;
            text-decoration: none;
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            font-weight: 600;
            position: relative;
            transition: color 0.3s ease, transform 0.3s ease;
            padding: 10px 0;
        }

        .nav-links li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background-color: #bf1338;
            transition: width 0.3s ease, left 0.3s ease;
        }

        .nav-links li a:hover {
            color: #bf1338;
            transform: translateY(-2px);
        }

        .nav-links li a:hover::after {
            width: 100%;
            left: 0;
        }

        .nav-links li a.active {
            color: #bf1338;
        }

        .nav-links li a.active::after {
            width: 100%;
            left: 0;
        }

        .menu-toggle {
            display: none;
            font-size: 24px;
            color: #ffffff;
            cursor: pointer;
        }

        @media (max-width: 1024px) {
            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 60px;
                left: 0;
                width: 100%;
                background: linear-gradient(135deg, #333333, #1a1a1a);
                padding: 20px 0;
                gap: 20px;
                align-items: center;
            }

            .nav-links.active {
                display: flex;
            }

            .menu-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <a href="index.php"><img src="https://jpkinterio.com/wp-content/uploads/2021/12/jpk_logo-transformed-removebg-preview-1.png" alt="Interiors Logo"></a>
            </div>
            <ul class="nav-links">
                <li><a href="index.php" class="<?= $currentPage == 'index.php' ? 'active' : '' ?>">Home</a></li>
                <li><a href="about.php" class="<?= $currentPage == 'about.php' ? 'active' : '' ?>">About us</a></li>
                <li><a href="products.php" class="<?= $currentPage == 'products.php' ? 'active' : '' ?>">Products</a></li>
                <li><a href="projects.php" class="<?= $currentPage == 'projects.php' ? 'active' : '' ?>">Projects</a></li>
                <li><a href="gallery.php" class="<?= $currentPage == 'gallery.php' ? 'active' : '' ?>">Gallery</a></li>
                <li><a href="awards.php" class="<?= $currentPage == 'awards.php' ? 'active' : '' ?>">Awards</a></li>
                <li><a href="contact.php" class="<?= $currentPage == 'contact.php' ? 'active' : '' ?>">Contact us</a></li>
            </ul>
            <div class="menu-toggle"><i class="fas fa-bars"></i></div>
        </div>
    </nav>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('.menu-toggle');
            const navLinks = document.querySelector('.nav-links');

            menuToggle.addEventListener('click', function() {
                navLinks.classList.toggle('active');
            });

            navLinks.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    navLinks.classList.remove('active');
                });
            });

            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        });
    </script>
</body>
</html>