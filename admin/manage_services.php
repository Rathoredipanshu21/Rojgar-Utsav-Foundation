<?php
include '../config/db.php';
$msg = ""; $error = "";

// Handle Upload
if (isset($_POST['add_service'])) {
    $name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $short = mysqli_real_escape_string($conn, $_POST['short_desc']);
    $long = mysqli_real_escape_string($conn, $_POST['long_desc']);
    $spec = mysqli_real_escape_string($conn, $_POST['key_speciality']);
    $ben = mysqli_real_escape_string($conn, $_POST['benefits']);
    $feat = mysqli_real_escape_string($conn, $_POST['key_features']);
    
    $target_dir = "../uploads/service/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
    
    if (!empty($_FILES["images"]["name"][0])) {
        $file_name = "svc_" . time() . "_" . $_FILES["images"]["name"][0];
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["images"]["tmp_name"][0], $target_file)) {
            $sql = "INSERT INTO services (service_name, short_desc, long_desc, key_speciality, benefits, key_features, image_path) VALUES ('$name', '$short', '$long', '$spec', '$ben', '$feat', '$file_name')";
            if(mysqli_query($conn, $sql)) { $msg = "Success: Service is now live on the portal!"; }
            else { $error = "Database Error: " . mysqli_error($conn); }
        } else { $error = "Failed to move primary file."; }
    } else { $error = "Primary Image Required."; }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = mysqli_query($conn, "SELECT image_path FROM services WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        if(file_exists("../uploads/service/" . $row['image_path'])){
            unlink("../uploads/service/" . $row['image_path']);
        }
        mysqli_query($conn, "DELETE FROM services WHERE id=$id");
        $msg = "Service successfully removed.";
    }
}

$services = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Portfolio | Rojgar Utsav Foundation</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root { 
            --ruf-red: #E70013; 
            --ruf-brown: #B97953; 
            --ruf-gold: #F9AF2E; 
            --ruf-dark: #2D3436;
        }
        
        body { 
            background: #f8f9fa; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: var(--ruf-dark);
        }

        .navbar-brand-custom {
            font-weight: 800;
            letter-spacing: -1px;
            text-transform: uppercase;
        }

        .btn-ruf {
            background-color: var(--ruf-red);
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 700;
            border: none;
            transition: all 0.3s;
        }

        .btn-ruf:hover {
            background-color: #c50011;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(231, 0, 19, 0.2);
            color: white;
        }

        .service-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .card-img-wrapper {
            height: 220px;
            position: relative;
            overflow: hidden;
        }

        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .service-card:hover .card-img-top {
            transform: scale(1.1);
        }

        .delete-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: 0.3s;
        }

        .service-card:hover .delete-overlay {
            opacity: 1;
        }

        .form-control, .form-control:focus {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            background-color: #fdfdfd;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            color: var(--ruf-brown);
            margin-bottom: 8px;
        }

        .modal-content {
            border: none;
            border-radius: 30px;
            border-top: 8px solid var(--ruf-red);
        }

        .input-group-text {
            background: white;
            border-radius: 12px 0 0 12px;
            color: var(--ruf-brown);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-light bg-white border-bottom py-3 mb-5">
        <div class="container">
            <div data-aos="fade-right">
                <span class="navbar-brand-custom fs-3">Portfolio <span style="color: var(--ruf-red);">Operations</span></span>
                <div class="small fw-bold text-muted text-uppercase tracking-wider">Rojgar Utsav Foundation</div>
            </div>
            <button class="btn btn-ruf" data-bs-toggle="modal" data-bs-target="#addServiceModal" data-aos="fade-left">
                <i class="fa-solid fa-plus-circle me-2"></i> Launch Service
            </button>
        </div>
    </nav>

    <div class="container">
        <?php if($msg): ?> 
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                <i class="fa-solid fa-check-circle me-2"></i> <?= $msg ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div> 
        <?php endif; ?>

        <?php if($error): ?> 
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div> 
        <?php endif; ?>

        <div class="row g-4">
            <?php $delay=100; while($row = mysqli_fetch_assoc($services)): ?>
            <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $delay; $delay+=50; ?>">
                <div class="card service-card h-100">
                    <div class="card-img-wrapper">
                        <img src="../uploads/service/<?= $row['image_path'] ?>" class="card-img-top" alt="Service">
                        <div class="delete-overlay">
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-lg rounded-circle shadow" onclick="return confirm('Remove this service permanently?')">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="badge bg-light text-dark mb-2 border">Active Project</div>
                        <h5 class="card-title fw-bolder text-uppercase mb-2" style="color: var(--ruf-dark);"><?= $row['service_name'] ?></h5>
                        <p class="card-text text-muted small" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= $row['short_desc'] ?>
                        </p>
                    </div>
                    <div class="card-footer bg-white border-0 px-4 pb-4">
                        <div style="height: 4px; width: 50px; background: var(--ruf-brown); border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="modal fade" id="addServiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 px-4 pt-4">
                    <div>
                        <h3 class="modal-title fw-black text-uppercase">Define New <span style="color: var(--ruf-red);">Service</span></h3>
                        <p class="text-muted small mb-0">Populate technical and creative parameters for website display.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">Service Title</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-tag"></i></span>
                                    <input type="text" name="service_name" class="form-control" placeholder="e.g. Skill Development" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Primary Cover Image</label>
                                <input type="file" name="images[]" class="form-control" accept="image/*" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Marketing Punchline (Short Desc)</label>
                                <textarea name="short_desc" class="form-control" rows="2" placeholder="Brief summary for card display..." required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Detailed Content (Long Desc)</label>
                                <textarea name="long_desc" class="form-control" rows="4" placeholder="Deep dive into the service offerings..." required></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Key Specialities</label>
                                <textarea name="key_speciality" class="form-control" rows="3" placeholder="What makes it unique?" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Main Benefits</label>
                                <textarea name="benefits" class="form-control" rows="3" placeholder="End result for the candidate..." required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Core Features</label>
                                <textarea name="key_features" class="form-control" rows="3" placeholder="Technical components..." required></textarea>
                            </div>

                            <div class="col-12 mt-5">
                                <button type="submit" name="add_service" class="btn btn-ruf w-100 py-3 fs-5">
                                    <i class="fa-solid fa-globe me-2"></i> Publish to Rojgar Utsav Portal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ 
            duration: 800, 
            once: true,
            easing: 'ease-in-out'
        });
    </script>
</body>
</html>