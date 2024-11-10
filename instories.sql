-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 10, 2024 at 04:01 PM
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
-- Database: `instories`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `account_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `email_active` tinyint(1) DEFAULT 0,
  `phone_number` varchar(15) DEFAULT NULL,
  `phone_active` tinyint(1) DEFAULT 0,
  `two_step_auth` tinyint(1) DEFAULT 0,
  `token_login` varchar(100) NOT NULL DEFAULT '0',
  `status` enum('actived','locked') DEFAULT 'actived',
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`account_id`, `username`, `password`, `email`, `email_active`, `phone_number`, `phone_active`, `two_step_auth`, `token_login`, `status`, `role`, `created_at`, `update_at`) VALUES
(33, 'huutho', '$2y$10$ZvQG/Wao4DxktReJijXX1eB7/Tw0CnJeL5MFI4GGssFaP5hUmP3oO', NULL, 0, NULL, 0, 0, '0', 'actived', 'user', '2024-11-10 12:17:54', '2024-11-10 12:17:54'),
(34, 'nguyenvana', '$2y$10$8McIzYg6mvjh1t2s0bclveg5vTGZrP.A5osxDAZ8oibI34YbyPZI2', NULL, 0, NULL, 0, 0, '0', 'actived', 'user', '2024-11-10 12:21:24', '2024-11-10 12:21:24'),
(35, 'truongthib', '$2y$10$IlDRxs0kej0IMraYdC4eb.U6ejcebD6RPouXPXS6/5uYW/GDyxIj.', NULL, 0, NULL, 0, 0, '0', 'actived', 'user', '2024-11-10 12:23:27', '2024-11-10 12:23:27'),
(36, 'nguyenvanc', '$2y$10$z3K6T4EMsVF8NwTC02j4RevKU.y1YvObOW4q5y1svQABYqcDgLVem', NULL, 0, NULL, 0, 0, '0', 'actived', 'user', '2024-11-10 12:26:41', '2024-11-10 12:26:41'),
(37, 'lengocduc', '$2y$10$AXy9PlZ515dZPWrsRTUI1etCUDnPneebo/7rxbkK8Zhs4FjAvRMme', NULL, 0, NULL, 0, 0, '0', 'actived', 'user', '2024-11-10 12:28:39', '2024-11-10 12:28:39'),
(38, 'truongthanhd', '$2y$10$JmH5MPpSCq4ciVBSLzBnZ.alNy8Z1bhQAvZjJoLlDLAq6DM5BuNi6', NULL, 0, NULL, 0, 0, '0', 'actived', 'user', '2024-11-10 12:28:55', '2024-11-10 12:28:55'),
(39, 'trantrungh', '$2y$10$iqww6H9wkyQPJOd80Xg4RuENRrKOZmYXUdaHVMVOvWpr0cvdo.pmG', NULL, 0, NULL, 0, 0, '0', 'actived', 'user', '2024-11-10 12:31:54', '2024-11-10 12:31:54'),
(40, 'tranphuc', '$2y$10$O8EsajEAlZIQAbOSFt0ZTe1wDm/BbrpB84I69u8Z3z/qsXtx7Oe1q', NULL, 0, NULL, 0, 0, '0', 'actived', 'user', '2024-11-10 13:05:29', '2024-11-10 13:05:29'),
(45, 'tranthanhphuc', '$2y$10$VvbCMXDN7UKwbfSoJ2Q9N.MOR6EoJ8MhI5s9DvEbJjYb3N0ck6DrS', 'phucb2205955@student.ctu.edu.vn', 1, '0918242085', 0, 1, '0', 'actived', 'user', '2024-11-10 14:16:02', '2024-11-10 14:19:21');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `post_id` int(11) DEFAULT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `user_id`, `post_id`, `content`, `created_at`, `update_at`) VALUES
(224, 18, 86, 'ád', '2024-11-10 14:28:34', '2024-11-10 14:28:34'),
(225, 15, 93, 'Chào bạn', '2024-11-10 14:35:23', '2024-11-10 14:35:23'),
(228, 18, 87, 'Đây là bài viết của Đức', '2024-11-10 14:52:58', '2024-11-10 14:52:58');

-- --------------------------------------------------------

--
-- Table structure for table `emailverifications`
--

CREATE TABLE `emailverifications` (
  `verification_id` int(11) NOT NULL,
  `account_id` int(11) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `token` varchar(200) NOT NULL,
  `verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `friends`
--

CREATE TABLE `friends` (
  `user_id` int(11) NOT NULL,
  `friend_id` int(11) NOT NULL,
  `status` enum('pending','accepted','received') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `friends`
--

INSERT INTO `friends` (`user_id`, `friend_id`, `status`, `created_at`, `update_at`) VALUES
(11, 12, 'received', '2024-11-10 12:57:50', '2024-11-10 12:57:50'),
(11, 13, 'accepted', '2024-11-10 12:53:23', '2024-11-10 13:00:17'),
(11, 14, 'accepted', '2024-11-10 12:53:11', '2024-11-10 12:59:09'),
(11, 15, 'accepted', '2024-11-10 12:53:15', '2024-11-10 12:55:26'),
(11, 16, 'received', '2024-11-10 13:01:19', '2024-11-10 13:01:19'),
(11, 17, 'accepted', '2024-11-10 12:53:26', '2024-11-10 13:03:19'),
(11, 18, 'accepted', '2024-11-10 13:06:54', '2024-11-10 13:10:47'),
(12, 11, 'pending', '2024-11-10 12:57:49', '2024-11-10 12:57:49'),
(12, 14, 'accepted', '2024-11-10 12:57:53', '2024-11-10 12:59:16'),
(12, 15, 'pending', '2024-11-10 12:57:47', '2024-11-10 12:57:47'),
(12, 16, 'accepted', '2024-11-10 12:57:56', '2024-11-10 13:01:23'),
(12, 17, 'accepted', '2024-11-10 12:58:00', '2024-11-10 13:03:05'),
(12, 18, 'accepted', '2024-11-10 13:06:44', '2024-11-10 13:07:38'),
(13, 11, 'accepted', '2024-11-10 12:53:23', '2024-11-10 13:00:17'),
(13, 14, 'accepted', '2024-11-10 12:59:21', '2024-11-10 13:00:21'),
(13, 15, 'accepted', '2024-11-10 12:55:03', '2024-11-10 13:00:32'),
(13, 16, 'accepted', '2024-11-10 13:00:24', '2024-11-10 13:01:25'),
(13, 17, 'pending', '2024-11-10 13:00:28', '2024-11-10 13:00:28'),
(14, 11, 'accepted', '2024-11-10 12:53:12', '2024-11-10 12:59:09'),
(14, 12, 'accepted', '2024-11-10 12:57:53', '2024-11-10 12:59:16'),
(14, 13, 'accepted', '2024-11-10 12:59:21', '2024-11-10 13:00:21'),
(14, 15, 'accepted', '2024-11-10 12:55:06', '2024-11-10 12:59:13'),
(14, 16, 'accepted', '2024-11-10 12:59:26', '2024-11-10 13:01:28'),
(14, 17, 'accepted', '2024-11-10 12:59:31', '2024-11-10 13:03:10'),
(14, 18, 'accepted', '2024-11-10 13:06:49', '2024-11-10 13:09:01'),
(15, 11, 'accepted', '2024-11-10 12:53:15', '2024-11-10 12:55:26'),
(15, 12, 'received', '2024-11-10 12:57:47', '2024-11-10 12:57:47'),
(15, 13, 'accepted', '2024-11-10 12:55:03', '2024-11-10 13:00:32'),
(15, 14, 'accepted', '2024-11-10 12:55:06', '2024-11-10 12:59:13'),
(15, 16, 'accepted', '2024-11-10 12:55:11', '2024-11-10 13:01:17'),
(15, 17, 'received', '2024-11-10 13:03:26', '2024-11-10 13:03:26'),
(15, 18, 'accepted', '2024-11-10 14:33:22', '2024-11-10 14:56:51'),
(16, 11, 'pending', '2024-11-10 13:01:19', '2024-11-10 13:01:19'),
(16, 12, 'accepted', '2024-11-10 12:57:56', '2024-11-10 13:01:23'),
(16, 13, 'accepted', '2024-11-10 13:00:24', '2024-11-10 13:01:25'),
(16, 14, 'accepted', '2024-11-10 12:59:26', '2024-11-10 13:01:28'),
(16, 15, 'accepted', '2024-11-10 12:55:11', '2024-11-10 13:01:17'),
(16, 17, 'pending', '2024-11-10 13:01:33', '2024-11-10 13:01:33'),
(16, 18, 'received', '2024-11-10 14:59:12', '2024-11-10 14:59:12'),
(17, 11, 'accepted', '2024-11-10 12:53:26', '2024-11-10 13:03:19'),
(17, 12, 'accepted', '2024-11-10 12:58:00', '2024-11-10 13:03:05'),
(17, 13, 'received', '2024-11-10 13:00:28', '2024-11-10 13:00:28'),
(17, 14, 'accepted', '2024-11-10 12:59:31', '2024-11-10 13:03:10'),
(17, 15, 'pending', '2024-11-10 13:03:26', '2024-11-10 13:03:26'),
(17, 16, 'received', '2024-11-10 13:01:33', '2024-11-10 13:01:33'),
(17, 18, 'received', '2024-11-10 13:06:58', '2024-11-10 13:06:58'),
(18, 11, 'accepted', '2024-11-10 13:06:54', '2024-11-10 13:10:47'),
(18, 12, 'accepted', '2024-11-10 13:06:44', '2024-11-10 13:07:38'),
(18, 14, 'accepted', '2024-11-10 13:06:49', '2024-11-10 13:09:01'),
(18, 15, 'accepted', '2024-11-10 14:33:22', '2024-11-10 14:56:51'),
(18, 16, 'pending', '2024-11-10 14:59:12', '2024-11-10 14:59:12'),
(18, 17, 'pending', '2024-11-10 13:06:58', '2024-11-10 13:06:58');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `like_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `post_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`like_id`, `user_id`, `post_id`, `created_at`) VALUES
(605, 17, 92, '2024-11-10 13:04:53'),
(606, 17, 91, '2024-11-10 13:04:54'),
(607, 17, 90, '2024-11-10 13:04:56'),
(608, 17, 89, '2024-11-10 13:04:57'),
(609, 17, 87, '2024-11-10 13:04:58'),
(610, 17, 86, '2024-11-10 13:05:00'),
(612, 12, 93, '2024-11-10 13:07:35'),
(613, 13, 93, '2024-11-10 13:07:59'),
(614, 14, 93, '2024-11-10 13:08:51'),
(615, 16, 93, '2024-11-10 13:09:20'),
(616, 17, 93, '2024-11-10 13:09:36'),
(631, 18, 87, '2024-11-10 14:50:17'),
(632, 18, 93, '2024-11-10 14:50:44'),
(633, 18, 86, '2024-11-10 14:55:56'),
(634, 18, 90, '2024-11-10 14:56:01'),
(635, 18, 98, '2024-11-10 14:57:03');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `post_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `media_type` enum('none','image','video') DEFAULT 'none',
  `media_url` varchar(255) DEFAULT NULL,
  `privacy` enum('public','friends','private') NOT NULL DEFAULT 'public',
  `views` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`post_id`, `user_id`, `content`, `media_type`, `media_url`, `privacy`, `views`, `created_at`, `update_at`) VALUES
(86, 11, 'Chào mừng đến với instories', 'image', 'uploads/posts/images/6730ac9bebb8e5.88535119.jpg', 'public', 0, '2024-11-10 12:52:43', '2024-11-10 12:52:43'),
(87, 15, 'Noel sắp đến', 'image', 'uploads/posts/images/6730ad09114c36.09203259.jpg', 'public', 1, '2024-11-10 12:54:33', '2024-11-10 14:48:58'),
(88, 15, 'Logo instories', 'image', 'uploads/posts/images/6730ad1fdb89d0.73057495.jpg', 'friends', 0, '2024-11-10 12:54:55', '2024-11-10 12:54:55'),
(89, 12, 'Giáng sinh', 'image', 'uploads/posts/images/6730ad80a4e064.59497329.jpg', 'friends', 2, '2024-11-10 12:56:32', '2024-11-10 14:50:28'),
(90, 14, '', 'image', 'uploads/posts/images/6730ae0ad95c62.13836487.jpg', 'friends', 1, '2024-11-10 12:58:50', '2024-11-10 14:50:13'),
(91, 16, '', 'image', 'uploads/posts/images/6730aed7549ef3.74163848.jpg', 'public', 3, '2024-11-10 13:02:15', '2024-11-10 14:48:44'),
(92, 17, '', 'image', 'uploads/posts/images/6730af562736f2.14518320.jpg', 'friends', 0, '2024-11-10 13:04:22', '2024-11-10 13:04:22'),
(93, 18, 'Chào mừng đến với instories', 'image', 'uploads/posts/images/6730afc4844a85.03743048.jpg', 'public', 3, '2024-11-10 13:06:12', '2024-11-10 14:34:09'),
(98, 15, 'Đây là bài viết bạn bè', 'image', 'uploads/posts/images/6730c42bd76594.57467582.jpg', 'friends', 1, '2024-11-10 14:33:15', '2024-11-10 14:57:00'),
(99, 18, 'Chào mừng đến với Instories', 'image', 'uploads/posts/images/6730c8e65c2870.20206189.jpg', 'public', 0, '2024-11-10 14:53:26', '2024-11-10 14:53:26'),
(100, 18, 'Đăng dưới quyền bạn bè', 'image', 'uploads/posts/images/6730c8f8cb0543.74624466.jpg', 'friends', 0, '2024-11-10 14:53:44', '2024-11-10 14:53:44'),
(101, 18, 'Đăng riêng tư', 'none', NULL, 'private', 0, '2024-11-10 14:53:52', '2024-11-10 14:53:52');

-- --------------------------------------------------------

--
-- Table structure for table `shares`
--

CREATE TABLE `shares` (
  `share_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `privacy` enum('public','friends','private') NOT NULL DEFAULT 'public',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shares`
--

INSERT INTO `shares` (`share_id`, `user_id`, `post_id`, `privacy`, `created_at`) VALUES
(18, 18, 87, 'public', '2024-11-10 14:52:29');

-- --------------------------------------------------------

--
-- Table structure for table `stories`
--

CREATE TABLE `stories` (
  `story_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `media_type` enum('none','image','video') NOT NULL DEFAULT 'image',
  `media_url` varchar(200) NOT NULL,
  `privacy` enum('public','friend','private') NOT NULL DEFAULT 'friend',
  `status` enum('1','0','','') NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `stories`
--

INSERT INTO `stories` (`story_id`, `user_id`, `media_type`, `media_url`, `privacy`, `status`, `created_at`) VALUES
(17, 11, 'image', 'uploads/stories/images/6730acada05192.81127724.jpg', 'friend', '0', '2024-11-10 12:53:01'),
(18, 12, 'image', 'uploads/stories/images/6730ada865bc06.36746850.jpg', 'friend', '0', '2024-11-10 12:57:12'),
(19, 14, 'image', 'uploads/stories/images/6730ae197f9d88.68247600.jpg', 'friend', '0', '2024-11-10 12:59:05'),
(20, 13, 'image', 'uploads/stories/images/6730ae807e2c30.36431242.jpg', 'friend', '0', '2024-11-10 13:00:48'),
(21, 16, 'image', 'uploads/stories/images/6730aef8532716.44709076.jpg', 'friend', '0', '2024-11-10 13:02:48'),
(22, 17, 'image', 'uploads/stories/images/6730af6bb4b200.34292484.jpg', 'friend', '0', '2024-11-10 13:04:43'),
(23, 18, 'image', 'uploads/stories/images/6730c17051f440.36048723.jpg', 'friend', '0', '2024-11-10 14:21:36'),
(24, 18, 'image', 'uploads/stories/images/6730c2917c5116.66254877.jpg', 'friend', '0', '2024-11-10 14:26:25'),
(25, 18, 'image', 'uploads/stories/images/6730c92f550bb2.14054278.jpg', 'friend', '0', '2024-11-10 14:54:39'),
(26, 18, 'image', 'uploads/stories/images/6730c95d53c7a9.09493042.jpg', 'friend', '0', '2024-11-10 14:55:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `gender` enum('none','male','female') DEFAULT 'none',
  `birth` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `online` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `update_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `account_id`, `name`, `avatar`, `cover`, `gender`, `birth`, `address`, `bio`, `online`, `created_at`, `update_at`) VALUES
(11, 33, 'Nguyễn Hữu Thọ', 'uploads/avatars/6730b2828585f5.81954621.jpg', 'images/cover/default.png', 'none', NULL, NULL, NULL, 0, '2024-11-10 12:17:55', '2024-11-10 13:17:54'),
(12, 34, 'Nguyễn Văn A', 'uploads/avatars/6730ad6edb9e00.27096929.jpg', 'images/cover/default.png', 'none', NULL, NULL, NULL, 0, '2024-11-10 12:21:24', '2024-11-10 12:56:14'),
(13, 35, 'Trương Thị B', 'uploads/avatars/6730ae5b51d623.16755135.jpg', 'images/cover/default.png', 'none', NULL, NULL, NULL, 0, '2024-11-10 12:23:27', '2024-11-10 13:00:11'),
(14, 36, 'Nguyễn Văn C', 'uploads/avatars/6730adfdcf3802.97287594.jpg', 'images/cover/default.png', 'none', NULL, NULL, NULL, 0, '2024-11-10 12:26:41', '2024-11-10 12:58:37'),
(15, 37, 'Lê Ngọc Đức', 'uploads/avatars/6730acef0d7092.56880832.jpg', 'images/cover/default.png', 'none', NULL, NULL, NULL, 0, '2024-11-10 12:28:40', '2024-11-10 12:54:07'),
(16, 38, 'Trương Thanh D', 'uploads/avatars/6730aec3d2cc18.06743808.jpg', 'images/cover/default.png', 'none', NULL, NULL, NULL, 0, '2024-11-10 12:28:55', '2024-11-10 13:01:55'),
(17, 39, 'Trần Trung H', 'uploads/avatars/6730af2eb7c6d2.13005958.jpg', 'images/cover/default.png', 'none', NULL, NULL, NULL, 0, '2024-11-10 12:31:54', '2024-11-10 13:03:42'),
(18, 40, 'Trần Thanh Phúc', 'uploads/avatars/6730afb09bf741.07953415.jpg', 'images/cover/default.png', 'none', NULL, NULL, 'B2205955', 0, '2024-11-10 13:05:29', '2024-11-10 14:55:10'),
(23, 45, 'Trần Thanh Phúc', 'images/avatar/default.jpg', 'images/cover/default.png', 'male', '2013-02-01', 'Cà Mau', NULL, 0, '2024-11-10 14:16:03', '2024-11-10 14:16:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`account_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone_number` (`phone_number`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `emailverifications`
--
ALTER TABLE `emailverifications`
  ADD PRIMARY KEY (`verification_id`),
  ADD KEY `user_id` (`account_id`);

--
-- Indexes for table `friends`
--
ALTER TABLE `friends`
  ADD PRIMARY KEY (`user_id`,`friend_id`),
  ADD KEY `friend_id` (`friend_id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`like_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `shares`
--
ALTER TABLE `shares`
  ADD PRIMARY KEY (`share_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `stories`
--
ALTER TABLE `stories`
  ADD PRIMARY KEY (`story_id`),
  ADD KEY `FOREIGN_KEY` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `account_id` (`account_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `account_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=229;

--
-- AUTO_INCREMENT for table `emailverifications`
--
ALTER TABLE `emailverifications`
  MODIFY `verification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `like_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=636;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `shares`
--
ALTER TABLE `shares`
  MODIFY `share_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `stories`
--
ALTER TABLE `stories`
  MODIFY `story_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`);

--
-- Constraints for table `emailverifications`
--
ALTER TABLE `emailverifications`
  ADD CONSTRAINT `emailverifications_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`account_id`);

--
-- Constraints for table `friends`
--
ALTER TABLE `friends`
  ADD CONSTRAINT `friends_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `friends_ibfk_2` FOREIGN KEY (`friend_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`);

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `shares`
--
ALTER TABLE `shares`
  ADD CONSTRAINT `shares_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`post_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shares_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `stories`
--
ALTER TABLE `stories`
  ADD CONSTRAINT `FOREIGN_KEY` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`account_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
