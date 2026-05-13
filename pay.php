<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Payment | Rojgar Utsav Foundation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --ruf-red: #E70013; }
        body { background: #fdfdfd; font-family: 'Poppins', sans-serif; overflow: hidden; }
        .gradient-bg { background: linear-gradient(135deg, #E70013 0%, #a5000d 100%); }
    </style>
</head>
<body class="flex flex-col min-h-screen">

    <div class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden border border-gray-100" data-aos="zoom-in">
            <div class="gradient-bg p-8 text-center text-white">
                <img src="Assets/logo.jpeg" alt="Logo" class="w-20 h-20 rounded-full border-4 border-white/20 mx-auto mb-4 shadow-lg">
                <h1 class="text-2xl font-black uppercase tracking-tighter">Secure Payment</h1>
                <p class="text-[10px] uppercase font-bold tracking-widest opacity-80">Rojgar Utsav Foundation</p>
            </div>

            <div class="p-8 text-center">
                <div class="inline-block p-4 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 mb-6">
                    <img src="Assets/qr.png" alt="Payment QR Code" class="w-64 h-64 md:w-72 md:h-72 object-contain mx-auto transition-transform hover:scale-105 duration-300">
                </div>

                <div class="space-y-4">
                    <div class="bg-blue-50 text-blue-700 p-4 rounded-xl text-xs font-bold flex items-center justify-center gap-3">
                        <i class="fa-solid fa-qrcode text-lg"></i>
                        <span>Scan the QR code using any UPI App (GPay, PhonePe, Paytm)</span>
                    </div>
                    
                    <div class="flex justify-center gap-6 mt-6">
                        <i class="fa-brands fa-google-pay text-3xl text-gray-400"></i>
                        <i class="fa-solid fa-mobile-screen-button text-2xl text-gray-400"></i>
                        <i class="fa-brands fa-paypal text-2xl text-gray-400"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 p-4 text-[10px] text-center text-gray-400 border-t border-gray-100">
                <p class="uppercase font-bold tracking-tighter">Unit of Aniket Educational and Welfare Society</p>
                <p class="mt-1">Transaction Security Verified</p>
            </div>
        </div>
    </div>

    <div class="p-4 text-center">
        <a href="index.php" class="text-xs font-black text-gray-400 uppercase hover:text-red-600 transition tracking-widest">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Main Portal
        </a>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 1000, once: true });</script>
</body>
</html>