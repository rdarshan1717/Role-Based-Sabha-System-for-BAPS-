<?php 
include_once 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'admin' && $_SESSION['user']['role'] !== 'attainder')) {
    header("Location: login.php");
    exit();
}

if(!isset($_GET['uid'])){
    die("Invalid User ID");
}

$uid = (int)$_GET['uid'];

// GET LATEST SABHA
$sabha = $conn->query("SELECT id FROM sabha ORDER BY id DESC LIMIT 1");

if($sabha->num_rows > 0){
    $s = $sabha->fetch_assoc();
    $sid = $s['id'];

    $ins = $conn->prepare("INSERT INTO attendance(sabha_id, user_id, status) VALUES(?, ?, 'present')");
    $ins->bind_param("ii", $sid, $uid);
    $ins->execute();
}

header("Location: attainder.php");
?>