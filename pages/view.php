<?php
  include '../db.php';

  if (!isset($_GET['id'])) {
      echo "No ID provided.";
      exit;
  }

  $id = $_GET['id'];
  $result = mysqli_query($conn, "SELECT * FROM yuvak WHERE yuvak_id = '$id'");

  if (!$result || mysqli_num_rows($result) == 0) {
      echo "No Yuvak found with ID: $id";
      exit;
  }

  $row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="gu">
<head>
  <meta charset="UTF-8">
  <link rel="manifest" href="manifest.json" />
<meta name="theme-color" content="#f5f5f5">
  <title>View Yuvak - <?= htmlspecialchars($row['name']) ?></title>
  <link rel="stylesheet" href="../css/global.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      margin: 0;
      padding: 20px;
      background: #f2f2f2;
    }

    .container {
      max-width: 800px;
      margin: auto;
      background: #fff;
      padding: 25px;
      margin-top: 100px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
    }
    ul {
      list-style: none;
      padding: 0;
    }
    li {
      padding: 12px;
      border-bottom: 1px solid #eee;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
    }
    .label {
      font-weight: 600;
      color: #34495e;
      min-width: 40%;
    }
    .value {
      color: #555;
      text-align: right;
      max-width: 58%;
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 30px;
      background: #3736a1;
      color: white;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 8px;
      transition: 0.3s;
    }
    .back-link:hover {
      background: #3736a1;
    }

    @media (max-width: 600px) {
      li {
        flex-direction: column;
        align-items: flex-start;
      }
      .label, .value {
        max-width: 100%;
        text-align: left;
      }
    }
    nav {
        position: fixed;
        z-index: 99999;
        top: 0;
        left: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        background: #fff;
        padding: 20px 30px;
        border-bottom: 1px solid #ccc;
    }

    .left h1 {
        font-family: "Playfair display"
    }

    .right {
        display: flex;
        gap: 20px;
        
        a {
            font-size: 18px;
            font-weight: 500;
            text-decoration: none;
            color: var(--blue);
        }
    }

    .menu-btn {
        display: none;
    }

    @media(width < 768px) {
        .menu-btn {
            fill: #000;
            box-sizing: content-box;
            padding: 5px;
            display: block;
        }

        .right {
            display: none;
            position: fixed;
            flex-direction: column;
            top: 82px;
            right: 10px;
            background: #fff;
            border: 1px solid #ccc;
            padding: 5px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            gap: 2px;

            a {
                padding: 8px 12px;
                min-width: 150px;
                border-radius: 5px;

                &:hover {
                    background: #eee;
                }
            }
        }

        .right.visible {
            display: flex !important;
        }
    }
  </style>
</head>
<body>
<nav>
    <div class="left">
        <h1>SP Yuvak</h1>
    </div>

    <svg class="menu-btn" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg>

    <div class="right">
        <?php 
            
            if(isset($_SESSION['admin'])) {
                echo '<a href="dashboard.php">Dashboard</a>';
                echo '<a href="attendance.php">Attendance</a>';
                echo '<a href="export_attendance.php">Export </a>';
                echo '<a href="logout.php">Logout</a>';
            } else {
                echo '<a href="../dashboard.php">Back</a>';
            }
        ?>
    </div>

    <script>
        const btn = document.querySelector(".menu-btn")
        const menu = document.querySelector(".right")

        btn.addEventListener("click", () => {
            menu.classList.toggle("visible")
        })
        window.addEventListener("click", (e) => {
            if (!menu.contains(e.target) && !btn.contains(e.target)) {
                menu.classList.remove("visible")
            }
        })
    </script>
</nav>

  
  <div class="container">
    <h2>યુવક વિગતો (Yuvak Details)</h2>
    <ul>
      <li><span class="label">નામ :</span> <span class="value"><?= $row['name'] ?></span></li>
      <li><span class="label">મોબાઇલ નંબર :</span> <span class="value"><?= $row['mobile'] ?></span></li>
      <li><span class="label">વોટ્સએપ નંબર :</span> <span class="value"><?= $row['whatsapp'] ?></span></li>
      <li><span class="label">ઇમેઇલ :</span> <span class="value"><?= $row['email'] ?></span></li>
      <li><span class="label">સરનામું :</span> <span class="value"><?= $row['address'] ?></span></li>
      <li><span class="label">જન્મ તારીખ :</span> <span class="value"><?= $row['dob'] ?></span></li>
      <li><span class="label">અભ્યાસ :</span> <span class="value"><?= $row['education'] ?></span></li>
      <li><span class="label">વ્યવસાય :</span> <span class="value"><?= $row['job'] ?></span></li>
      <li><span class="label">કેમ! :</span> <span class="value"><?= $row['where_job'] ?></span></li>
      <li><span class="label">નિયમિત પૂજા :</span> <span class="value"><?= $row['do_pooja'] ?></span></li>
      <li><span class="label">સેવા માટે સમય :</span> <span class="value"><?= $row['seva_time'] ?></span></li>
      <li><span class="label">આવડત :</span> <span class="value"><?= $row['skills'] ?></span></li>
    </ul>

    <a class="back-link" href="../dashboard.php">પાછળ જાઓ (Back)</a>
  </div>
</body>
</html>
