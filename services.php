<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | Rojgar Utsav Foundation</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800;900&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ruf-red: #E70013;
            --ruf-brown: #B97953;
            --ruf-gold: #F9AF2E;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            overflow-x: hidden; /* Strict overflow control */
        }

        .heading-font { font-family: 'Montserrat', sans-serif; }

        /* Stylish Parallax Hero */
        .services-hero {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('Assets/about_ruf.jpg');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }

        .hero-badge {
            background: var(--ruf-red);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            display: inline-block;
        }

        /* Abstract Shape Decoration */
        .deco-circle {
            position: absolute;
            width: 300px;
            height: 300px;
            background: var(--ruf-red);
            filter: blur(150px);
            opacity: 0.1;
            z-index: 1;
        }

        /* Responsive Text Scaling */
        .dynamic-desc {
            font-size: clamp(1rem, 1.2vw, 1.15rem);
            line-height: 1.8;
            color: #4a5568;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="services-hero">
        <div class="container mx-auto px-6" data-aos="zoom-out">
            <span class="hero-badge" data-aos="fade-down" data-aos-delay="200">Excellence in Welfare</span>
            <h1 class="heading-font text-5xl md:text-7xl text-white font-black uppercase tracking-tighter">
                Our <span class="text-[var(--ruf-gold)]">Expertise</span>
            </h1>
            <p class="text-gray-300 mt-6 max-w-2xl mx-auto font-light text-lg">
                Empowering the families of Jharkhand through affordable housing, professional development, and community-driven NGO initiatives.
            </p>
        </div>
    </section>

    <section class="py-24 relative overflow-hidden">
        <div class="deco-circle -top-20 -left-20"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <div data-aos="fade-right">
                    <h4 class="text-[var(--ruf-brown)] font-bold uppercase tracking-widest text-sm mb-4">What We Do</h4>
                    <h2 class="heading-font text-4xl font-black text-gray-900 uppercase mb-8 leading-tight">
                        Transforming Lives through <br> <span class="text-[var(--ruf-red)]">Professional Integrity</span>
                    </h2>
                    <p class="dynamic-desc mb-6">
                        At <strong>Rojgar Utsav Foundation</strong>, we operate as a unique hybrid of a dedicated NGO and a professional development firm. Managed by a leadership team with deep roots in the construction industry, we specialize in bridging the gap between high-quality real estate and social welfare. Our primary mission is to ensure that the underprivileged families of Jharkhand have access to dignified living spaces at the lowest possible rates.
                    </p>
                    <p class="dynamic-desc mb-8">
                        Beyond just brick and mortar, we focus on <strong>Rojgar</strong> (Employment). From providing free stitching training for women to creating home-based packing industries, we are building a self-reliant Jharkhand. Every service we offer is designed with transparency, legal security (CNT-Free land), and the heart of a servant leader.
                    </p>
                    
                    <div class="flex flex-wrap gap-4">
                        <div class="flex items-center gap-3 bg-gray-50 px-6 py-3 rounded-xl border-l-4 border-[var(--ruf-gold)] shadow-sm">
                            <i class="fa-solid fa-certificate text-[var(--ruf-red)]"></i>
                            <span class="text-xs font-black uppercase text-gray-700 tracking-wider">Licensed NGO</span>
                        </div>
                        <div class="flex items-center gap-3 bg-gray-50 px-6 py-3 rounded-xl border-l-4 border-[var(--ruf-gold)] shadow-sm">
                            <i class="fa-solid fa-hard-hat text-[var(--ruf-red)]"></i>
                            <span class="text-xs font-black uppercase text-gray-700 tracking-wider">Expert Devs</span>
                        </div>
                    </div>
                </div>

                <div class="relative" data-aos="fade-left">
                    <div class="absolute -inset-4 bg-[var(--ruf-red)] opacity-10 blur-2xl rounded-full"></div>
                    <img src="Assets/serv.png" class="rounded-3xl shadow-2xl relative z-10 w-full object-cover h-[500px]" alt="Service Excellence">
                    <div class="absolute bottom-10 -left-10 glass-stat bg-white p-8 rounded-2xl shadow-2xl z-20 hidden md:block" data-aos="fade-up" data-aos-delay="400">
                        <div class="flex items-center gap-4">
                            <div class="bg-[var(--ruf-red)] w-12 h-12 rounded-lg flex items-center justify-center text-white text-xl shadow-lg shadow-red-200">
                                <i class="fa-solid fa-heart-pulse"></i>
                            </div>
                            <div>
                                <h5 class="font-black text-gray-900 uppercase">10+ Years</h5>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Impactful Service</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <?php include 'home-services.php'; ?>

    <section class="py-20 bg-gray-900 text-white">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                <div data-aos="fade-up" data-aos-delay="100">
                    <i class="fa-solid fa-house-shield text-5xl text-[var(--ruf-gold)] mb-6"></i>
                    <h3 class="text-xl font-bold uppercase mb-2">Safe Investment</h3>
                    <p class="text-gray-400 text-sm">Verified, CNT-free land for legal security.</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="200">
                    <i class="fa-solid fa-people-carry-box text-5xl text-[var(--ruf-gold)] mb-6"></i>
                    <h3 class="text-xl font-bold uppercase mb-2">Social Upliftment</h3>
                    <p class="text-gray-400 text-sm">Every project supports underprivileged families.</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <i class="fa-solid fa-handshake-angle text-5xl text-[var(--ruf-gold)] mb-6"></i>
                    <h3 class="text-xl font-bold uppercase mb-2">Trusted Partner</h3>
                    <p class="text-gray-400 text-sm">Managed by industry experts and social workers.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 1200,
                once: true,
                offset: 100
            });
        });
    </script>
</body>
</html>