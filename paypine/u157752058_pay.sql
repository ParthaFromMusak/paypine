-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 01, 2026 at 09:04 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u157752058_pay`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `brand_name` varchar(255) NOT NULL,
  `logo_url` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `primary_color` varchar(7) DEFAULT NULL,
  `secondary_color` varchar(7) DEFAULT NULL,
  `upi_id` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `acc_type` enum('0','1') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `user_id`, `brand_name`, `logo_url`, `website`, `primary_color`, `secondary_color`, `upi_id`, `company_name`, `acc_type`, `created_at`) VALUES
(2, 1, 'Goutam Das', 'https://res.cloudinary.com/parthasaha/image/upload/v1740598869/paymentprocess/musakdigital_logomark.png', 'https://musak.in', 'red', 'green', 'developergoutam@sbi', 'Goutam Das', '0', '2025-03-25 18:42:46'),
(4, 1, 'Musak Digital', 'https://res.cloudinary.com/parthasaha/image/upload/v1740598869/paymentprocess/musakdigital_logomark.png', 'https://musak.in', '', '', 'h789m09006.ibz@icici', 'H789 MEDIA AND TECHNOLOGY PRIVATE LIMITED', '1', '2025-03-26 18:19:30'),
(7, 1, 'Test', 'https://res.cloudinary.com/parthasaha/image/upload/v1740598869/paymentprocess/musakdigital_logomark.png', 'https://www.myherbalnutrition.in/', 'red', 'green', 'h789mediaandtechnologyprivatelimited.8282909006.ibz1@icici', 'PineClinic', '0', '2025-04-30 21:22:35'),
(8, 1, 'PineMedicare', 'https://res.cloudinary.com/parthasaha/image/upload/v1749650687/pmcoupon/ico.jpg', 'https://pinemedicare.com/for-clinics/', '#3a0588', '', 'h789m09006.ibz@icici', 'H789 MEDIA AND TECHNOLOGY PRIVATE LIMITED', '1', '2025-06-11 14:06:14');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `hashid` varchar(255) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `service_description` text NOT NULL,
  `tamount` decimal(10,2) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `pmnt_for` text NOT NULL,
  `inv_link` text NOT NULL,
  `thirdparty_id` int(11) NOT NULL,
  `status` enum('0','1','2','') NOT NULL DEFAULT '1',
  `user_id` int(11) NOT NULL,
  `payment_time` enum('One time','Monthly','Quarterly','Half-Yearly','Annually') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `hashid`, `client_name`, `service_description`, `tamount`, `amount`, `pmnt_for`, `inv_link`, `thirdparty_id`, `status`, `user_id`, `payment_time`, `created_at`) VALUES
(1, 'f371ea4f87cef3e9504a022145b2284e', 'Savita', 'lorem', 0.00, 8500.00, '1', '', 0, '1', 1, 'One time', '2025-02-15 11:59:54'),
(2, '7d3c9a50ac5e39f3e6d6a9b5748eae34', 'GEMS', '<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry.&nbsp;</p>\n\n<ol>\n	<li>Lorem Ipsum is simply</li>\n	<li>Lorem Ipsum is</li>\n	<li>Lorem Ipsum is simp</li>\n</ol>\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry.&nbsp;</p>\n\n<ol>\n	<li>Lorem Ipsum is simply</li>\n	<li>Lorem Ipsum is</li>\n	<li>Lorem Ipsum is simp</li>\n</ol>\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry.&nbsp;</p>\n\n<ol>\n	<li>Lorem Ipsum is simply</li>\n	<li>Lorem Ipsum is</li>\n	<li>Lorem Ipsum is simp</li>\n</ol>\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry.&nbsp;</p>\n\n<ol>\n	<li>Lorem Ipsum is simply</li>\n	<li>Lorem Ipsum is</li>\n	<li>Lorem Ipsum is simp</li>\n</ol>\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry.&nbsp;</p>\n\n<ol>\n	<li>Lorem Ipsum is simply</li>\n	<li>Lorem Ipsum is</li>\n	<li>Lorem Ipsum is simp</li>\n</ol>\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry.&nbsp;</p>\n\n<ol>\n	<li>Lorem Ipsum is simply</li>\n	<li>Lorem Ipsum is</li>\n	<li>Lorem Ipsum is simp</li>\n</ol>\n', 0.00, 15000.00, '1', '', 0, '1', 1, 'One time', '2025-02-15 12:15:58'),
(3, '67481156d29d7f095d76257f00f203d2', 'Savita', '<h5><strong>Job Website in Development</strong></h5>\n\n<ol>\n	<li>Buy a new domain</li>\n	<li>Design a clean look Wordpress Site for Public Job Information</li>\n	<li>Form for student&#39;s contact info collect</li>\n	<li>Integrate AdSense</li>\n	<li>Integrate Analytics</li>\n	<li>Update old Blogger website with strip &amp; rediret button to new site</li>\n	<li>Update &amp; cleanup old website &amp; re-apply for AdSense&nbsp;</li>\n</ol>\n\n<p>&nbsp;</p>\n', 10000.00, 8500.00, '1', '', 0, '1', 1, 'One time', '2025-02-15 13:27:53'),
(4, '57f1219dafc6904bd6a34228a25da867', 'GEMS Academy', '<p>Test</p>\r\n', 122.00, 22.00, '1', '', 0, '1', 1, 'One time', '2025-02-21 19:08:10'),
(5, 'ed4ec74122a25293c8a969c66066443b', 'GEMS Academy', 'Microsoft Teams Integration in Appointment Tool', 20000.00, 15700.00, '1', '', 0, '1', 1, 'One time', '2025-02-21 19:09:53'),
(6, 'qc3byj5t', 'Test P', '<p>Website&nbsp;</p>\r\n', 15000.00, 12000.00, '1', '', 0, '0', 1, 'One time', '2025-02-27 09:48:05'),
(7, 'rg9o32ld', 'GEMS Academy', 'Microsoft Teams Integration in Appointment Tool', 18000.00, 15340.00, '1', '', 0, '1', 1, 'One time', '2025-02-27 10:29:12'),
(8, 'mr51yrvg', 'test', '<p>testing</p>\r\n', 1.00, 1.00, '1', '', 0, '0', 1, 'One time', '2025-02-28 18:03:12'),
(9, 'ew7gkx2t', 'Test client', 'Website CCTV', 6779000.00, 78000.00, '1', '', 0, '1', 1, 'Quarterly', '2025-03-01 11:38:07'),
(10, '01b8cko5', 'Thera World', 'Marketing Service', 900.00, 900.00, '2', 'https://zohoinvoicepay.in/invoice/h789mediaandtechnologypvtltd/secure?CInvoiceID=2-2992738a5c1122785a11cd5bee0047d5c4625f0e8bfbe00dbfc35523757b645c17595d04728adbea1108871ac3683b0e52e1d2551d2d2d825780dad613913a0cbf747bf136c83d3b', 0, '1', 1, 'One time', '2025-03-10 15:38:29'),
(11, 'n4o6ig7o', 'testing', 'demo servc', 18000.00, 15000.00, '1', 'https://zohoinvoicepay.in/invoice/h789mediaandtechnologypvtltd/secure?CInvoiceID=2-2992738a5c1122785a11cd5bee0047d5c4625f0e8bfbe00dbfc35523757b645c17595d04728adbea1108871ac3683b0e52e1d2551d2d2d825780dad613913a0cbf747bf136c83d3b', 0, '1', 1, 'One time', '2025-03-10 20:15:03'),
(12, 'l7x4bqx9', 'Partha Saha', 'Pre-Book Consultation - 30 Minute', 300.00, 300.00, '3', '#', 28, '1', 1, 'One time', '2025-03-14 19:26:38'),
(13, 'w82uphih', 'Partha Saha', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 27, '1', 1, 'One time', '2025-03-14 19:49:43'),
(14, 'l0eupjo1', 'Partha Saha Sheet Sync', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 25, '1', 1, 'One time', '2025-03-14 19:50:16'),
(15, 'w23bwyh4', 'Partha Saha', 'Pre-Book Consultation - 30 Minute', 300.00, 300.00, '3', '#', 28, '1', 1, 'One time', '2025-03-14 19:55:52'),
(16, '42d08tsu', 'Perfex lead sync test', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 23, '1', 1, 'One time', '2025-03-14 19:57:47'),
(17, 'o3kk9ewy', 'Mousumi mukherjee ', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 26, '1', 1, 'One time', '2025-03-14 19:57:53'),
(18, 'zt61xqf4', 'Partha Saha', 'Pre-Book Consultation - 30 Minute', 300.00, 300.00, '3', '#', 28, '1', 1, 'One time', '2025-03-14 19:59:11'),
(19, '275nqi2f', 'Partha Saha', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 27, '1', 1, 'One time', '2025-03-14 20:00:45'),
(20, 'z8usmdgq', 'Mousumi mukherjee ', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 26, '1', 1, 'One time', '2025-03-14 20:02:39'),
(21, 'gkge2b1w', 'Partha Saha Sheet Sync', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 25, '1', 1, 'One time', '2025-03-14 20:03:51'),
(22, 'qkvlnjre', 'Partha Saha', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 22, '1', 1, 'One time', '2025-03-14 20:08:56'),
(23, '9fj1i7lb', 'Temba Bavuma', 'Pre-Book Consultation - 30 Minute', 300.00, 300.00, '3', '#', 24, '1', 1, 'One time', '2025-03-15 05:27:16'),
(24, 'qgpka06j', 'Perfex lead sync test', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 23, '1', 1, 'One time', '2025-03-15 05:27:25'),
(25, 'cz4j8zmy', 'Partha Saha OG', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 15, '1', 1, 'One time', '2025-03-15 05:29:23'),
(26, 'r2o4skbg', 'Partha Saha OG', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 16, '1', 1, 'One time', '2025-03-15 05:29:48'),
(27, 's2eac9rt', 'Partha Saha', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 21, '1', 1, 'One time', '2025-03-15 05:30:01'),
(28, 'tgpnifr7', 'Pranab Ssaha', 'Pre-Book Consultation - 30 Minute', 200.00, 200.00, '3', '#', 14, '1', 1, 'One time', '2025-03-15 05:31:18'),
(29, '9k4i0ood', 'Partha Test', 'Consultancy - 15 Minute', 250.00, 250.00, '3', '#', 32, '1', 1, 'One time', '2025-03-16 07:05:22'),
(30, 'mmr28ct4', 'Partha Saha', 'Consultancy - 15 Minute', 250.00, 250.00, '3', '#', 30, '1', 1, 'One time', '2025-03-16 07:27:13'),
(31, 'axl0jeic', 'asasdasd', 'Consultation - 15 Minute', 500.00, 500.00, '3', '#', 35, '1', 1, 'One time', '2025-03-16 10:50:08'),
(32, 'fp8botp1', 'Partha Saha', 'Consultation - 15 Minute', 500.00, 500.00, '3', '#', 36, '1', 1, 'One time', '2025-03-20 11:06:04'),
(33, 'eaxhc9k5', 'Sanjay test', 'Consultation - 15 Minute', 500.00, 500.00, '3', '#', 37, '1', 1, 'One time', '2025-03-20 11:09:01'),
(34, '229lt4c2', 'Sanjay Singh', 'Consultation - 15 Minute', 500.00, 500.00, '3', '#', 39, '1', 1, 'One time', '2025-03-20 11:37:22'),
(35, 'f17bx1ne', 'Simi mondal', 'Consultation - 15 Minute', 500.00, 500.00, '3', '#', 40, '1', 1, 'One time', '2025-03-20 12:26:07'),
(36, 'dk29r4ir', 'Partha Saha', 'Consultation - 15 Minute', 500.00, 500.00, '3', '#', 52, '1', 0, 'One time', '2025-06-05 11:06:22'),
(37, 'noyhv0la', 'Partha Saha', 'Consultation - 15 Minute', 500.00, 500.00, '3', '#', 51, '1', 0, 'One time', '2025-06-05 11:11:13');

-- --------------------------------------------------------

--
-- Table structure for table `custom_ad_credit_orders`
--

CREATE TABLE `custom_ad_credit_orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 1,
  `brand_id` int(11) NOT NULL DEFAULT 8,
  `session_id` varchar(255) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `order_hash` varchar(10) DEFAULT NULL,
  `selected_units` int(11) DEFAULT NULL,
  `total_credits` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `gst_amount` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `bsns_email` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `gst_number` varchar(15) DEFAULT NULL,
  `gst_certificate_path` varchar(255) DEFAULT NULL,
  `billing_address` text DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `order_status` int(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `custom_ad_credit_orders`
--

INSERT INTO `custom_ad_credit_orders` (`id`, `user_id`, `brand_id`, `session_id`, `staff_id`, `order_hash`, `selected_units`, `total_credits`, `subtotal`, `gst_amount`, `total_amount`, `business_name`, `bsns_email`, `phone_number`, `gst_number`, `gst_certificate_path`, `billing_address`, `payment_method`, `order_status`, `created_at`, `updated_at`) VALUES
(46, 1, 8, 'mfp6dc3h1s64kug25nkb9ne315', 2, 'xq1posgo', 3, 30, 15000.00, 2700.00, 17700.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, '79/2 Jaynarayan Santra Lane', 'upi', 1, '2025-06-12 01:25:31', '2025-06-11 19:55:38'),
(47, 1, 8, 'c47lm4c7osvo1cj0pgpda32bnj', 2, 'x5cd5u21', 20, 200, 100000.00, 18000.00, 118000.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, 'asdasd', 'upi', 2, '2025-06-12 01:59:43', '2025-06-11 20:29:52'),
(48, 1, 8, 'c47lm4c7osvo1cj0pgpda32bnj', 2, 'rslx45i7', 15, 150, 75000.00, 13500.00, 88500.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, 'fdfgdg', 'upi', 1, '2025-06-12 02:01:29', '2025-06-11 20:31:35'),
(49, 1, 8, 'hipoot2rc2fsiiu6g4gojeutnu', 3, 'yf3h01nw', 20, 200, 100000.00, 18000.00, 118000.00, 'Skin Clinic 2', 'skinclinic2@gmail.com', '9856985547', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-06-12 10:06:59', '2025-06-12 04:37:08'),
(50, 1, 8, 'tav8cie6js96etepkpdlkl20ed', 2, '5f25awie', 5, 50, 25000.00, 4500.00, 29500.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, 'hjhjj', 'upi', 1, '2025-06-12 14:04:40', '2025-06-12 08:34:49'),
(51, 1, 8, 'tav8cie6js96etepkpdlkl20ed', 3, 'puuac1sa', 15, 150, 75000.00, 13500.00, 88500.00, 'Skin Clinic 2', 'skinclinic2@gmail.com', '7878899090', NULL, NULL, 'hjhjkmnm', 'upi', 1, '2025-06-12 15:28:59', '2025-06-12 10:01:24'),
(52, 1, 8, '1556h68v3dvbetrlib0cqvvfle', 2, 'ygdm4jpf', 3, 30, 15000.00, 2700.00, 17700.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-07-05 04:45:20', '2025-07-04 23:15:40'),
(53, 1, 8, '1556h68v3dvbetrlib0cqvvfle', 2, 'sqdl1edi', 3, 30, 15000.00, 2700.00, 17700.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-07-05 04:53:05', '2025-07-04 23:25:22'),
(54, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 2, 'qthrng58', 3, 30, 15000.00, 2700.00, 17700.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-07-07 14:03:19', '2025-07-07 08:36:10'),
(55, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 2, 'qdv1tsuk', 3, 30, 15000.00, 2700.00, 17700.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, 'A886 Pankha Road, Uttam Nagar, New Delhi', 'upi', 1, '2025-07-07 14:06:34', '2025-07-07 08:36:42'),
(56, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 3, 'tnjh2yhz', 4, 40, 20000.00, 3600.00, 23600.00, 'Skin Clinic 2', 'skinclinic2@gmail.com', '8910536588', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-07-07 14:12:39', '2025-07-07 08:43:01'),
(57, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 3, 'kpq11rs6', 3, 30, 15000.00, 2700.00, 17700.00, 'Skin Clinic 2', 'skinclinic2@gmail.com', '8910596799', NULL, NULL, '79/2 JAY NARAYAN SANTRA LANE', 'upi', 1, '2025-07-07 18:23:23', '2025-07-07 12:53:35'),
(58, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 20, 'dfny761x', 3, 30, 15000.00, 2700.00, 17700.00, 'Partha Saha', 'partharonisaha@gmail.com', '8910596799', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-07-08 01:03:28', '2025-07-07 19:33:36'),
(59, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 19, 'bhdzjo1m', 5, 50, 25000.00, 4500.00, 29500.00, 'Partha Saha', 'parthasaha103@gmail.com', '8940596899', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-07-11 23:12:38', '2025-07-11 17:42:44'),
(60, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 2, 'n5f8qwea', NULL, 65, 19000.00, 3420.00, 22420.00, 'Skin Clinic 1', 'partha@musak.in', '8910525899', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-07-16 21:48:33', '2025-07-16 21:48:40'),
(61, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 2, 'yrcofpsp', NULL, 60, 17000.00, 3060.00, 20060.00, 'Skin Clinic 1', 'partha@musak.in', '8910525899', NULL, NULL, '29/4 Halder Para Lane', 'neft', 1, '2025-07-16 21:49:21', '2025-07-16 21:49:29'),
(62, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 2, 'u8bp3y3n', NULL, 35, 10000.00, 1800.00, 11800.00, 'Skin Clinic 1', 'partha@musak.in', '8910525899', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-07-16 21:52:33', '2025-07-16 21:52:46'),
(63, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 19, 'xxq3bika', NULL, 15, 5000.00, 900.00, 5900.00, 'Partha Saha', 'parthasaha103@gmail.com', '8940596899', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-07-17 04:02:25', '2025-07-17 04:02:31'),
(64, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 2, 'uj9r4xy9', NULL, 15, 5000.00, 900.00, 5900.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-08-01 09:26:44', '2025-08-01 09:29:24'),
(65, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 2, 'o7b0mk9t', NULL, 15, 5000.00, 900.00, 5900.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, 'A886 Pankha Road, Uttam Nagar, New Delhi', 'upi', 1, '2025-08-01 15:18:27', '2025-08-01 15:21:07'),
(66, 1, 8, 'obi41f60pou5bvbrrehb1ibgu6', 2, 't77cf0o1', NULL, 15, 5000.00, 900.00, 5900.00, 'Skin Clinic 1', 'skinclinic1@gmail.com', '8910525899', NULL, NULL, 'A886 Pankha Road, Uttam Nagar, New Delhi', 'upi', 1, '2025-08-04 23:40:06', '2025-08-04 23:40:13'),
(67, 1, 8, 's6eqtd15gr7o3divr4n60dhb3n', 19, 'nc1hz3oa', NULL, 15, 5000.00, 900.00, 5900.00, 'Partha Saha', 'parthasaha103@gmail.com', '8940596899', NULL, NULL, 'hgvhvh', 'upi', 1, '2025-12-07 19:27:53', '2025-12-07 19:28:08'),
(68, 1, 8, 's6eqtd15gr7o3divr4n60dhb3n', 19, 'vrqhuiyd', NULL, 75, 22000.00, 3960.00, 25960.00, 'Partha Saha', 'parthasaha103@gmail.com', '8940596899', NULL, NULL, 'bjb', 'upi', 1, '2025-12-07 19:28:24', '2025-12-07 19:28:32'),
(69, 1, 8, '0ki42t374jp9t0mtnt72ua42jm', 2, '2096nu9x', NULL, 35, 10000.00, 1800.00, 11800.00, 'Partha Saha', 'partha@musak.in', '8910596766', NULL, NULL, 'A886 Pankha Road, Uttam Nagar, New Delhi', 'upi', 1, '2025-12-20 01:06:48', '2025-12-20 01:06:52'),
(70, 1, 8, '0ki42t374jp9t0mtnt72ua42jm', 2, '69m5oae8', NULL, 15, 5000.00, 900.00, 5900.00, 'Partha Saha', 'partha@musak.in', '8910596766', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-12-20 01:33:03', '2025-12-20 01:33:07'),
(71, 1, 8, '0ki42t374jp9t0mtnt72ua42jm', 2, '6kdnidgc', NULL, 15, 5000.00, 900.00, 5900.00, 'Partha Saha', 'partha@musak.in', '8910596766', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-12-20 09:47:14', '2025-12-20 09:47:18'),
(72, 1, 8, '0ki42t374jp9t0mtnt72ua42jm', 2, 'o4md16ze', NULL, 65, 19000.00, 3420.00, 22420.00, 'Musak Digital', 'partha@musak.in', '8910596766', NULL, NULL, '29/4 Halder Para Lane', 'upi', 1, '2025-12-20 09:48:07', '2025-12-20 09:48:19'),
(73, 1, 8, '0ki42t374jp9t0mtnt72ua42jm', 2, 'h4c9v05d', NULL, 65, 19000.00, 3420.00, 22420.00, 'Musak Digital', 'partha@musak.in', '8910596766', NULL, NULL, 'A886 Pankha Road, Uttam Nagar, New Delhi', 'upi', 1, '2025-12-20 09:56:16', '2025-12-20 09:56:22'),
(74, 1, 8, 'vsp6bujm91dn0nv3v35q93d4b9', 2, '0jqrmxiw', NULL, 35, 10000.00, 1800.00, 11800.00, 'Musak Digital', 'partha@musak.in', '8910596766', NULL, NULL, '8989ij', 'upi', 1, '2025-12-21 20:34:51', '2025-12-21 20:34:57'),
(75, 1, 8, '3joacnl0br3ikicuqsu8lgqlj9', 2, 'g1jcyek3', NULL, 35, 10000.00, 1800.00, 11800.00, 'Musak Digital', 'partha@musak.in', '8910596766', NULL, NULL, 'asdasd', 'upi', 1, '2025-12-24 11:35:49', '2025-12-24 11:35:53'),
(76, 1, 8, '3joacnl0br3ikicuqsu8lgqlj9', 2, 't13p1790', NULL, 60, 17000.00, 3060.00, 20060.00, 'Musak Digital', 'partha@musak.in', '8910596766', NULL, NULL, ';lplp66', 'upi', 1, '2025-12-24 18:45:27', '2025-12-24 18:45:34');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `hashid` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 1,
  `client_name` varchar(255) NOT NULL,
  `service_description` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `discounted_amount` decimal(10,2) DEFAULT 0.00,
  `brand_id` int(11) NOT NULL DEFAULT 1,
  `invoice_link` varchar(255) DEFAULT NULL,
  `thirdparty_id` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Completed','Failed') DEFAULT 'Pending',
  `payment_time` enum('One Time','Monthly','Half Yearly','Annually') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `session_id`, `hashid`, `user_id`, `client_name`, `service_description`, `total_amount`, `discounted_amount`, `brand_id`, `invoice_link`, `thirdparty_id`, `status`, `payment_time`, `created_at`) VALUES
(3, '', 'b26c3f1466', 1, 'Demo', 'Hshs', 1.00, 1.00, 2, '', '', 'Pending', 'One Time', '2025-03-26 04:50:22'),
(6, '', '8bb1346b99', 1, 'GEMS', 'Microsoft Integration', 18000.00, 10000.00, 4, '', '', 'Pending', '', '2025-03-26 18:46:46'),
(7, '', 'c3d96f0c04', 1, 'Savita', 'Cleanup of jnanarjane.com & Buy indianjobnews.com & develop ', 8500.00, 5628.00, 4, '', '', 'Pending', '', '2025-04-01 04:28:40'),
(14, '', 'ecaa2bca79', 1, 'Themesis Clinic', 'Quarterly Ad Budget', 24780.00, 24780.00, 8, '', '', 'Pending', 'One Time', '2025-06-11 14:07:06'),
(16, '', '5fddd3cae2', 1, 'Bonbela Cosmoderma Asthetic', 'Quarterly Ad Budget (Monthly Payable).\r\n', 14160.00, 0.00, 8, '', '', 'Pending', 'Monthly', '2025-07-09 06:11:04'),
(17, '', 'ed9e25a4de', 1, 'Bonbela Cosmoderma Asthetic', 'Quarterly Ad Budget (Monthly Payable).\r\n', 14160.00, 0.00, 8, '', '', 'Pending', 'One Time', '2025-07-12 13:02:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `api_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `created_at`, `api_token`) VALUES
(1, 'partha@musak.in', 'partha@musak.in', '$2y$10$g5.LWRe3ce6yGp2stwx8T.JQVTf8hHfp2NUov82XZi933b8ncfI8O', '2025-03-25 18:12:48', 'c0c3bf26c7319dba84cd5b58ce93222fdcb2c696685d68ffedbf914b52bdec9b'),
(3, 'partha@musak.com', '', '$2y$10$g5.LWRe3ce6yGp2stwx8T.JQVTf8hHfp2NUov82XZi933b8ncfI8O', '2025-04-30 21:08:12', NULL),
(6, 'skinclinic1@gmail.com', 'skinclinic1@gmail.com', '$2y$10$sArZKzW8qMU3lbH02ULXVO7Lb3mpXUgP0TMlE2tWjcz20/4PPqlsq', '2025-06-09 18:37:27', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `custom_ad_credit_orders`
--
ALTER TABLE `custom_ad_credit_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `order_hash` (`order_hash`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hashid` (`hashid`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `api_token` (`api_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `custom_ad_credit_orders`
--
ALTER TABLE `custom_ad_credit_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `brands`
--
ALTER TABLE `brands`
  ADD CONSTRAINT `brands_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
