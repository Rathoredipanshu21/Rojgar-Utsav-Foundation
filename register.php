<?php
include 'config/db.php';
$msg = ""; $error = "";

if (isset($_POST['submit_registration'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $fm_name = mysqli_real_escape_string($conn, $_POST['fm_name']);
    $village = mysqli_real_escape_string($conn, $_POST['village']);
    $post = mysqli_real_escape_string($conn, $_POST['post']);
    $ps = mysqli_real_escape_string($conn, $_POST['ps']);
    $pin = mysqli_real_escape_string($conn, $_POST['pin']);
    $dist = mysqli_real_escape_string($conn, $_POST['dist']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $aadhar = mysqli_real_escape_string($conn, $_POST['aadhar']);
    $fee = mysqli_real_escape_string($conn, $_POST['fee']);
    $sqft = mysqli_real_escape_string($conn, $_POST['sqft']);
    $intro_name = mysqli_real_escape_string($conn, $_POST['intro_name']);
    $intro_mob = mysqli_real_escape_string($conn, $_POST['intro_mob']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);

    $target_dir = "uploads/register/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

    $photo_name = "";
    if (!empty($_FILES["photo"]["name"])) {
        $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir . $photo_name);
    }

    $sql = "INSERT INTO registrations (candidate_name, fm_name, village, post_office, police_station, pin_code, district, state, mobile_no, aadhar_no, reg_fee, square_ft, introducer_name, introducer_mobile, code_no, photo_path) 
            VALUES ('$name', '$fm_name', '$village', '$post', '$ps', '$pin', '$dist', '$state', '$mobile', '$aadhar', '$fee', '$sqft', '$intro_name', '$intro_mob', '$code', '$photo_name')";

    if (mysqli_query($conn, $sql)) {
        $msg = "Form submitted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | SKY PARK SOCIETY</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --ruf-red: #E70013; }
        body { background: #f4f4f4; font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        .reg-header { background: var(--ruf-red); color: white; padding: 20px; text-align: center; }
        .form-input { width: 100%; border-bottom: 1px solid #999; padding: 5px 0; outline: none; background: transparent; font-size: 14px; }
        .label-text { font-size: 13px; font-weight: 800; color: #333; white-space: nowrap; }
        
        /* Mobile specific spacing */
        @media (max-width: 768px) {
            .input-row { flex-direction: column; align-items: flex-start; gap: 4px; }
            .form-input { border-bottom: 1.5px solid #ccc; padding-bottom: 8px; }
        }
    </style>
</head>
<body>

<div class="container mx-auto px-2 md:px-4 py-6 md:py-10 max-w-5xl">
    <?php if($msg): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" data-aos="fade-down"><?= $msg ?></div>
    <?php endif; ?>

    <div class="bg-white shadow-2xl rounded-xl overflow-hidden border border-gray-200" data-aos="zoom-in">
        <div class="reg-header flex flex-col md:flex-row items-center justify-between gap-6 px-4 md:px-10 py-8">
            <img src="Assets/logo.jpeg" alt="RUF Logo" class="w-20 h-20 md:w-24 md:h-24 rounded-full border-4 border-white shadow-lg">
            <div class="text-center flex-grow">
                <h1 class="text-3xl md:text-5xl font-black uppercase tracking-tighter">SKY PARK SOCIETY</h1>
                <p class="text-md md:text-lg font-bold">Thr. by: ROJGAR UTSAV FOUNDATION</p>
                <div class="mt-2 text-[9px] md:text-[10px] opacity-90 leading-tight">
                    <p>H.O. Balaji Petrol Pump, Baliapur Road, Near Bhadani Medical, 5th Floor, Dhanbad</p>
                    <p>Web: www.rojgarutsavfoundation.com | E-mail: rojgarutsavfoundation@gmail.com</p>
                    <p class="font-bold mt-1">License No. : UDYAM-JH04-005226</p>
                </div>
            </div>
            <div class="text-center md:text-right text-xs font-bold space-y-1">
                <p><i class="fa-solid fa-phone"></i> 9006657926</p>
                <p><i class="fa-brands fa-whatsapp text-green-400"></i> 9006884099</p>
            </div>
        </div>

        <div class="p-5 md:p-12">
            <div class="flex flex-col sm:flex-row justify-between items-center mb-10 gap-4">
                <div class="bg-red-700 text-white px-8 py-2 rounded-full font-black text-sm uppercase italic">Registration Form</div>
                <div class="text-sm font-bold text-gray-400 uppercase">Date: <?= date('d/m/Y') ?></div>
            </div>

            <form method="POST" enctype="multipart/form-data" class="space-y-8">
                <div class="flex flex-col-reverse md:flex-row gap-10">
                    <div class="flex-grow space-y-6">
                        <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                            <span class="label-text">NAME:</span>
                            <input type="text" name="name" class="form-input" required>
                        </div>
                        <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                            <span class="label-text">F/M NAME:</span>
                            <input type="text" name="fm_name" class="form-input" required>
                        </div>
                        <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                            <span class="label-text">VILLAGE:</span>
                            <input type="text" name="village" class="form-input">
                        </div>
                    </div>
                    <div class="w-full md:w-40 flex justify-center">
                        <div class="w-40 h-48 border-2 border-dashed border-gray-300 flex flex-col items-center justify-center text-center p-2 rounded-xl bg-gray-50">
                            <input type="file" name="photo" class="text-[10px] w-full" required>
                            <i class="fa-solid fa-camera text-gray-300 text-2xl mt-2"></i>
                            <p class="text-[9px] text-gray-400 mt-2 uppercase font-bold">Attach Photo</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">POST:</span>
                        <input type="text" name="post" class="form-input">
                    </div>
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">PS:</span>
                        <input type="text" name="ps" class="form-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">PIN:</span>
                        <input type="text" name="pin" class="form-input">
                    </div>
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">DIST:</span>
                        <input type="text" name="dist" class="form-input">
                    </div>
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">STATE:</span>
                        <input type="text" name="state" class="form-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">MOBILE NO.:</span>
                        <input type="text" name="mobile" class="form-input" required>
                    </div>
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">AADHAR:</span>
                        <input type="text" name="aadhar" class="form-input" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">REGISTRATION FEE RS.:</span>
                        <input type="number" name="fee" class="form-input">
                    </div>
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">Sq. Ft.:</span>
                        <input type="text" name="sqft" class="form-input">
                    </div>
                </div>

                <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                    <span class="label-text">INTRODUCER NAME:</span>
                    <input type="text" name="intro_name" class="form-input">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">INTRODUCER MOBILE:</span>
                        <input type="text" name="intro_mob" class="form-input">
                    </div>
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4 input-row">
                        <span class="label-text">CODE NO.:</span>
                        <input type="text" name="code" class="form-input">
                    </div>
                </div>

                <div class="pt-10 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-10">
                    <div class="text-center border-t-2 border-gray-800 w-full md:w-48 pt-2 label-text uppercase">Candidate Sign</div>
                    <button type="submit" name="submit_registration" class="w-full md:w-auto bg-gray-900 text-white px-12 py-4 rounded-xl font-black uppercase hover:bg-red-600 transition shadow-xl transform hover:-translate-y-1">Confirm Registration</button>
                    <div class="text-center border-t-2 border-gray-800 w-full md:w-48 pt-2 label-text uppercase">Director Sign</div>
                </div>
            </form>

            <div class="mt-12 text-[11px] font-bold text-center border-2 border-red-200 p-5 rounded-xl bg-red-50 text-red-700">
                नोट: आप किसी भी व्यक्ति से पैसे का नगद लेन-देन करते हैं तो इसका जिम्मेदार आप स्वयं होंगे संस्था नहीं होगी।
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>