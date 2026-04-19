<?php
include("config.php");
include "header.php";

if(!isset($_GET['id'])){
    die("Invalid Request");
}

$user_id = (int)$_GET['id'];

// ✅ SECURE ACCESS
$currentUser = $_SESSION['user'];
if ($currentUser['role'] == 'yuvak' && $currentUser['id'] != $user_id) {
    die("Unauthorized Access: You can only view your own profile.");
}

// FETCH USER DETAILS (Prepared)
$stmt = $conn->prepare("SELECT u.*, p.name as karyakar_name 
                          FROM users u 
                          LEFT JOIN users p ON u.parent_id = p.id 
                          WHERE u.id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_res = $stmt->get_result();
$user = $user_res->fetch_assoc();

if(!$user){
    die("User not found");
}

// FETCH ATTENDANCE HISTORY (Prepared)
$history_sql = "
    SELECT s.id as sabha_id, s.title, s.sabha_date,
           COALESCE(a.status, 'absent') as status,
           COALESCE(c.called, 'no') as called,
           c.called_at
    FROM sabha s
    LEFT JOIN attendance a ON s.id = a.sabha_id AND a.user_id = ?
    LEFT JOIN call_logs c ON s.id = c.sabha_id AND c.user_id = ?
    ORDER BY s.sabha_date DESC
";
$stmt = $conn->prepare($history_sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$history = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($user['name']) ?> - History - SP Attendance</title>
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQD1zGrB4ekT6DiyxscDtI7rA9S_CsW4BTQqQ&s" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="css/global.css">
    <style>
        .profile-header-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border-radius: var(--radius);
            padding: 40px;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 32px;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }
        @media (max-width: 768px) {
            .profile-header-card {
                flex-direction: column;
                padding: 32px 20px;
                text-align: center;
                gap: 20px;
            }
            .profile-header-card h1 {
                font-size: 28px !important;
            }
            .profile-header-card div div {
                flex-direction: column;
                gap: 12px !important;
            }
        }
        .profile-header-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            font-weight: 700;
            border: 4px solid rgba(255,255,255,0.3);
        }
        .history-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }
        .badge-p { background: #dcfce7; color: #166534; }
        .badge-a { background: #fee2e2; color: #991b1b; }
        .badge-call { background: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>

    <div class="main-container animate-fade-in">
        <div style="margin-bottom: 24px;">
            <a href="javascript:history.back()" style="text-decoration: none; color: var(--secondary); font-size: 14px; font-weight: 500; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-chevron-left" style="font-size: 12px;"></i> Back to Previous Page
            </a>
        </div>
        <div class="profile-header-card">
            <div class="profile-avatar">
                <?= substr($user['name'], 0, 1) ?>
            </div>
            <div>
                <h1 style="font-size: 36px; color: white; margin-bottom: 8px;"><?= htmlspecialchars($user['name']) ?></h1>
                <div style="display: flex; gap: 24px; align-items: center; opacity: 0.9;">
                    <span style="display: flex; align-items: center; gap: 8px; font-size: 14px;">
                        <i class="fas fa-phone"></i> <?= htmlspecialchars($user['mobile']) ?>
                    </span>
                    <span style="display: flex; align-items: center; gap: 8px; font-size: 14px;">
                        <i class="fas fa-user-circle"></i> Volunteer: <?= htmlspecialchars($user['karyakar_name'] ?? 'Not Assigned') ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="card-premium" style="margin-bottom: 40px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h3 style="font-size: 20px; color: var(--primary);">Attendance & Follow-up History</h3>
                <div style="display: flex; gap: 12px;">
                    <span style="font-size: 13px; color: var(--text-muted);">
                        <i class="fas fa-info-circle"></i> Showing all past Sabhas
                    </span>
                </div>
            </div>

            <div class="table-container">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Sabha Date</th>
                            <th>Status (Presence)</th>
                            <th>Calling (Follow-up)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($history && $history->num_rows > 0): ?>
                            <?php while($row = $history->fetch_assoc()): ?>
                            <tr>
                                <td style="font-weight: 600; font-family: 'Outfit';"><?= date("d M Y", strtotime($row['sabha_date'])) ?></td>
                                <td>
                                    <?php if($row['status'] == 'present'): ?>
                                        <span class="history-badge badge-p">Present ✅</span>
                                    <?php else: ?>
                                        <span class="history-badge badge-a">Absent ❌</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($row['called'] == 'yes'): ?>
                                        <span class="history-badge badge-call">
                                            <i class="fas fa-phone-alt" style="font-size: 9px;"></i> Followed Up
                                        </span>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 13px; font-style: italic;">No Follow-up</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align:center; padding: 40px; color: var(--text-muted);">No attendance records found yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($currentUser['role'] !== 'yuvak'): ?>
        <div style="text-align: center;">
            <a href="javascript:history.back()" class="btn-modern btn-outline" style="padding: 12px 32px;">
                <i class="fas fa-chevron-left"></i> Back to Previous Page
            </a>
        </div>
        <?php endif; ?>
    </div>

</body>
</html>
