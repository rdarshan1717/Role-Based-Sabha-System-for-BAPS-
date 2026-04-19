<?php
include("config.php");
include("header.php");

// RBAC
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'admin' && $_SESSION['user']['role'] !== 'attainder')) {
    header("Location: login.php");
    exit();
}

// ADD SABHA (TODAY)
if(isset($_POST['add_sabha'])){
    $today = date('Y-m-d');
    $uid = $_SESSION['user']['id'];

    $stmt = $conn->prepare("SELECT id FROM sabha WHERE sabha_date = ?");
    $stmt->bind_param("s", $today);
    $stmt->execute();
    $check = $stmt->get_result();

    if($check->num_rows == 0){
        $title = "Sabha";
        $ins = $conn->prepare("INSERT INTO sabha(title, sabha_date, created_by) VALUES(?, ?, ?)");
        $ins->bind_param("ssi", $title, $today, $uid);
        $ins->execute();

        header("Location: attainder.php?status=success");
    } else {
        header("Location: attainder.php?status=exists");
    }
    exit();
}

// GET SABHA
$sabhas = $conn->query("SELECT * FROM sabha ORDER BY sabha_date DESC");

// TOTAL USERS (Fast count)
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sabha List - SP Attendance</title>
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQD1zGrB4ekT6DiyxscDtI7rA9S_CsW4BTQqQ&s" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="manifest" href="manifest.json" />
    <meta name="theme-color" content="#3736a1">
    <style>
        .attainder-header {
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }
        .badge-present { background: #dcfce7; color: #166534; }
        .badge-call { background: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>

    <div class="main-container animate-fade-in">
        <div class="attainder-header">
            <div>
                <h1 style="font-size: 32px; color: var(--primary);">Sabha Management</h1>
                <p style="color: var(--text-muted);">Track attendance and calling history across all Sabhas</p>
            </div>
            <a href="export_attendance.php" class="btn-modern btn-outline">
                <i class="fas fa-file-export"></i> Export Report
            </a>
        </div>

        <div class="stats-grid">
            <div class="card-premium" style="display: flex; align-items: center; gap: 16px;">
                <div style="background: #eaebff; color: var(--primary); padding: 12px; border-radius: 12px;">
                    <i class="fas fa-calendar-check" style="font-size: 20px;"></i>
                </div>
                <div>
                    <h4 style="font-size: 14px; color: var(--text-muted);">Total Sabhas</h4>
                    <span style="font-size: 24px; font-weight: 700;"><?= $sabhas->num_rows ?></span>
                </div>
            </div>
            <div class="card-premium" style="display: flex; align-items: center; gap: 16px;">
                <div style="background: #fdf2f2; color: #dc2626; padding: 12px; border-radius: 12px;">
                    <i class="fas fa-users" style="font-size: 20px;"></i>
                </div>
                <div>
                    <h4 style="font-size: 14px; color: var(--text-muted);">Active Youths</h4>
                    <span style="font-size: 24px; font-weight: 700;"><?= $totalUsers ?></span>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Sabha Date</th>
                        <th>Attendance (Present)</th>
                        <th>Follow-up (Called)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($sabhas && $sabhas->num_rows > 0): ?>
                        <?php while ($s = $sabhas->fetch_assoc()): 
                            // Optimized counting queries
                            $presentRes = $conn->query("SELECT COUNT(*) as total FROM attendance WHERE sabha_id=".$s['id']." AND status='present'");
                            $present = $presentRes ? $presentRes->fetch_assoc()['total'] : 0;
                            
                            $calledRes = $conn->query("SELECT COUNT(*) as total FROM call_logs WHERE sabha_id=".$s['id']." AND called='yes'");
                            $called = $calledRes ? $calledRes->fetch_assoc()['total'] : 0;
                        ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="padding: 8px; background: var(--bg-main); border-radius: 8px; font-weight: 600; color: var(--primary); font-size: 13px;">
                                        <?= date("M d", strtotime($s['sabha_date'])) ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600;"><?= date("Y", strtotime($s['sabha_date'])) ?></div>
                                        <div style="font-size: 12px; color: var(--text-muted);"><?= date("l", strtotime($s['sabha_date'])) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-present">
                                    <i class="fas fa-check-circle"></i> <?= $present ?> / <?= $totalUsers ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-badge badge-call">
                                    <i class="fas fa-phone-alt" style="font-size: 10px;"></i> <?= $called ?> / <?= $totalUsers ?>
                                </span>
                            </td>
                            <td>
                                <a href="view_attendance.php?sabha_id=<?= $s['id'] ?>" class="btn-modern btn-outline" style="padding: 6px 12px; font-size: 13px;">
                                    View Detail
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 60px; color: var(--text-muted);">
                                No Sabha records found. 
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Floating Add Button -->
    <form method="POST">
        <button name="add_sabha" class="fab-main" title="Create Today's Sabha">
            <i class="fas fa-plus"></i>
        </button>
    </form>

    <!-- Success Toasts would go here -->
</body>
</html>