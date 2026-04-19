<?php
include("config.php"); 

// RBAC
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'admin' && $_SESSION['user']['role'] !== 'attainder')) {
    header("Location: login.php");
    exit();
}

// GET ALL SABHA DATES
$sabhaQuery = $conn->query("SELECT id, sabha_date FROM sabha ORDER BY sabha_date DESC");
$sabhas = [];
while($row = $sabhaQuery->fetch_assoc()){
    $sabhas[] = $row;
}

// HANDLE CSV EXPORT
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['filename']) && isset($_POST['selected_dates'])) {

    $fileName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $_POST['filename']) . ".csv";
    $selectedSabhas = array_map('intval', $_POST['selected_dates']); // ✅ SANITIZE ALL IDs

    if (empty($selectedSabhas)) {
        die("Please select at least one date.");
    }

    // BUILD QUERY
    $query = "SELECT u.name, u.mobile";

    foreach ($selectedSabhas as $sid) {
        $query .= ",
        IFNULL(
            (SELECT a.status 
             FROM attendance a 
             WHERE a.user_id = u.id AND a.sabha_id = $sid
             LIMIT 1),
        'Absent') AS sabha_$sid";
    }

    $query .= " FROM users u ORDER BY u.name ASC";

    $result = $conn->query($query);

    // DOWNLOAD CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="' . $fileName . '"');

    $output = fopen('php://output', 'w');

    // HEADER ROW
    $headers = ["Name", "Mobile"];
    foreach ($selectedSabhas as $sid) {
        foreach ($sabhas as $s) {
            if ($s['id'] == $sid) {
                $headers[] = date("d-m-Y", strtotime($s['sabha_date']));
            }
        }
    }

    fputcsv($output, $headers);

    // DATA
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }

    fclose($output);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Data - SP Attendance</title>
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQD1zGrB4ekT6DiyxscDtI7rA9S_CsW4BTQqQ&s" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="css/global.css">
    <link rel="manifest" href="manifest.json" />
    <meta name="theme-color" content="#3736a1">
    <style>
        .export-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, #f8fafc 0%, #eaebff 100%);
            min-height: calc(100vh - var(--header-height));
        }
        .export-card {
            width: 100%;
            max-width: 600px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(55, 54, 161, 0.08);
            animation: fadeIn 0.8s ease-out;
        }
        .date-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px;
            max-height: 250px;
            overflow-y: auto;
            background: #f8fafc;
            padding: 20px;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            margin-top: 12px;
        }
        .date-item {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 14px;
            color: var(--text-dark);
            padding: 8px;
            border-radius: 8px;
            transition: var(--transition);
        }
        .date-item:hover {
            background: #fff;
            box-shadow: var(--shadow-sm);
        }
        .date-item input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <?php include "header.php"; ?>

    <div class="export-wrapper">
        <div class="export-card">
            <div style="text-align: center; margin-bottom: 32px;">
                <h1 style="color: var(--primary); font-size: 28px;">Export Attendance</h1>
                <p style="color: var(--text-muted); margin-top: 4px;">Generate CSV reports for Mandal analysis</p>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>Report Filename</label>
                    <div style="position: relative;">
                         <i class="fas fa-file-csv" style="position: absolute; left: 16px; top: 50%; translate: 0 -50%; color: var(--secondary);"></i>
                         <input type="text" name="filename" class="input-modern" style="padding-left: 45px;" placeholder="e.g. Yuvak_Attendance_May" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Select Sabha Dates</label>
                    <div class="date-grid" id="checkboxContainer">
                        <?php foreach ($sabhas as $s): ?>
                        <label class="date-item">
                            <input type="checkbox" name="selected_dates[]" value="<?= $s['id'] ?>">
                            <span><?= date("d-m-Y", strtotime($s['sabha_date'])) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 24px;">
                    <button type="button" onclick="selectAll()" class="btn-modern btn-outline" style="width: 100%;">
                        Select All
                    </button>
                    <button type="submit" class="btn-modern" style="width: 100%;">
                        Download CSV <i class="fas fa-download"></i>
                    </button>
                </div>
            </form>

            <div style="margin-top: 32px; text-align: center;">
                <a href="attainder.php" style="text-decoration: none; color: var(--secondary); font-size: 14px; font-weight: 500;">
                    <i class="fas fa-chevron-left" style="font-size: 10px;"></i> Back to Sabha List
                </a>
            </div>
        </div>
    </div>

    <script>
    function selectAll(){
        document.querySelectorAll('#checkboxContainer input').forEach(cb => cb.checked = true);
    }
    </script>
</body>
</html>