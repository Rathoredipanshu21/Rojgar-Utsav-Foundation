<?php
session_start();

$error = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../config/db.php'; 

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT password FROM admin WHERE username = ?"; 
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if ($password === $row['password']) {
                $_SESSION['admin'] = $username;
                header("Location: index.php");
                exit(); 
            } else {
                $error = "Invalid identity or access key.";
            }
        } else {
            $error = "Invalid identity or access key.";
        }
        $stmt->close();
    } else {
        $error = "System error. Please try again later.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Rojgar Utsav Foundation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-red: #E70013;
            --muted-brown: #B97953;
            --accent-gold: #F9AF2E;
            --dark-bg: #1a1a1a;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark-bg);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background: linear-gradient(135deg, #2c0004 0%, #1a1a1a 100%);
        }

        .main-container { width: 100%; max-width: 420px; }

        .header { text-align: center; margin-bottom: 35px; }
        .header img { width: 80px; margin-bottom: 15px; border-radius: 12px; }
        .header h1 { font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 800; color: #fff; text-transform: uppercase; letter-spacing: -0.5px; }
        .header h1 span { color: var(--primary-red); }
        .header p { font-size: 10px; color: var(--accent-gold); text-transform: uppercase; letter-spacing: 2px; font-weight: 700; margin-top: 5px; }

        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }

        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 11px; font-weight: 700; color: #aaa; margin-bottom: 8px; text-transform: uppercase; }

        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--muted-brown); }
        .input-wrapper input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 1.5px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            background: rgba(0, 0, 0, 0.3);
            color: #fff;
            transition: 0.3s;
        }
        .input-wrapper input:focus { outline: none; border-color: var(--primary-red); background: rgba(0, 0, 0, 0.5); }

        .login-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: var(--primary-red);
            color: white;
            font-weight: 800;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }
        .login-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(231, 0, 19, 0.3); }

        .error-toast {
            background: rgba(231, 0, 19, 0.1);
            color: #ff8a8a;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            text-align: center;
            margin-top: 20px;
            border: 1px solid var(--primary-red);
        }

        .footer-link { text-align: center; margin-top: 30px; }
        .footer-link a { color: #888; text-decoration: none; font-size: 12px; transition: 0.3s; }
        .footer-link a:hover { color: #fff; }
    </style>
</head>
<body>
    <div class="main-container">
        <header class="header">
            <img src="../Assets/logo.jpeg" alt="Logo">
            <h1>ROJGAR <span>UTSAV</span></h1>
            <p>Admin Control Portal</p>
        </header>

        <div class="login-card">
            <form method="post">
                <div class="input-group">
                    <label>Admin Username</label>
                    <div class="input-wrapper">
                        <input type="text" name="username" placeholder="Username" required>
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>
                <div class="input-group">
                    <label>Access Key</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" placeholder="••••••••" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>
                <button type="submit" class="login-btn">Authenticate</button>
                <?php if (!empty($error)): ?>
                    <div class="error-toast"><i class="fas fa-circle-exclamation mr-2"></i> <?php echo $error; ?></div>
                <?php endif; ?>
            </form>
        </div>
        <div class="footer-link"><a href="../index.php"><i class="fas fa-arrow-left mr-2"></i> Back to Website</a></div>
    </div>
</body>
</html>