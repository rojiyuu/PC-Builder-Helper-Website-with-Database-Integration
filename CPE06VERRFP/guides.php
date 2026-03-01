<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutorials - PC Crafts Guides</title>
    <!-- Link To CSS -->
    <link rel="stylesheet" href="css/style.css" />
    <!-- BoxIcons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <!-- Fav Icon -->
    <link rel="shortcut icon" href="img/fav-icon.png" type="image/x-icon" />
    <style>
        .header-content {
            padding: 120px 20px 40px; /* Adjust top padding to clear fixed header */
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
            color: var(--text-color);
        }

        .header-content .header {
            font-size: 2.8rem;
            color: var(--main-color);
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .header-content p {
            font-size: 1.1rem;
            color: var(--text-alter-color);
            line-height: 1.6;
        }

        .guide-blog.container {
            padding: 40px 20px 60px;
            max-width: 900px;
            margin: 0 auto;
            color: var(--text-color);
            background-color: var(--bg-color); /* Ensure section background matches body */
        }

        .guide-blog h2 {
            font-size: 2.2rem;
            color: var(--main-color);
            margin-bottom: 30px;
            text-align: center;
        }

        .guide-section {
            background-color: var(--container-color);
            border-radius: 10px;
            padding: 25px 30px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .guide-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
        }

        .guide-section h3 {
            font-size: 1.5rem;
            color: var(--second-color);
            margin-bottom: 10px;
        }

        .guide-section p {
            font-size: 1rem;
            line-height: 1.6;
            color: var(--text-color);
            margin-bottom: 15px; /* Added margin for links */
        }

        .guide-section .shopee-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #EE4D2D; /* Shopee brand color */
            text-decoration: none;
            font-weight: 500;
            margin-top: 10px;
            transition: color 0.3s ease;
        }

        .guide-section .shopee-link:hover {
            color: #ff725c; /* Lighter Shopee color on hover */
            text-decoration: underline;
        }

        .guide-section .shopee-link .bx {
            font-size: 1.1rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .header-content {
                padding: 100px 15px 30px;
            }
            .header-content .header {
                font-size: 2rem;
            }
            .header-content p {
                font-size: 0.95rem;
            }
            .guide-blog h2 {
                font-size: 1.8rem;
                margin-bottom: 20px;
            }
            .guide-section {
                padding: 20px;
                margin-bottom: 20px;
            }
            .guide-section h3 {
                font-size: 1.3rem;
            }
            .guide-section p {
                font-size: 0.9rem;
            }
            .guide-section .shopee-link {
                font-size: 0.9rem;
            }
        }
    </style>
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
        </div>
      </div>
    </header>
    <div class="header-content">
        <h1 class="header">How to Build a PC: The Ultimate Beginner's Guide</h1>
        <p>First-timer to PC building, or just need a 2025 refresher? Follow our ultimate step-by-step guide to assembling a modern desktop just the way you like it.</p>
    </div>
    <section class="guide-blog container">
        <h2>Choosing the Key Components</h2>
        <article class="guide-section">
            <h3>The PC Case</h3>
            <p>This is your PC’s shell. Choose a case based on size (ATX, mATX, ITX), airflow, and style. Popular brands include **Lian Li, Fractal Design, NZXT, and Corsair**. Make sure it fits your components.</p>
            <a href="https://shopee.ph/search?keyword=pc+case" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find PC Cases on Shopee</a>
        </article>
        <article class="guide-section">
            <h3>The Motherboard</h3>
            <p>The foundation of your PC. Select one compatible with your CPU and desired features like Wi-Fi, RGB headers, and PCIe slots. Look for brands like **ASUS, MSI, Gigabyte, and ASRock**.</p>
            <a href="https://shopee.ph/search?keyword=motherboard" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find Motherboards on Shopee</a>
        </article>
        <article class="guide-section">
            <h3>The CPU and the CPU Cooler</h3>
            <p>Pick a processor based on what you’ll do—Intel or AMD. Pair it with an appropriate cooler—air or liquid—for performance and silence. Leading CPU brands are **Intel and AMD**. For coolers, consider **Noctua, Arctic, Cooler Master, or NZXT**.</p>
            <a href="https://shopee.ph/search?keyword=cpu" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find CPUs on Shopee</a>
            <br>
            <a href="https://shopee.ph/search?keyword=cpu+cooler" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find CPU Coolers on Shopee</a>
        </article>
        <article class="guide-section">
            <h3>The Memory Kit</h3>
            <p>Most builds need 16GB to 32GB of RAM. Choose high-speed DDR4 or DDR5, depending on your motherboard's support. Top RAM brands include **Corsair, G.Skill, Kingston, and Crucial**.</p>
            <a href="https://shopee.ph/search?keyword=ram" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find RAM on Shopee</a>
        </article>
        <article class="guide-section">
            <h3>The Storage: SSDs and Hard Drives</h3>
            <p>Use NVMe M.2 SSDs for fast boot and load times. Add SATA SSDs or HDDs for extra space. Recommended brands are **Samsung, Western Digital, Crucial, and Seagate** (for HDDs).</p>
            <a href="https://shopee.ph/search?keyword=nvme+ssd" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find SSDs on Shopee</a>
            <br>
            <a href="https://shopee.ph/search?keyword=hard+drive" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find Hard Drives on Shopee</a>
        </article>
        <article class="guide-section">
            <h3>The Power Supply</h3>
            <p>Buy a reliable PSU with enough wattage (e.g., 650W–850W). Look for at least an 80+ Bronze certification. Consider brands like **Corsair, Seasonic, EVGA, and be quiet!**.</p>
            <a href="https://shopee.ph/search?keyword=power+supply+pc" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find Power Supplies on Shopee</a>
        </article>
        <article class="guide-section">
            <h3>The Graphics Card</h3>
            <p>Essential for gaming or GPU-heavy tasks. Choose based on performance needs and monitor resolution (1080p, 1440p, or 4K). Primary manufacturers are **NVIDIA (GeForce RTX/GTX) and AMD (Radeon RX)**, with board partners like **ASUS, MSI, Gigabyte, and Zotac**.</p>
            <a href="https://shopee.ph/search?keyword=graphics+card" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find Graphics Cards on Shopee</a>
        </article>
        <article class="guide-section">
            <h3>Some Extra Bits: RGB Fans & USB Hub</h3>
            <p>Enhance airflow and aesthetics with RGB fans. Internal USB hubs can help manage additional accessories and cooling setups. For fans, check out **Corsair, Lian Li, Arctic, and Noctua**. For USB hubs, brands like **NZXT or powered Anker hubs** are reliable.</p>
            <a href="https://shopee.ph/search?keyword=pc+rgb+fans" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find RGB Fans on Shopee</a>
            <br>
            <a href="https://shopee.ph/search?keyword=internal+usb+hub+pc" target="_blank" class="shopee-link"><i class='bx bxs-shopping-bag'></i> Find USB Hubs on Shopee</a>
        </article>
        <h2>Performing the PC Build, Part by Part</h2>
        <article class="guide-section">
            <h3>1. Gather Your Tools</h3>
            <p>You’ll need a Phillips-head screwdriver, thermal paste (if not pre-applied), and zip ties or Velcro straps for cable management.</p>
        </article>
        <article class="guide-section">
            <h3>2. Install the CPU on the Motherboard</h3>
            <p>Carefully place the CPU into the socket, aligning the triangle mark. Lock it in gently using the retention arm.</p>
        </article>
        <article class="guide-section">
            <h3>3. Install the Memory on the Motherboard</h3>
            <p>Open the RAM slots, align the notch, and press down until both sides click into place.</p>
        </article>
        <article class="guide-section">
            <h3>4. Install the M.2 SSD on the Motherboard</h3>
            <p>Insert the SSD at an angle and secure it with a screw. Check for heatsinks if your board has one.</p>
        </article>
        <article class="guide-section">
            <h3>5. Mount the Motherboard in the Case</h3>
            <p>Align the I/O shield, then screw the board into standoffs inside the case.</p>
        </article>
        <article class="guide-section">
            <h3>6. Connect the Case Cables to the Motherboard</h3>
            <p>Plug in the front panel headers (power, reset, USB, audio) carefully—consult your motherboard manual.</p>
        </article>
        <article class="guide-section">
            <h3>7. Mount the CPU Cooler and Radiator</h3>
            <p>Follow the cooler's manual. Apply thermal paste if needed, and secure the cooler evenly. Mount the radiator if liquid cooling.</p>
        </article>
        <article class="guide-section">
            <h3>8. Install the Power Supply, and Plug In Its Cabling</h3>
            <p>Screw in the PSU, route the cables neatly, and connect the 24-pin, CPU 8-pin, and PCIe cables as needed.</p>
        </article>
        <article class="guide-section">
            <h3>9. Mount and Connect the SATA Drives</h3>
            <p>Use SATA data and power cables for HDDs/2.5" SSDs. Secure them in the drive cages.</p>
        </article>
        <article class="guide-section">
            <h3>10. Install a Wi-Fi Card</h3>
            <p>If your motherboard lacks Wi-Fi, install a PCIe or USB-based Wi-Fi adapter. Attach antennas if required.</p>
        </article>
        <article class="guide-section">
            <h3>11. Mount and Connect Case Fans/RGB</h3>
            <p>Install fans with airflow direction in mind. Use motherboard fan headers or splitters. Sync RGB via software or hub.</p>
        </article>
        <article class="guide-section">
            <h3>12. Install the Graphics Card</h3>
            <p>Insert the GPU into the PCIe slot, secure it with screws, and plug in any required PCIe power cables.</p>
        </article>
        <article class="guide-section">
            <h3>13. Perform the Final Cable Management</h3>
            <p>Use zip ties or Velcro straps to clean up the cables. Ensure airflow isn’t blocked and panels can close properly.</p>
        </article>
        <article class="guide-section">
            <h3>14. Boot to BIOS and Install the OS</h3>
            <p>Power on the system, enter BIOS (usually via DEL or F2), check temperatures, boot from a USB installer, and install your OS.</p>
        </article>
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
        <a href="about.php">About Us</a>
        <a href="contact.php">Contact</a>
      </div>
    </footer>

    <!-- Copyright -->
    <div class="copyright container">
      <p>&#169; 2025 PC Crafts | All rights reserved</p>
    </div>
    
    <!-- Inline JavaScript for navigation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Navigation Bar and Dropdown Logic (Copied from articles.php for consistency) ---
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
