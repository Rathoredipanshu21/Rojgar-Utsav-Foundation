<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control Center | Rojgar Utsav Foundation</title>
    <link rel="icon" type="image/png" href="../Assets/logo.jpeg">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-red: #E70013;
            --muted-brown: #B97953;
            --accent-gold: #F9AF2E;
            --dark-sidebar: #1d1d1f;
        }

        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }

        .sidebar {
            background: var(--dark-sidebar);
            height: 100vh;
            display: flex;
            flex-direction: column;
            box-shadow: 5px 0 20px rgba(0,0,0,0.1);
        }

        .logo-box { padding: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.05); background: #111; }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #999;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s;
            margin: 4px 10px;
            border-radius: 8px;
        }

        .sidebar-link:hover { color: #fff; background: rgba(231, 0, 19, 0.1); }
        .sidebar-link.active { background: var(--primary-red); color: #fff; font-weight: 600; }
        
        .sidebar-link i { width: 28px; font-size: 1.1rem; }

        .nav-label {
            font-size: 10px;
            text-transform: uppercase;
            color: #555;
            padding: 20px 25px 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .glass-header { background: #fff; border-bottom: 1px solid #ddd; }
        .top-accent { height: 4px; background: linear-gradient(90deg, var(--primary-red), var(--muted-brown), var(--accent-gold)); }

        .user-pill {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            padding: 15px;
            margin: 10px;
            border-radius: 12px;
        }

        @media (max-width: 768px) {
            .sidebar { position: fixed; left: -100%; z-index: 100; width: 260px; transition: 0.3s; }
            .sidebar.active { left: 0; }
        }
    </style>
</head>
<body class="overflow-hidden">

    <div id="overlay" class="fixed inset-0 bg-black/50 z-[90] hidden backdrop-blur-sm"></div>

    <div class="flex h-screen">
        <aside id="sidebar" class="sidebar w-64 flex-shrink-0">
            <div class="logo-box">
                <div class="flex items-center gap-3">
                    <img src="../Assets/logo.jpeg" alt="Logo" class="w-10 h-10 rounded">
                    <div>
                        <h1 class="text-white font-extrabold text-sm leading-none tracking-tight">ROJGAR UTSAV</h1>
                        <span class="text-[var(--accent-gold)] text-[8px] font-bold uppercase tracking-widest">Management</span>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav flex-grow overflow-y-auto mt-4">
                <div class="nav-label">Core Console</div>
                <a href="dashboard.php" class="sidebar-link active" target="content-frame">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>

                <div class="nav-label">Content Management</div>
                <a href="manage_hero.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-images"></i> Hero Banners
                </a>
                <a href="manage_services.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-hand-holding-heart"></i> Services
                </a>
                <a href="manage_gallery.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-photo-film"></i> Media Gallery
                </a>

                <div class="nav-label">User Interactions</div>
                <a href="manage_enquiries.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-envelope-open-text"></i> Contact Leads
                </a>
                <a href="manage_registrations.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-user-plus"></i> Online Registrations
                </a>

                <div class="nav-label">Settings</div>
                <a href="change-password.php" class="sidebar-link" target="content-frame">
                    <i class="fa-solid fa-user-lock"></i> Security
                </a>
            </nav>

            <div class="user-pill">
                <div class="flex items-center gap-3">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=E70013&color=fff" class="w-10 h-10 rounded-lg">
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-white">System Admin</p>
                        <a href="logout.php" class="text-[9px] text-[var(--accent-gold)] font-bold uppercase hover:text-white transition">
                            <i class="fa-solid fa-power-off"></i> Sign Out
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <div class="top-accent"></div>
            <header class="glass-header h-16 flex items-center justify-between px-6">
                <div class="flex items-center gap-4">
                    <button id="menu-toggle" class="md:hidden text-gray-600"><i class="fa-solid fa-bars-staggered"></i></button>
                    <h2 id="page-title" class="font-extrabold text-[var(--dark-sidebar)] text-lg">Foundation Dashboard</h2>
                </div>
                <div class="flex items-center gap-4">
                    <a href="../index.php" target="_blank" class="text-[10px] font-bold text-[var(--primary-red)] border border-[var(--primary-red)] px-3 py-1.5 rounded hover:bg-[var(--primary-red)] hover:text-white transition uppercase">Visit Site</a>
                    <button onclick="document.documentElement.requestFullscreen()" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-expand"></i></button>
                </div>
            </header>
            <main class="flex-1 relative">
                <iframe id="content-frame" name="content-frame" src="dashboard.php" class="w-full h-full border-none"></iframe>
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menu-toggle');
        const links = document.querySelectorAll('.sidebar-link');
        const pageTitle = document.getElementById('page-title');

        menuToggle.addEventListener('click', () => { sidebar.classList.toggle('active'); overlay.classList.toggle('hidden'); });
        overlay.addEventListener('click', () => { sidebar.classList.remove('active'); overlay.classList.add('hidden'); });

        links.forEach(link => {
            link.addEventListener('click', function() {
                links.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                pageTitle.textContent = this.textContent.trim();
                if(window.innerWidth < 768) { sidebar.classList.remove('active'); overlay.classList.add('hidden'); }
            });
        });
    </script>
</body>
</html>