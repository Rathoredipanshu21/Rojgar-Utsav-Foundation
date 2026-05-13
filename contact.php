<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Rojgar Utsav Foundation</title>
    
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
            overflow-x: hidden;
        }

        .heading-font { font-family: 'Montserrat', sans-serif; }

        /* Stylish Parallax Hero */
        .contact-hero {
            height: 45vh;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('Assets/about_ruf.jpg');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        /* Form Styling */
        .contact-input {
            width: 100%;
            padding: 15px 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            outline: none;
            transition: 0.3s;
        }

        .contact-input:focus {
            border-color: var(--ruf-red);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(231, 0, 19, 0.05);
        }

        .info-card {
            background: var(--ruf-red);
            color: #fff;
            border-radius: 24px;
            padding: 50px;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .info-card::after {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .map-container {
            height: 450px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="contact-hero">
        <div class="container mx-auto px-6" data-aos="zoom-out">
            <span class="text-[var(--ruf-gold)] font-bold tracking-[5px] uppercase text-xs mb-4 block">Connect With Us</span>
            <h1 class="heading-font text-5xl md:text-7xl text-white font-black uppercase tracking-tighter">
                Get In <span class="text-[var(--ruf-red)]">Touch</span>
            </h1>
        </div>
    </section>

    <section class="py-24 relative">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-stretch">
                
                <div class="lg:col-span-5" data-aos="fade-right">
                    <div class="info-card">
                        <h2 class="heading-font text-3xl font-black uppercase mb-8">Contact Information</h2>
                        <p class="opacity-80 mb-12">Whether you're inquiring about our 2BHK housing projects or our welfare services, our team is ready to assist you.</p>
                        
                        <div class="space-y-8">
                            <div class="flex items-start gap-6">
                                <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-location-dot text-xl text-[var(--ruf-gold)]"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold uppercase text-xs tracking-widest text-white/50 mb-1">Head Office</h4>
                                    <p class="font-medium">Balaji Petrol Pump, Baliapur Road, Near Bhadani Medical, Dhanbad, JH 826009</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-6">
                                <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-phone-volume text-xl text-[var(--ruf-gold)]"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold uppercase text-xs tracking-widest text-white/50 mb-1">Call Helpline</h4>
                                    <p class="font-medium">+91-9006657926</p>
                                    <p class="font-medium">+91-9006884099</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-6">
                                <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-envelope-open-text text-xl text-[var(--ruf-gold)]"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold uppercase text-xs tracking-widest text-white/50 mb-1">Email Us</h4>
                                    <p class="font-medium">rojgarutsavfoundation@gmail.com</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-16">
                            <h4 class="font-bold uppercase text-xs tracking-widest text-white/50 mb-6">Follow Our Mission</h4>
                            <div class="flex gap-4">
                                <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-[var(--ruf-gold)] hover:text-[var(--ruf-red)] transition duration-300">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-[var(--ruf-gold)] hover:text-[var(--ruf-red)] transition duration-300">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-[var(--ruf-gold)] hover:text-[var(--ruf-red)] transition duration-300">
                                    <i class="fa-brands fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7" data-aos="fade-left">
                    <div class="bg-white p-4 md:p-10">
                        <h3 class="heading-font text-3xl font-black text-gray-900 uppercase mb-4">Send a Message</h3>
                        <p class="text-gray-500 mb-10">Fill out the form below and our representative will contact you within 24 hours.</p>
                        
                        <form action="process_contact.php" method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block">Full Name</label>
                                    <input type="text" name="name" class="contact-input" placeholder="John Doe" required>
                                </div>
                                <div>
                                    <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block">Phone Number</label>
                                    <input type="tel" name="phone" class="contact-input" placeholder="+91-0000000000" required>
                                </div>
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block">Email Address</label>
                                <input type="email" name="email" class="contact-input" placeholder="example@mail.com" required>
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block">Subject</label>
                                <select name="subject" class="contact-input">
                                    <option>General Inquiry</option>
                                    <option>Housing Project (2BHK)</option>
                                    <option>Employment (Rojgar)</option>
                                    <option>Welfare/Donation</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block">Your Message</label>
                                <textarea name="message" rows="5" class="contact-input" placeholder="How can we help you?" required></textarea>
                            </div>
                            
                            <button type="submit" class="bg-[var(--ruf-red)] text-white px-12 py-5 rounded-xl font-black uppercase tracking-widest shadow-xl shadow-red-200 hover:scale-105 active:scale-95 transition duration-300">
                                Send Message <i class="fa-solid fa-paper-plane ml-2"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="pb-24 px-6" data-aos="fade-up">
        <div class="container mx-auto">
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3650.6015694297375!2d86.4716!3d23.7997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjPCsDQ3JzU4LjkiTiA4NsKwMjgnMTcuOCJF!5e0!3m2!1sen!2sin!4v1715150000000!5m2!1sen!2sin" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1200, once: true });
    </script>
</body>
</html>