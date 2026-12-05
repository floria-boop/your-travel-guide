-- Your Travel Guide — database (exported from the live site, with all real data).
-- Importing this file creates the `travel_guide` database and all tables.

CREATE DATABASE IF NOT EXISTS travel_guide CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE travel_guide;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 03, 2025 at 06:45 PM
-- Server version: 10.11.10-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u855276796_travelguide`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `email`, `password`, `created_at`) VALUES
(1, 'admin@gmail.com', '$2y$10$/36a1I6ZPsIRBMwlDhNXo.gHdSDBCxhhhSXGTuauQYTtaxNnuWp86', '2025-06-11 17:02:29'),
(6, 'admin2@gmail.com', '$2y$10$Yl7U.zjI8Hzpe8dNkrfJhuS7AWjIp/Qw7Bo7eOje5H7Am1o4lGu.u', '2025-07-02 17:56:59');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subscription_id` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `user_id`, `subscription_id`, `status`, `created_at`) VALUES
(3, 8, 'I-DEJS5WFBFHXY', 'active', '2025-06-15 19:54:27'),
(4, 8, 'I-7MKDX5PY26YU', 'active', '2025-06-15 20:21:22'),
(5, 8, 'I-BHXL3YPA3PBC', 'active', '2025-07-02 11:10:30'),
(6, 8, 'I-HXEST8BYWXP0', 'active', '2025-07-02 13:59:50'),
(7, 1, 'I-FVS8M29G5EJT', 'active', '2025-07-03 14:41:21'),
(8, 1, 'I-74VNP5JMV9TT', 'active', '2025-07-03 15:11:31'),
(9, 1, 'I-2GNB5N7B3C6F', 'active', '2025-07-03 15:47:10');

-- --------------------------------------------------------

--
-- Table structure for table `travel_blogs`
--

CREATE TABLE `travel_blogs` (
  `id` int(11) NOT NULL,
  `country_name` varchar(100) DEFAULT NULL,
  `city_name` varchar(100) DEFAULT NULL,
  `location_name` varchar(150) DEFAULT NULL,
  `location_type` varchar(50) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `entry_ticket` varchar(50) DEFAULT NULL,
  `explore_time` varchar(50) DEFAULT NULL,
  `accessibility_rating` varchar(50) DEFAULT NULL,
  `activities` text DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `travel_blogs`
--

INSERT INTO `travel_blogs` (`id`, `country_name`, `city_name`, `location_name`, `location_type`, `rating`, `entry_ticket`, `explore_time`, `accessibility_rating`, `activities`, `experience`, `created_at`) VALUES
(17, 'Pakistan', 'Lahore', 'Badshahi Mosque', 'Historical', 5, '', '2–3 hours', '4', 'Museum Visit, Historical Site Tour, Guided Heritage Walk', 'The Badshahi Mosque in Lahore is a majestic symbol of Mughal architecture. Its massive courtyard, red sandstone exterior, and intricately designed prayer hall make it a breathtaking sight. The peaceful ambiance and spiritual energy here make it a must-visit historical landmark.', '2025-07-03 13:09:34'),
(18, 'Pakistan', 'Lahore', 'Shalimar Gardens', 'Historical', 4, '30', '2–3 hours', '5 (Very Easy)', 'Museum Visit, Historical Site Tour, Guided Heritage Walk', 'Shalimar Gardens is a stunning Mughal-era garden in Lahore, featuring terraced levels, flowing fountains, and floral beauty. The tranquility, architecture, and layout reflect rich heritage, offering a peaceful retreat in the middle of the city.', '2025-07-03 13:10:26'),
(19, 'Pakistan', 'Lahore', 'Lahore Museum', 'Cultural', 5, '50', '2–3 hours', '5 (Very Easy)', 'Cultural Dance or Music Show', 'The Lahore Museum is a treasure trove of art, history, and culture. From ancient artifacts to Gandhara sculptures, every exhibit tells a powerful story. A perfect place for those who love to dive into the roots of Pakistan’s rich past.', '2025-07-03 13:11:25'),
(20, 'Pakistan', 'Lahore', 'Sozo Water Park', 'Adventure', 4, '400', 'Half day', '4', 'Jet Skiing, Zip Lining', 'Sozo Water Park offers a fun and thrilling escape for families and youth in Lahore. With exciting water rides, wave pools, and slides, it’s a great spot to beat the heat and enjoy a full day of adventure and joy.', '2025-07-03 13:12:30'),
(21, 'Pakistan', 'Lahore', 'Hiran Minar', 'Nature-Based', 4, '50', '2–3 hours', '4', 'Hiking, Boating', 'Hiran Minar is a peaceful getaway just outside Lahore, built in memory of a beloved deer. Surrounded by a large water tank and lush greenery, it’s a perfect blend of nature and history—ideal for a relaxed picnic or boat ride.', '2025-07-03 13:13:48'),
(22, 'Pakistan', 'Islamabad', 'Faisal Mosque', 'Cultural', 5, '', '2–3 hours', '5 (Very Easy)', '', 'Faisal Mosque is an architectural wonder and a cultural icon of Pakistan. Its unique design, surrounded by the Margalla Hills, creates a stunning spiritual and visual experience. A must-visit for its serenity and striking beauty.', '2025-07-03 13:15:07'),
(23, 'Pakistan', 'Islamabad', 'Pakistan Monument', 'Historical', 5, '50', '2–3 hours', '5 (Very Easy)', 'Museum Visit, Historical Site Tour, Guided Heritage Walk', 'The Pakistan Monument represents national unity and sacrifice. Its flower-petal structure symbolizes the four provinces, and the museum inside takes you through key milestones of Pakistan’s history. The hilltop view of the city is a bonus!', '2025-07-03 13:16:00'),
(24, 'Pakistan', 'Islamabad', 'Daman-e-Koh', 'Nature-Based', 4, '', '2–3 hours', '4', 'Hiking', 'Daman-e-Koh is a scenic viewpoint in the Margalla Hills, offering panoramic views of Islamabad. It\'s a peaceful spot to enjoy the fresh air, take photos, and relax amidst nature. Ideal for evening drives and nature walks.', '2025-07-03 13:16:57'),
(25, 'Pakistan', 'Islamabad', 'Shakarparian Hills', 'Nature-Based', 4, '', '2–3 hours', '4', 'Hiking', 'Shakarparian Hills offer beautiful green spaces with a peaceful vibe and city views. The Pakistan Monument and Parade Ground nearby add historical charm. Great for family picnics, walks, and watching sunsets over Islamabad.', '2025-07-03 13:17:54'),
(26, 'Pakistan', 'Islamabad', 'Lake View Park', 'Adventure', 5, '50', '2–3 hours', '5 (Very Easy)', 'Zip Lining', 'Lake View Park is a lively recreational spot on Rawal Lake with boating, ziplining, ATV rides, and bird watching. It’s perfect for families and adventure seekers looking to enjoy nature and fun-filled outdoor activities.', '2025-07-03 13:18:59'),
(27, 'Pakistan', 'Karachi', 'Mazar-e-Quaid', 'Historical', 5, '', '2–3 hours', '5 (Very Easy)', 'Historical Site Tour', 'Mazar-e-Quaid is the final resting place of Quaid-e-Azam Muhammad Ali Jinnah. Its white marble structure and peaceful gardens honor the Father of the Nation. The tomb’s calm environment is ideal for reflection and learning about Pakistan’s history.', '2025-07-03 13:20:01'),
(28, 'Pakistan', 'Karachi', 'Clifton Beach', 'Nature-Based', 4, '', '2–3 hours', '5 (Very Easy)', '', 'Clifton Beach is Karachi’s most famous coastline, offering a refreshing escape with cool sea breeze, local snacks, and sunset views. From horse and camel rides to simply walking by the waves, it\'s a peaceful spot for families and friends.', '2025-07-03 13:20:51'),
(29, 'Pakistan', 'Karachi', 'Pakistan Maritime Museum', 'Cultural', 5, '100', '2–3 hours', '5 (Very Easy)', '', 'The Pakistan Maritime Museum offers an exciting dive into naval history with ship models, submarines, and exhibits. It’s educational and interactive, especially for kids. The spacious outdoor area with real naval equipment is both fun and informative.', '2025-07-03 13:21:58'),
(30, 'Pakistan', 'Karachi', 'Chunky Monkey Amusement Park', 'Adventure', 4, '300', '2–3 hours', '3 (Moderate)', 'Zip Lining', 'Chunky Monkey is a colorful amusement park with exciting rides and family fun. From roller coasters to arcade games, it’s packed with energy and laughter. A perfect weekend escape for thrill-seekers and kids alike.', '2025-07-03 13:23:52'),
(31, 'Pakistan', 'Karachi', 'Frere Hall', 'Historical', 4, '', '2–3 hours', '4', 'Historical Site Tour', 'Frere Hall is a colonial-era marvel with Gothic architecture, lush lawns, and an art gallery. It’s a peaceful cultural corner in busy Karachi, perfect for history lovers, readers, and weekend visitors who enjoy quiet reflection in beautiful surroundings.', '2025-07-03 13:24:36'),
(32, 'Pakistan', 'Peshawar', 'Qissa Khwani Bazaar', 'Cultural', 5, '', '2–3 hours', '3 (Moderate)', 'Local Food Tasting, Handicraft Shopping', 'Qissa Khwani Bazaar, the “Bazaar of Storytellers,” is filled with rich culture, history, and vibrant local life. From antique shops to traditional eateries, it’s a walk through time. The aroma of kebabs and the sound of stories make it unforgettable.', '2025-07-03 13:26:14'),
(33, 'Pakistan', 'Peshawar', 'Bala Hisar Fort', 'Historical', 5, '100', '2–3 hours', '4', 'Historical Site Tour, Castle or Fort Visit', 'Bala Hisar Fort stands tall over Peshawar with a commanding view and centuries of history. Once a royal residence and now under army control, it tells tales of empires, battles, and Pashtun heritage. A must-visit for history enthusiasts.', '2025-07-03 13:27:29'),
(34, 'Pakistan', 'Peshawar', 'Peshawar Museum', 'Historical', 5, '50', '2–3 hours', '4', 'Museum Visit, Guided Heritage Walk', 'The Peshawar Museum houses one of the largest collections of Gandhara art in the world. From ancient Buddhist relics to Islamic calligraphy and tribal artifacts, it\'s a cultural journey that highlights the rich heritage of the region.\r\n\r\n', '2025-07-03 13:28:52'),
(35, 'Pakistan', 'Peshawar', 'Mahabat Khan Mosque', 'Historical', 4, '', '1 hour or less', '4', 'Historical Site Tour', 'Mahabat Khan Mosque is a beautifully preserved Mughal-era mosque tucked within Peshawar’s old city. Its white marble façade and intricate interior design make it a peaceful and spiritual place to reflect and admire timeless architecture.', '2025-07-03 13:30:01'),
(36, 'Pakistan', 'Peshawar', 'Gorkhatri', 'Adventure', 4, '20', '2–3 hours', '4', '', 'Gorkhatri is an archaeological site located on the highest point in Peshawar. Once a Buddhist monastery and Mughal caravanserai, it now offers deep exploration into ancient ruins. Adventurous history lovers will enjoy walking through layers of forgotten eras.', '2025-07-03 13:31:04'),
(37, 'Pakistan', 'Multan', 'Shrine of Bahauddin Zakariya', 'Historical', 5, '', '1 hour or less', '4', 'Historical Site Tour', 'The Shrine of Bahauddin Zakariya is a spiritual and historical landmark of Multan. Its grand architecture, peaceful ambiance, and religious significance attract visitors from all over. A walk through the shrine complex connects you to centuries of Sufi tradition.', '2025-07-03 13:33:53'),
(38, 'Pakistan', 'Multan', 'Tomb of Shah Rukn-e-Alam', 'Historical', 5, '', '1 hour or less', '5 (Very Easy)', 'Historical Site Tour, Guided Heritage Walk', 'The Tomb of Shah Rukn-e-Alam is an iconic symbol of Multan’s rich spiritual heritage. Its massive dome, intricate tilework, and peaceful courtyard leave a lasting impression. It’s one of the most beautiful and well-preserved tombs in South Asia.', '2025-07-03 13:37:11'),
(39, 'Pakistan', 'Multan', 'Multan Fort (Qila Kohna Qasim Bagh)', 'Historical', 4, '', '2–3 hours', '3 (Moderate)', 'Historical Site Tour', 'Multan Fort, though partially in ruins, still echoes tales of ancient rulers and sieges. The fort offers panoramic views of the city and houses iconic structures like the Damdama and shrines. A perfect place for history buffs and photographers.', '2025-07-03 13:39:42'),
(40, 'Pakistan', 'Multan', 'Multan Fort (Qila Kohna Qasim Bagh)', 'Historical', 4, '', '2–3 hours', '3 (Moderate)', 'Historical Site Tour', 'Multan Fort, though partially in ruins, still echoes tales of ancient rulers and sieges. The fort offers panoramic views of the city and houses iconic structures like the Damdama and shrines. A perfect place for history buffs and photographers.', '2025-07-03 13:39:43'),
(41, 'Pakistan', 'Multan', 'Hussain Agahi Bazaar', 'Cultural', 4, '', '2–3 hours', '3 (Moderate)', 'Local Food Tasting, Handicraft Shopping', 'Hussain Agahi Bazaar is the beating heart of Multan’s local life. From colorful ajrak prints to spicy Multani chaats, every corner bursts with culture and tradition. It’s a sensory delight for those looking to experience authentic Multani vibes.', '2025-07-03 13:40:39'),
(42, 'Pakistan', 'Multan', 'Chenab River Bank (Head Muhammad Wala)', 'Nature-Based', 4, '', '2–3 hours', '3 (Moderate)', 'Boating', 'The Chenab River near Head Muhammad Wala offers peaceful natural views and a break from city life. Locals come here to enjoy boating, sunsets, and picnic time with family. It\'s a refreshing escape into nature just outside Multan.', '2025-07-03 13:41:31'),
(43, 'Pakistan', 'Quetta', 'Hanna Lake', 'Nature-Based', 5, '50', '2–3 hours', '3 (Moderate)', 'Boating', 'Hanna Lake is a stunning turquoise reservoir surrounded by rocky hills. Whether you’re enjoying a peaceful boat ride or relaxing by the water with snacks, this scenic spot is one of Quetta’s most beautiful and peaceful natural escapes.\r\n\r\n', '2025-07-03 13:42:21'),
(44, 'Pakistan', 'Quetta', 'Ziarat Residency', 'Historical', 5, '50', '2–3 hours', '3 (Moderate)', 'Historical Site Tour', 'Ziarat Residency is the place where Quaid-e-Azam spent his last days. Surrounded by pine-covered hills, this beautifully preserved wooden building is full of national history. A visit here is both peaceful and inspiring for every Pakistani.', '2025-07-03 13:43:09'),
(45, 'Pakistan', 'Quetta', 'Hazarganji-Chiltan National Park', 'Nature-Based', 4, '100', 'Half day', '3 (Moderate)', 'Hiking', 'Hazarganji-Chiltan National Park is a wild and adventurous escape into nature. Home to the rare Chiltan ibex and rugged mountains, it’s ideal for hiking lovers and wildlife photographers. The untouched beauty here makes the journey worth it.', '2025-07-03 13:44:37'),
(46, 'Pakistan', 'Quetta', 'Quetta Archaeological Museum', 'Historical', 4, '50', '2–3 hours', '3 (Moderate)', 'Museum Visit, Guided Heritage Walk', 'The Quetta Archaeological Museum showcases Balochistan’s ancient heritage, with exhibits of coins, pottery, weapons, and traditional handicrafts. It’s a small but informative place to understand the deep-rooted culture and tribal history of the region.', '2025-07-03 13:45:45'),
(47, 'Pakistan', 'Quetta', 'Urak Valley', 'Nature-Based', 5, '', '2–3 hours', '3 (Moderate)', '', 'Urak Valley is a lush green paradise just outside Quetta, famous for its orchards and fresh air. Surrounded by hills and natural springs, it\'s the perfect spot for a quiet picnic and escape into nature’s peace and beauty.', '2025-07-03 13:46:49'),
(48, 'Pakistan', 'Skardu', 'Shangrila Resort (Lower Kachura Lake)', 'Nature-Based', 5, '100', '2–3 hours', '3 (Moderate)', 'Boating', 'Shangrila Resort, nestled around Lower Kachura Lake, is a dreamlike destination. The red-roofed cottages, calm lake, and snow-capped peaks make it look straight out of a fairytale. It’s one of Skardu’s most iconic and relaxing spots.', '2025-07-03 13:47:42'),
(49, 'Pakistan', 'Skardu', 'Satpara Lake', 'Nature-Based', 5, '', '2–3 hours', '3 (Moderate)', 'Boating', 'Satpara Lake is a crystal-clear alpine lake surrounded by towering mountains. Its untouched beauty, peaceful atmosphere, and reflections of the peaks on the water make it a serene spot for photographers and nature lovers alike.', '2025-07-03 13:48:43'),
(50, 'Pakistan', 'Skardu', 'Shigar Fort', 'Historical', 5, '500', '2–3 hours', '3 (Moderate)', 'Historical Site Tour, Guided Heritage Walk', 'Shigar Fort, a 400-year-old palace restored into a heritage hotel, reflects Balti culture and architecture. Surrounded by mountains and flowing water, it offers an unforgettable mix of luxury and history. A walk through the fort feels like stepping into a storybook.', '2025-07-03 13:53:05'),
(51, 'Pakistan', 'Skardu', 'Deosai National Park', 'Nature-Based', 5, '100', 'Half day', '3 (Moderate)', 'Hiking, Camping', 'Deosai, the “Land of Giants,” is a high-altitude plateau full of wild beauty. With its rare wildlife, blooming meadows, and endless skies, it\'s a dream for adventure seekers and campers. A visit here is like touching the sky.', '2025-07-03 13:54:26'),
(52, 'Pakistan', 'Skardu', 'Manthal Buddha Rock', 'Historical', 4, '', '1 hour or less', '3 (Moderate)', 'Historical Site Tour', 'Manthal Buddha Rock is an ancient Buddhist carving dating back to the 8th century. Located quietly near Skardu, it’s a fascinating glimpse into the region’s pre-Islamic past and a peaceful stop for history lovers and explorers.', '2025-07-03 13:55:26'),
(53, 'Pakistan', 'Hunza', 'Altit Fort', 'Historical', 5, '300', '2–3 hours', '3 (Moderate)', 'Historical Site Tour, Guided Heritage Walk', 'Altit Fort is a beautifully restored 900-year-old fort that overlooks the Hunza Valley. With its rich history, stunning views, and cultural exhibits, it offers an unforgettable journey into the traditions of Hunza’s royal past.', '2025-07-03 14:11:36'),
(54, 'Pakistan', 'Hunza', 'Baltit Fort', 'Historical', 5, '500', '2–3 hours', '3 (Moderate)', 'Historical Site Tour, Guided Heritage Walk', 'Baltit Fort is the crown jewel of Hunza. Sitting atop a hill with views of snow-capped peaks, this 700-year-old fort offers a deep dive into Hunza\'s royal legacy. The wooden architecture and peaceful aura make it a truly magical experience.', '2025-07-03 14:12:23'),
(55, 'Pakistan', 'Hunza', ' Attabad Lake', 'Adventure', 5, '', '2–3 hours', '4', 'Jet Skiing, Zip Lining', 'Attabad Lake is a breathtaking turquoise lake formed after a landslide in 2010. Surrounded by rugged mountains, it’s a paradise for boating and jet skiing. The calm waters and stunning scenery make it one of Hunza’s most iconic natural gems.\r\n\r\n', '2025-07-03 14:13:26'),
(56, 'Pakistan', 'Hunza', 'Passu Cones', 'Nature-Based', 4, '', '1 hour or less', '5 (Very Easy)', '', 'The Passu Cones are dramatic, jagged mountain peaks that pierce the sky like natural cathedrals. Seen from the Karakoram Highway, they’re a visual marvel and a favorite for photographers. The raw beauty of this place is absolutely surreal.', '2025-07-03 14:14:30'),
(57, 'Pakistan', 'Hunza', 'Hussaini Suspension Bridge', 'Adventure', 4, '', '1 hour or less', '3 (Moderate)', 'Zip Lining', 'Hussaini Suspension Bridge is one of the world’s most thrilling rope bridges. With wooden planks and gaps between each step, crossing it is an adrenaline-filled adventure. Not for the faint-hearted, but the views make it all worth it!', '2025-07-03 14:15:22'),
(58, 'Pakistan', 'Faisalabad', ' Clock Tower (Ghanta Ghar)', 'Historical', 4, '', '1 hour or less', '5 (Very Easy)', 'Historical Site Tour', 'The Clock Tower, or Ghanta Ghar, is Faisalabad’s most iconic landmark, built during the British era. Located at the center of eight bazaars, it\'s surrounded by local life, traditional architecture, and vibrant street scenes. A symbol of the city\'s history.', '2025-07-03 14:16:23'),
(59, 'Pakistan', 'Faisalabad', 'Lyallpur Museum', 'Historical', 4, '50', '1 hour or less', '3 (Moderate)', 'Museum Visit, Historical Site Tour', 'Lyallpur Museum showcases the rich history and culture of Faisalabad, formerly known as Lyallpur. With galleries dedicated to regional crafts, independence history, and local lifestyles, it offers a deep look into the city’s roots and evolution.', '2025-07-03 14:18:09'),
(60, 'Pakistan', 'Faisalabad', 'Jinnah Garden (Company Bagh)', 'Nature-Based', 4, '', '2–3 hours', '3 (Moderate)', '', 'Jinnah Garden, also known as Company Bagh, is a calm and green space in the heart of Faisalabad. With walking paths, benches, and old trees, it’s perfect for morning walks, quiet reading, or an evening stroll with family.', '2025-07-03 14:18:53'),
(61, 'Pakistan', 'Faisalabad', 'Fun Dunya Theme Park', 'Adventure', 4, '300', '2–3 hours', '5 (Very Easy)', '', 'Fun Dunya is Faisalabad’s go-to theme park for fun, laughter, and thrill. With exciting rides, a food court, and safe zones for kids, it’s perfect for family outings and weekend adventures. A great escape for all age groups!', '2025-07-03 14:19:50'),
(62, 'Pakistan', 'Faisalabad', 'D Ground Park & Market', 'Cultural', 4, '', '1 hour or less', '5 (Very Easy)', 'Local Food Tasting, Handicraft Shopping', 'D Ground is a lively cultural and commercial hub in Faisalabad. Lined with trendy boutiques, traditional shops, and popular eateries, it\'s perfect for shopping, people-watching, or enjoying local street food under the city lights.', '2025-07-03 14:20:39'),
(63, 'Pakistan', 'Naran', 'Lake Saif-ul-Malook', 'Nature-Based', 3, '100', '2–3 hours', '2', 'Boating', 'Lake Saif-ul-Malook is one of Pakistan’s most magical alpine lakes, surrounded by snow-covered peaks and legends of fairies. Its crystal-clear water and breathtaking landscape offer a peaceful escape and stunning photo opportunities.', '2025-07-03 14:21:51'),
(64, 'Pakistan', 'Naran', 'Lulusar Lake', 'Nature-Based', 5, '', '1 hour or less', '4', '', 'Lulusar Lake is a calm and mirror-like lake located on the way to Babusar Top. Surrounded by snow-kissed peaks and green meadows, it\'s the perfect scenic stop for travelers. A peaceful and picture-perfect gem of Naran Valley.', '2025-07-03 14:22:39'),
(65, 'Pakistan', 'Naran', 'Babusar Top', 'Adventure', 3, '', '2–3 hours', '3 (Moderate)', 'Zip Lining', 'Babusar Top is the breathtaking mountain pass connecting Naran to Gilgit-Baltistan. At over 13,000 feet above sea level, the cold winds, panoramic views, and snow patches make it a thrilling stop for those craving high-altitude beauty.', '2025-07-03 14:23:46'),
(66, 'Pakistan', 'Naran', 'Ansoo Lake', 'Adventure', 5, '', 'Half day', '1 (Very Difficult)', '', 'Ansoo Lake, shaped like a teardrop, is a hidden wonder nestled high in the mountains. Reaching it requires a tough trek from Saif-ul-Malook, but the reward is a jaw-dropping view that makes every step worth it.', '2025-07-03 14:24:40'),
(67, 'Pakistan', 'Naran', 'River Kunhar', 'Nature-Based', 3, '', 'Half day', '3 (Moderate)', 'Boating', 'River Kunhar flows through Naran with icy waters straight from glaciers. The riverbanks are perfect for relaxing, trout fishing, or enjoying the cool breeze. Adventure seekers can even try rafting in the summer season.', '2025-07-03 14:25:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `password`, `created_at`) VALUES
(1, 'Kinza', 'Iftikhar', 'abc@gmail.com', '$2y$10$5WDIK/dOR01zRX4EJP1jaexmpGf1Jj2ibVTJt8faVBQFgnmMArx0m', '2025-06-12 21:28:26'),
(2, 'Areeha', 'Iftikhar', 'a7683135@gmail.com', '$2y$10$FG18j0o1aI5vpwAZD8b23ufPHl7MNJ.9A5rvBLlYObLNqgWXzyJa6', '2025-06-12 22:05:38'),
(8, 'Shafaan', 'Amir', 'shanam744@gmail.com', '$2y$10$e9npbb0GjX/i3zLXO6Z7K.S.bRmo8iWHjF0aCh35ydxRfrPFaFOlS', '2025-06-14 14:39:47'),
(10, 'Pay', 'Pal', 'sb-5mp47t43742071@personal.example.com', '$2y$10$0mgM44kn3DgrEusyv3xiouO6KRbMX02s/c9ExSoAtdXw23hdaejo2', '2025-06-15 17:19:38'),
(11, '123', '123', '123@gmail.com', '$2y$10$ZKZS3KtZw9qZ2Nnn/pY1LOIlKucWYCopbvAqUYcBdaorJUG6Q0KAy', '2025-06-15 17:38:27'),
(12, 'Areeba', 'Ahmad', 'areeba1@gmail.com', '$2y$10$ULy2b4amqzXNvYRy8CX24ue.u9VPNFImX7uHpRUU/mrIRiE/O.xgq', '2025-06-30 18:09:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `travel_blogs`
--
ALTER TABLE `travel_blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `travel_blogs`
--
ALTER TABLE `travel_blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
