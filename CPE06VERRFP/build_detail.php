<?php
session_start();


// This array now contains information for all types of builds.

$all_builds_data = [
    'gaming-pc' => [
        'title' => 'High-End Gaming PC (RTX 4070 Build)',
        'price' => '₱100,000+',
        'tagline' => 'Unleash the ultimate gaming experience with high FPS and stunning visuals.',
        'description_long' => 'This meticulously crafted High-End Gaming PC is designed for enthusiasts who demand uncompromising performance. Featuring the latest NVIDIA GeForce RTX 4070, a powerful Intel Core i7 processor, and lightning-fast DDR5 RAM, this build effortlessly handles AAA titles at 1440p and even 4K resolutions. Enjoy seamless multitasking, fluid gameplay, and stunning graphics without any compromises. Perfect for competitive gaming, content creation, and immersive virtual worlds.',
        'images' => [
            'img/game-1.jpg',
            'https://placehold.co/800x450/2b2b2b/ffffff?text=Gaming+Build+CPU+GPU', 
            'https://placehold.co/800x450/3b3b3b/ffffff?text=Gaming+Build+RGB',
            'https://placehold.co/800x450/4b4b4b/ffffff?text=Gaming+Build+Setup' // Setup view
        ],
        'specifications' => [
            'Processor' => 'Intel Core i7-13700K (13th Gen)',
            'Graphics Card' => 'NVIDIA GeForce RTX 4070 (12GB GDDR6X)',
            'RAM' => '32GB DDR5 6000MHz (2x16GB)',
            'Storage' => '1TB NVMe PCIe 4.0 SSD',
            'Motherboard' => 'ASUS ROG Strix Z790-F Gaming WiFi',
            'Power Supply' => '850W 80+ Gold Fully Modular',
            'Case' => 'Lian Li O11 Dynamic EVO',
            'Cooling' => 'NZXT Kraken 360 RGB AIO Liquid Cooler',
            'Operating System' => 'Windows 11 Home (Licensed)',
        ],
        'what_it_excels_at' => [
            'High-refresh rate 1440p gaming',
            'Smooth 4K gaming (on most titles)',
            'Professional content creation (video editing, 3D rendering)',
            'Seamless live streaming at high quality',
            'Future-proof performance for upcoming titles'
        ]
    ],
    'workstation' => [
        'title' => 'High-End Workstation PC (RTX 4090 Build)',
        'price' => '₱250,000+',
        'tagline' => 'Designed for ultimate productivity and professional rendering.',
        'description_long' => 'This High-End Workstation PC is engineered for peak performance in professional applications like 3D rendering, video editing, CAD, and scientific simulations. Equipped with the top-tier NVIDIA GeForce RTX 4090 and an Intel Core i9 processor with abundant RAM, it ensures unparalleled speed and stability for your most demanding tasks. Ideal for engineers, architects, video editors, and animators.',
        'images' => [
            'img/game-6.webp', 
            'https://placehold.co/800x450/2b2b2b/ffffff?text=Workstation+GPU+CPU',
            'https://placehold.co/800x450/3b3b3b/ffffff?text=Workstation+Cooling',
        ],
        'specifications' => [
            'Processor' => 'Intel Core i9-13900K (13th Gen)',
            'Graphics Card' => 'NVIDIA GeForce RTX 4090 (24GB GDDR6X)',
            'RAM' => '64GB DDR5 6400MHz (4x16GB)',
            'Storage' => '2TB NVMe PCIe 4.0 SSD + 4TB HDD',
            'Motherboard' => 'Gigabyte Z790 Aorus Master',
            'Power Supply' => '1200W 80+ Platinum Fully Modular',
            'Case' => 'Fractal Design Define 7 XL',
            'Cooling' => 'Custom 420mm AIO Liquid Cooler',
            'Operating System' => 'Windows 11 Pro (Licensed)',
        ],
        'what_it_excels_at' => [
            'Extreme 3D rendering and simulation',
            '4K+ video editing and post-production',
            'Large dataset analysis',
            'Machine learning and AI development',
            'Heavy multitasking with multiple applications'
        ]
    ],
    'streaming' => [
        'title' => 'Professional Streaming Build (RTX 4070 Ti)',
        'price' => '₱150,000',
        'tagline' => 'Stream, game, and create simultaneously without compromise.',
        'description_long' => 'The Professional Streaming Build is optimized for content creators who want to deliver high-quality streams without impacting gameplay performance. Featuring an NVIDIA GeForce RTX 4070 Ti, a powerful AMD Ryzen 7 processor, and ample fast RAM, this system ensures smooth encoding, crystal-clear audio, and fluid gameplay. Perfect for Twitch, YouTube, and other streaming platforms.',
        'images' => [
            'img/game-3.jpg',
            'https://placehold.co/800x450/2b2b2b/ffffff?text=Streaming+Encoder',
            'https://placehold.co/800x450/3b3b3b/ffffff?text=Streaming+MicSetup',
        ],
        'specifications' => [
            'Processor' => 'AMD Ryzen 7 7700X',
            'Graphics Card' => 'NVIDIA GeForce RTX 4070 Ti (12GB GDDR6X)',
            'RAM' => '32GB DDR5 6000MHz (2x16GB)',
            'Storage' => '1TB NVMe PCIe 4.0 SSD',
            'Motherboard' => 'MSI MAG B650 Tomahawk WiFi',
            'Power Supply' => '850W 80+ Gold Fully Modular',
            'Case' => 'NZXT H7 Flow',
            'Cooling' => 'Noctua NH-D15 (Air Cooler)',
            'Operating System' => 'Windows 11 Home (Licensed)',
        ],
        'what_it_excels_at' => [
            'Simultaneous high-quality streaming and gaming',
            'Efficient video encoding and transcoding',
            'Multi-application workflow for content creation',
            'Responsive performance for interactive streams',
            'Reliable and stable operation for long sessions'
        ]
    ],
    'editing-rig' => [
        'title' => '4K Video Editing & Design Rig (RTX 3060)',
        'price' => '₱60,000',
        'tagline' => 'Accelerate your creative workflow with powerful rendering capabilities.',
        'description_long' => 'This Editing & Design Rig is built for aspiring and professional content creators focused on video editing, graphic design, and photo manipulation. With an NVIDIA GeForce RTX 3060, a capable Intel Core i5 processor, and fast storage, it provides a responsive experience for demanding software like Adobe Premiere Pro, Photoshop, and DaVinci Resolve. Get ready to render faster and design smoother!',
        'images' => [
            'img/game-2.jpg', 
            'https://placehold.co/800x450/2b2b2b/ffffff?text=Editing+Software',
            'https://placehold.co/800x450/3b3b3b/ffffff?text=Editing+Storage',
        ],
        'specifications' => [
            'Processor' => 'Intel Core i5-12600K',
            'Graphics Card' => 'NVIDIA GeForce RTX 3060 (12GB GDDR6)',
            'RAM' => '32GB DDR4 3600MHz (2x16GB)',
            'Storage' => '500GB NVMe PCIe 3.0 SSD + 2TB HDD',
            'Motherboard' => 'ASUS Prime B660M-A WiFi D4',
            'Power Supply' => '750W 80+ Bronze',
            'Case' => 'Corsair 4000D Airflow',
            'Cooling' => 'Deepcool AK620 (Air Cooler)',
            'Operating System' => 'Windows 10 Home (Licensed)',
        ],
        'what_it_excels_at' => [
            'Smooth 4K video editing and preview',
            'Fast image rendering and manipulation',
            'Efficient handling of large design files',
            'Seamless multitasking across creative applications',
            'Reliable performance for daily professional use'
        ]
    ],
    'budget-gaming' => [
        'title' => 'Budget-Friendly Gaming PC (RX 6600)',
        'price' => '₱50,000 - ₱70,000',
        'tagline' => 'Affordable power for 1080p gaming at excellent frame rates.',
        'description_long' => 'Our Budget-Friendly Gaming PC offers fantastic value without sacrificing core gaming performance. Featuring an AMD Radeon RX 6600 graphics card and a capable AMD Ryzen 5 processor, this build is perfect for playing popular esports titles and AAA games at 1080p resolution with medium to high settings. It\'s a solid entry point into PC gaming that balances cost with playability.',
        'images' => [
            'img/game-5.webp',
            'https://placehold.co/800x450/2b2b2b/ffffff?text=Budget+Gaming+Bench',
            'https://placehold.co/800x450/3b3b3b/ffffff?text=Budget+Gaming+Upgrade',
        ],
        'specifications' => [
            'Processor' => 'AMD Ryzen 5 5600',
            'Graphics Card' => 'AMD Radeon RX 6600 (8GB GDDR6)',
            'RAM' => '16GB DDR4 3200MHz (2x8GB)',
            'Storage' => '500GB NVMe PCIe 3.0 SSD',
            'Motherboard' => 'Gigabyte B550M DS3H',
            'Power Supply' => '600W 80+ Bronze',
            'Case' => 'Montech X3 Mesh',
            'Cooling' => 'AMD Wraith Stealth (Stock)',
            'Operating System' => 'Windows 10 Home (Trial)',
        ],
        'what_it_excels_at' => [
            '1080p high-refresh rate gaming',
            'Playing popular esports titles smoothly',
            'Running modern AAA games at medium settings',
            'Excellent value for money',
            'Upgradeable platform for future improvements'
        ]
    ],
    'office-productivity' => [
        'title' => 'Efficient Office & Productivity PC',
        'price' => '₱30,000',
        'tagline' => 'Reliable and quiet performance for daily tasks and study.',
        'description_long' => 'This Efficient Office & Productivity PC is designed for users who need a dependable and quiet system for everyday computing. Ideal for work, study, web browsing, and general multimedia consumption, it offers responsive performance with an Intel Core i3 processor and fast SSD storage. Its compact design and low power consumption make it perfect for any home or office environment.',
        'images' => [
            'img/game-6.webp', 
            'https://placehold.co/800x450/2b2b2b/ffffff?text=Office+Workspace',
            'https://placehold.co/800x450/3b3b3b/ffffff?text=Office+Quiet',
        ],
        'specifications' => [
            'Processor' => 'Intel Core i3-12100 (12th Gen)',
            'Graphics Card' => 'Integrated Intel UHD Graphics 730',
            'RAM' => '8GB DDR4 3200MHz (1x8GB)',
            'Storage' => '256GB NVMe PCIe 3.0 SSD',
            'Motherboard' => 'ASUS Prime H610M-A D4',
            'Power Supply' => '450W 80+ White',
            'Case' => 'Cooler Master MasterBox Q300L',
            'Cooling' => 'Intel Stock Cooler',
            'Operating System' => 'Windows 11 Home (Licensed)',
        ],
        'what_it_excels_at' => [
            'Smooth web browsing and office applications',
            'Efficient multitasking for daily productivity',
            'Quiet operation, ideal for shared spaces',
            'Compact and space-saving design',
            'Energy-efficient for lower power bills'
        ]
    ],
];

$build_id = $_GET['build'] ?? 'gaming-pc'; 
$build_data = $all_builds_data[$build_id] ?? null;

if (empty($build_data)) {
    
    header('Location: builds.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($build_data['title']); ?> - PC Crafts</title>
    <!-- Link To Main CSS -->
    <link rel="stylesheet" href="css/style.css" />
    <!-- BoxIcons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <!-- Fav Icon -->
    <link rel="shortcut icon" href="img/fav-icon.png" type="image/x-icon" />    
       
    
</head>
<body>
    <!-- Header -->
    <header>
      <!-- Nav -->
      <div class="nav container">
        <!-- Logo -->
        <a href="home.php" class="logo"> PC <span>Crafts</span> </a>

        <!-- Menu Icon for Mobile (Hamburger) -->
        <div class="menu-icon">
            <i class='bx bx-menu'></i>
        </div>

        <!-- Nav Links -->
        <div class="navbar">
          <li><a href="home.php" class="nav-link">Home</a></li>
          <li><a href="builds.php" class="nav-link">PC Builds</a></li>
          <li><a href="articles.php" class="nav-link">Articles</a></li>
          <li><a href="guides.php" class="nav-link">Guides</a></li>
        </div> <!-- Closing navbar div -->

        <!-- Profile/Login/Logout Buttons -->
        <div class="nav-icons">
            <?php if (isset($_SESSION['id'])): ?>
                <div class="login-btn">
                    <a href="#" class="nav-link">
                        <i class='bx bxs-user-circle'></i>
                    </a>
                </div>
                <div class="drop-login">
                    <a href="profiles.php" class="nav-link drop-link">Profile</a>
                    <a href="logout.php" class="nav-link drop-link">Logout</a>
                </div>
            <?php else: ?>
                <a href="login.html" class="nav-link">Login</a>
                <a href="register.html" class="nav-link">Register</a>
            <?php endif; ?>
        </div>
      </div>
    </header>

    <!-- Build Detail Section -->
    <section class="build-detail-section container">
        <a href="builds.php" class="back-to-builds"><i class='bx bx-arrow-back'></i> Back to All Builds</a>

        <h1 class="build-title"><?php echo htmlspecialchars($build_data['title']); ?></h1>
        <p class="build-tagline"><?php echo htmlspecialchars($build_data['tagline']); ?></p>

        <div class="build-hero-image">
            <img src="<?php echo htmlspecialchars($build_data['images'][0]); ?>" alt="<?php echo htmlspecialchars($build_data['title']); ?>">
        </div>

        <div class="build-content-grid">
            <div class="build-overview">
                <h3>Overview</h3>
                <p><?php echo nl2br(htmlspecialchars($build_data['description_long'])); ?></p>

                <h4>Excels At:</h4>
                <ul class="excels-list">
                    <?php foreach ($build_data['what_it_excels_at'] as $point): ?>
                        <li><i class='bx bx-check-circle'></i> <?php echo htmlspecialchars($point); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="build-specs">
                <h3>Specifications</h3>
                <div class="specs-list">
                    <?php foreach ($build_data['specifications'] as $key => $value): ?>
                        <div class="spec-item">
                            <span class="spec-label"><?php echo htmlspecialchars($key); ?>:</span>
                            <span class="spec-value"><?php echo htmlspecialchars($value); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="build-price">
                    Price: <span><?php echo htmlspecialchars($build_data['price']); ?></span>
                </div>

                <div class="build-actions">
                    <a href="#" class="btn primary-btn">Inquire Now</a>
                    <a href="#" class="btn secondary-btn">Customize This Build</a>
                </div>
            </div>
        </div>

        <!-- Optional: Additional image gallery -->
        <?php if (count($build_data['images']) > 1): ?>
            <div class="build-gallery">
                <h3>More Views</h3>
                <div class="gallery-grid">
                    <?php for ($i = 1; $i < count($build_data['images']); $i++): ?>
                        <img src="<?php echo htmlspecialchars($build_data['images'][$i]); ?>" alt="<?php echo htmlspecialchars($build_data['title']); ?> - Image <?php echo $i; ?>">
                    <?php endfor; ?>
                </div>
            </div>
        <?php endif; ?>

    </section>

    <!-- Footer -->
    <footer class="footer container">
      <div class="footer-box">
        <a href="home.php" class="footer-logo">PC <span>Crafts</span></a>
        <p>Your guide to the right PC build for every purpose.</p>
        <div class="social">
          <a href="#"><i class='bx bxl-facebook'></i></a>
          <a href="#"><i class='bx bxl-youtube'></i></a>
        </div>
      </div>
      <div class="footer-box">
        <h2 class="footer-title">PC Builds</h2>
        <a href="builds.php">Gaming (₱100,000+)</a>
        <a href="builds.php">Editing (₱60,000+)</a>
        <a href="builds.php">Streaming (₱200,000+)</a>
        <a href="builds.php">Office & Study (₱20,000+)</a>
      </div>
      <div class="footer-box">
        <h2 class="footer-title">Company</h2>
        <a href="#">About Us</a>
        <a href="#">Contact</a>
      </div>
    </footer>

    <!-- Copyright -->
    <div class="copyright container">
      <p>&#169; 2025 PC Crafts | All rights reserved</p>
    </div>

    <!-- Main JavaScript (if using external, otherwise place inline here as before) -->
    <!-- For simplicity and consistency, I'll assume your main.js or an inline script handles this -->
    <script src="js/main.js"></script>
    <script>
        // --- Navigation Bar and Dropdown Logic (Copied from articles.php for consistency) ---
        document.addEventListener('DOMContentLoaded', function() {
            let loginBtn = document.querySelector(".login-btn");
            let dropLogin = document.querySelector(".drop-login");

            if (loginBtn && dropLogin) {
                loginBtn.onclick = () => {
                    dropLogin.classList.toggle("drop-login-open");
                };
            }

            let menu = document.querySelector(".menu-icon");
            let navbar = document.querySelector(".navbar");

            if (menu && navbar) {
                menu.onclick = () => {
                    menu.classList.toggle("move");
                    navbar.classList.toggle("open-menu");
                };
            }

            window.onscroll = () => {
                if (menu) menu.classList.remove("move");
                if (navbar) navbar.classList.remove("open-menu");
                if (dropLogin) dropLogin.classList.remove("drop-login-open");
            };

            let header = document.querySelector("header");
            if (header) {
                window.addEventListener("scroll", () => {
                    header.classList.toggle("shadow", window.scrollY > 0);
                });
            }
        });
    </script>
</body>
</html>
