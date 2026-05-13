<?php
/**
 * home-about.php
 * Stylish About Section for Rojgar Utsav Foundation
 * Height: 70vh (Desktop) | Responsive: Auto (Mobile)
 */
?>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --ruf-red: #E70013;
        --ruf-brown: #B97953;
        --ruf-gold: #F9AF2E;
        --soft-bg: #fdfcfb;
    }

    .ruf-about-wrapper {
        position: relative;
        height: 70vh;
        min-height: 600px;
        background-color: var(--soft-bg);
        display: flex;
        align-items: center;
        overflow: hidden;
        padding: 40px 0;
    }

    /* Decorative Background Text */
    .bg-watermark {
        position: absolute;
        font-size: 15vw;
        font-weight: 900;
        color: rgba(0,0,0,0.02);
        top: 50%;
        left: 5%;
        transform: translateY(-50%);
        z-index: 1;
        pointer-events: none;
        font-family: 'Montserrat', sans-serif;
        white-space: nowrap;
    }

    .ruf-container {
        width: 90%;
        max-width: 1250px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1.1fr;
        gap: 60px;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    /* --- Left Side: Stylish Image Stack --- */
    .ruf-image-stack {
        position: relative;
        height: 450px;
    }

    .main-img-container {
        width: 85%;
        height: 100%;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 20px 20px 60px rgba(0,0,0,0.1);
        border: 8px solid #fff;
        position: relative;
        z-index: 2;
    }

    .main-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .main-img-container:hover img {
        transform: scale(1.05);
    }

    /* Decorative Gold Box */
    .deco-box {
        position: absolute;
        top: -20px;
        right: 0;
        width: 60%;
        height: 80%;
        background: linear-gradient(135deg, var(--ruf-gold), var(--ruf-brown));
        border-radius: 20px;
        z-index: 1;
        opacity: 0.2;
    }

    /* Floating Experience Badge */
    .exp-badge {
        position: absolute;
        bottom: 30px;
        right: 0;
        background: var(--ruf-red);
        color: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 15px 30px rgba(231, 0, 19, 0.3);
        z-index: 3;
        text-align: center;
    }

    .exp-badge h3 { font-family: 'Montserrat', sans-serif; font-size: 32px; font-weight: 900; line-height: 1; }
    .exp-badge p { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }

    /* --- Right Side: Modern Typography --- */
    .ruf-about-content {
        padding-left: 20px;
    }

    .ruf-tagline {
        display: inline-block;
        color: var(--ruf-brown);
        font-weight: 800;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 4px;
        margin-bottom: 15px;
        position: relative;
    }

    .ruf-tagline::after {
        content: '';
        position: absolute;
        width: 40px;
        height: 2px;
        background: var(--ruf-red);
        right: -50px;
        top: 50%;
    }

    .ruf-heading {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(30px, 3.5vw, 45px);
        font-weight: 900;
        color: #1a1a1a;
        line-height: 1.1;
        margin-bottom: 25px;
    }

    .ruf-heading span {
        background: linear-gradient(to right, var(--ruf-red), var(--ruf-brown));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .ruf-description {
        font-size: clamp(14px, 1.1vw, 16px);
        color: #555;
        line-height: 1.8;
        margin-bottom: 35px;
        border-left: 3px solid var(--ruf-gold);
        padding-left: 20px;
    }

    /* Feature Grid */
    .ruf-features {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .f-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .f-icon {
        width: 45px;
        height: 45px;
        background: #fff;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--ruf-red);
        font-size: 18px;
        box-shadow: 0 8px 15px rgba(0,0,0,0.05);
        transition: 0.3s;
    }

    .f-item:hover .f-icon {
        background: var(--ruf-red);
        color: #fff;
        transform: translateY(-3px);
    }

    .f-text h5 { font-weight: 700; font-size: 14px; color: #1a1a1a; margin-bottom: 2px; }
    .f-text p { font-size: 11px; color: #777; font-weight: 500; }

    /* --- RESPONSIVENESS --- */
    @media (max-width: 1024px) {
        .ruf-about-wrapper { height: auto; padding: 80px 0; }
        .ruf-container { grid-template-columns: 1fr; text-align: center; }
        .ruf-image-stack { height: 400px; max-width: 500px; margin: 0 auto 50px; }
        .ruf-description { border-left: none; padding-left: 0; }
        .ruf-features { justify-items: center; }
        .f-item { text-align: left; }
    }

    @media (max-width: 600px) {
        .ruf-features { grid-template-columns: 1fr; width: 100%; }
        .ruf-image-stack { height: 320px; }
        .main-img-container { width: 90%; }
        .exp-badge { padding: 15px; bottom: 10px; right: 10px; }
        .exp-badge h3 { font-size: 24px; }
    }
</style>

<section class="ruf-about-wrapper">
    <div class="bg-watermark">ABOUT US</div>
    
    <div class="ruf-container">
        <div class="ruf-image-stack" data-aos="zoom-in-right">
            <div class="deco-box"></div>
            <div class="main-img-container">
                <img src="Assets/home-about.avif" alt="Rojgar Utsav Mission">
            </div>
            
            <div class="exp-badge" data-aos="fade-up" data-aos-delay="400">
                <h3>10+</h3>
                <p>Years of <br> Trust</p>
            </div>
        </div>

        <div class="ruf-about-content">
            <span class="ruf-tagline" data-aos="fade-down">Since 2014</span>
            <h2 class="ruf-heading" data-aos="fade-up" data-aos-delay="100">
                Helping Poor Families <br> Find Their <span>Forever Home</span>
            </h2>
            
            <p class="ruf-description" data-aos="fade-up" data-aos-delay="200">
                As a leading <strong>NGO in Jharkhand</strong> under the Rojgar Utsav Foundation, we believe a home is a basic human right. For over a decade, we have been dedicated to helping the needy and poor families secure their future by providing <strong>quality housing at the lowest rates</strong> in the state.
            </p>

            <div class="ruf-features">
                <div class="f-item" data-aos="fade-right" data-aos-delay="300">
                    <div class="f-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                    <div class="f-text">
                        <h5>Social Welfare</h5>
                        <p>NGO-led mission for the needy.</p>
                    </div>
                </div>

                <div class="f-item" data-aos="fade-right" data-aos-delay="400">
                    <div class="f-icon"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                    <div class="f-text">
                        <h5>Lowest Rates</h5>
                        <p>Best prices across Jharkhand.</p>
                    </div>
                </div>

                <div class="f-item" data-aos="fade-right" data-aos-delay="500">
                    <div class="f-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                    <div class="f-text">
                        <h5>Verified Plots</h5>
                        <p>100% legal & safe investment.</p>
                    </div>
                </div>

                <div class="f-item" data-aos="fade-right" data-aos-delay="600">
                    <div class="f-icon"><i class="fa-solid fa-building-shield"></i></div>
                    <div class="f-text">
                        <h5>10+ Years Trust</h5>
                        <p>A decade of social impact.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>