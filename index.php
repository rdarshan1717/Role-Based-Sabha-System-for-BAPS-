<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>BAPS Rajkot - SP Attendance</title>
    <link rel="icon" href="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQD1zGrB4ekT6DiyxscDtI7rA9S_CsW4BTQqQ&s" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="css/global.css">
    <link rel="manifest" href="manifest.json" />
    <meta name="theme-color" content="#3736a1">
    <style>
        .hero {
            height: 90vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.7)), url('https://www.baps.org/Data/Sites/1/Media/GalleryImages/30299/WebImages/2024_06_14_001_Rajkot.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            color: white;
            padding: 0 20px;
        }

        .hero h2 {
            font-size: clamp(2.5rem, 8vw, 4.5rem);
            font-weight: 800;
            margin-bottom: 20px;
            color: white;
            text-shadow: 0 4px 20px rgba(0,0,0,0.6);
        }

        .mission-section {
            padding: 100px 0;
            background: white;
        }

        .mission-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .mission-image {
            width: 100%;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
        }

        .mission-image:hover {
            transform: scale(1.02);
        }

        .gallery-section {
            padding: 100px 0;
            background: var(--bg-main);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }

        .gallery-item {
            position: relative;
            aspect-ratio: 4/5;
            overflow: hidden;
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            background: #eee;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .footer-logo {
            height: 60px;
            margin-bottom: 24px;
        }

        footer {
            background: white;
            padding: 80px 20px;
            text-align: center;
            border-top: 1px solid var(--border);
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-top: 32px;
        }

        .social-links a {
            color: var(--secondary);
            font-size: 24px;
            transition: var(--transition);
        }

        .social-links a:hover {
            color: var(--primary);
            transform: translateY(-4px);
        }

        @media (max-width: 768px) {
            .mission-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .hero h2 {
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>

    <?php include "header.php"; ?>

    <section class="hero animate-fade-in">
        <h2>BAPS Rajkot</h2>
        <a href="#mission" class="btn-modern" style="background: white; color: var(--primary);">
            Explore Mission <i class="fas fa-arrow-right"></i>
        </a>
    </section>

    <section id="mission" class="mission-section">
        <div class="main-container">
            <div class="mission-grid">
                <div class="animate-fade-in">
                    <h5 style="color: var(--primary); margin-bottom: 12px; text-transform: uppercase; letter-spacing: 2px;">Who We Are</h5>
                    <h2 style="font-size: 2.5rem; margin-bottom: 24px;">Our Divine Mission</h2>
                    <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 32px;">
                        To foster spiritual growth and moral living in individuals and society through devotion, service, and values rooted in Hindu traditions, guided by the principles of love, purity, and selflessness.
                    </p>
                    <a href="https://www.baps.org/About-BAPS/WhoWeAre/VisionandMission.aspx" class="btn-modern">
                        Read Detailed Vision
                    </a>
                </div>
                <div>
                    <img src="img/photo3.png" alt="Mission" class="mission-image">
                </div>
            </div>
        </div>
    </section>

    <section class="gallery-section">
        <div class="main-container">
            <div style="text-align: center; margin-bottom: 50px;">
                <h5 style="color: var(--primary); margin-bottom: 12px; text-transform: uppercase;">Visual Journey</h5>
                <h2 style="font-size: 2.5rem;">Divine Gallery</h2>
            </div>
            
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="img/photo1.png" alt="Gallery 1">
                </div>
                <div class="gallery-item">
                    <img src="img/photo2.png" alt="Gallery 2">
                </div>
                <div class="gallery-item">
                    <img src="https://www.baps.org/Data/Sites/1/Media/GalleryImages/33002/WebImages/2025_04_19_006_Kanad.jpg" alt="Gallery 3">
                </div>
                <div class="gallery-item">
                    <img src="img/photo4.png" alt="Gallery 4">
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="main-container">
            <img src="https://upload.wikimedia.org/wikipedia/en/thumb/4/4a/Baps_logo.svg/1200px-Baps_logo.svg.png" alt="BAPS Logo" class="footer-logo">
            <h3>Shardhdhapark Yuvak Mandal</h3>
            <p style="color: var(--text-muted); margin-top: 8px;">Spreading values, serving society.</p>
            
            <div class="social-links">
                <a href="https://www.facebook.com/share/18Lfeb22i9/?mibextid=wwXIfr"><i class="fab fa-facebook"></i></a>
                <a href="https://www.instagram.com/baps?igsh=MXR3MnUzZmdrNTllYQ=="><i class="fab fa-instagram"></i></a>
                <a href="https://www.youtube.com/bapschannel"><i class="fab fa-youtube"></i></a>
                <a href="https://twitter.com/baps"><i class="fab fa-twitter"></i></a>
            </div>
            <p style="margin-top: 40px; font-size: 14px; color: var(--text-muted);">© <?= date('Y') ?> BAPS Rajkot. For spiritual growth and service.</p>
        </div>
    </footer>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('sw.js').then(() => {
                    console.log("Service Worker Registered");
                });
            });
        }
    </script>
</body>
</html>
