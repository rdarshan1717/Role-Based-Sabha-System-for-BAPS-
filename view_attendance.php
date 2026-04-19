<?php
include("config.php");
include "header.php";

// RBAC
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'admin' && $_SESSION['user']['role'] !== 'attainder')) {
    header("Location: login.php");
    exit();
}

// GET SABHA ID
$sabha_id = (int)($_GET['sabha_id'] ?? 0);

// ✅ DEFAULT FILTER = ABSENT
$filter = $_GET['filter'] ?? 'absent';
$search = $_GET['search'] ?? '';

// HANDLE CALL CLICK
if(isset($_GET['call_user'])){
    $uid = (int)$_GET['call_user'];

    $stmt = $conn->prepare("
        INSERT INTO call_logs (sabha_id, user_id, called, called_at)
        VALUES (?, ?, 'yes', NOW())
        ON DUPLICATE KEY UPDATE called='yes', called_at=NOW()
    ");
    $stmt->bind_param("ii", $sabha_id, $uid);
    $stmt->execute();
}

// HANDLE ATTENDANCE TOGGLE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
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

    header("Location: view_attendance.php?sabha_id=".$sabha_id."&filter=".$filter."&search=".$search);
    exit;
}

// FETCH SABHA DATE
$stmt = $conn->prepare("SELECT sabha_date FROM sabha WHERE id = ?");
$stmt->bind_param("i", $sabha_id);
$stmt->execute();
$sabha_res = $stmt->get_result();
$s = $sabha_res->fetch_assoc();
$date = $s ? $s['sabha_date'] : date('Y-m-d');

// FETCH USERS (Prepared)
$searchTerm = "%$search%";
$statusFilter = "";
if ($filter == 'present') {
    $statusFilter = " AND a.status='present'";
} elseif ($filter == 'absent') {
    $statusFilter = " AND (a.status='absent' OR a.status IS NULL)";
}

$sql = "
SELECT u.id as user_id, u.name, u.mobile,
COALESCE(a.status,'absent') as status,
COALESCE(c.called,'no') as called
FROM users u
LEFT JOIN attendance a ON u.id = a.user_id AND a.sabha_id = ?
LEFT JOIN call_logs c ON u.id = c.user_id AND c.sabha_id = ?
WHERE (u.name LIKE ? OR u.mobile LIKE ?) $statusFilter
ORDER BY u.name ASC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiss", $sabha_id, $sabha_id, $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Marking - SP Attendance</title>
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQD1zGrB4ekT6DiyxscDtI7rA9S_CsW4BTQqQ&s" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="css/global.css?v=<?= time() ?>">
    <link rel="manifest" href="manifest.json" />
    <meta name="theme-color" content="#3736a1">
    <style>
        .attendance-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 16px 24px;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 20px;
        }
        .filter-group {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .attendance-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }
        .youth-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-left: 6px solid var(--border);
            transition: var(--transition);
        }
        .youth-card.present { border-left-color: #22c55e; }
        .youth-card.absent { border-left-color: #ef4444; }
        
        .status-pill {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .pill-present { background: #dcfce7; color: #166534; }
        .pill-absent { background: #fee2e2; color: #991b1b; }
        .pill-called { background: #dbeafe; color: #1e40af; }
        
        @media (max-width: 768px) {
            .attendance-grid {
                grid-template-columns: 1fr;
            }
            .filter-bar {
                flex-direction: column;
                align-items: stretch;
                padding: 16px;
            }
            .filter-group {
                justify-content: space-between;
                flex-wrap: wrap;
            }
            .filter-group select {
                flex: 1;
            }
            .attendance-header h1 {
                font-size: 26px !important;
            }
            .youth-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="main-container animate-fade-in">
        <div style="margin-bottom: 24px;">
            <a href="javascript:history.back()" style="text-decoration: none; color: var(--secondary); font-size: 14px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-chevron-left" style="font-size: 12px;"></i> Back to Previous Page
            </a>
        </div>
        <div class="attendance-header">
            <h5 style="color: var(--primary); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 2px;">Marking Attendance</h5>
            <h1 style="font-size: 32px; color: var(--primary); font-weight: 700;"><?= date("d M Y", strtotime($date)) ?> Sabha</h1>
        </div>

        <form method="GET" class="filter-bar">
            <input type="hidden" name="sabha_id" value="<?= $sabha_id ?>">
            
            <div style="flex: 1; max-width: 400px; position: relative;">
                <i class="fas fa-search" style="position: absolute; left: 16px; top: 50%; translate: 0 -50%; color: var(--secondary);"></i>
                <input type="text" name="search" class="input-modern" style="padding-left: 45px;"
                    placeholder="Search name or mobile..." value="<?= htmlspecialchars($search) ?>">
            </div>

            <div class="filter-group">
                <span style="font-weight: 600; font-size: 14px; color: var(--secondary);">Filter:</span>
                <select name="filter" class="input-modern" style="width: auto; padding: 8px 16px;" onchange="this.form.submit()">
                    <option value="all" <?= $filter=='all'?'selected':'' ?>>All Youths</option>
                    <option value="present" <?= $filter=='present'?'selected':'' ?>>Present ✅</option>
                    <option value="absent" <?= $filter=='absent'?'selected':'' ?>>Absent ❌</option>
                </select>
                <a href="view_attendance.php?sabha_id=<?= $sabha_id ?>" class="btn-modern btn-outline" style="padding: 8px 16px;">Reset</a>
            </div>
        </form>

        <div class="attendance-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card-premium youth-card <?= $row['status'] ?>">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <h3 style="font-size: 18px; color: var(--text-dark); flex: 1;"><?= htmlspecialchars($row['name']) ?></h3>
                                <?php if($row['status'] == 'present'): ?>
                                    <span class="status-pill pill-present"><i class="fas fa-check-circle"></i> Present</span>
                                <?php else: ?>
                                    <span class="status-pill pill-absent"><i class="fas fa-times-circle"></i> Absent</span>
                                <?php endif; ?>
                            </div>
                            
                            <div style="margin-top: 12px; display: flex; align-items: center; gap: 16px;">
                                <a href="tel:<?= $row['mobile'] ?>" style="color: var(--secondary); text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-phone-alt" style="font-size: 12px;"></i> <?= htmlspecialchars($row['mobile']) ?>
                                </a>
                                <?php if($row['called'] == 'yes'): ?>
                                    <span class="status-pill pill-called"><i class="fas fa-phone"></i> Followed Up</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="action-buttons-row" style="margin-top: 24px; display: flex; gap: 12px; flex-wrap: wrap;">
                            <form method="POST" style="flex: 2; min-width: 140px;">
                                <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                                <button type="submit" class="btn-modern <?= $row['status']=='present' ? 'btn-outline' : '' ?>" style="width: 100%; font-size: 13px; padding: 12px 10px;">
                                    <?= $row['status']=='present' ? 'Mark Absent' : 'Mark Present' ?>
                                </button>
                            </form>
                            
                            <div style="display: flex; gap: 12px; flex: 1; min-width: 100px;">
                                <a href="view_attendance.php?sabha_id=<?= $sabha_id ?>&call_user=<?= $row['user_id'] ?>&filter=<?= $filter ?>&search=<?= $search ?>" 
                                   class="btn-modern btn-outline" style="flex: 1; padding: 12px 0;" title="Mark as Followed Up">
                                    <i class="fas fa-phone"></i>
                                </a>
                                
                                <a href="view_yuvak.php?id=<?= $row['user_id'] ?>" class="btn-modern btn-outline" style="flex: 1; padding: 12px 0;" title="View History">
                                    <i class="fas fa-history"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 60px; background: white; border-radius: 20px; color: var(--text-muted);">
                    <i class="fas fa-search" style="font-size: 40px; margin-bottom: 16px; color: #ddd;"></i>
                    <p>No youths matching your filters/search.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php $conn->close(); ?>
</body>
</html>