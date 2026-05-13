<?php
include '../config/db.php';

// Handle Upload
if (isset($_POST['add_hero'])) {
    $heading = mysqli_real_escape_string($conn, $_POST['heading']);
    $subtext = mysqli_real_escape_string($conn, $_POST['subtext']);
    $target_dir = "../uploads/hero/";
    
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
    
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $file_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO hero_banners (heading, subtext, image_path) VALUES ('$heading', '$subtext', '$file_name')";
            mysqli_query($conn, $sql);
            $msg = "Success: Banner live now!";
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = mysqli_query($conn, "SELECT image_path FROM hero_banners WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        unlink("../uploads/hero/" . $row['image_path']);
        mysqli_query($conn, "DELETE FROM hero_banners WHERE id=$id");
    }
}

$banners = mysqli_query($conn, "SELECT * FROM hero_banners ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hero Manager | Rojgar Utsav</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root { --red: #E70013; --brown: #B97953; --gold: #F9AF2E; }
        body { background: #fdfdfd; font-family: 'Poppins', sans-serif; }
        .brand-border { border-top: 5px solid var(--red); }
    </style>
</head>
<body class="p-6">
    <div class="max-w-6xl mx-auto">
        <header class="flex justify-between items-center mb-12">
            <div>
                <h1 class="text-3xl font-black text-[#1d1d1f]">Hero Slider <span class="text-[var(--red)]">Manager</span></h1>
                <p class="text-[var(--brown)] text-xs font-bold uppercase tracking-widest mt-1">Website Operation Portal</p>
            </div>
            <button onclick="document.getElementById('modal').classList.remove('hidden')" class="bg-[var(--red)] text-white px-6 py-3 rounded shadow-lg hover:opacity-90 transition">
                <i class="fa-solid fa-plus mr-2"></i> Add Slide
            </button>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while($row = mysqli_fetch_assoc($banners)): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden brand-border group">
                <div class="relative h-48">
                    <img src="../uploads/hero/<?php echo $row['image_path']; ?>" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <a href="?delete=<?php echo $row['id']; ?>" class="bg-red-600 text-white p-3 rounded-full" onclick="return confirm('Remove this slide?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-gray-800 uppercase text-sm truncate"><?php echo $row['heading']; ?></h3>
                    <p class="text-gray-500 text-xs mt-2 line-clamp-2"><?php echo $row['subtext']; ?></p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg w-full max-w-md overflow-hidden brand-border">
            <form method="POST" enctype="multipart/form-data" class="p-8">
                <div class="flex justify-between mb-6">
                    <h2 class="text-xl font-bold uppercase">Add New Banner</h2>
                    <button type="button" onclick="document.getElementById('modal').classList.add('hidden')"><i class="fa-solid fa-xmark"></i></button>
                </div>
                
                <div class="space-y-4">
                    <input type="text" name="heading" placeholder="Banner Headline" class="w-full p-3 border rounded outline-none focus:border-[var(--red)]" required>
                    <textarea name="subtext" placeholder="Banner Subtext" class="w-full p-3 border rounded outline-none focus:border-[var(--red)]" rows="3" required></textarea>
                    
                    <div class="border-2 border-dashed p-6 text-center rounded bg-gray-50">
                        <input type="file" name="image" class="w-full text-xs" required>
                        <p class="text-[10px] text-gray-400 mt-2">Recommended: 1920x800px</p>
                    </div>
                </div>

                <button type="submit" name="add_hero" class="w-full mt-6 bg-[var(--brown)] text-white py-3 rounded font-bold hover:bg-[var(--red)] transition">Publish Banner</button>
            </form>
        </div>
    </div>
</body>
</html>