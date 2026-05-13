<?php 
include('config/db.php'); 
include('navbar.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impact Gallery | Rojgar Utsav Foundation</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --ruf-red: #E70013;
            --ruf-brown: #B97953;
            --ruf-gold: #F9AF2E;
            --ruf-bg: #fffcfb;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--ruf-bg); overflow-x: hidden; }

        /* --- HERO --- */
        .rl-gal-hero {
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('Assets/about_ruf.jpg') center/cover fixed;
            display: flex; align-items: center; justify-content: center; text-align: center; color: white;
        }
        .rl-gal-hero h1 { font-family: 'Montserrat', sans-serif; font-size: clamp(2rem, 5vw, 4rem); letter-spacing: 2px; text-transform: uppercase; font-weight: 900; }
        .rl-gal-hero span { color: var(--ruf-red); }

        /* --- INTRO --- */
        .rl-gal-intro { padding: 80px 10% 40px; text-align: center; }
        .rl-gal-intro h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2.5rem;
            color: var(--ruf-brown);
            margin-bottom: 20px;
            font-weight: 800;
        }
        .rl-gal-intro p {
            max-width: 800px;
            margin: 0 auto;
            color: #666;
            line-height: 1.8;
            font-size: 1.1rem;
        }
        .rl-gal-intro .rl-accent-line {
            width: 80px;
            height: 4px;
            background: var(--ruf-gold);
            margin: 25px auto;
            border-radius: 10px;
        }

        /* --- GALLERY GRID --- */
        .rl-gal-section { padding: 40px 10% 80px; }
        .rl-gal-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }
        .rl-gal-item {
            height: 350px;
            overflow: hidden;
            border-radius: 20px;
            cursor: pointer;
            position: relative;
            box-shadow: 0 15px 30px rgba(0,0,0,0.08);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .rl-gal-item img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.8s ease;
        }
        .rl-gal-item:hover img { transform: scale(1.1); }
        .rl-gal-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(185, 121, 83, 0.5); /* Brown overlay */
            display: flex; align-items: center; justify-content: center;
            opacity: 0; transition: 0.4s;
        }
        .rl-gal-item:hover .rl-gal-overlay { opacity: 1; }
        .rl-gal-overlay i { color: white; font-size: 2.5rem; border: 2px solid white; padding: 15px; border-radius: 50%; }

        /* --- ZOOM MODAL --- */
        #rl-modal {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.95);
            z-index: 9999; display: none;
            padding: 30px; 
            align-items: center; justify-content: center;
        }
        #rl-modal img {
            max-width: 90%; max-height: 85vh;
            border-radius: 10px;
            border: 3px solid var(--ruf-gold);
        }
        .rl-modal-close {
            position: absolute; top: 30px; right: 40px;
            color: white; font-size: 3rem; cursor: pointer;
        }
    </style>
</head>
<body>

    <section class="rl-gal-hero">
        <div data-aos="zoom-out">
            <h1>Our <span>Visual</span> Impact</h1>
            <p style="letter-spacing: 4px; color: var(--ruf-gold); margin-top: 10px; font-weight: 700;">TRANSFORMING LIVES SINCE 2014</p>
        </div>
    </section>

    <section class="rl-gal-intro" data-aos="fade-up">
        <h2>Moments of Change</h2>
        <div class="rl-accent-line"></div>
        <p>
            Explore our journey through Jharkhand. From providing 2BHK homes to organizing skill development workshops and distributing essentials, every photo captures a step toward a better future for our community.
        </p>
    </section>

    <section class="rl-gal-section">
        <div class="rl-gal-grid">
            <?php
            $fetch = mysqli_query($conn, "SELECT * FROM salon_gallery ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($fetch)):
            ?>
            <div class="rl-gal-item" data-aos="fade-up" onclick="openModal('<?php echo $row['image_path']; ?>')">
                <img src="<?php echo $row['image_path']; ?>" alt="Foundation Impact">
                <div class="rl-gal-overlay"><i class="fas fa-expand"></i></div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <div id="rl-modal">
        <span class="rl-modal-close" onclick="closeModal()">&times;</span>
        <img id="rl-modal-img" src="">
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
        const modal = document.getElementById('rl-modal');
        const modalImg = document.getElementById('rl-modal-img');
        function openModal(src) {
            modal.style.display = 'flex';
            modalImg.src = src;
            document.body.style.overflow = 'hidden'; 
        }
        function closeModal() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        window.onclick = function(event) { if (event.target == modal) closeModal(); }
    </script>

</body>
</html>
<?php include('footer.php'); ?>