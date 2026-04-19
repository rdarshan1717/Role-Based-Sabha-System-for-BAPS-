<?php 
include("config.php"); 

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch Karyakars for the dropdown
$karyakars = $conn->query("SELECT id, name FROM users WHERE role='karyakar' ORDER BY name");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $role = $_POST['role'];
    $password = $_POST['password']; 
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Properly handle parent_id for Yuvaks
    $parent_id = ($role == 'yuvak' && !empty($_POST['parent_id'])) ? (int)$_POST['parent_id'] : null;

    // ✅ PREPARED STATEMENT FOR CHECK
    $stmt = $conn->prepare("SELECT id FROM users WHERE mobile = ?");
    $stmt->bind_param("s", $mobile);
    $stmt->execute();
    $check = $stmt->get_result();

    if($check->num_rows > 0){
        $error = "Mobile number already exists in the system.";
    } else {
        // ✅ PREPARED STATEMENT FOR INSERT
        $stmt = $conn->prepare("INSERT INTO users(name, mobile, password, role, parent_id) VALUES(?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $name, $mobile, $hashed_password, $role, $parent_id);
        
        if($stmt->execute()){
            $success = "User account created successfully!";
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
    <title>Add User - SP Attendance</title>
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
            max-width: 500px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(55, 54, 161, 0.08);
            animation: fadeIn 0.8s ease-out;
        }
        .form-header {
            text-align: center;
            margin-bottom: 32px;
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
            <div style="margin-bottom: 24px;">
                <a href="dashboard.php" style="text-decoration: none; color: var(--secondary); font-size: 14px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-chevron-left" style="font-size: 12px;"></i> Back to Dashboard
                </a>
            </div>
            <div class="form-header">
                <h1 style="color: var(--primary); font-size: 28px;">Add New User</h1>
                <p style="color: var(--text-muted); margin-top: 4px;">Create accounts for volunteers or youths</p>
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
                    <input type="text" name="name" class="input-modern" placeholder="Enter full name" required>
                </div>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" name="mobile" class="input-modern" placeholder="10-digit mobile" required pattern="[0-9]{10}">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="input-modern" placeholder="Set a secure password" required>
                </div>

                <div class="form-group">
                    <label>Assigned Role</label>
                    <select name="role" id="roleSelect" class="input-modern" required onchange="toggleParent()">
                        <option value="">Select Role</option>
                        <option value="admin">Administrator</option>
                        <option value="attainder">Attainder (Monitor)</option>
                        <option value="karyakar">Volunteer</option>
                        <option value="yuvak">Youth (Yuvak)</option>
                    </select>
                </div>

                <div id="parentDiv" class="form-group" style="display:none;">
                    <label>Responsible Volunteer</label>
                    <select name="parent_id" id="parentId" class="input-modern">
                        <option value="">Select Parent Volunteer</option>
                        <?php 
                        $karyakars->data_seek(0);
                        while($k = $karyakars->fetch_assoc()): 
                        ?>
                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button name="add" class="btn-modern" style="width: 100%; height: 50px; font-size: 16px; margin-top: 12px;">
                    Create User Account <i class="fas fa-save"></i>
                </button>
            </form>

            <div style="margin-top: 32px; text-align: center;">
                <?php
                $back_link = ($_SESSION['user']['role'] == 'admin') ? 'dashboard.php' : 'attainder.php';
                ?>
                <a href="<?= $back_link ?>" style="text-decoration: none; color: var(--secondary); font-size: 14px; font-weight: 500;">
                    <i class="fas fa-chevron-left" style="font-size: 10px;"></i> Back to Directory
                </a>
            </div>
        </div>
    </div>

    <script>
    function toggleParent() {
        const role = document.getElementById('roleSelect').value;
        const parentDiv = document.getElementById('parentDiv');
        const parentId = document.getElementById('parentId');
        
        if (role === 'yuvak') {
            parentDiv.style.display = 'block';
            parentId.required = true;
        } else {
            parentDiv.style.display = 'none';
            parentId.required = false;
        }
    }
    </script>
</body>
</html>