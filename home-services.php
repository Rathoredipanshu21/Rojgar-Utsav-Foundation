<?php
include 'config/db.php';
// Brand Colors: Red:#E70013, Brown:#B97953, Gold:#F9AF2E
$svc_query = mysqli_query($conn, "SELECT id, service_name, short_desc, image_path FROM services ORDER BY id DESC");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root { 
        --p-red: #E70013; 
        --m-brown: #B97953; 
        --a-gold: #F9AF2E;
        --soft-bg: #f8fafc;
    }

    .svc-section { background-color: var(--soft-bg); overflow: hidden; }

    .section-title {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(2rem, 5vw, 3rem);
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: -1px;
    }

    /* Professional Responsive Grid */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
        padding-top: 40px;
    }

    @media (max-width: 480px) {
        .services-grid { grid-template-columns: 1fr; gap: 20px; }
    }

    .home-svc-box {
        background: #ffffff;
        border-radius: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        border: 1px solid rgba(0,0,0,0.05);
        position: relative;
        text-decoration: none !important;
    }

    .home-svc-box:hover {
        transform: translateY(-12px);
        box-shadow: 0 30px 60px -15px rgba(0,0,0,0.15);
        border-color: var(--p-red);
    }

    .svc-img-wrapper {
        position: relative;
        height: 240px;
        border-radius: 24px 24px 0 0;
        overflow: hidden;
        background: #000; /* Dark background for the transition effect */
    }

    .svc-img-wrapper img {
        width: 100%; height: 100%; object-fit: cover;
        transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        display: block;
    }

    /* --- IMAGE CHANGE FUNCTIONALITY --- */
    /* When hovering, we change the scale, rotation, and apply a high-contrast filter to "change" the look */
    .home-svc-box:hover .svc-img-wrapper img { 
        transform: scale(1.2) rotate(3deg); 
        filter: brightness(0.6) sepia(0.3) saturate(1.5) hue-rotate(-15deg);
    }

    .svc-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(231, 0, 19, 0.7), transparent);
        opacity: 0;
        transition: 0.5s;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }

    .home-svc-box:hover .svc-overlay { opacity: 1; }

    .svc-content-part {
        padding: 30px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        background: white;
        z-index: 3;
        border-radius: 0 0 24px 24px;
    }

    .svc-title-home {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 15px;
        transition: 0.3s;
    }

    .home-svc-box:hover .svc-title-home { color: var(--p-red); }

    .svc-short-desc {
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 25px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .svc-footer {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 15px;
        border-top: 1px dashed #e2e8f0;
    }

    .details-btn {
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--p-red);
    }

    .icon-box {
        width: 40px; height: 40px;
        background: #fff1f2;
        color: var(--p-red);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
    }

    .home-svc-box:hover .icon-box {
        background: var(--p-red);
        color: #fff;
        transform: rotate(360deg);
    }
</style>

<section class="svc-section py-5 py-md-5">
    <div class="container px-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge rounded-pill px-4 py-2 mb-3" style="background: rgba(231,0,19,0.1); color: var(--p-red);">OUR MISSION</span>
            <h2 class="section-title fw-black">Pillars of <span style="color: var(--m-brown);">Growth</span></h2>
            <div class="mx-auto" style="width: 80px; height: 4px; background: var(--p-red); border-radius: 2px;"></div>
        </div>

        <div class="services-grid">
            <?php $delay=100; while($row = mysqli_fetch_assoc($svc_query)): ?>
            <a href="service_details.php?id=<?= $row['id'] ?>" class="home-svc-box" data-aos="fade-up" data-aos-delay="<?= $delay; $delay+=50; ?>">
                <div class="svc-img-wrapper">
                    <img src="uploads/service/<?= $row['image_path'] ?>" alt="<?= $row['service_name'] ?>">
                    <div class="svc-overlay">
                        <i class="fa-solid fa-expand text-white fs-1" data-aos="zoom-in"></i>
                    </div>
                </div>
                
                <div class="svc-content-part">
                    <h3 class="svc-title-home"><?= htmlspecialchars($row['service_name']) ?></h3>
                    <p class="svc-short-desc"><?= htmlspecialchars($row['short_desc']) ?></p>
                    
                    <div class="svc-footer">
                        <span class="details-btn">View Opportunity</span>
                        <div class="icon-box">
                            <i class="fa-solid fa-arrow-right-long"></i>
                        </div>
                    </div>
                </div>
            </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>