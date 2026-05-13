<?php
include 'config/db.php';

if(!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM services WHERE id = $id");
$svc = mysqli_fetch_assoc($res);

if(!$svc) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $svc['service_name'] ?> | Rojgar Utsav Foundation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --p-red: #E70013; --m-brown: #B97953; --a-gold: #F9AF2E; }
        body { font-family: 'Poppins', sans-serif; background: #fff; }
        
        .detail-hero {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('uploads/service/<?= $svc['image_path'] ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
        }

        .content-card {
            background: #fff;
            border-radius: 30px;
            margin-top: -100px;
            box-shadow: 0 40px 100px rgba(0,0,0,0.08);
            padding: 60px;
            position: relative;
            z-index: 10;
        }

        .spec-box {
            background: #f8fafc;
            border-left: 5px solid var(--p-red);
            padding: 30px;
            border-radius: 15px;
        }

        .icon-bullet {
            width: 40px;
            height: 40px;
            background: var(--p-red);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        @media (max-width: 768px) {
            .content-card { padding: 30px; margin-top: -50px; border-radius: 20px; }
            .detail-hero { height: 40vh; }
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

    <section class="detail-hero">
        <div class="px-6" data-aos="zoom-out">
            <h4 class="text-[var(--a-gold)] font-bold tracking-[5px] uppercase text-xs mb-4">Official Service Page</h4>
            <h1 class="text-4xl md:text-6xl font-black uppercase max-w-4xl mx-auto leading-tight"><?= $svc['service_name'] ?></h1>
        </div>
    </section>

    <main class="container mx-auto px-6 pb-20">
        <div class="content-card">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <div class="lg:col-span-8">
                    <div class="mb-10" data-aos="fade-up">
                        <h3 class="text-2xl font-black text-[#1a1a1f] uppercase mb-6 flex items-center gap-3">
                            <i class="fa-solid fa-circle-info text-[var(--p-red)]"></i> About this Service
                        </h3>
                        <p class="text-gray-600 leading-loose text-lg"><?= nl2br(htmlspecialchars($svc['long_desc'])) ?></p>
                    </div>

                    <div class="spec-box mb-10" data-aos="fade-up">
                        <h4 class="font-bold text-[var(--p-red)] uppercase text-sm tracking-widest mb-3">Key Speciality</h4>
                        <p class="text-gray-700 font-semibold italic text-lg">"<?= htmlspecialchars($svc['key_speciality']) ?>"</p>
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-8">
                    <div class="bg-gray-50 p-8 rounded-2xl border" data-aos="fade-left">
                        <h4 class="font-black text-gray-800 uppercase mb-6 flex items-center gap-2">
                            <i class="fa-solid fa-star text-[var(--a-gold)]"></i> Key Features
                        </h4>
                        <ul class="space-y-4">
                            <?php $feats = explode("\n", $svc['key_features']); foreach($feats as $f): if(trim($f)): ?>
                                <li class="flex items-start gap-3 text-sm text-gray-600 font-medium">
                                    <span class="text-[var(--p-red)] mt-1"><i class="fa-solid fa-check-double"></i></span>
                                    <?= htmlspecialchars($f) ?>
                                </li>
                            <?php endif; endforeach; ?>
                        </ul>
                    </div>

                    <div class="bg-[#1d1d1f] p-8 rounded-2xl text-white shadow-xl" data-aos="fade-left" data-aos-delay="200">
                        <h4 class="font-black uppercase mb-6 flex items-center gap-2">
                            <i class="fa-solid fa-award text-[var(--a-gold)]"></i> Core Benefits
                        </h4>
                        <div class="space-y-4">
                            <?php $bens = explode("\n", $svc['benefits']); foreach($bens as $b): if(trim($b)): ?>
                                <div class="flex items-center gap-4">
                                    <div class="icon-bullet"><i class="fa-solid fa-plus text-xs"></i></div>
                                    <span class="text-sm font-medium text-gray-300"><?= htmlspecialchars($b) ?></span>
                                </div>
                            <?php endif; endforeach; ?>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-20 pt-10 border-t flex flex-col md:flex-row items-center justify-between gap-8" data-aos="fade-up">
                <div>
                    <h5 class="text-xl font-bold text-gray-800">Interested in this Service?</h5>
                    <p class="text-gray-500">Contact our foundation helpdesk for immediate assistance.</p>
                </div>
                <div class="flex gap-4">
                    <a href="contact.php" class="bg-[var(--p-red)] text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:brightness-110 transition uppercase text-sm">Consultation</a>
                    <a href="tel:+919006657926" class="bg-[var(--m-brown)] text-white p-4 rounded-xl shadow-lg"><i class="fa-solid fa-phone"></i></a>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>