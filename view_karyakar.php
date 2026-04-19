<?php
include("config.php");
include "header.php";

if(!isset($_GET['id'])){
    die("Invalid Request");
}

$karyakar_id = (int)$_GET['id'];

// FETCH KARYAKAR DETAILS
$stmt = $conn->prepare("SELECT name FROM users WHERE id = ? AND role='karyakar'");
$stmt->bind_param("i", $karyakar_id);
$stmt->execute();
$karyakar_res = $stmt->get_result();
$karyakar = $karyakar_res->fetch_assoc();

if(!$karyakar){
    die("Volunteer not found");
}

// FETCH CURRENT SABHA
$sabha_res = $conn->query("SELECT * FROM sabha ORDER BY sabha_date DESC LIMIT 1");
$sabha = $sabha_res->fetch_assoc();
$sabha_id = $sabha ? $sabha['id'] : 0;

// HANDLE ATTENDANCE TOGGLE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    if (!$sabha_id) {
        die("No active Sabha found to mark attendance.");
    }

    $user_id = (int)$_POST['user_id'];

    $stmt = $conn->prepare("SELECT status FROM attendance WHERE sabha_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $sabha_id, $user_id);
    $stmt->execute();
    $check = $stmt->get_result();

    if ($check->num_rows > 0) {
        $row = $check->fetch_assoc();
        $newStatus = ($row['status'] == 'present') ? 'absent' : 'present';
        $upd = $conn->prepare("UPDATE attendance SET status = ? WHERE sabha_id = ? AND user_id = ?");
        $upd->bind_param("sii", $newStatus, $sabha_id, $user_id);
        $upd->execute();
    } else {
        $status = 'present';
        $ins = $conn->prepare("INSERT INTO attendance (sabha_id, user_id, status) VALUES (?, ?, ?)");
        $ins->bind_param("iis", $sabha_id, $user_id, $status);
        $ins->execute();
    }

    header("Location: view_karyakar.php?id=" . $karyakar_id);
    exit;
}

// FETCH YUVAKS UNDER THIS KARYAKAR (Prepared)
$yuvaks_sql = "
SELECT u.id as user_id, u.name, u.mobile,
COALESCE(a.status, 'absent') as status,
COALESCE(c.called, 'no') as called
FROM users u
LEFT JOIN attendance a ON u.id = a.user_id AND a.sabha_id = ?
LEFT JOIN call_logs c ON u.id = c.user_id AND c.sabha_id = ?
WHERE u.parent_id = ? AND u.role = 'yuvak'
ORDER BY u.name ASC
";
$stmt = $conn->prepare($yuvaks_sql);
$stmt->bind_param("iii", $sabha_id, $sabha_id, $karyakar_id);
$stmt->execute();
$yuvaks = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($karyakar['name']) ?>'s Youths - SP Attendance</title>
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQD1zGrB4ekT6DiyxscDtI7rA9S_CsW4BTQqQ&s" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="css/global.css">
    <link rel="manifest" href="manifest.json" />
    <meta name="theme-color" content="#3736a1">
    <style>
        .karyakar-profile-header {
            text-align: center;
            margin-bottom: 48px;
        }
        .youth-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .youth-manage-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-present { background: #dcfce7; color: #166534; }
        .badge-absent { background: #fee2e2; color: #991b1b; }
        .badge-followup { background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe; }
        
        .action-btns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 24px;
        }
    </style>
</head>
<body>

    <div class="main-container animate-fade-in">
        <div class="karyakar-profile-header">
            <h5 style="color: var(--primary); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 2px;">Assigned Volunteers</h5>
            <h1 style="font-size: 32px; color: var(--text-dark);"><?= htmlspecialchars($karyakar['name']) ?></h1>
            <p style="color: var(--text-muted); margin-top: 8px;">
                Managing <?= $yuvaks->num_rows ?> assigned Youths for 
                <strong><?= $sabha ? date("d M Y", strtotime($sabha['sabha_date'])) : 'Next' ?> Sabha</strong>
            </p>
        </div>

        <div class="youth-grid">
            <?php if ($yuvaks && $yuvaks->num_rows > 0): ?>
                <?php while ($row = $yuvaks->fetch_assoc()): ?>
                    <div class="card-premium youth-manage-card">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                                <h3 style="font-size: 18px; color: var(--text-dark); flex: 1;"><?= htmlspecialchars($row['name']) ?></h3>
                                <?php if($row['status'] == 'present'): ?>
                                    <span class="status-badge badge-present">Present</span>
                                <?php else: ?>
                                    <span class="status-badge badge-absent">Absent</span>
                                <?php endif; ?>
                            </div>
                            
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <a href="tel:<?= $row['mobile'] ?>" style="color: var(--secondary); text-decoration: none; font-size: 14px; font-weight: 500;">
                                    <i class="fas fa-phone-alt" style="font-size: 12px;"></i> <?= htmlspecialchars($row['mobile']) ?>
                                </a>
                                <?php if($row['called'] == 'yes'): ?>
                                    <span class="status-badge badge-followup"><i class="fas fa-check" style="font-size: 9px;"></i> Followed Up</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="action-btns">
                            <form method="POST">
                                <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                                <button type="submit" class="btn-modern <?= $row['status']=='present' ? 'btn-outline' : '' ?>" style="width: 100%; font-size: 14px; padding: 10px;">
                                    <?= $row['status']=='present' ? 'Remove' : 'Mark Present' ?>
                                </button>
                            </form>
                            <a href="view_yuvak.php?id=<?= $row['user_id'] ?>" class="btn-modern btn-outline" style="width: 100%; font-size: 14px; padding: 10px;">
                                <i class="fas fa-history"></i> History
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 60px; background: white; border-radius: 20px; color: var(--text-muted);">
                    <i class="fas fa-user-friends" style="font-size: 40px; margin-bottom: 16px; color: #ddd;"></i>
                    <p>No youths assigned yet.</p>
                    <a href="add_yuvak.php" class="btn-modern" style="margin-top: 20px;">Add New Youth</a>
                </div>
            <?php endif; ?>
        </div>
        
        <div style="margin-top: 40px; text-align: center;">
            <a href="dashboard.php" class="btn-modern btn-outline" style="padding: 12px 32px;">
                <i class="fas fa-chevron-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <?php $conn->close(); ?>

</body>
</html>