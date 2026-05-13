<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Rojgar Utsav Foundation</title>
    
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
            background-color: #fff;
            overflow-x: hidden; /* Strict overflow control */
        }

        .heading-font { font-family: 'Montserrat', sans-serif; }

        /* Stylish Parallax Hero */
        .about-hero {
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('Assets/about_ruf.jpg');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        /* Mission/Vision Cards */
        .mv-card {
            background: #fff;
            border-radius: 24px;
            padding: 40px;
            transition: all 0.4s ease;
            border: 1px solid rgba(0,0,0,0.05);
            height: 100%;
        }

        .mv-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(231, 0, 19, 0.1);
            border-color: var(--ruf-red);
        }

        /* Abstract Shape Decoration */
        .deco-shape {
            position: absolute;
            z-index: -1;
            opacity: 0.05;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="about-hero">
        <div class="container mx-auto px-6" data-aos="zoom-out">
            <span class="text-[var(--ruf-gold)] font-bold tracking-[5px] uppercase text-xs mb-4 block">Know Our Journey</span>
            <h1 class="heading-font text-5xl md:text-7xl text-white font-black uppercase leading-tight">
                Empowering <span class="text-[var(--ruf-red)]">Lives</span> <br> Since 2014
            </h1>
        </div>
    </section>

    <section class="py-24 relative overflow-hidden">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <h4 class="text-[var(--ruf-brown)] font-black uppercase text-xs tracking-widest mb-4">Our Identity</h4>
                    <h2 class="heading-font text-4xl font-black text-gray-900 uppercase leading-tight mb-8">
                        A Unit of Aniket Educational & <br> <span class="text-[var(--ruf-red)]">Welfare Society</span>
                    </h2>
                    <p class="text-gray-600 text-lg leading-loose mb-6">
                        <strong>Rojgar Utsav Foundation</strong> is more than just an organization; it is a movement dedicated to the social and economic upliftment of Jharkhand. Managed by a leadership team with deep expertise in the construction industry, we specialize in bridging the gap between high-quality real estate and social welfare. 
                    </p>
                    <p class="text-gray-600 text-lg leading-loose">
                        For over a decade, we have been a beacon of hope for poor families, providing them with the stability of homeownership through <strong>verified residential plots and quality 2BHK homes</strong> at the most affordable rates in the state.
                    </p>
                </div>
                <div class="relative" data-aos="fade-left">
                    <img src="Assets/about.png" class="rounded-[40px] shadow-2xl w-full object-cover h-[500px]" alt="Rojgar Utsav Mission">
                    <div class="absolute -bottom-10 -left-10 bg-[var(--ruf-red)] text-white p-10 rounded-3xl shadow-xl hidden md:block">
                        <h3 class="heading-font text-4xl font-black">10+</h3>
                        <p class="uppercase text-[10px] font-bold tracking-widest mt-2">Years of Impact</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                
                <div class="mv-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mb-8">
                        <i class="fa-solid fa-bullseye text-[var(--ruf-red)] text-2xl"></i>
                    </div>
                    <h3 class="heading-font text-2xl font-black uppercase mb-4 text-gray-800">Our Mission</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        To eradicate homelessness in Jharkhand by facilitating ethical housing solutions and creating sustainable employment (Rojgar) for underprivileged youth and women.
                    </p>
                </div>

                <div class="mv-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-amber-50 rounded-2xl flex items-center justify-center mb-8">
                        <i class="fa-solid fa-eye text-[var(--ruf-gold)] text-2xl"></i>
                    </div>
                    <h3 class="heading-font text-2xl font-black uppercase mb-4 text-gray-800">Our Vision</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        To become the state's most trusted foundation where social welfare meets professional construction, ensuring "Rojgar aur Awas" (Jobs and Housing) for every needy family.
                    </p>
                </div>

                <div class="mv-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-stone-100 rounded-2xl flex items-center justify-center mb-8">
                        <i class="fa-solid fa-expand text-[var(--ruf-brown)] text-2xl"></i>
                    </div>
                    <h3 class="heading-font text-2xl font-black uppercase mb-4 text-gray-800">Our Scope</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Extending beyond housing into skill training (Silayi), small-scale industries (Soyabean Packing), and direct community donations like blankets and clothes.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="heading-font text-4xl font-black text-gray-900 uppercase">Pillars of <span class="text-[var(--ruf-red)]">Service</span></h2>
                <div class="w-20 h-1.5 bg-[var(--ruf-gold)] mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div class="flex gap-6 items-start" data-aos="fade-right">
                    <div class="text-4xl text-[var(--ruf-red)] opacity-20 heading-font font-black">01</div>
                    <div>
                        <h4 class="font-black text-xl uppercase mb-3">Affordable Housing (S.K.Y. Park)</h4>
                        <p class="text-gray-500 text-sm leading-loose">
                            Providing 2BHK Simplex homes at the lowest rates in Dhanbad. Our 400 Sq. Ft. (20x20) designs include 2 bedrooms, hall, kitchen, and toilet, all on 100% CNT-free, RERA-verified land.
                        </p>
                    </div>
                </div>

                <div class="flex gap-6 items-start" data-aos="fade-left">
                    <div class="text-4xl text-[var(--ruf-red)] opacity-20 heading-font font-black">02</div>
                    <div>
                        <h4 class="font-black text-xl uppercase mb-3">Vocational Empowerment</h4>
                        <p class="text-gray-500 text-sm leading-loose">
                            Free stitching training center for women and packaging industry employment for youth. We bridge the gap between "Work-From-Home" opportunities and local manufacturing.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-[var(--ruf-red)]">
        <div class="container mx-auto px-6 text-center text-white" data-aos="zoom-in">
            <h2 class="heading-font text-4xl font-black uppercase mb-6">Ready to join our mission?</h2>
            <p class="text-lg opacity-80 mb-10 max-w-2xl mx-auto">
                Whether you are looking for an affordable home or want to support our NGO initiatives, we are here to help you every step of the way.
            </p>
            <div class="flex justify-center gap-6">
                <a href="contact.php" class="bg-white text-[var(--ruf-red)] px-10 py-4 rounded-full font-black uppercase tracking-widest hover:scale-105 transition shadow-xl">Contact Us</a>
                <a href="tel:+919006657926" class="border-2 border-white px-10 py-4 rounded-full font-black uppercase tracking-widest hover:bg-white hover:text-[var(--ruf-red)] transition">Call Helpline</a>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1200, once: true, offset: 100 });
    </script>
</body>
</html>