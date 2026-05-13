<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rojgar Utsav Foundation</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-red: #E70013;
            --muted-brown: #B97953;
            --accent-gold: #F9AF2E;
            --white: #FFFFFF;
            --dark-text: #1d1d1f;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        /* --- Desktop Top Bar --- */
        .top-bar {
            background: var(--primary-red);
            color: var(--white);
            padding: 8px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: clamp(10px, 0.85vw, 12px);
            font-weight: 500;
        }

        .top-info {
            display: flex;
            gap: 20px;
        }

        .top-info a {
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .top-info i { color: var(--accent-gold); }

        .top-social {
            display: flex;
            gap: 15px;
        }

        .top-social a {
            color: var(--white);
            transition: var(--transition);
        }

        .top-social a:hover {
            color: var(--accent-gold);
            transform: scale(1.1);
        }

        /* --- Header Main --- */
        .header-main {
            background: var(--white);
            padding: 12px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
            transition: var(--transition);
        }

        .header-main.scrolled {
            padding: 8px 6%;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        /* Branding Area */
        .brand-link {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            min-width: 0;
        }

        .brand-link img {
            height: clamp(40px, 4.5vw, 60px);
            width: auto;
            flex-shrink: 0;
        }

        .brand-content {
            display: flex;
            flex-direction: column;
            border-left: 1.5px solid #eaeaea;
            padding-left: 10px;
        }

        .full-name {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(14px, 1.6vw, 22px);
            font-weight: 800;
            color: var(--primary-red);
            text-transform: uppercase;
            line-height: 1.1;
            white-space: nowrap;
        }

        .society-name {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(7px, 0.7vw, 10px);
            font-weight: 600;
            color: var(--muted-brown);
            text-transform: uppercase;
            margin-top: 2px;
            white-space: nowrap;
        }

        /* Desktop Nav Box */
        .nav-box {
            display: flex;
            align-items: center;
            gap: clamp(15px, 2vw, 35px);
        }

        .nav-menu-list {
            display: flex;
            list-style: none;
            gap: clamp(12px, 1.5vw, 20px);
        }

        .nav-menu-list li a {
            text-decoration: none;
            color: var(--dark-text);
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            position: relative;
            padding: 8px 0;
            transition: var(--transition);
        }

        .nav-menu-list li a.active, 
        .nav-menu-list li a:hover {
            color: var(--primary-red);
        }

        .nav-menu-list li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2.5px;
            background: var(--accent-gold);
            transition: var(--transition);
            border-radius: 4px;
        }

        .nav-menu-list li a.active::after,
        .nav-menu-list li a:hover::after {
            width: 100%;
        }

        /* Desktop Header Action Buttons */
        .header-btns {
            display: flex;
            gap: 10px;
        }

        .btn-ui {
            padding: 10px 18px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            text-decoration: none;
            transition: var(--transition);
            border: 1.5px solid transparent;
            white-space: nowrap;
            cursor: pointer;
        }

        .btn-p {
            color: var(--muted-brown);
            border-color: var(--muted-brown);
        }

        .btn-p:hover {
            background: var(--muted-brown);
            color: var(--white);
        }

        .btn-r {
            background: var(--primary-red);
            color: var(--white);
        }

        .btn-r:hover {
            background: #cd0011;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(231, 0, 19, 0.25);
        }

        /* --- Mobile Specific Design --- */
        .mobile-toggle-btn {
            display: none;
            font-size: 24px;
            color: var(--primary-red);
            cursor: pointer;
        }

        /* Mobile Branding (Inside Side Menu) */
        .mobile-nav-header {
            display: none;
            width: 100%;
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid #f1f1f1;
            margin-bottom: 20px;
        }

        .mobile-nav-header img {
            height: 70px;
            margin-bottom: 15px;
        }

        .mobile-brand-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--primary-red);
            text-transform: uppercase;
            display: block;
        }

        .mobile-brand-sub {
            font-family: 'Montserrat', sans-serif;
            font-size: 9px;
            color: var(--muted-brown);
            text-transform: uppercase;
            font-weight: 600;
            display: block;
            margin-top: 5px;
        }

        @media (max-width: 1150px) {
            .top-bar { display: none; }
            .mobile-toggle-btn { display: block; }
            
            /* The Side Drawer */
            .nav-box {
                position: fixed;
                top: 0;
                right: -100%;
                width: 320px;
                height: 100vh;
                background: var(--white);
                flex-direction: column;
                justify-content: flex-start;
                box-shadow: -15px 0 45px rgba(0,0,0,0.15);
                transition: 0.5s cubic-bezier(0.77, 0.2, 0.05, 1);
                z-index: 2000;
                overflow-y: auto;
            }

            .nav-box.open { right: 0; }

            .mobile-nav-header { display: block; }

            .nav-menu-list {
                flex-direction: column;
                align-items: center;
                gap: 5px;
                width: 100%;
            }

            .nav-menu-list li { width: 100%; }

            .nav-menu-list li a {
                display: block;
                width: 100%;
                padding: 15px 0;
                text-align: center;
                font-size: 16px;
            }

            .nav-menu-list li a::after { display: none; }

            .nav-menu-list li a.active {
                color: var(--primary-red);
                background: rgba(231, 0, 19, 0.05);
            }

            .header-btns {
                flex-direction: column;
                width: 85%;
                margin: 30px auto;
                gap: 15px;
            }

            .btn-ui {
                text-align: center;
                font-size: 14px;
                padding: 16px;
                border-radius: 8px;
            }

            .btn-p {
                border: 1px solid #ddd;
                color: var(--muted-brown);
            }
        }

        /* --- MODAL BOX STYLES --- */
        .nav-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 3000;
            display: none; /* Hidden by default */
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .nav-modal-content {
            background: var(--white);
            width: 100%;
            max-width: 800px;
            max-height: 90vh;
            border-radius: 12px;
            position: relative;
            overflow-y: auto;
            padding: 40px; /* Padding on every side */
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: modalFadeIn 0.4s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .close-modal-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 28px;
            color: var(--primary-red);
            cursor: pointer;
            transition: var(--transition);
        }

        .close-modal-btn:hover {
            transform: rotate(90deg);
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div class="top-info">
            <a href="#"><i class="fa-solid fa-location-dot"></i> Baliapur road, Dhanbad, 826009</a>
            <a href="tel:9006657926"><i class="fa-solid fa-phone"></i> +91-9006657926</a>
            <a href="https://wa.me/919006884099"><i class="fa-brands fa-whatsapp"></i> +91-9006884099</a>
        </div>
        <div class="top-social">
            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-youtube"></i></a>
        </div>
    </div>

    <header class="header-main" id="navbar">
        <a href="index.php" class="brand-link">
            <img src="Assets/logo.jpeg" alt="Rojgar Utsav Logo">
            <div class="brand-content">
                <span class="full-name">Rojgar Utsav Foundation</span>
                <span class="society-name">A Unit of Aniket Educational and Welfare Society</span>
            </div>
        </a>

        <div class="mobile-toggle-btn" id="navToggle">
            <i class="fa-solid fa-bars-staggered"></i>
        </div>

        <nav class="nav-box" id="navMenu">
            <div class="mobile-nav-header">
                <img src="Assets/logo.jpeg" alt="Logo">
                <span class="mobile-brand-title">Rojgar Utsav Foundation</span>
                <span class="mobile-brand-sub">A Unit of Aniket Educational and Welfare Society</span>
            </div>

            <ul class="nav-menu-list">
                <?php $currentFile = basename($_SERVER['PHP_SELF']); ?>
                <li><a href="index.php" class="<?= $currentFile == 'index.php' ? 'active' : '' ?>">Home</a></li>
                <li><a href="about.php" class="<?= $currentFile == 'about.php' ? 'active' : '' ?>">About Us</a></li>
                <li><a href="services.php" class="<?= $currentFile == 'services.php' ? 'active' : '' ?>">Services</a></li>
                <li><a href="gallery.php" class="<?= $currentFile == 'gallery.php' ? 'active' : '' ?>">Gallery</a></li>
                <li><a href="contact.php" class="<?= $currentFile == 'contact.php' ? 'active' : '' ?>">Contact</a></li>
            </ul>

            <div class="header-btns">
                <span onclick="openNavModal('pay.php')" class="btn-ui btn-p">Pay Now</span>
                <span onclick="openNavModal('register.php')" class="btn-ui btn-r">Online Register</span>
            </div>
        </nav>
    </header>

    <div class="nav-modal-overlay" id="navModalOverlay">
        <div class="nav-modal-content">
            <span class="close-modal-btn" onclick="closeNavModal()">&times;</span>
            <div id="modalBody">
                <p style="text-align:center; font-weight:700;">Loading...</p>
            </div>
        </div>
    </div>

    <script>
        // Sticky Header Effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 40) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Mobile Menu Toggle
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');

        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('open');
            const icon = navToggle.querySelector('i');
            icon.classList.toggle('fa-bars-staggered');
            icon.classList.toggle('fa-xmark');
        });

        // --- Modal Box Functions ---
        const modalOverlay = document.getElementById('navModalOverlay');
        const modalBody = document.getElementById('modalBody');

        function openNavModal(page) {
            // Close mobile menu if open
            navMenu.classList.remove('open');
            
            // Set iFrame to load the requested page inside the modal
            modalBody.innerHTML = `<iframe src="${page}" style="width:100%; height:75vh; border:none;"></iframe>`;
            
            // Show Modal
            modalOverlay.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent body scroll
        }

        function closeNavModal() {
            modalOverlay.style.display = 'none';
            modalBody.innerHTML = '';
            document.body.style.overflow = 'auto'; // Re-enable body scroll
        }

        // Close modal if clicking outside the content
        window.onclick = function(event) {
            if (event.target == modalOverlay) {
                closeNavModal();
            }
        }
    </script>
</body>
</html>