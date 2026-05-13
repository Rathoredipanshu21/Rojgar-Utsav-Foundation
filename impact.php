<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Impact | Rojgar Utsav Foundation</title>
    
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
            overflow-x: hidden; /* Prevent horizontal scroll */
        }

        .heading-font { font-family: 'Montserrat', sans-serif; }

        /* Glassmorphism Sidebar Element */
        .glass-stat {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
        }

        /* Hero Parallax Style */
        .impact-hero {
            height: 70vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('Assets/about_ruf.jpg');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
        }

        /* Album Collage Design */
        .collage-container {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            grid-template-rows: repeat(8, 5vw);
            gap: 15px;
        }

        .collage-item { width: 100%; height: 100%; object-fit: cover; border-radius: 15px; }
        .item-1 { grid-column: 1 / 5; grid-row: 1 / 5; }
        .item-2 { grid-column: 5 / 9; grid-row: 1 / 4; }
        .item-3 { grid-column: 5 / 7; grid-row: 4 / 7; }
        .item-4 { grid-column: 7 / 9; grid-row: 4 / 9; }
        .item-5 { grid-column: 1 / 5; grid-row: 5 / 9; }

        .floor-plan-card {
            border: 2px dashed var(--ruf-brown);
            background: #fff;
            transition: 0.3s;
        }
        
        .floor-plan-card:hover { border-style: solid; border-color: var(--ruf-red); }
    </style>
</head>
<body>


    <section class="impact-hero flex items-center justify-center text-center px-6">
        <div data-aos="zoom-out">
            <span class="text-[var(--ruf-gold)] font-bold tracking-[5px] uppercase text-sm mb-4 block">Building Lives Since 2014</span>
            <h1 class="heading-font text-4xl md:text-7xl text-white font-black uppercase leading-tight">
                Beyond Walls, <br> We Build <span class="text-[var(--ruf-red)]">Hope</span>
            </h1>
        </div>
    </section>

    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <span class="text-[var(--ruf-brown)] font-black uppercase text-xs tracking-widest">Our Foundation Core</span>
                    <h2 class="heading-font text-4xl font-black text-gray-900 mt-4 mb-8 uppercase">A Unit of Rojgar Utsav <br> <span class="text-[var(--ruf-red)]">Foundation</span></h2>
                    <p class="text-gray-600 text-lg leading-loose mb-8">
                        Rojgar Utsav Foundation stands as a beacon of social change in Jharkhand. We don't just provide shelter; we facilitate a complete ecosystem of <strong>Rojgar</strong> (Employment) and <strong>Awas</strong> (Housing). Our team identifies vulnerable families and empowers them with skill training and permanent housing solutions.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="glass-stat p-6 rounded-2xl border-l-4 border-[var(--ruf-gold)]">
                            <i class="fa-solid fa-users-heart text-2xl text-[var(--ruf-red)] mb-3"></i>
                            <h4 class="font-bold text-gray-800">100% Social</h4>
                            <p class="text-xs text-gray-500">NGO Led Initiatives</p>
                        </div>
                        <div class="glass-stat p-6 rounded-2xl border-l-4 border-[var(--ruf-gold)]">
                            <i class="fa-solid fa-handshake-angle text-2xl text-[var(--ruf-red)] mb-3"></i>
                            <h4 class="font-bold text-gray-800">Verified</h4>
                            <p class="text-xs text-gray-500">Legal & Transparent</p>
                        </div>
                    </div>
                </div>
                
                <div class="collage-container" data-aos="fade-left">
                    <img src="Assets/home-about.avif" class="collage-item item-1 shadow-xl" alt="Impact 1">
                    <img src="Assets/home-about.png" class="collage-item item-2 shadow-lg" alt="Impact 2">
                    <img src="Assets/img.jpg" class="collage-item item-3 shadow-md" alt="Impact 3">
                    <img src="Assets/home-about.avif" class="collage-item item-4 shadow-xl" alt="Impact 4">
                    <img src="Assets/img3.avif" class="collage-item item-5 shadow-sm" alt="Impact 5">
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white relative">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h4 class="text-[var(--ruf-red)] font-black uppercase text-sm tracking-widest mb-2">Featured Project</h4>
                <h2 class="heading-font text-5xl font-black text-gray-900 uppercase">S.K.Y. Park Society</h2>
                <p class="text-gray-500 mt-4 font-semibold uppercase tracking-tighter">Providing 2BHK Simplex homes at the lowest rates in Dhanbad</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5 sticky top-24" data-aos="fade-right">
                    <div class="floor-plan-card p-4 rounded-3xl">
                        <img src="Assets/img.jpg" class="w-full rounded-2xl" alt="Floor Plan">
                        <div class="mt-6 flex justify-between items-center px-4">
                            <div>
                                <h3 class="font-black text-xl text-gray-800">400 Sq. Ft.</h3>
                                <p class="text-xs text-gray-500 font-bold uppercase">Total Area (20' x 20')</p>
                            </div>
                            <span class="bg-[var(--ruf-red)] text-white text-[10px] font-black px-4 py-2 rounded-full uppercase">Simplex Design</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-12">
                    <div class="flex gap-8" data-aos="fade-up" data-aos-delay="100">
                        <div class="text-5xl font-black text-gray-100 heading-font">01</div>
                        <div>
                            <h3 class="text-2xl font-black text-gray-800 uppercase mb-4">Unbeatable Affordability</h3>
                            <p class="text-gray-600 leading-relaxed italic">
                                "Matra 7 Lakh Rupeye Mein Home" — Making the dream of owning a home a reality for poor families who never thought it possible.
                            </p>
                            <ul class="mt-4 grid grid-cols-2 gap-4">
                                <li class="flex items-center gap-2 text-sm font-bold text-[var(--ruf-brown)]"><i class="fa-solid fa-check-circle"></i> Finance Available</li>
                                <li class="flex items-center gap-2 text-sm font-bold text-[var(--ruf-brown)]"><i class="fa-solid fa-check-circle"></i> Booking Open</li>
                            </ul>
                        </div>
                    </div>

                    <div class="flex gap-8" data-aos="fade-up" data-aos-delay="200">
                        <div class="text-5xl font-black text-gray-100 heading-font">02</div>
                        <div>
                            <h3 class="text-2xl font-black text-gray-800 uppercase mb-4">Complete Legal Security</h3>
                            <p class="text-gray-600 leading-relaxed">
                                We prioritize the security of our buyers. All lands under this project are 100% <strong>CNT Free</strong>, ensuring a smooth registration process for all communities.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-8" data-aos="fade-up" data-aos-delay="300">
                        <div class="text-5xl font-black text-gray-100 heading-font">03</div>
                        <div>
                            <h3 class="text-2xl font-black text-gray-800 uppercase mb-4">Smart Living Space</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                                <div class="text-center p-4 bg-gray-50 rounded-xl">
                                    <i class="fa-solid fa-bed text-[var(--ruf-red)] mb-2"></i>
                                    <p class="text-[10px] font-bold uppercase">2 Bedrooms</p>
                                </div>
                                <div class="text-center p-4 bg-gray-50 rounded-xl">
                                    <i class="fa-solid fa-couch text-[var(--ruf-red)] mb-2"></i>
                                    <p class="text-[10px] font-bold uppercase">Spacious Hall</p>
                                </div>
                                <div class="text-center p-4 bg-gray-50 rounded-xl">
                                    <i class="fa-solid fa-utensils text-[var(--ruf-red)] mb-2"></i>
                                    <p class="text-[10px] font-bold uppercase">Kitchen</p>
                                </div>
                                <div class="text-center p-4 bg-gray-50 rounded-xl">
                                    <i class="fa-solid fa-sink text-[var(--ruf-red)] mb-2"></i>
                                    <p class="text-[10px] font-bold uppercase">Toilet</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-[var(--ruf-red)] text-white overflow-hidden">
        <div class="container mx-auto px-6 relative">
            <i class="fa-solid fa-quote-left absolute -top-10 -left-10 text-white/10 text-[200px]"></i>
            <div class="max-w-4xl mx-auto text-center relative z-10" data-aos="zoom-in">
                <h2 class="heading-font text-4xl md:text-5xl font-black uppercase mb-8">Ready to make a difference?</h2>
                <p class="text-xl opacity-90 mb-12 font-light">Whether you are an aspiring homeowner looking for low-cost living or a donor wishing to support our NGO's welfare work, our doors are open.</p>
                
            </div>
        </div>
    </section>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>