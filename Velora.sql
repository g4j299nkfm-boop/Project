-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 09:46 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `l`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`) VALUES
(1, 'Smartphones', 'smartphones', 'Mobile phones and accessories', 1),
(2, 'Laptops', 'laptops', 'Notebooks, ultrabooks and gaming laptops', 1),
(3, 'Audio', 'audio', 'Headphones, earbuds and speakers', 1),
(4, 'Monitors', 'monitors', 'Desktop and gaming displays', 1),
(5, 'Components', 'components', 'CPUs, GPUs, RAM and storage', 1),
(6, 'Accessories', 'accessories', 'Chargers, cables, hubs and cases', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `contact_name` varchar(100) DEFAULT NULL,
  `contact_email` varchar(150) DEFAULT NULL,
  `contact_phone` varchar(40) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` varchar(30) NOT NULL DEFAULT 'Pending',
  `transaction_reference` varchar(255) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `sku` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `sku`, `description`, `price`, `stock`, `is_active`, `created_at`) VALUES
(1, 5, 'AMD Ryzen 5 5500 Desktop Processor', 'CPU-AMD-R5-5500', '6-core/12-thread Zen 3 CPU, 3.6-4.2GHz, 65W TDP, AM4 socket, no integrated graphics.\nSource: https://elyamamastore.com/products/ryzen-5-5500-6-core-12-thread', 4500.00, 10, 1, '2026-11-29 21:42:33'),
(2, 5, 'AMD Ryzen 5 5600 Desktop Processor (Tray)', 'CPU-AMD-R5-5600', '6-core/12-thread Zen 3 CPU, 3.5-4.4GHz, 65W TDP, AM4 socket, PCIe 4.0, no integrated graphics.\nSource: https://ahw.store/products/amd-ryzen-5-5600-processor-6-cores-12-threads-4-4-ghz-mhz-max-boost-am4-socket-radeon-graphics-tray', 6399.00, 12, 1, '2026-11-29 21:42:33'),
(3, 5, 'Intel Core i5-12400F Desktop Processor', 'CPU-INT-I5-12400F', '6-core/12-thread Alder Lake CPU, 2.5-4.4GHz, 65W TDP, LGA1700 socket, DDR4/DDR5, no iGPU (F).\nSource: https://elyamamastore.com/products/intel-core-i5-12400f', 7000.00, 10, 1, '2026-11-29 21:42:33'),
(4, 5, 'Intel Core i5-13400F Desktop Processor (Tray)', 'CPU-INT-I5-13400F', '10 cores (6P+4E)/16 threads, 2.5-4.6GHz, 65W TDP, LGA1700 socket, DDR4/DDR5, no iGPU (F).\nSource: https://elyamamastore.com/products/intel-i5-13400f-10-cores-16-tray', 6000.00, 10, 1, '2026-11-29 21:42:33'),
(5, 5, 'AMD Ryzen 5 7600 Desktop Processor (Tray)', 'CPU-AMD-R5-7600', '6-core/12-thread Zen 4 CPU, 3.8-5.1GHz, 65W TDP, AM5 socket, DDR5, PCIe 5.0, Radeon graphics.\nSource: https://ahw.store/products/amd-ryzen-5-7600-processor-6-cores-12-threads-5-1-ghz-max-boost-am5-socket-radeon-graphics-tray', 8599.00, 10, 1, '2026-11-29 21:42:33'),
(6, 5, 'Gigabyte B550M K DDR4 AM4 Motherboard', 'MB-GB-B550MK', 'Micro-ATX AMD B550 board for Ryzen 3000/5000, 4x DDR4, M.2 NVMe + SATA, HDMI + DVI.\nSource: https://ahw.store/products/gigabyte-b550m-k-ddr4-am4-m-atx-motherboard-black', 5199.00, 12, 1, '2026-11-29 21:42:33'),
(7, 5, 'MSI PRO H610M-E DDR4 LGA1700 Motherboard', 'MB-MSI-H610ME', 'Micro-ATX Intel H610 board for 12th-14th gen Core, 2x DDR4, M.2 NVMe + SATA.\nSource: https://ahw.store/products/msi-pro-h610m-e-ddr4-lga1700-m-atx-motherboard', 3999.00, 12, 1, '2026-11-29 21:42:33'),
(8, 5, 'MSI PRO B760M-P DDR4 LGA1700 Motherboard', 'MB-MSI-B760MP', 'Micro-ATX Intel B760 board for 12th-14th gen Core, 4x DDR4, M.2 NVMe + SATA.\nSource: https://ahw.store/products/msi-pro-b760m-p-ddr4-lga1700-m-atx-motherboard-black', 5699.00, 10, 1, '2026-11-29 21:42:33'),
(9, 5, 'Gigabyte B850M DS3H DDR5 AM5 Motherboard', 'MB-GB-B850MDS3H', 'Micro-ATX AMD B850 board for Ryzen 7000/8000/9000 AM5, 4x DDR5, PCIe 5.0 M.2 + SATA.\nSource: https://ahw.store/products/gigabyte-b850m-ds3h-ddr5-am5-m-atx-motherboard-black-1', 9299.00, 8, 1, '2026-11-29 21:42:33'),
(10, 5, 'MSI GeForce RTX 3050 VENTUS 2X 6GB OC', 'GPU-MSI-3050-6G', 'Entry 1080p gaming card, 6GB GDDR6, 70W TGP, no external power connector needed.\nSource: https://ahw.store/products/msi-geforce-rtx-3050-ventus-2x-6gb-gddr6-oc-graphics-card-black', 16999.00, 8, 1, '2026-11-29 21:42:33'),
(11, 5, 'MSI GeForce RTX 5050 8G VENTUS 2X OC', 'GPU-MSI-5050-8G', '1080p gaming with DLSS 4, 8GB GDDR6, 130W TGP, single 8-pin power connector.\nSource: https://ahw.store/products/msi-geforce-rtx-5050-8g-ventus-2x-oc', 23040.00, 8, 1, '2026-11-29 21:42:33'),
(12, 5, 'ZOTAC GeForce RTX 3060 Twin Edge 12GB', 'GPU-ZT-3060-12G', '1080p/1440p gaming card with 12GB GDDR6, 170W TGP, 8-pin power connector.\nSource: https://ahw.store/products/zotac-rtx-3060-twin-edge-12gb-gddr6-black', 28999.00, 8, 1, '2026-11-29 21:42:33'),
(13, 5, 'MSI GeForce RTX 5060 VENTUS 2X OC 8GB GDDR7', 'GPU-MSI-5060-8G', '1080p/1440p gaming with DLSS 4, 8GB GDDR7, 145W TGP, PCIe 5.0, 8-pin power connector.\nSource: https://ahw.store/products/msi-geforce-rtx-5060-ventus-2x-oc-8gb-gddr7', 33199.00, 8, 1, '2026-11-29 21:42:33'),
(14, 5, 'HIKSEMI HIKER 8GB DDR4 3200MHz CL22', 'RAM-HS-8G-D4', 'Single 8GB DDR4 UDIMM, 3200MHz CL22, for AM4 and Intel DDR4 builds.\nSource: https://ahw.store/products/hiksemi-hiker-8gb-3200mhz-cl22-ddr4-black', 3250.00, 20, 1, '2026-11-29 21:42:33'),
(15, 5, 'Kingston FURY Beast 16GB DDR4 3200MHz', 'RAM-KF-16G-D4', '16GB DDR4 UDIMM, 3200MHz CL22, low-profile heatspreader, plug-and-play.\nSource: https://ahw.store/products/kingston-fury-beast-16gb-3200mhz-cl22-ddr4-ram-black', 5999.00, 20, 1, '2026-11-29 21:42:33'),
(16, 5, 'ADATA 16GB DDR5 5600MHz CL46', 'RAM-AD-16G-D5', '16GB DDR5 UDIMM, 5600MHz CL46, for AM5 and Intel DDR5 platforms.\nSource: https://ahw.store/products/adata-16gb-5600mhz-cl46-ddr5-ram-black', 14499.00, 15, 1, '2026-11-29 21:42:33'),
(17, 5, 'Kingston FURY Beast 16GB 6000MT/s DDR5 CL36', 'RAM-KF-16G-D5', '16GB DDR5 UDIMM, 6000MT/s CL36, Intel XMP 3.0 and AMD EXPO ready.\nSource: https://ahw.store/products/kingston-fury-beast-16gb-ddr5-6000mt-s-ram', 16500.00, 15, 1, '2026-11-29 21:42:33'),
(18, 5, 'Kingston NV3 500GB NVMe PCIe 4.0 SSD (SNV3S/500G)', 'SSD-KN-NV3-500', 'M.2 2280 NVMe PCIe 4.0 x4 SSD, up to 6000MB/s read, great boot/game drive.\nSource: https://ahw.store/products/kingston-nv3-nvme-pcie-4-0-500gb-internal-ssd-m2-2280', 5340.00, 20, 1, '2026-11-29 21:42:33'),
(19, 5, 'WD Blue SN5000 1TB NVMe PCIe 4.0 SSD', 'SSD-WD-SN5000-1T', 'M.2 2280 NVMe PCIe 4.0 SSD, up to 5150MB/s read, 1TB capacity.\nSource: https://ahw.store/products/wd-blue-sn5000-1tb-nvme-pcie-gen4-internal-ssd', 9640.00, 15, 1, '2026-11-29 21:42:33'),
(20, 5, 'Crucial BX500 1TB 3D NAND SATA SSD', 'SSD-CR-BX500-1T', '2.5-inch SATA III SSD, 1TB 3D NAND, up to 540MB/s read, easy upgrade drive.\nSource: https://ahw.store/products/crucial-bx500-1tb-3d-nand-sata-ssd', 7550.00, 18, 1, '2026-11-29 21:42:33'),
(21, 5, 'Seagate BarraCuda ST1000DM010 1TB 7200RPM HDD', 'HDD-SG-1T-7200', '3.5-inch internal HDD, 1TB, 7200RPM, 64MB cache, SATA 6Gb/s.\nSource: https://ahw.store/products/seagate-barracuda-st1000dm010-1tb-7200-rpm-64-mb-cache-3-5-hard-disk-drive', 3250.00, 20, 1, '2026-11-29 21:42:33'),
(22, 5, 'WD Blue WD10EZEX 1TB 7200RPM HDD', 'HDD-WD-1T-7200', '3.5-inch internal HDD, 1TB, 7200RPM, 64MB cache, SATA 6Gb/s.\nSource: https://ahw.store/products/western-digital-wd10ezex-1tb-7200-rpm-64-mb-cache-3-5-hard-disk-drive', 3499.00, 20, 1, '2026-11-29 21:42:33'),
(23, 5, 'Cooler Master Elite 660 Mid Tower Case', 'CASE-CM-ELITE660', 'Budget mid-tower case supporting ATX, Micro-ATX and Mini-ITX motherboards.\nSource: https://ahw.store/products/cooler-master-elite-660-mid-tower-case-black', 2999.00, 12, 1, '2026-11-29 21:42:33'),
(24, 5, 'Corsair 3200D RS ARGB Mid-Tower Case (Smoke)', 'CASE-CS-3200DRS', 'Mid-tower ATX case with ARGB fans, tempered glass, airflow front panel.\nSource: https://ahw.store/products/corsair-3200d-rs-argb-mid-tower-pc-case', 5850.00, 10, 1, '2026-11-29 21:42:33'),
(25, 5, 'AeroCool LUX 550W 80+ Bronze PSU', 'PSU-AE-LUX550', '550W non-modular ATX power supply, 80 Plus Bronze certified.\nSource: https://ahw.store/products/aerocool-lux-550w-80-bronze-non-modular-power-supply', 1899.00, 15, 1, '2026-11-29 21:42:33'),
(26, 5, 'Cooler Master MWE Bronze V3 750W PSU', 'PSU-CM-MWEBV3-750', '750W 230V non-modular ATX PSU, 80 Plus Bronze, 120mm HDB fan.\nSource: https://ahw.store/products/cooler-master-mwe-bronze-v3-230v-750w-power-supply', 3600.00, 15, 1, '2026-11-29 21:42:33'),
(27, 5, 'MSI MAG A850GL PCIE5 850W 80+ Gold PSU', 'PSU-MSI-A850GL', '850W fully modular ATX 3.1 PSU, 80 Plus Gold, PCIe 5.1 12VHPWR output.\nSource: https://ahw.store/products/msi-mag-a850gl-850w-gold-fully-modular-psu', 7010.00, 12, 1, '2026-11-29 21:42:33'),
(28, 5, 'ID-COOLING SE-214-XT V2 ARGB CPU Air Cooler', 'COOL-ID-SE214XT', 'Tower air cooler, 4 heatpipes, 120mm ARGB fan, Intel LGA1700/1200/115x and AMD AM5/AM4.\nSource: https://ahw.store/products/id-cooling-se-214-xt-v2-argb-4-heatpipe-direct-touch-with-120mm-hydraulic-bearing-fan-air-cpu-cooler', 950.00, 20, 1, '2026-11-29 21:42:33'),
(29, 5, 'ARCTIC Freezer 36 CPU Air Cooler', 'COOL-AR-FRZ36', 'Single-tower air cooler with P-series fan, supports LGA1851/1700 and AM5/AM4.\nSource: https://ahw.store/products/arctic-freezer-36', 1899.00, 18, 1, '2026-11-29 21:42:33'),
(30, 5, 'Cooler Master Hyper 212 Halo Black CPU Cooler', 'COOL-CM-H212HALO', 'Classic tower cooler, 154mm height, 120mm ARGB fan, LGA1700/1200 and AM5/AM4.\nSource: https://ahw.store/products/cooler-master-hyper-212-halo-black-cpu-cooler', 2950.00, 15, 1, '2026-11-29 21:42:33'),
(31, 2, 'MSI Modern 15 F1MG Business Laptop', 'LAP-MSI-MOD15F1MG', 'Intel Core 5 120U, 8GB DDR4, 512GB NVMe, 15.6 FHD 60Hz, Intel graphics, Urban Silver.\nSource: https://ahw.store/products/msi-modern-15-f1mg-business-laptop', 33750.00, 6, 1, '2026-11-29 21:42:33'),
(32, 2, 'HP 15 Laptop i5-13420H RTX 3050 144Hz', 'LAP-HP15-13420H', 'Intel Core i5-13420H, 8GB DDR4, 512GB SSD, RTX 3050 6GB, 15.6 FHD 144Hz, 70Wh battery.\nSource: https://ahw.store/products/hp-15-core-i5-13420h-8g-ddrr4-512ssd-vga-6g-rtx-3050-15-6-144hz-silver-4-cell-70-wh-battery', 55000.00, 6, 1, '2026-11-29 21:42:33'),
(33, 2, 'HP Victus 15 FA1036NE Gaming Laptop', 'LAP-HP-VIC15FA1036', 'Intel Core i5-13500H, 16GB DDR4, 512GB SSD, RTX 4050 6GB, 15.6 FHD 144Hz, Silver.\nSource: https://ahw.store/products/hp-victus-15-fa1036ne-laptop-core-i5-13500h-16gb-ddr4-512gb-ssd-rtx-4050-6gb-15-6-fhd-144hz-silver', 66000.00, 5, 1, '2026-11-29 21:42:33'),
(34, 2, 'Lenovo LOQ 15IRX10 Gaming Laptop', 'LAP-LN-LOQ15IRX10', 'Intel Core i7-14700HX, 16GB RAM, 512GB SSD, RTX 5060 8GB, 15.6 FHD 144Hz.\nSource: https://ahw.store/products/lenovo-loq-15irx10-gaming-laptop-i7-14700hx', 99800.00, 5, 1, '2026-11-29 21:42:33'),
(35, 1, 'Samsung Galaxy A15 4G (6GB/128GB)', 'PHN-SM-A15-6-128', '6.5-inch Super AMOLED FHD+ 90Hz, 50MP camera, 5000mAh battery, Android 14.\nSource: https://www.eastasiaeg.com/en/samsung-a15-6gb-ram-128gb-4g-light-blue.html', 7770.00, 15, 1, '2026-11-29 21:42:33'),
(36, 1, 'Xiaomi Redmi Note 13 (8GB/128GB)', 'PHN-XM-RN13-8-128', '6.67-inch AMOLED 120Hz FHD+, 108MP camera, 5000mAh with 33W charging, Android 13.\nSource: https://te.eg/w/redmi-note-13-8-128gb-7', 9299.00, 15, 1, '2026-11-29 21:42:33'),
(37, 1, 'Samsung Galaxy S24 5G (8GB/256GB)', 'PHN-SM-S24-8-256', '6.2-inch Dynamic AMOLED 2X 120Hz, 50MP triple camera, 4000mAh, Snapdragon/Exynos 5G.\nSource: https://ennap.com/products/samsung-galaxy-s24-5g', 35999.00, 8, 1, '2026-11-29 21:42:33'),
(38, 1, 'Apple iPhone 15 (128GB, Official Warranty)', 'PHN-AP-IP15-128', '6.1-inch Super Retina XDR OLED, A16 Bionic, 48MP main camera, USB-C, Dynamic Island.\nSource: https://2b.com.eg/en/apple-iphone-15-128gb-blue-official-warranty.html', 67649.00, 8, 1, '2026-11-29 21:42:33'),
(39, 4, 'MSI PRO MP251 24.5-inch Office Monitor', 'MON-MSI-MP251', '24.5-inch IPS Full HD office monitor, 100Hz, 1ms response, slim bezels.\nSource: https://ahw.store/products/msi-pro-mp251-office-monitor-24-5-inch-ips-fhd-100hz-1ms-black', 5499.00, 10, 1, '2026-11-29 21:42:33'),
(40, 4, 'Philips 27E2G2200 27-inch FHD 144Hz Monitor', 'MON-PH-27E2G2200', '27-inch Fast IPS Full HD, 144Hz, 0.5ms MPRT, AdaptiveSync, 300 nits, DP + HDMI.\nSource: https://ahw.store/products/philips-27e2g2200-27-fhd-ips-300nits-144hz-monitor', 6650.00, 10, 1, '2026-11-29 21:42:33'),
(41, 4, 'ASUS TUF Gaming VG259Q3A 24.5-inch 180Hz Monitor', 'MON-AS-VG259Q3A', '24.5-inch Fast IPS esports monitor, 180Hz, 1ms GTG, ELMB, FreeSync Premium.\nSource: https://ahw.store/products/asus-tuf-gaming-vg259q3a-25-inch-fhd-180hz-monitor', 8730.00, 8, 1, '2026-11-29 21:42:33'),
(42, 6, 'Redragon K552 GLY-R KUMARA Mechanical Keyboard', 'ACC-RD-K552KB', 'Tenkeyless mechanical gaming keyboard, Blue switches, rainbow backlight, USB wired.\nSource: https://ahw.store/products/redragon-k552-gly-r-kumara-wired-rainbow-mechanical-gaming-keyboard-blue-switch', 1499.00, 25, 1, '2026-11-29 21:42:33'),
(43, 6, 'Redragon M711 Cobra RGB Gaming Mouse', 'ACC-RD-M711MS', 'Wired gaming mouse, PixArt PMW3325 sensor, up to 10000 DPI, 7 programmable buttons.\nSource: https://ahw.store/products/redragon-m711-cobra-rgb-gaming-mouse', 850.00, 25, 1, '2026-11-29 21:42:33'),
(44, 3, 'Razer BlackShark V2 X Gaming Headset', 'AUD-RZ-BSV2X', 'Wired esports headset, 50mm drivers, 7.1 virtual surround, 3.5mm connection.\nSource: https://ahw.store/products/razer-blackshark-v2-x-gaming-headset-green', 2999.00, 15, 1, '2026-11-29 21:42:33'),
(45, 3, 'JBL Charge 6 Portable Bluetooth Speaker', 'AUD-JBL-CHARGE6', 'Portable IP68 speaker, 30W woofer + 15W tweeter, up to 24h playtime, Bluetooth 5.4.\nSource: https://ahw.store/products/jbl-charge-6-portable-bluetooth-speaker-red', 8530.00, 12, 1, '2026-11-29 21:42:33'),
(46, 6, 'TP-Link Archer A6 AC1200 Wireless Router', 'NET-TP-ARCHA6', 'AC1200 dual-band gigabit router, MU-MIMO, beamforming, 4x Gigabit LAN ports.\nSource: https://ahw.store/products/tp-link-archer-a6-ac1200-wireless-mu-mimo-gigabit-router', 1999.00, 20, 1, '2026-11-29 21:42:33'),
(47, 6, 'TP-Link LS1005G 5-Port Gigabit Switch', 'NET-TP-LS1005G', 'Unmanaged 5-port 10/100/1000 desktop switch, plug-and-play, fanless.\nSource: https://ahw.store/products/tp-link-ls1005g-5-port-desktop-switch-black', 800.00, 25, 1, '2026-11-29 21:42:33'),
(48, 6, 'TP-Link Archer T4U Plus AC1300 USB Wi-Fi Adapter', 'NET-TP-T4UPLUS', 'Dual-band AC1300 USB 3.0 Wi-Fi adapter with two high-gain adjustable antennas.\nSource: https://ahw.store/products/tp-link-archer-t4u-plus-usb-wifi-adapter', 2070.00, 20, 1, '2026-11-29 21:42:33'),
(49, 6, 'UGREEN Nexode 65W 3-Port GaN Charger', 'ACC-UG-65WGAN', '65W GaN travel charger, 2x USB-C + 1x USB-A, PD 3.0 and QC fast charge.\nSource: https://ahw.store/products/ugreen-65w-gan-fast-charger-3-port-usb-c-usb-a', 1890.00, 30, 1, '2026-11-29 21:42:33'),
(50, 6, 'Logitech C270 HD Webcam 720p', 'ACC-LG-C270', '720p HD webcam with noise-reducing microphone, 60-degree field of view, USB plug-and-play.\nSource: https://ahw.store/products/logitech-c270-hd-webcam-720p', 1430.00, 30, 1, '2026-11-29 21:42:33');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `is_primary`, `sort_order`) VALUES
(1, 1, 'https://elyamamastore.com/cdn/shop/files/AMD-Ryzen-5-5500-Processor-6-Core-Zen-3-Power-4-2GHz-Boost-AM4-Socket-Elyamama-36310753214695.jpg', 1, 0),
(2, 2, 'https://ahw.store/cdn/shop/files/amd-ryzen-5-5600-processor-6-cores-12-threads-44-ghz-mhz-max-boost-am4-socket-tray-9770834.webp', 1, 0),
(3, 3, 'https://elyamamastore.com/cdn/shop/files/Intel-Core-i5-12400F-6-Core-Performance-for-Gaming-Productivity-Elyamama-36359764803815.jpg', 1, 0),
(4, 4, 'https://elyamamastore.com/cdn/shop/files/Intel-Core-i5-13400F-10-Cores-16-Threads-Up-to-4-6-GHz-Processor-Raptor-Lake-Performance-Elyamama-36359767064807.jpg', 1, 0),
(5, 5, 'https://ahw.store/cdn/shop/files/amd-cpu-r5-7600-t-69f8edfd13fc6.webp', 1, 0),
(6, 6, 'https://ahw.store/cdn/shop/files/gigabyte-b550m-k-ddr4-am4-m-atx-motherboard-black-2782711.webp', 1, 0),
(7, 7, 'https://ahw.store/cdn/shop/files/msi-pro-h610m-e-ddr4-lga1700-m-atx-motherboard-2579599.webp', 1, 0),
(8, 8, 'https://ahw.store/cdn/shop/files/msi-mb-b760m-p-69f891000e091.webp', 1, 0),
(9, 9, 'https://ahw.store/cdn/shop/files/gb-mb-b850m-ds3h-69f85f1767f63.webp', 1, 0),
(10, 10, 'https://ahw.store/cdn/shop/files/msi-geforce-rtx-3050-ventus-2x-6gb-gddr6-oc-graphics-card-black-4434927.webp', 1, 0),
(11, 11, 'https://ahw.store/cdn/shop/files/msi-geforce-rtx-5050-8g-ventus-2x-oc-graphics-card-7085298.jpg', 1, 0),
(12, 12, 'https://ahw.store/cdn/shop/files/zotac-rtx-3060-twin-edge-12gb-gddr6-black-4709826.jpg', 1, 0),
(13, 13, 'https://ahw.store/cdn/shop/files/msi-geforce-rtx-5060-ventus-2x-oc-8gb-gddr7-8082078.webp', 1, 0),
(14, 14, 'https://ahw.store/cdn/shop/files/hiksemi-hiker-8gb-3200mhz-cl22-ddr4-black-4810741.webp', 1, 0),
(15, 15, 'https://ahw.store/cdn/shop/files/kingston-fury-beast-16gb-3200mhz-cl22-ddr4-ram-black-2374152.webp', 1, 0),
(16, 16, 'https://ahw.store/cdn/shop/files/adata-16gb-5600mhz-cl46-ddr5-ram-black-5801064.webp', 1, 0),
(17, 17, 'https://ahw.store/cdn/shop/files/kingston-fury-beast-black-16gb-6000mts-ddr5-cl36-dimm-desktop-gaming-memory-6267266.jpg', 1, 0),
(18, 18, 'https://ahw.store/cdn/shop/files/kingston-nv3-nvme-pcie-40-internal-ssd-500gb-m2-2280-snv3s500g-4689437.jpg', 1, 0),
(19, 19, 'https://ahw.store/cdn/shop/files/ahw-amz-b0d7mlhcq7-6a05e375f31fb.jpg', 1, 0),
(20, 20, 'https://ahw.store/cdn/shop/files/crucial-bx500-1tb-3d-nand-sata-ssd-2020548.jpg', 1, 0),
(21, 21, 'https://ahw.store/cdn/shop/files/seagate-barracuda-st1000dm010-1tb-7200-rpm-64-mb-cache-35-hard-disk-drive-1629662.webp', 1, 0),
(22, 22, 'https://ahw.store/cdn/shop/files/western-digital-wd10ezex-1tb-7200-rpm-64-mb-cache-35-hard-disk-drive-1444820.webp', 1, 0),
(23, 23, 'https://ahw.store/cdn/shop/files/cooler-master-elite-660-mid-tower-case-black-2149812.webp', 1, 0),
(24, 24, 'https://ahw.store/cdn/shop/files/corsair-3200d-rs-argb-mid-tower-pc-case-smoke-8739730.jpg', 1, 0),
(25, 25, 'https://ahw.store/cdn/shop/files/aerocool-lux-550w-80-bronze-non-modular-power-supply-1134811.jpg', 1, 0),
(26, 26, 'https://ahw.store/cdn/shop/files/cooler-master-mwe-bronze-v3-230v-750w-power-supply-8490323.jpg', 1, 0),
(27, 27, 'https://ahw.store/cdn/shop/files/ahw-amz-b0ct41hw5j-6a251af043c1f.jpg', 1, 0),
(28, 28, 'https://ahw.store/cdn/shop/files/id-cooling-se-214-xt-v2-argb-4-heatpipe-direct-touch-with-120mm-hydraulic-bearing-fan-air-cpu-cooler-5142161.jpg', 1, 0),
(29, 29, 'https://ahw.store/cdn/shop/files/arctic-freezer-36-single-tower-cpu-cooler-3292666.jpg', 1, 0),
(30, 30, 'https://ahw.store/cdn/shop/files/ahw-amz-b07nxzl1cl-6a250e48bd702.jpg', 1, 0),
(31, 31, 'https://ahw.store/cdn/shop/files/msi-modern-15-f1mg-business-laptop-156-fhd-3495126.jpg', 1, 0),
(32, 32, 'https://ahw.store/cdn/shop/files/hp-15-core-i5-13420h-8g-ddrr4-512ssd-vga-6g-rtx-3050-156-144hz-silver-4-cell-70-wh-battery-3020909.jpg', 1, 0),
(33, 33, 'https://ahw.store/cdn/shop/files/hp-victus-15-fa1036ne-laptop-core-i5-13500h-16gb-ddr4-512gb-ssd-rtx-4050-6gb-156-fhd-144hz-silver-3555448.webp', 1, 0),
(34, 34, 'https://ahw.store/cdn/shop/files/lenovo-loq-15irx10-gaming-laptop-intel-core-i7-14700hx-16gb-ram-512gb-ssd-rtx-5060-8gb-156-fhd-3217361.jpg', 1, 0),
(35, 35, 'https://www.eastasiaeg.com/media/catalog/product/cache/54ef1006c5d9922213ba21c259ee5ca6/a/1/a15-main.jpg', 1, 0),
(36, 37, 'https://ennap.com/cdn/shop/files/01_E1_CobaltViolet_Lockup_1600x1200_085f025d-2222-457e-abd7-8eb097823dbf.jpg', 1, 0),
(37, 38, 'https://2b.com.eg/media/catalog/product/cache/a2d42926e6f33d56fa8e27ad9b5f0f3e/m/a/ma091-1_2.jpg', 1, 0),
(38, 39, 'https://ahw.store/cdn/shop/files/msi-pro-mp251-office-monitor-245-inch-ips-fhd-100hz-1ms-black-1858200.webp', 1, 0),
(39, 40, 'https://ahw.store/cdn/shop/files/philips-27e2g2200-27-fhd-ips-300nits-144hz-monitor-6648658.jpg', 1, 0),
(40, 41, 'https://ahw.store/cdn/shop/files/asus-tuf-gaming-vg259q3a-gaming-monitor-25-inch-ips-fhd-180-hz-1ms-black-4001701.jpg', 1, 0),
(41, 42, 'https://ahw.store/cdn/shop/files/redragon-k552-gly-r-kumara-wired-rainbow-mechanical-gaming-keyboard-blue-switch-7566925.jpg', 1, 0),
(42, 43, 'https://ahw.store/cdn/shop/files/redragon-m711-cobra-rgb-gaming-mouse-3911912.jpg', 1, 0),
(43, 44, 'https://ahw.store/cdn/shop/files/ahw-amz-b09clwq45v-6ad78a0230930.jpg', 1, 0),
(44, 45, 'https://ahw.store/cdn/shop/files/jbl-charge-6-portable-bluetooth-speaker-red-6303899.jpg', 1, 0),
(45, 46, 'https://cdn.shopify.com/s/files/1/0774/2118/3194/files/tp-link-archer-a6-ac1200-wireless-mu-mimo-gigabit-router-6416759.webp', 1, 0),
(46, 47, 'https://cdn.shopify.com/s/files/1/0774/2118/3194/files/tp-link-ls1005g-desktop-switch-5-ports-black-6847020.jpg', 1, 0),
(47, 48, 'https://cdn.shopify.com/s/files/1/0774/2118/3194/files/tp-link-wlan-stick-archer-t4u-plus-archer-t4u-plus-9163843.jpg', 1, 0),
(48, 49, 'https://cdn.shopify.com/s/files/1/0774/2118/3194/files/ugreen-fast-charger-gan-1usb-a2usb-c-65w-black-4493719.jpg', 1, 0),
(49, 50, 'https://cdn.shopify.com/s/files/1/0774/2118/3194/files/logitech-c270-hd-webcam-720p-1259260.jpg', 1, 0),
(50, 36, 'https://kaza.com.eg/pub/media/catalog/product/cache/aa48cd9e293fb4a32ca15c409e692e5d/x/i/xiaomi-redmi-note-13-green-1_uenejmdgdezct2n7.jpg', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `product_spec_values`
--

CREATE TABLE `product_spec_values` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `spec_definition_id` int(11) NOT NULL,
  `spec_value` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_spec_values`
--

INSERT INTO `product_spec_values` (`id`, `product_id`, `spec_definition_id`, `spec_value`) VALUES
(1, 1, 1, 'AM4'),
(2, 1, 3, '6'),
(3, 1, 4, '12'),
(4, 1, 5, '3.6'),
(5, 1, 6, '4.2'),
(6, 1, 7, '65'),
(7, 1, 8, '16'),
(8, 1, 9, 'DDR4'),
(9, 1, 30, 'Budget gaming and everyday productivity'),
(10, 2, 1, 'AM4'),
(11, 2, 3, '6'),
(12, 2, 4, '12'),
(13, 2, 5, '3.5'),
(14, 2, 6, '4.4'),
(15, 2, 7, '65'),
(16, 2, 8, '32'),
(17, 2, 9, 'DDR4'),
(18, 2, 30, '1080p gaming and multitasking'),
(19, 3, 1, 'LGA1700'),
(20, 3, 3, '6'),
(21, 3, 4, '12'),
(22, 3, 5, '2.5'),
(23, 3, 6, '4.4'),
(24, 3, 7, '65'),
(25, 3, 8, '18'),
(26, 3, 9, 'DDR4/DDR5'),
(27, 3, 30, 'Gaming and productivity, no integrated graphics'),
(28, 4, 1, 'LGA1700'),
(29, 4, 3, '10'),
(30, 4, 4, '16'),
(31, 4, 5, '2.5'),
(32, 4, 6, '4.6'),
(33, 4, 7, '65'),
(34, 4, 8, '20'),
(35, 4, 9, 'DDR4/DDR5'),
(36, 4, 30, 'Gaming and multitasking, no integrated graphics'),
(37, 5, 1, 'AM5'),
(38, 5, 3, '6'),
(39, 5, 4, '12'),
(40, 5, 5, '3.8'),
(41, 5, 6, '5.1'),
(42, 5, 7, '65'),
(43, 5, 8, '32'),
(44, 5, 9, 'DDR5'),
(45, 5, 30, 'Gaming and productivity on AM5, includes Radeon graphics'),
(46, 6, 1, 'AM4'),
(47, 6, 2, 'AMD B550'),
(48, 6, 9, 'DDR4'),
(49, 6, 10, '4'),
(50, 6, 11, '128'),
(51, 6, 12, 'Micro-ATX'),
(52, 6, 13, 'M.2 NVMe + SATA 6Gb/s'),
(53, 6, 30, 'Budget AM4 build with Ryzen 3000/5000'),
(54, 7, 1, 'LGA1700'),
(55, 7, 2, 'Intel H610'),
(56, 7, 9, 'DDR4'),
(57, 7, 10, '2'),
(58, 7, 11, '64'),
(59, 7, 12, 'Micro-ATX'),
(60, 7, 13, 'M.2 NVMe + SATA 6Gb/s'),
(61, 7, 30, 'Entry Intel 12th-14th gen build'),
(62, 8, 1, 'LGA1700'),
(63, 8, 2, 'Intel B760'),
(64, 8, 9, 'DDR4'),
(65, 8, 10, '4'),
(66, 8, 11, '192'),
(67, 8, 12, 'Micro-ATX'),
(68, 8, 13, 'M.2 NVMe + SATA 6Gb/s'),
(69, 8, 30, 'Mainstream Intel 12th-14th gen build'),
(70, 9, 1, 'AM5'),
(71, 9, 2, 'AMD B850'),
(72, 9, 9, 'DDR5'),
(73, 9, 10, '4'),
(74, 9, 11, '256'),
(75, 9, 12, 'Micro-ATX'),
(76, 9, 13, 'M.2 NVMe PCIe 5.0 + SATA 6Gb/s'),
(77, 9, 30, 'Modern AM5 DDR5 build'),
(78, 10, 14, '6'),
(79, 10, 15, 'GDDR6'),
(80, 10, 7, '70'),
(81, 10, 17, '300'),
(82, 10, 30, 'Entry 1080p gaming, no power connector needed'),
(83, 11, 14, '8'),
(84, 11, 15, 'GDDR6'),
(85, 11, 7, '130'),
(86, 11, 17, '550'),
(87, 11, 30, '1080p gaming with DLSS 4'),
(88, 12, 14, '12'),
(89, 12, 15, 'GDDR6'),
(90, 12, 7, '170'),
(91, 12, 17, '550'),
(92, 12, 30, '1080p/1440p gaming with 12GB VRAM'),
(93, 13, 14, '8'),
(94, 13, 15, 'GDDR7'),
(95, 13, 7, '145'),
(96, 13, 17, '550'),
(97, 13, 30, '1080p/1440p gaming with DLSS 4'),
(98, 14, 9, 'DDR4'),
(99, 14, 18, '8'),
(100, 14, 19, '3200'),
(101, 14, 20, '1x8GB'),
(102, 14, 30, 'Budget desktop memory'),
(103, 15, 9, 'DDR4'),
(104, 15, 18, '16'),
(105, 15, 19, '3200'),
(106, 15, 20, '1x16GB'),
(107, 15, 30, 'Everyday gaming and office memory'),
(108, 16, 9, 'DDR5'),
(109, 16, 18, '16'),
(110, 16, 19, '5600'),
(111, 16, 20, '1x16GB'),
(112, 16, 30, 'AM5 and Intel DDR5 memory'),
(113, 17, 9, 'DDR5'),
(114, 17, 18, '16'),
(115, 17, 19, '6000'),
(116, 17, 20, '1x16GB'),
(117, 17, 30, 'High-speed DDR5 for AM5 builds'),
(118, 18, 13, 'NVMe PCIe 4.0 x4'),
(119, 18, 18, '500'),
(120, 18, 29, '6000'),
(121, 18, 30, 'Fast NVMe boot and game drive'),
(122, 19, 13, 'NVMe PCIe 4.0 x4'),
(123, 19, 18, '1024'),
(124, 19, 29, '5150'),
(125, 19, 30, 'Fast NVMe storage for games and work'),
(126, 20, 13, 'SATA III 2.5-inch'),
(127, 20, 18, '1024'),
(128, 20, 29, '540'),
(129, 20, 30, 'Budget SATA SSD upgrade'),
(130, 21, 13, 'SATA 6Gb/s 3.5-inch'),
(131, 21, 18, '1024'),
(132, 21, 28, '7200'),
(133, 21, 30, 'Mass storage for desktop PCs'),
(134, 22, 13, 'SATA 6Gb/s 3.5-inch'),
(135, 22, 18, '1024'),
(136, 22, 28, '7200'),
(137, 22, 30, 'Reliable 1TB HDD for bulk storage'),
(138, 23, 12, 'Mid Tower'),
(139, 23, 27, 'ATX, Micro-ATX, Mini-ITX'),
(140, 23, 30, 'Budget ATX build case'),
(141, 24, 12, 'Mid Tower'),
(142, 24, 27, 'ATX, Micro-ATX, Mini-ITX'),
(143, 24, 30, 'ARGB airflow mid-tower build'),
(144, 25, 21, '550'),
(145, 25, 22, '80 Plus Bronze'),
(146, 25, 23, 'Non-modular'),
(147, 25, 30, 'Budget PSU for entry-level builds'),
(148, 26, 21, '750'),
(149, 26, 22, '80 Plus Bronze'),
(150, 26, 23, 'Non-modular'),
(151, 26, 30, 'Mid-range gaming PSU'),
(152, 27, 21, '850'),
(153, 27, 22, '80 Plus Gold'),
(154, 27, 23, 'Fully modular'),
(155, 27, 30, 'High-end PSU with PCIe 5.1 and ATX 3.1'),
(156, 28, 24, 'LGA1700, LGA1200, LGA115x, AM5, AM4'),
(157, 28, 25, '154'),
(158, 28, 30, 'Budget tower air cooler for most sockets'),
(159, 29, 24, 'LGA1851, LGA1700, AM5, AM4'),
(160, 29, 25, '155'),
(161, 29, 30, 'Efficient tower air cooler for modern sockets'),
(162, 30, 24, 'LGA1700, LGA1200, AM5, AM4'),
(163, 30, 25, '154'),
(164, 30, 30, 'Classic tower cooler with ARGB fan'),
(165, 31, 31, 'Intel Core 5 120U'),
(166, 31, 32, 'Intel Graphics'),
(167, 31, 33, '8'),
(168, 31, 34, '512'),
(169, 31, 35, '15.6'),
(170, 31, 36, '1920x1080 (FHD)'),
(171, 31, 37, '60'),
(172, 31, 39, 'Windows 11'),
(173, 31, 40, 'Office and business use'),
(174, 32, 31, 'Intel Core i5-13420H'),
(175, 32, 32, 'NVIDIA GeForce RTX 3050 6GB'),
(176, 32, 33, '8'),
(177, 32, 34, '512'),
(178, 32, 35, '15.6'),
(179, 32, 36, '1920x1080 (FHD)'),
(180, 32, 37, '144'),
(181, 32, 38, '70'),
(182, 32, 39, 'Windows 11'),
(183, 32, 40, 'Entry-level gaming'),
(184, 33, 31, 'Intel Core i5-13500H'),
(185, 33, 32, 'NVIDIA GeForce RTX 4050 6GB'),
(186, 33, 33, '16'),
(187, 33, 34, '512'),
(188, 33, 35, '15.6'),
(189, 33, 36, '1920x1080 (FHD)'),
(190, 33, 37, '144'),
(191, 33, 39, 'Windows 11'),
(192, 33, 40, 'Mid-range gaming'),
(193, 34, 31, 'Intel Core i7-14700HX'),
(194, 34, 32, 'NVIDIA GeForce RTX 5060 8GB'),
(195, 34, 33, '16'),
(196, 34, 34, '512'),
(197, 34, 35, '15.6'),
(198, 34, 36, '1920x1080 (FHD)'),
(199, 34, 37, '144'),
(200, 34, 39, 'Windows 11'),
(201, 34, 40, 'High-end gaming'),
(202, 35, 41, '6.5'),
(203, 35, 42, '1080x2340 (Super AMOLED 90Hz)'),
(204, 35, 43, '6'),
(205, 35, 44, '128'),
(206, 35, 45, '5000'),
(207, 35, 46, '50'),
(208, 35, 47, 'Android 14 (One UI)'),
(209, 35, 48, 'No (4G)'),
(210, 36, 41, '6.67'),
(211, 36, 42, '1080x2400 (AMOLED 120Hz)'),
(212, 36, 43, '8'),
(213, 36, 44, '128'),
(214, 36, 45, '5000'),
(215, 36, 46, '108'),
(216, 36, 47, 'Android 13 (MIUI 14)'),
(217, 36, 48, 'No (4G)'),
(218, 37, 41, '6.2'),
(219, 37, 42, '1080x2340 (Dynamic AMOLED 2X 120Hz)'),
(220, 37, 43, '8'),
(221, 37, 44, '256'),
(222, 37, 45, '4000'),
(223, 37, 46, '50'),
(224, 37, 47, 'Android 14 (One UI 6)'),
(225, 37, 48, 'Yes'),
(226, 38, 41, '6.1'),
(227, 38, 42, '1179x2556 (Super Retina XDR OLED)'),
(228, 38, 43, '6'),
(229, 38, 44, '128'),
(230, 38, 45, '3349'),
(231, 38, 46, '48'),
(232, 38, 47, 'iOS 17'),
(233, 38, 48, 'Yes'),
(234, 39, 49, '24.5'),
(235, 39, 50, '1920x1080 (FHD)'),
(236, 39, 51, '100'),
(237, 39, 52, 'IPS'),
(238, 39, 53, '1ms (GTG)'),
(239, 40, 49, '27'),
(240, 40, 50, '1920x1080 (FHD)'),
(241, 40, 51, '144'),
(242, 40, 52, 'Fast IPS'),
(243, 40, 53, '0.5ms (MPRT)'),
(244, 40, 54, 'AdaptiveSync'),
(245, 41, 49, '24.5'),
(246, 41, 50, '1920x1080 (FHD)'),
(247, 41, 51, '180'),
(248, 41, 52, 'Fast IPS'),
(249, 41, 53, '1ms (GTG)'),
(250, 41, 54, 'FreeSync Premium'),
(251, 42, 61, 'Keyboard (mechanical)'),
(252, 42, 62, 'USB wired'),
(253, 42, 69, 'Blue mechanical'),
(254, 43, 61, 'Mouse (gaming)'),
(255, 43, 62, 'USB wired'),
(256, 43, 66, '10000'),
(257, 44, 55, 'Gaming headset'),
(258, 44, 56, '3.5mm analog'),
(259, 44, 57, '50'),
(260, 44, 59, 'Yes'),
(261, 45, 55, 'Portable speaker'),
(262, 45, 56, 'Bluetooth 5.4'),
(263, 45, 58, '24'),
(264, 45, 59, 'No'),
(265, 45, 60, '45'),
(266, 46, 61, 'Wi-Fi router'),
(267, 46, 62, 'Wireless + Gigabit Ethernet'),
(268, 46, 63, '1x Gigabit WAN + 4x Gigabit LAN'),
(269, 46, 65, 'AC1200 (300 + 867)'),
(270, 46, 68, 'Wi-Fi 5 (802.11ac)'),
(271, 47, 61, 'Network switch'),
(272, 47, 62, 'Wired'),
(273, 47, 63, '5x 10/100/1000 Mbps RJ45'),
(274, 47, 65, '1000 per port'),
(275, 48, 61, 'USB Wi-Fi adapter'),
(276, 48, 62, 'USB 3.0'),
(277, 48, 65, 'AC1300 (400 + 867)'),
(278, 48, 68, 'Wi-Fi 5 (802.11ac)'),
(279, 49, 61, 'Wall charger (GaN)'),
(280, 49, 63, '2x USB-C + 1x USB-A'),
(281, 49, 64, '65'),
(282, 50, 61, 'Webcam'),
(283, 50, 62, 'USB 2.0'),
(284, 50, 67, '1280x720 (720p)');

-- --------------------------------------------------------

--
-- Table structure for table `setups`
--

CREATE TABLE `setups` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `setup_name` varchar(150) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `setup_items`
--

CREATE TABLE `setup_items` (
  `id` int(11) NOT NULL,
  `setup_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `slot` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `spec_definitions`
--

CREATE TABLE `spec_definitions` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `spec_name` varchar(100) NOT NULL,
  `data_type` varchar(50) DEFAULT NULL,
  `unit` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `spec_definitions`
--

INSERT INTO `spec_definitions` (`id`, `category_id`, `spec_name`, `data_type`, `unit`) VALUES
(1, 5, 'Socket', 'text', NULL),
(2, 5, 'Chipset', 'text', NULL),
(3, 5, 'Cores', 'number', NULL),
(4, 5, 'Threads', 'number', NULL),
(5, 5, 'Base Clock', 'decimal', 'GHz'),
(6, 5, 'Boost Clock', 'decimal', 'GHz'),
(7, 5, 'TDP', 'number', 'W'),
(8, 5, 'L3 Cache', 'text', 'MB'),
(9, 5, 'RAM Type', 'text', NULL),
(10, 5, 'RAM Slots', 'number', NULL),
(11, 5, 'Max RAM', 'number', 'GB'),
(12, 5, 'Form Factor', 'text', NULL),
(13, 5, 'Storage Interface', 'text', NULL),
(14, 5, 'VRAM', 'number', 'GB'),
(15, 5, 'GPU Memory Type', 'text', NULL),
(16, 5, 'GPU Length', 'number', 'mm'),
(17, 5, 'Recommended PSU', 'number', 'W'),
(18, 5, 'Capacity', 'number', 'GB'),
(19, 5, 'Memory Speed', 'number', 'MHz'),
(20, 5, 'Modules', 'text', NULL),
(21, 5, 'Wattage', 'number', 'W'),
(22, 5, 'Efficiency', 'text', NULL),
(23, 5, 'Modular', 'text', NULL),
(24, 5, 'Supported Sockets', 'text', NULL),
(25, 5, 'Cooler Height', 'number', 'mm'),
(26, 5, 'Max GPU Length', 'number', 'mm'),
(27, 5, 'Supported Form Factors', 'text', NULL),
(28, 5, 'Rotation Speed', 'number', 'RPM'),
(29, 5, 'Read Speed', 'number', 'MB/s'),
(30, 5, 'Intended Use', 'text', NULL),
(31, 2, 'CPU', 'text', NULL),
(32, 2, 'GPU', 'text', NULL),
(33, 2, 'RAM', 'number', 'GB'),
(34, 2, 'Storage', 'number', 'GB'),
(35, 2, 'Screen Size', 'decimal', 'inch'),
(36, 2, 'Resolution', 'text', NULL),
(37, 2, 'Refresh Rate', 'number', 'Hz'),
(38, 2, 'Battery', 'number', 'Wh'),
(39, 2, 'OS', 'text', NULL),
(40, 2, 'Intended Use', 'text', NULL),
(41, 1, 'Screen Size', 'decimal', 'inch'),
(42, 1, 'Resolution', 'text', NULL),
(43, 1, 'RAM', 'number', 'GB'),
(44, 1, 'Storage', 'number', 'GB'),
(45, 1, 'Battery', 'number', 'mAh'),
(46, 1, 'Main Camera', 'number', 'MP'),
(47, 1, 'OS', 'text', NULL),
(48, 1, '5G', 'text', NULL),
(49, 4, 'Screen Size', 'decimal', 'inch'),
(50, 4, 'Resolution', 'text', NULL),
(51, 4, 'Refresh Rate', 'number', 'Hz'),
(52, 4, 'Panel Type', 'text', NULL),
(53, 4, 'Response Time', 'text', 'ms'),
(54, 4, 'Adaptive Sync', 'text', NULL),
(55, 3, 'Type', 'text', NULL),
(56, 3, 'Connectivity', 'text', NULL),
(57, 3, 'Driver Size', 'number', 'mm'),
(58, 3, 'Battery Life', 'number', 'hours'),
(59, 3, 'Microphone', 'text', NULL),
(60, 3, 'Power Output', 'number', 'W'),
(61, 6, 'Type', 'text', NULL),
(62, 6, 'Connectivity', 'text', NULL),
(63, 6, 'Ports', 'text', NULL),
(64, 6, 'Wattage', 'number', 'W'),
(65, 6, 'Speed', 'text', 'Mbps'),
(66, 6, 'DPI', 'number', NULL),
(67, 6, 'Resolution', 'text', NULL),
(68, 6, 'Wireless Standard', 'text', NULL),
(69, 6, 'Switch Type', 'text', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `role` varchar(30) DEFAULT 'customer',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_payments_order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_spec_values`
--
ALTER TABLE `product_spec_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `spec_definition_id` (`spec_definition_id`);

--
-- Indexes for table `setups`
--
ALTER TABLE `setups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `setup_items`
--
ALTER TABLE `setup_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `setup_id` (`setup_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `spec_definitions`
--
ALTER TABLE `spec_definitions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `product_spec_values`
--
ALTER TABLE `product_spec_values`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=285;

--
-- AUTO_INCREMENT for table `setups`
--
ALTER TABLE `setups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `setup_items`
--
ALTER TABLE `setup_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `spec_definitions`
--
ALTER TABLE `spec_definitions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`),
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_orders` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `product_spec_values`
--
ALTER TABLE `product_spec_values`
  ADD CONSTRAINT `product_spec_values_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `product_spec_values_ibfk_2` FOREIGN KEY (`spec_definition_id`) REFERENCES `spec_definitions` (`id`);

--
-- Constraints for table `setups`
--
ALTER TABLE `setups`
  ADD CONSTRAINT `setups_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `setup_items`
--
ALTER TABLE `setup_items`
  ADD CONSTRAINT `setup_items_ibfk_1` FOREIGN KEY (`setup_id`) REFERENCES `setups` (`id`),
  ADD CONSTRAINT `setup_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `spec_definitions`
--
ALTER TABLE `spec_definitions`
  ADD CONSTRAINT `spec_definitions_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
