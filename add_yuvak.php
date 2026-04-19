<?php 
include 'config.php'; 

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$currentUser = $_SESSION['user'];

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_yuvak'])){
    
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $parent_id = (int)$currentUser['id']; // Auto-assign to the logged-in Karyakar
    $role = 'yuvak';
    
    // Default password for new yuvak
    $password = password_hash('123456', PASSWORD_DEFAULT);

    // ✅ PREPARED STATEMENT FOR CHECK
    $stmt = $conn->prepare("SELECT id FROM users WHERE mobile = ?");
    $stmt->bind_param("s", $mobile);
    $stmt->execute();
    $check = $stmt->get_result();

    if($check->num_rows > 0){
        $error = "This mobile number is already registered.";
    } else {
        // ✅ PREPARED STATEMENT FOR INSERT
        $stmt = $conn->prepare("INSERT INTO users(name, mobile, password, role, parent_id) VALUES(?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $name, $mobile, $password, $role, $parent_id);
        
        if($stmt->execute()){
            $success = "Youth added successfully!";
        } else {
            $error = "System Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Youth - SP Attendance</title>
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQD1zGrB4ekT6DiyxscDtI7rA9S_CsW4BTQqQ&s" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="css/global.css">
    <link rel="manifest" href="manifest.json" />
    <meta name="theme-color" content="#3736a1">
    <style>
        .form-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, #f8fafc 0%, #eaebff 100%);
            min-height: calc(100vh - var(--header-height));
        }
        .form-card {
            width: 100%;
            max-width: 480px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(55, 54, 161, 0.08);
            animation: fadeIn 0.8s ease-out;
        }
        .alert-box {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>

    <?php include "header.php"; ?>

    <div class="form-wrapper">
        <div class="form-card">
            <div style="text-align: center; margin-bottom: 32px;">
                <h1 style="color: var(--primary); font-size: 28px;">Add New Youth</h1>
                <p style="color: var(--text-muted); margin-top: 4px;">Quick entry for new Mandal members</p>
            </div>

            <?php if(isset($success)): ?>
                <div class="alert-box alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="alert-box alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="input-modern" placeholder="Enter Full Name" required autofocus>
                </div>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" name="mobile" class="input-modern" placeholder="10-digit Mobile" required pattern="[0-9]{10}">
                </div>

                <div style="background: #f1f5f9; padding: 16px; border-radius: 12px; margin-bottom: 24px;">
                    <p style="font-size: 13px; color: var(--secondary); display: flex; align-items: flex-start; gap: 8px;">
                        <i class="fas fa-info-circle" style="margin-top: 2px;"></i>
                        <span>This youth will be assigned to <strong><?= htmlspecialchars($currentUser['name']) ?></strong>. Default password is '123456'.</span>
                    </p>
                </div>

                <button name="add_yuvak" class="btn-modern" style="width: 100%; height: 50px; font-size: 16px;">
                    Add Youth <i class="fas fa-plus-circle"></i>
                </button>
            </form>

            <div style="margin-top: 32px; text-align: center;">
                <a href="view_karyakar.php?id=<?= $currentUser['id'] ?>" style="text-decoration: none; color: var(--secondary); font-size: 14px; font-weight: 500;">
                    <i class="fas fa-chevron-left" style="font-size: 10px;"></i> Back to My Team
                </a>
            </div>
        </div>
    </div>

</body>
</html>