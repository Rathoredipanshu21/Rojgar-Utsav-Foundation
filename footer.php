<?php
/**
 * footer.php
 * Premium Stylish Footer for Rojgar Utsav Foundation
 * Features: Social Integration, Quick Links, Subscription, and Developer Credit
 */
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    :root {
        --ruf-red: #E70013;
        --ruf-brown: #B97953;
        --ruf-gold: #F9AF2E;
        --footer-dark: #111111;
    }

    footer {
        background-color: var(--footer-dark);
        color: #ffffff;
        padding: 80px 0 0;
        overflow-x: hidden;
        position: relative;
    }

    .footer-container {
        width: 90%;
        max-width: 1300px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.2fr 0.8fr 1fr 1fr;
        gap: 40px;
        padding-bottom: 60px;
    }

    /* --- Brand Section --- */
    .footer-brand img {
        height: 60px;
        margin-bottom: 25px;
        border-radius: 8px;
    }

    .footer-brand p {
        color: #aaaaaa;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 25px;
    }

    .social-links {
        display: flex;
        gap: 15px;
    }

    .social-links a {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.05);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #fff;
        transition: 0.4s;
        text-decoration: none;
    }

    .social-links a:hover {
        background: var(--ruf-red);
        transform: translateY(-5px);
    }

    /* --- Widget Titles --- */
    .footer-widget h4 {
        font-family: 'Montserrat', sans-serif;
        font-size: 18px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 30px;
        position: relative;
    }

    .footer-widget h4::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -10px;
        width: 40px;
        height: 3px;
        background: var(--ruf-red);
    }

    /* --- Links --- */
    .quick-links { list-style: none; padding: 0; }
    .quick-links li { margin-bottom: 12px; }
    .quick-links li a {
        color: #aaaaaa;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .quick-links li a:hover {
        color: var(--ruf-gold);
        padding-left: 8px;
    }

    /* --- Contact Info --- */
    .contact-item {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .contact-item i {
        color: var(--ruf-gold);
        font-size: 18px;
    }

    .contact-item span {
        font-size: 14px;
        color: #aaaaaa;
    }

    /* --- Subscription --- */
    .subscribe-box {
        position: relative;
        margin-top: 20px;
    }

    .subscribe-box input {
        width: 100%;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 15px;
        border-radius: 8px;
        color: #fff;
        outline: none;
    }

    .subscribe-box button {
        position: absolute;
        right: 5px;
        top: 5px;
        bottom: 5px;
        background: var(--ruf-red);
        border: none;
        color: #fff;
        padding: 0 15px;
        border-radius: 6px;
        cursor: pointer;
    }

    /* --- Copyright --- */
    .copyright-bar {
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        padding: 25px 0;
        text-align: center;
        background: #000;
    }

    .copyright-bar p {
        font-size: 13px;
        color: #777;
        margin: 0;
    }

    .copyright-bar a {
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }

    .copyright-bar a:hover { color: var(--ruf-red); }

    /* --- RESPONSIVENESS --- */
    @media (max-width: 1024px) {
        .footer-container { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 600px) {
        .footer-container { grid-template-columns: 1fr; text-align: center; }
        .footer-widget h4::after { left: 50%; transform: translateX(-50%); }
        .social-links { justify-content: center; }
        .contact-item { justify-content: center; }
        .quick-links li a { justify-content: center; }
    }
</style>

<footer>
    <div class="footer-container">
        
        <div class="footer-brand" data-aos="fade-up">
            <img src="Assets/logo.jpeg" alt="RUF Logo">
            <p>
                Rojgar Utsav Foundation is a dedicated NGO providing 2BHK housing for poor families and skilled employment in Jharkhand. A unit of Aniket Educational & Welfare Society.
            </p>
            <div class="social-links">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                <a href="https://wa.me/919006884099"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
        </div>

        <div class="footer-widget" data-aos="fade-up" data-aos-delay="100">
            <h4>Quick Links</h4>
            <ul class="quick-links">
                <li><a href="index.php"><i class="fa-solid fa-chevron-right"></i> Home</a></li>
                <li><a href="about.php"><i class="fa-solid fa-chevron-right"></i> About Us</a></li>
                <li><a href="impact.php"><i class="fa-solid fa-chevron-right"></i> Our Impact</a></li>
                <li><a href="gallery.php"><i class="fa-solid fa-chevron-right"></i> Gallery</a></li>
                <li><a href="contact.php"><i class="fa-solid fa-chevron-right"></i> Contact</a></li>
            </ul>
        </div>

        <div class="footer-widget" data-aos="fade-up" data-aos-delay="200">
            <h4>Contact Info</h4>
            <div class="contact-item">
                <i class="fa-solid fa-location-dot"></i>
                <span>H.O. Balaji Petrol Pump, Baliapur Road, Dhanbad (JH.)</span>
            </div>
            <div class="contact-item">
                <i class="fa-solid fa-phone"></i>
                <span>+91-9006657926</span>
            </div>
            <div class="contact-item">
                <i class="fa-solid fa-envelope"></i>
                <span>rojgarutsavfoundation@gmail.com</span>
            </div>
        </div>

        <div class="footer-widget" data-aos="fade-up" data-aos-delay="300">
            <h4>Subscribe</h4>
            <p style="color: #777; font-size: 13px;">Get updates on our new housing projects and welfare drives.</p>
            <form class="subscribe-box">
                <input type="email" placeholder="Your Email">
                <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
            </form>
        </div>

    </div>

    <div class="copyright-bar">
        <p>
            &copy; <?= date('Y'); ?> Rojgar Utsav Foundation. All Rights Reserved. <br>
            Developed & Design with ❤️ by <a href="http://kavachinfotech.com/" target="_blank">Kavach Infotech</a>
        </p>
    </div>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>