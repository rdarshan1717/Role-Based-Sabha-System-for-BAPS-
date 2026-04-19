<?php
include("config.php");

$error = "";

// If already logged in
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: dashboard.php");
    } elseif ($_SESSION['user']['role'] == 'attainder') {
        header("Location: attainder.php");
    } elseif ($_SESSION['user']['role'] == 'karyakar') {
        header("Location: view_karyakar.php?id=" . $_SESSION['user']['id']);
    } elseif ($_SESSION['user']['role'] == 'yuvak') {
        header("Location: view_yuvak.php?id=" . $_SESSION['user']['id']);
    }
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mobile = $_POST['uname'];
    $pass   = $_POST['pass'];

    // ✅ SECURE PREPARED STATEMENT
    $stmt = $conn->prepare("SELECT * FROM users WHERE mobile = ?");
    $stmt->bind_param("s", $mobile);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Check password (supports both hashed and legacy plain-text)
        if (password_verify($pass, $user['password']) || $pass === $user['password']) {
            // ✅ STORE FULL USER
            $_SESSION['user'] = $user;

            // ✅ ROLE BASED REDIRECT
            $role = $user['role'];
            if ($role == 'admin') header("Location: dashboard.php");
            elseif ($role == 'attainder') header("Location: attainder.php");
            elseif ($role == 'karyakar') header("Location: view_karyakar.php?id=" . $user['id']);
            elseif ($role == 'yuvak') header("Location: view_yuvak.php?id=" . $user['id']);
            exit();
        } else {
            $error = "Invalid mobile or password!";
        }

    } else {
        $error = "Invalid mobile or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SP Attendance</title>
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQD1zGrB4ekT6DiyxscDtI7rA9S_CsW4BTQqQ&s" type="image/png">
    <link rel="stylesheet" href="css/global.css?v=1.2">
    <link rel="manifest" href="manifest.json" />
    <meta name="theme-color" content="#3736a1">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .login-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: linear-gradient(135deg, #f8fafc 0%, #eaebff 100%);
        }
        .login-card {
            width: 100%;
            max-width: 1000px;
            background: white;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(55, 54, 161, 0.15);
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            overflow: hidden;
            animation: fadeIn 0.8s ease-out;
            min-height: 600px;
        }
        .login-form-side {
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-image-side {
            background: linear-gradient(rgba(55, 54, 161, 0.4), rgba(55, 54, 161, 0.6)), url('https://www.baps.org/Data/Sites/1/Media/GalleryImages/30299/WebImages/2024_06_14_001_Rajkot.jpg') center/cover no-repeat;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            position: relative;
        }
        .login-header-text {
            margin-bottom: 40px;
        }
        .login-header-text h1 {
            font-size: 36px;
            color: var(--primary);
            margin-bottom: 12px;
            font-weight: 800;
        }
        .login-header-text p {
            color: var(--text-muted);
            font-size: 16px;
        }
        .error-box {
            background: #fff1f2;
            color: #be123c;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            border: 1px solid #ffe4e6;
        }
        .jay-swaminarayan {
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
            font-weight: 900;
            color: white;
            text-align: right;
            text-shadow: 0 4px 12px rgba(0,0,0,0.4);
            letter-spacing: -0.5px;
            margin-bottom: 20px;
        }
        
        /* OVERRIDE FOR LOGIN PAGE */
        .input-modern {
            width: 100%;
            padding: 14px 20px;
            border-radius: 16px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            font-size: 16px;
            transition: var(--transition);
        }
        .input-modern:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(55, 54, 161, 0.08);
        }

        @media (max-width: 900px) {
            .login-card {
                grid-template-columns: 1fr;
                max-width: 480px;
                min-height: auto;
            }
            .login-image-side {
                order: -1;
                height: 250px;
                min-height: auto;
                padding: 30px;
            }
            .login-form-side {
                padding: 40px 30px;
            }
            .jay-swaminarayan {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="login-wrapper">
    <div class="login-card">
        <!-- FORM SIDE -->
        <div class="login-form-side">
            <div class="login-header-text">
                <h1>Jay Swaminarayan</h1>
            </div>

            <?php if ($error): ?>
                <div class="error-box"><?= $error ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label style="color: var(--text-dark); margin-bottom: 10px;">Mobile Number</label>
                    <input type="text" name="uname" class="input-modern" placeholder="Enter mobile number" required autofocus>
                </div>
                <div class="form-group">
                    <label style="color: var(--text-dark); margin-bottom: 10px;">Password</label>
                    <input type="password" name="pass" class="input-modern" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-modern" style="width: 100%; margin-top: 16px; height: 56px; font-size: 17px; border-radius: 16px;">
                    Sign In
                </button>
            </form>

            <div style="margin-top: 40px; text-align: center; display: flex; flex-direction: column; gap: 12px;">
                <p style="font-size: 14px; color: var(--text-muted);">
                    Need help? Contact system administrator.
                </p>
                <a href="index.php" style="color: var(--primary); font-weight: 700; text-decoration: none; font-size: 15px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <i class="fas fa-arrow-left"></i> Back to Landing Page
                </a>
            </div>
        </div>

        <!-- IMAGE SIDE -->
        <div class="login-image-side">
            <div class="jay-swaminarayan">
                Jay Swaminarayan
            </div>
        </div>
    </div>
</div>

</body>
</html>
