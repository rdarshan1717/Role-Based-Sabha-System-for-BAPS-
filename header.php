<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/global.css?v=<?= time() ?>">
<style>
    :root {
        --header-height: 72px;
        --blue: #3736a1;
        --blue-accent: #03009d;
        --text-main: #333;
        --nav-bg: rgba(255, 255, 255, 0.95);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    nav.main-header {
        position: fixed;
        z-index: 99999;
        top: 0;
        left: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        height: var(--header-height);
        background: rgba(255, 255, 255, 0.82);
        padding: 0 40px;
        backdrop-filter: blur(16px) saturate(180%);
        -webkit-backdrop-filter: blur(16px) saturate(180%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
    }

    .logo-container {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: var(--text-main);
    }

    .logo-container h1 {
        font-family: "Outfit", sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -0.8px;
        margin: 0;
        background: linear-gradient(135deg, var(--blue), var(--blue-accent));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .logo-container img {
        height: 32px;
        width: 32px;
        object-fit: contain;
        border-radius: 8px;
    }

    .nav-right {
        display: flex;
        align-items: center;
        gap: 32px;
    }

    .nav-links {
        display: flex;
        gap: 24px;
        align-items: center;
    }

    .nav-links a {
        font-family: "Outfit", sans-serif;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        color: #555;
        transition: var(--transition);
        padding: 8px 16px;
        border-radius: 12px;
        letter-spacing: 0.3px;
    }

    .nav-links a:hover {
        color: var(--blue);
        background: rgba(55, 54, 161, 0.08);
    }

    .nav-links a.active {
        color: white;
        background: var(--blue);
        box-shadow: 0 4px 12px rgba(55, 54, 161, 0.2);
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .btn-logout {
        padding: 9px 20px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        color: var(--blue);
        border: 1.5px solid var(--blue);
        border-radius: 8px;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-logout:hover {
        background: var(--blue);
        color: white;
        box-shadow: 0 4px 12px rgba(55, 54, 161, 0.2);
    }

    .menu-toggle {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        color: var(--blue);
        transition: var(--transition);
    }

    .menu-toggle:hover {
        background: rgba(55, 54, 161, 0.05);
        border-radius: 8px;
    }

    /* Mobile Header Redesign */
    @media(max-width: 768px) {
        nav.main-header {
            padding: 0 16px;
            justify-content: space-between;
        }

        .menu-toggle {
            display: block;
            order: 1; /* Left corner */
        }

        .logo-container {
            order: 2; /* Center */
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .logo-container h1 {
            font-size: 1.15rem;
            gap: 6px;
        }

        .logo-container img {
            height: 24px;
            width: 24px;
        }

        .nav-right {
            order: 3; /* Right corner */
            gap: 0;
        }

        .nav-links {
            display: none;
            position: fixed;
            flex-direction: column;
            top: var(--header-height);
            left: 0;
            width: 100%;
            background: white;
            padding: 16px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-top: 1px solid #f1f5f9;
            gap: 8px;
            z-index: 99998;
        }

        .nav-links.visible {
            display: flex;
            animation: slideDown 0.3s ease-out forwards;
        }

        .nav-links a { width: 100%; border-radius: 12px; }

        .logout-text {
            display: none; /* Hide 'Logout' word on mobile */
        }

        .btn-logout {
            padding: 10px;
            border: none;
            background: transparent;
            color: var(--blue);
            gap: 0;
        }
        
        .btn-logout:hover {
            background: rgba(55, 54, 161, 0.05);
            box-shadow: none;
            color: var(--blue-accent);
        }

        .nav-actions {
            gap: 8px;
        }
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<nav class="main-header">
    <button class="menu-toggle" id="menuToggle">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
    </button>

    <a href="index.php" class="logo-container">
        <h1>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQD1zGrB4ekT6DiyxscDtI7rA9S_CsW4BTQqQ&s" alt="Icon">
            SP Yuvak
        </h1>
    </a>

    <div class="nav-right">
        <div class="nav-links" id="navLinks">
            <?php
            if(isset($_SESSION['user'])) {
                $role = $_SESSION['user']['role'];
                $menus = [
                    "admin" => [
                        "Dashboard" => "dashboard.php",
                        "Sabha List" => "attainder.php",
                        "Export" => "export_attendance.php",
                        "User Manage" => "add_user.php",
                    ],
                    "attainder" => [
                        "Sabha List" => "attainder.php",
                        "Export" => "export_attendance.php",
                    ],
                    "karyakar" => [
                        "My Yuvaks" => "view_karyakar.php?id=" . $_SESSION['user']['id'],
                        "Add Yuvak" => "add_yuvak.php",
                    ],
                    "yuvak" => [
                        "My Attendance" => "view_yuvak.php?id=" . $_SESSION['user']['id'],
                    ]
                ];

                if(array_key_exists($role, $menus)){
                    foreach($menus[$role] as $name => $link){
                        $is_active = ($current_page == $link || strpos($link, $current_page) !== false) ? 'active' : '';
                        echo "<a href='$link' class='$is_active'>$name</a>";
                    }
                }
            } else {
                echo '<a href="index.php" class="' . ($current_page == "index.php" ? 'active' : '') . '">Home</a>';
                echo '<a href="login.php" class="' . ($current_page == "login.php" ? 'active' : '') . '">Login</a>';
            }
            ?>
        </div>

        <div class="nav-actions">
            <?php if(isset($_SESSION['user'])): ?>
                <a href="logout.php" class="btn-logout" title="Logout">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    <span class="logout-text">Logout</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        if(menuToggle) {
            menuToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                navLinks.classList.toggle('visible');
            });
        }

        document.addEventListener('click', (e) => {
            if (navLinks && navLinks.classList.contains('visible') && !navLinks.contains(e.target) && !menuToggle.contains(e.target)) {
                navLinks.classList.remove('visible');
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 768 && navLinks && navLinks.classList.contains('visible')) {
                navLinks.classList.remove('visible');
            }
        });
    </script>
</nav>

<div style="height: var(--header-height);"></div> <!-- Spacer for fixed header -->