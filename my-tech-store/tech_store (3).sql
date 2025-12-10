-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th6 26, 2025 lúc 07:14 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `tech_store`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `banners`
--

CREATE TABLE `banners` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `position` int(11) DEFAULT 0,
  `active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `brands`
--

INSERT INTO `brands` (`id`, `name`) VALUES
(1, 'Apple'),
(2, 'Samsung'),
(3, 'Xiaomi'),
(4, 'Dell'),
(5, 'Asus'),
(6, 'HP'),
(7, 'Logitech'),
(8, 'Anker');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `variant_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `added_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `variant_id`, `quantity`, `added_at`) VALUES
(30, 22, 54, 1, '2025-06-22 13:14:42'),
(31, 22, 30, 8, '2025-06-22 13:31:12');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Điện thoại'),
(2, 'Laptop'),
(3, 'Phụ kiện');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `installment_orders`
--

CREATE TABLE `installment_orders` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `down_payment_amount` decimal(10,2) DEFAULT NULL,
  `monthly_payment` decimal(10,2) DEFAULT NULL,
  `months` int(11) DEFAULT NULL,
  `interest_rate` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `installment_orders`
--

INSERT INTO `installment_orders` (`id`, `order_id`, `plan_id`, `down_payment_amount`, `monthly_payment`, `months`, `interest_rate`) VALUES
(1, 9, 3, 3515600.00, 1171866.67, 3, 0.00),
(2, 10, 1, 0.00, 56168125.00, 12, 0.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `installment_plans`
--

CREATE TABLE `installment_plans` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `months` int(11) DEFAULT NULL,
  `interest_rate` decimal(5,2) DEFAULT NULL,
  `down_payment_percent` decimal(5,2) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `installment_plans`
--

INSERT INTO `installment_plans` (`id`, `name`, `months`, `interest_rate`, `down_payment_percent`, `active`) VALUES
(1, 'Trả trước 0% - 12 tháng - 0%', 12, 0.00, 0.00, 1),
(2, 'Trả trước 30% - 6 tháng - 0%', 6, 0.00, 30.00, 1),
(3, 'Trả trước 50% - 3 tháng - 0%', 3, 0.00, 50.00, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `inventory`
--

CREATE TABLE `inventory` (
  `variant_id` int(11) NOT NULL,
  `quantity_in_stock` int(11) DEFAULT 0,
  `last_updated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `inventory`
--

INSERT INTO `inventory` (`variant_id`, `quantity_in_stock`, `last_updated`) VALUES
(22, 50, '2025-06-05 21:21:03'),
(23, 40, '2025-06-05 21:21:03'),
(24, 59, '2025-06-05 21:21:03'),
(25, 54, '2025-06-05 21:21:03'),
(26, 68, '2025-06-17 21:01:56'),
(27, 65, '2025-06-05 21:21:03'),
(28, 45, '2025-06-05 21:21:03'),
(30, 78, '2025-06-18 20:57:20'),
(31, 75, '2025-06-05 21:21:03'),
(32, 100, '2025-06-05 21:21:03'),
(33, 89, '2025-06-05 21:21:03'),
(34, 30, '2025-06-05 21:21:03'),
(35, 25, '2025-06-05 21:21:03'),
(36, 20, '2025-06-05 21:21:03'),
(37, 25, '2025-06-05 21:21:03'),
(38, 30, '2025-06-05 21:21:03'),
(39, 60, '2025-06-16 21:55:53'),
(40, 36, '2025-06-16 21:56:05'),
(41, 50, '2025-06-05 21:21:03'),
(42, 60, '2025-06-05 21:21:03'),
(43, 100, '2025-06-05 21:21:03'),
(44, 50, '2025-06-05 21:21:03'),
(45, 33, '2025-06-22 13:37:14'),
(46, 70, '2025-06-05 21:21:03'),
(47, 32, '2025-06-05 21:21:03'),
(48, 50, '2025-06-05 21:21:03'),
(49, 30, '2025-06-05 21:21:03'),
(50, 37, '2025-06-05 21:21:03'),
(51, 50, '2025-06-05 21:21:03'),
(52, 60, '2025-06-05 21:21:03'),
(53, 77, '2025-06-17 21:01:56'),
(54, 67, '2025-06-17 21:01:56'),
(55, 10, '2025-06-22 13:34:26'),
(56, 21, '2025-06-17 21:46:24'),
(57, 35, '2025-06-05 21:21:03'),
(58, 27, '2025-06-17 21:01:56'),
(59, 50, '2025-06-05 21:21:03'),
(60, 70, '2025-06-05 21:21:03');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `inventory_logs`
--

CREATE TABLE `inventory_logs` (
  `id` int(11) NOT NULL,
  `variant_id` int(11) NOT NULL,
  `change_type` enum('import','export') NOT NULL,
  `quantity` int(11) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `inventory_logs`
--

INSERT INTO `inventory_logs` (`id`, `variant_id`, `change_type`, `quantity`, `note`, `created_at`, `user_id`) VALUES
(1, 39, 'import', 10, '', '2025-06-16 21:55:27', 22),
(2, 39, 'import', 10, '', '2025-06-16 21:55:53', 22),
(3, 40, 'import', 1, '', '2025-06-16 21:56:05', 22),
(4, 30, 'export', 1, 'Xuất kho cho đơn hàng #9', '2025-06-18 20:11:43', 22),
(5, 55, 'export', 1, 'Xuất kho cho đơn hàng #8', '2025-06-18 20:49:46', 21),
(6, 30, 'export', 1, 'Xuất kho cho đơn hàng #9', '2025-06-18 20:57:20', 21),
(7, 55, 'export', 25, 'Xuất kho cho đơn hàng #10', '2025-06-22 13:34:26', 24),
(8, 45, 'export', 4, 'Xuất kho cho đơn hàng #11', '2025-06-22 13:37:14', 24);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','shipped','completed','cancelled') DEFAULT 'pending',
  `total_amount` decimal(10,2) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL DEFAULT 'cod',
  `confirmed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_date`, `status`, `total_amount`, `shipping_address`, `payment_method`, `confirmed_at`) VALUES
(1, 22, '2025-06-03 21:23:32', 'confirmed', 53921400.00, 'Kiên Giang', 'cod', NULL),
(5, 22, '2025-06-05 20:05:50', 'completed', 99999999.99, 'Kiên Giang', 'cod', NULL),
(6, 22, '2025-06-17 21:44:52', 'pending', 99999999.99, 'Kiên Giang', 'cod', NULL),
(7, 22, '2025-06-17 21:46:03', 'completed', 99999999.99, 'Kiên Giang', 'cod', '2025-06-17 21:46:24'),
(8, 22, '2025-06-18 00:28:45', 'confirmed', 26960700.00, 'Kiên Giang', 'installment', '2025-06-18 20:49:46'),
(9, 22, '2025-06-18 20:11:43', 'confirmed', 7031200.00, 'Kiên Giang', 'installment', '2025-06-18 20:57:20'),
(10, 24, '2025-06-22 13:34:26', 'pending', 99999999.99, 'Kiên Giang', 'installment', NULL),
(11, 24, '2025-06-22 13:37:14', 'pending', 99999999.99, 'Kiên Giang', 'cod', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `variant_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `variant_id`, `quantity`, `price`) VALUES
(1, 1, 55, 2, 26960700.00),
(11, 5, 54, 1, 9190800.00),
(12, 5, 45, 1, 26030700.00),
(13, 5, 53, 1, 6291000.00),
(14, 5, 55, 1, 26960700.00),
(15, 5, 26, 1, 14391000.00),
(16, 5, 58, 1, 32540700.00),
(17, 6, 56, 2, 43690500.00),
(18, 7, 56, 2, 43690500.00),
(19, 7, 55, 1, 26960700.00),
(20, 8, 55, 1, 26960700.00),
(21, 9, 30, 1, 7031200.00),
(22, 10, 55, 25, 26960700.00),
(23, 11, 45, 4, 26030700.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `base_price` decimal(10,2) DEFAULT NULL,
  `discount` decimal(5,2) DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `category_id`, `brand_id`, `base_price`, `discount`, `image`, `created_at`) VALUES
(112, 'iPhone 16 Pro 256GB', 'Điện thoại cao cấp mới nhất từ Apple.', 1, 1, 34990000.00, 5.00, 'iphone-16-pro-max-titan-den.webp', '2025-05-22 16:47:00'),
(113, 'Samsung Galaxy S25', 'Flagship mới của Samsung với hiệu năng vượt trội.', 1, 2, 29990000.00, 7.00, 'dien-thoai-samsung-galaxy-s25_1__2.webp', '2025-05-22 16:47:00'),
(114, 'Xiaomi 14 Pro', 'Điện thoại cao cấp với camera chất lượng.', 1, 3, 15990000.00, 10.00, 'xiaomi_14t_pro_1_.webp', '2025-05-22 16:47:00'),
(115, 'iPhone 15 Plus 128GB', 'Phiên bản lớn hơn của iPhone 15.', 1, 1, 26990000.00, 6.00, 'iphone-15-plus_1_.webp', '2025-05-22 16:47:00'),
(116, 'Samsung Galaxy A35', 'Điện thoại tầm trung với màn hình AMOLED.', 1, 2, 7990000.00, 12.00, 'sm-a356_galaxy_a35_awesome_iceblue_ui.webp', '2025-05-22 16:47:00'),
(117, 'Xiaomi Redmi Note 14', 'Hiệu năng mạnh mẽ, giá hợp lý.', 1, 3, 5990000.00, 15.00, 'dien-thoai-xiaomi-redmi-note-14.png', '2025-05-22 16:47:00'),
(118, 'MacBook Pro M3 Max 16 inch', 'Laptop mạnh mẽ cho công việc chuyên sâu.', 2, 1, 69990000.00, 5.00, 'mac-pro-16-bac_1698855900.png', '2025-05-22 16:47:00'),
(119, 'Dell Alienware M15', 'Laptop gaming cao cấp.', 2, 4, 49990000.00, 8.00, 'OIP (1).jpg', '2025-05-22 16:47:00'),
(120, 'Asus ZenBook Pro Duo', 'Laptop màn hình kép sáng tạo.', 2, 5, 45990000.00, 7.00, 'OIP (2).jpg', '2025-05-22 16:47:00'),
(121, 'HP Spectre x360 14', 'Laptop cao cấp với thiết kế sang trọng.', 2, 6, 39990000.00, 6.00, 'OIP (3).jpg', '2025-05-22 16:47:00'),
(122, 'AirPods Max', 'Tai nghe over-ear cao cấp từ Apple.', 3, 1, 12990000.00, 10.00, 'apple-airpods-max-2021_18_.webp', '2025-05-22 16:47:00'),
(123, 'Samsung Galaxy Buds3', 'Tai nghe không dây với âm thanh chất lượng.', 3, 2, 4990000.00, 8.00, 'samsung-galaxy-buds-3-spa_2.webp', '2025-05-22 16:47:00'),
(124, 'Logitech MX Master 3S', 'Chuột không dây cao cấp cho văn phòng.', 3, 7, 2490000.00, 5.00, 'sfeftet466554.webp', '2025-05-22 16:47:00'),
(125, 'Anker PowerCore 20000mAh', 'Pin dự phòng dung lượng lớn.', 3, 8, 890000.00, 10.00, 'pin-sac-du-phong-anker-325-powercore-ii-1c1a-15w-20000mah-a1286_2.webp', '2025-05-22 16:47:00'),
(126, 'iPhone 16 128GB', 'Phiên bản tiêu chuẩn của iPhone 16.', 1, 1, 27990000.00, 5.00, 'iphone-16-1.webp', '2025-05-22 16:47:00'),
(127, 'Samsung Galaxy Z Flip6', 'Điện thoại gập thời thượng.', 1, 2, 27990000.00, 7.00, 'frame_167_1.webp', '2025-05-22 16:47:00'),
(128, 'Xiaomi Poco X7', 'Điện thoại gaming giá rẻ.', 1, 3, 7990000.00, 12.00, 'dien-thoai-poco-x7-pro-5g_3_.webp', '2025-05-22 16:47:00'),
(129, 'MacBook Air M3 13 inch', 'Laptop nhẹ, hiệu năng mạnh.', 2, 1, 32990000.00, 8.00, 'macbook-air-m3-13-inch-2024_1__4.webp', '2025-05-22 16:47:00'),
(130, 'Dell Inspiron 16', 'Laptop phổ thông cho công việc.', 2, 4, 17990000.00, 10.00, 'vfgt77789_1__2_2_2.webp', '2025-05-22 16:47:00'),
(131, 'Asus ROG Zephyrus G14', 'Laptop gaming gọn nhẹ.', 2, 5, 39990000.00, 6.00, 'text_ng_n_1__7_45.webp', '2025-05-22 16:47:00'),
(132, 'HP Envy 13', 'Laptop mỏng nhẹ, hiệu năng tốt.', 2, 6, 22990000.00, 8.00, '9359_hp_envy_x360_convert_13_bd0_2__2_2_1.webp', '2025-05-22 16:47:00'),
(133, 'Logitech G Pro X Wireless', 'Tai nghe gaming không dây.', 3, 7, 3990000.00, 10.00, 'chuot-gaming-logitech-g-pro-wireless-1.webp', '2025-05-22 16:47:00'),
(134, 'Anker Soundcore Q30', 'Tai nghe chống ồn giá tốt.', 3, 8, 1890000.00, 12.00, 'OIP (4).jpg', '2025-05-22 16:47:00'),
(135, 'Samsung Galaxy A25', 'Điện thoại tầm trung với 5G.', 1, 2, 6990000.00, 10.00, 'galaxy-a25-xanh-vang.webp', '2025-05-22 16:47:00'),
(136, 'Xiaomi 14 Lite', 'Thiết kế mỏng nhẹ, camera đẹp.', 1, 3, 9990000.00, 8.00, 'fgt999.webp', '2025-05-22 16:47:00'),
(137, 'iPhone 14 Pro 256GB', 'Phiên bản cao cấp của iPhone 14.', 1, 1, 28990000.00, 7.00, 'x_m_18.webp', '2025-05-22 16:47:00'),
(138, 'Dell XPS 15', 'Laptop cao cấp cho đồ họa.', 2, 4, 45990000.00, 5.00, 'xps-15-9570-70158746_1.webp', '2025-05-22 16:47:00'),
(139, 'Asus TUF Dash F15', 'Laptop gaming giá hợp lý.', 2, 5, 24990000.00, 9.00, '5h41.webp', '2025-05-22 16:47:00'),
(140, 'HP Omen 16', 'Laptop gaming hiệu năng cao.', 2, 6, 34990000.00, 7.00, 'text_d_i_6_32.webp', '2025-05-22 16:47:00'),
(141, 'Logitech K860 Ergo', 'Bàn phím công thái học.', 3, 7, 2990000.00, 8.00, 'OIP.jpg', '2025-05-22 16:47:00');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `ram` varchar(50) DEFAULT NULL,
  `rom` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `color`, `ram`, `rom`, `price`, `image`) VALUES
(22, 112, 'Đen', '8GB', '256GB', 34990000.00, 'iphone-16-pro-max-titan-den.webp'),
(23, 112, 'Trắng', '8GB', '256GB', 34990000.00, 'iphone-16-pro-max-titan-trang.webp'),
(24, 113, 'Xanh', '12GB', '256GB', 29990000.00, 'dien-thoai-samsung-galaxy-s25_1__2.webp'),
(25, 113, 'Trắng', '12GB', '256GB', 29990000.00, 'dien-thoai-samsung-galaxy-s25_3_.webp'),
(26, 114, 'Xám', '12GB', '256GB', 15990000.00, 'xiaomi_14t_pro_1_.webp'),
(27, 114, 'Đen', '12GB', '256GB', 15990000.00, 'xiaomi_14t_pro_2_.webp'),
(28, 115, 'Hồng', '6GB', '128GB', 26990000.00, 'iphone-15-plus_1_.webp'),
(30, 116, 'Đen', '6GB', '128GB', 7990000.00, 'samsung-galaxy-a35_7_.webp'),
(31, 116, 'Trắng', '6GB', '128GB', 7990000.00, 'sm-a356_galaxy_a35_awesome_iceblue_ui.webp'),
(32, 117, 'Xanh', '8GB', '128GB', 5990000.00, 'dien-thoai-xiaomi-redmi-note-14_2__2.webp'),
(33, 117, 'Đen', '8GB', '128GB', 5990000.00, 'dien-thoai-xiaomi-redmi-note-14.png'),
(34, 118, 'Bạc', '16GB', '512GB', 69990000.00, 'mac-pro-16-bac_1698855900.png'),
(35, 118, 'Đen', '16GB', '512GB', 69990000.00, 'mac-pro-16-den_1698855900.png'),
(36, 119, 'Đen', '16GB', '1TB', 49990000.00, 'OIP (1).jpg'),
(37, 120, 'Xanh', '16GB', '512GB', 45990000.00, 'OIP (2).jpg'),
(38, 121, 'Vàng', '16GB', '512GB', 39990000.00, 'OIP (3).jpg'),
(39, 122, 'Xanh', '', '', 12990000.00, 'apple-airpods-max-2021_3_.webp'),
(40, 122, 'Trắng', '', '', 12990000.00, 'apple-airpods-max-2021_18_.webp'),
(41, 123, 'Đen', '', '', 4990000.00, 'samsung-galaxy-buds-3-spa_2.webp'),
(42, 124, 'Đen', '', '', 2490000.00, 'sfeftet466554.webp'),
(43, 125, 'Đen', '', '', 890000.00, 'pin-sac-du-phong-anker-325-powercore-ii-1c1a-15w-20000mah-a1286_2.webp'),
(44, 126, 'Xanh', '6GB', '128GB', 27990000.00, 'iphone-16-1.webp'),
(45, 127, 'Đen', '8GB', '256GB', 27990000.00, 'frame_167_1.webp'),
(46, 128, 'Đen', '8GB', '128GB', 7990000.00, 'dien-thoai-poco-x7-pro-5g_3_.webp'),
(47, 129, 'Đen', '8GB', '256GB', 32990000.00, 'macbook-air-m3-13-inch-2024_1__4.webp'),
(48, 130, 'Xám', '8GB', '256GB', 17990000.00, 'vfgt77789_1__2_2_2.webp'),
(49, 131, 'Đen', '16GB', '512GB', 39990000.00, 'text_ng_n_1__7_45.webp'),
(50, 132, 'Vàng', '8GB', '256GB', 22990000.00, '9359_hp_envy_x360_convert_13_bd0_2__2_2_1.webp'),
(51, 133, 'Đen', '', '', 3990000.00, 'chuot-gaming-logitech-g-pro-wireless-1.webp'),
(52, 134, 'Đen', '', '', 1890000.00, 'OIP (4).jpg'),
(53, 135, 'Vàng', '6GB', '128GB', 6990000.00, 'galaxy-a25-xanh-vang.webp'),
(54, 136, 'Xanh', '8GB', '128GB', 9990000.00, 'fgt999.webp'),
(55, 137, 'Đen', '6GB', '256GB', 28990000.00, 'x_m_18.webp'),
(56, 138, 'Bạc', '16GB', '1TB', 45990000.00, 'xps-15-9570-70158746_1.webp'),
(57, 139, 'Đen', '16GB', '512GB', 24990000.00, '5h41.webp'),
(58, 140, 'Đen', '16GB', '512GB', 34990000.00, 'text_d_i_6_32.webp'),
(59, 141, 'Trắng', '', '', 2990000.00, 'OIP.jpg'),
(60, 135, 'Xanh', '6gb', '128gb', 6990000.00, 'samsung-galaxy-a25_2_.webp');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('customer','admin','assistant') DEFAULT 'customer',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `role`, `created_at`) VALUES
(21, 'mtruong', 'mtruong10303@gmail.com', '$2y$10$e5unmfbM17n1QYf5jaAyR.E6MO.MsWFo5kSBPlGbKHLBTXluOuHOa', '0915297460', 'Kiên Giang', 'admin', '2025-05-18 01:23:24'),
(22, 'mtruong', 'mtruong@gmail.com', '$2y$10$noRkkNeWOGX0HpNCEA73.uxV3mx5GenYV1seCgELFpFCTzyOfjt/u', '0915297460', 'Kiên Giang', 'customer', '2025-06-01 15:39:13'),
(24, 'kiwi', 'kiwi@gmail.com', '$2y$10$mfyRbp.xzv80lVI7lb4Z6O6YF7yee7Q1hm4G1j/fpq.A3.kRpbsBG', '0915297467', 'Kiên Giang', 'customer', '2025-06-17 22:05:37'),
(25, 'tmy', 'tmy@gmail.com', '$2y$10$AIvZI/4/x9D0kBJBVPUAF..tKbFTQ3Ik3v.18G4oTWHmd7i5hWwFK', '0915297462', 'Kiên Giang', 'customer', '2025-06-17 22:08:26'),
(26, 'mphuong', 'mphuong@gmail.com', '$2y$10$onQx7ukP1FhHSGRX93tHquCASof4vErXy01ewwUNdcp/bHmmUc1gm', '0975637835', 'minh lương', 'customer', '2025-06-21 15:11:14'),
(27, 'bedau', 'bedau@gmail.com', '$2y$10$e3XVdgcqX19nuc6fEzFDXuED24kav6JkQVram10X6Q9Qo.d5foOQ6', '0946574537', 'minh lương', 'customer', '2025-06-21 15:12:02'),
(28, 'thaimy', 'thaimy@gmail.com', '$2y$10$9GFXoQHpvKxUHj.JUA3PvedPRGGh3rBF.EACb1BU9WnqmOoH0T4Oa', '0956483756', 'rạch giá', 'assistant', '2025-06-21 16:05:51'),
(29, 'Nguyễn Văn An', 'an.nguyen@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000001', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(30, 'Trần Thị Bích', 'bich.tran@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000002', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(31, 'Lê Minh Châu', 'chau.le@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000003', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(32, 'Phạm Văn Dũng', 'dung.pham@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000004', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(33, 'Hoàng Thị Em', 'em.hoang@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000005', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(34, 'Đặng Minh Phú', 'phu.dang@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000006', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(35, 'Vũ Thị Hằng', 'hang.vu@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000007', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(36, 'Bùi Quốc Huy', 'huy.bui@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000008', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(37, 'Đỗ Thị Lan', 'lan.do@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000009', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(38, 'Ngô Minh Lý', 'ly.ngo@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000010', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(39, 'Trịnh Văn Khoa', 'khoa.trinh@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000011', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(40, 'Lý Thị Mai', 'mai.ly@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000012', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(41, 'Nguyễn Hữu Nghĩa', 'nghia.nguyen@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000013', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(42, 'Phan Thị Ngọc', 'ngoc.phan@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000014', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(43, 'Võ Văn Quân', 'quan.vo@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000015', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(44, 'Cao Thị Quyên', 'quyen.cao@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000016', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(45, 'Tạ Minh Sơn', 'son.ta@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000017', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(46, 'Đoàn Thị Thảo', 'thao.doan@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000018', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(47, 'Kiều Quốc Toàn', 'toan.kieu@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000019', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(48, 'Nguyễn Thị Uyên', 'uyen.nguyen@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000020', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(49, 'Mai Văn Việt', 'viet.mai@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000021', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(50, 'Phạm Thị Xuân', 'xuan.pham@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000022', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(51, 'Đinh Gia Yến', 'yen.dinh@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000023', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(52, 'Trương Quốc Bảo', 'bao.truong@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000024', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(53, 'Huỳnh Thị Cẩm', 'cam.huynh@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000025', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(54, 'Trần Minh Đức', 'duc.tran@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000026', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(55, 'Nguyễn Thị Hòa', 'hoa.nguyen@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000027', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(56, 'Lê Quốc Hưng', 'hung.le@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000028', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(57, 'Võ Thị Khánh', 'khanh.vo@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000029', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29'),
(58, 'Đào Minh Long', 'long.dao@example.com', '$2y$10$WqE/WKboBylRP28jhhuNau1a84jT.FaLZ8hD.Zq59z43n87lmPiL2', '0900000030', 'TP. Hồ Chí Minh', 'customer', '2025-06-22 13:00:29');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_details`
--

CREATE TABLE `user_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `user_details`
--

INSERT INTO `user_details` (`id`, `user_id`, `gender`, `birthday`, `profile_image`, `updated_at`) VALUES
(1, 21, 'male', '2003-03-10', 'admin_21_1750495379.jpg', '2025-06-21 15:42:59'),
(2, 25, '', '0000-00-00', 'user_25_1750494938.jpg', '2025-06-21 15:35:38'),
(3, 27, '', '0000-00-00', 'user_27_1750494872.jpg', '2025-06-21 15:34:32'),
(4, 26, '', '0000-00-00', 'user_26_1750494966.jpg', '2025-06-21 15:36:06'),
(5, 24, '', '0000-00-00', 'user_24_1750494996.jpg', '2025-06-21 15:36:36'),
(6, 22, 'male', '2003-10-03', 'user_22_1750495138.jpg', '2025-06-21 15:41:41');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `variant_id` (`variant_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `installment_orders`
--
ALTER TABLE `installment_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Chỉ mục cho bảng `installment_plans`
--
ALTER TABLE `installment_plans`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`variant_id`);

--
-- Chỉ mục cho bảng `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `variant_id` (`variant_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `variant_id` (`variant_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Chỉ mục cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `installment_orders`
--
ALTER TABLE `installment_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `installment_plans`
--
ALTER TABLE `installment_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `inventory_logs`
--
ALTER TABLE `inventory_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=146;

--
-- AUTO_INCREMENT cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT cho bảng `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT cho bảng `user_details`
--
ALTER TABLE `user_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`);

--
-- Các ràng buộc cho bảng `installment_orders`
--
ALTER TABLE `installment_orders`
  ADD CONSTRAINT `installment_orders_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `installment_orders_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `installment_plans` (`id`);

--
-- Các ràng buộc cho bảng `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD CONSTRAINT `inventory_logs_ibfk_1` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_logs_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Các ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`);

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);

--
-- Các ràng buộc cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Các ràng buộc cho bảng `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Các ràng buộc cho bảng `user_details`
--
ALTER TABLE `user_details`
  ADD CONSTRAINT `user_details_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
