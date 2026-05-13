<?php
include 'config/db.php';

// Fetch banners
$query = "SELECT * FROM hero_banners ORDER BY id DESC";
$hero_query = mysqli_query($conn, $query);
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --primary-red: #E70013;
        --muted-brown: #B97953;
        --accent-gold: #F9AF2E;
    }

    .hero-swiper { width: 100%; height: 80vh; background: #111; }
    .hero-slide { position: relative; display: flex; align-items: center; height: 80vh; overflow: hidden; background-color: #000; }

    .hero-overlay { 
        position: absolute; 
        inset: 0; 
        background: linear-gradient(90deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 60%, transparent 100%); 
        z-index: 2;
    }

    .hero-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 1;
    }

    .hero-content-box { position: relative; z-index: 10; color: white; padding: 0 6%; }

    .hero-title {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(2.2rem, 6vw, 4rem);
        line-height: 1.1;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .hero-desc {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(1rem, 2vw, 1.15rem);
        color: rgba(255, 255, 255, 0.9);
        max-width: 650px;
        margin-bottom: 35px;
        border-left: 4px solid var(--accent-gold);
        padding-left: 20px;
    }

    .btn-hero {
        padding: 16px 38px;
        border-radius: 4px;
        font-weight: 700;
        text-transform: uppercase;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .btn-red { background: var(--primary-red); color: white; border: 2px solid var(--primary-red); }
    .btn-red:hover { background: transparent; transform: translateY(-3px); }

    .btn-outline { border: 2px solid white; color: white; margin-left: 15px; }
    .btn-outline:hover { background: white; color: var(--primary-red); }

    .swiper-pagination-bullet { background: #fff !important; opacity: 0.5; }
    .swiper-pagination-bullet-active { background: var(--accent-gold) !important; opacity: 1; width: 30px !important; border-radius: 5px !important; }
</style>

<div class="swiper hero-swiper">
    <div class="swiper-wrapper">
        <?php 
        if($hero_query && mysqli_num_rows($hero_query) > 0): 
            while($row = mysqli_fetch_assoc($hero_query)):
                $img_path = "uploads/hero/" . $row['image_path'];
        ?>
            <div class="swiper-slide hero-slide">
                <img src="<?= $img_path ?>" class="hero-img" alt="Banner Image">
                <div class="hero-overlay"></div>
                
                <div class="hero-content-box">
                    <div class="max-w-4xl">
                        <span data-aos="fade-down" class="text-[var(--accent-gold)] font-bold tracking-[5px] uppercase mb-4 block text-sm">
                            Rojgar Utsav Foundation
                        </span>
                        <h2 data-aos="fade-right" data-aos-delay="100" class="hero-title">
                            <?= htmlspecialchars($row['heading']) ?>
                        </h2>
                        <p data-aos="fade-right" data-aos-delay="200" class="hero-desc">
                            <?= htmlspecialchars($row['subtext']) ?>
                        </p>
                        <div data-aos="fade-up" data-aos-delay="400" class="flex flex-wrap gap-4">
                            <a href="register.php" class="btn-hero btn-red">Explore Plots <i class="fa-solid fa-arrow-right"></i></a>
                            <a href="contact.php" class="btn-hero btn-outline">Consult Now</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
            endwhile; 
        else: 
        ?>
            <div class="swiper-slide hero-slide" style="background: linear-gradient(45deg, #1a1a1a, #E70013);">
                <div class="hero-content-box text-center w-full">
                    <h2 class="hero-title">Your Future Home Awaits</h2>
                    <p class="hero-desc mx-auto border-none">Providing Trusted Real Estate & Social Welfare Solutions in Dhanbad.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div class="swiper-pagination"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        AOS.init({ duration: 1000, once: true });
        new Swiper('.hero-swiper', {
            loop: true,
            effect: 'fade',
            speed: 1000,
            autoplay: { delay: 6000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
        });
    });
</script>