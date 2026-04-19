<?php
include("config.php");

// Only Admin or Attainder can add a Sabha
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'admin' && $_SESSION['user']['role'] !== 'attainder')) {
    header("Location: login.php");
    exit;
}

$today = date('Y-m-d');
$uid = (int)$_SESSION['user']['id'];

// Check if a sabha for today already exists
$stmt = $conn->prepare("SELECT id FROM sabha WHERE sabha_date = ?");
$stmt->bind_param("s", $today);
$stmt->execute();
$check = $stmt->get_result();

if($check->num_rows == 0){
    $title = $_GET['title'] ?? 'Sabha';
    
    $ins = $conn->prepare("INSERT INTO sabha(title, sabha_date, created_by) VALUES(?, ?, ?)");
    $ins->bind_param("ssi", $title, $today, $uid);
    $ins->execute();

    header("Location: attainder.php?status=success");
} else {
    header("Location: attainder.php?status=exists");
}
exit();
?>
