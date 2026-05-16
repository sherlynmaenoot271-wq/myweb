<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elegant Moments Wedding Planner</title>

    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

    <!-- NAVBAR -->
    <header>
        <nav>
            <h1>Elegant Moments</h1>

            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="#contact">Contact</a></li>
                 <li><a href="admin_login.php">Admin</a></li>
            </ul>
        </nav>
    </header>


    <!-- HERO SECTION -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h2>Creating Timeless Love Stories</h2>
            <p>Your Dream Wedding Starts Here</p>
            <a href="#contact" class="btn">Book Consultation</a>
        </div>
    </section>


    <!-- ABOUT -->
    <section class="about" id="about">
        <h2>About Us</h2>
        <p>
            Elegant Moments Wedding Planner helps couples create unforgettable wedding experiences.
            We provide elegant planning, creative styling, and stress-free coordination.
        </p>
    </section>


    <!-- SERVICES -->
    <section class="services" id="services">
        <h2>Services & Packages</h2>

        <div class="service-container">

            <div class="card">
                <h3>Silver Package</h3>
                <p>Basic wedding coordination and planning.</p>
            </div>

            <div class="card">
                <h3>Gold Package</h3>
                <p>Full wedding planning with decorations and catering.</p>
            </div>

            <div class="card">
                <h3>Platinum Package</h3>
                <p>Luxury wedding planning with premium services.</p>
            </div>

        </div>
    </section>


    <!-- GALLERY -->
    <section class="gallery" id="gallery">
        <h2>Wedding Gallery</h2>

        <div class="gallery-container">
            <img src="C:\Users\ADMIN\Downloads" alt="Wedding 1">
            <img src="https://images.unsplash.com/photo-1520854221256-17451cc331bf" alt="Wedding 2">
            <img src="https://images.unsplash.com/photo-1519741497674-611481863552" alt="Wedding 3">
        </div>
    </section>


    <!-- CONTACT FORM -->
    <section class="contact" id="contact">
        <h2>Book a Consultation</h2>

        <form action="submit_inquiry.php" method="POST">

            <input type="text" name="name" placeholder="Your Name" required>

            <input type="email" name="email" placeholder="Your Email" required>

            <input type="date" name="wedding_date" required>

            <textarea name="message" placeholder="Tell us about your dream wedding"></textarea>

            <button type="submit">Submit Inquiry</button>

        </form>
    </section>


    <!-- FOOTER -->
    <footer>
        <p>© 2026 Elegant Moments Wedding Planner | All Rights Reserved</p>
    </footer>

    <script src="script.js"></script>

</body>
</html>