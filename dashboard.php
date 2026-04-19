<?php
include("config.php");

// RBAC
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Search functionality
$search = $_GET['search'] ?? '';
$where = "WHERE role='karyakar'";

if (!empty($search)) {
    // We use LIKE with wildcards, so we prepare the pattern
    $searchTerm = "%" . $search . "%";
    $sql = "SELECT id, name, mobile FROM users $where AND (name LIKE ? OR mobile LIKE ?) ORDER BY name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT id, name, mobile FROM users $where ORDER BY name ASC";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SP Attendance</title>
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQD1zGrB4ekT6DiyxscDtI7rA9S_CsW4BTQqQ&s" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="css/global.css">
    <link rel="manifest" href="manifest.json" />
    <meta name="theme-color" content="#3736a1">
    <style>
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            gap: 20px;
            flex-wrap: wrap;
        }
        .search-box {
            position: relative;
            flex: 1;
            max-width: 480px;
        }
        .search-box i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }
        .search-box input {
            padding-left: 45px;
        }
        .karyakar-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }
        .karykar-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .avatar {
            width: 48px;
            height: 48px;
            background: var(--bg-main);
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

    <?php include "header.php"; ?>

    <div class="main-container animate-fade-in">
        <div class="dashboard-header">
            <div>
                <h1 style="font-size: 32px; color: var(--primary);">Karyakar Directory</h1>
                <p style="color: var(--text-muted);">Manage your volunteers and assigned youths</p>
            </div>
            
            <form method="GET" class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="input-modern" 
                    placeholder="Search name or mobile..." value="<?= htmlspecialchars($search) ?>"
                    autocomplete="off">
            </form>
            
            <a href="add_user.php" class="btn-modern">
                <i class="fas fa-user-plus"></i> Add User
            </a>
        </div>

        <div class="karyakar-grid" id="resultsBody">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card-premium karykar-card">
                        <div>
                            <div class="avatar">
                                <?= substr($row['name'], 0, 1) ?>
                            </div>
                            <h3 style="margin-bottom: 4px;"><?= htmlspecialchars($row['name']) ?></h3>
                            <a href="tel:<?= $row['mobile'] ?>" style="color: var(--secondary); text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 6px;">
                                <i class="fas fa-phone-alt" style="font-size: 12px;"></i> <?= htmlspecialchars($row['mobile']) ?>
                            </a>
                        </div>
                        
                        <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 13px; font-weight: 600; color: var(--primary); background: var(--bg-main); padding: 4px 12px; border-radius: 20px;">
                                Volunteer
                            </span>
                            <a href="view_karyakar.php?id=<?= $row['id'] ?>" class="btn-modern btn-outline" style="padding: 8px 16px; font-size: 14px;">
                                View Team <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 60px; background: white; border-radius: 20px; color: var(--text-muted);">
                    <i class="fas fa-users-slash" style="font-size: 40px; margin-bottom: 16px; color: #ddd;"></i>
                    <p>No karyakars found Matching your search.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php $conn->close(); ?>

</body>
</html>