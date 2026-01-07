-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主機： 127.0.0.1:3307
-- 產生時間： 2026-01-07 11:42:00
-- 伺服器版本： 10.4.32-MariaDB
-- PHP 版本： 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 資料庫： `japango`
--

-- --------------------------------------------------------

--
-- 資料表結構 `customer_records`
--

CREATE TABLE `customer_records` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `itinerary_json` text NOT NULL,
  `total_stops` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `customer_records`
--

INSERT INTO `customer_records` (`id`, `user_id`, `user_name`, `itinerary_json`, `total_stops`, `created_at`) VALUES
(2, 2, 'allen', '[{\"pos\":{\"lat\":35.672454,\"lng\":139.7579015},\"name\":\"🏠 帝國飯店\"},{\"pos\":{\"lat\":35.6713698,\"lng\":139.7657375},\"name\":\"🏠 ART AQUARIUM MUSEUM 銀座金魚美術館\"},{\"pos\":{\"lat\":35.6727584,\"lng\":139.7712945},\"name\":\"🏠 油炸三明治專賣店 Age.3\"}]', 3, '2026-01-07 07:34:52');

-- --------------------------------------------------------

--
-- 資料表結構 `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `region` varchar(50) NOT NULL,
  `title` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `lat` decimal(10,8) NOT NULL,
  `lng` decimal(11,8) NOT NULL,
  `desc_text` text DEFAULT NULL,
  `route` text DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `events`
--

INSERT INTO `events` (`id`, `region`, `title`, `location`, `lat`, `lng`, `desc_text`, `route`, `img`) VALUES
(1, '北海道', '札幌雪祭', '札幌', 43.06180000, 141.35450000, '冬季必看雪雕活動', '札幌站 → 大通公園', 'imges/札幌雪祭.jpg'),
(2, '北海道', '小樽運河', '小樽', 43.19070000, 141.00630000, '浪漫瓦斯燈與紅磚倉庫', '小樽站 → 步行10分鐘', 'imges/otaru.jpg'),
(3, '北海道', '旭山動物園', '旭川', 43.76840000, 142.48010000, '看企鵝散步與北極熊', '旭川站 → 接駁巴士', 'imges/旭山動物園.jpg'),
(4, '本州', '東京淺草雷門', '東京', 35.71480000, 139.79670000, '東京下町文化', '淺草站 → 雷門', 'imges/東京淺草雷門.jpg'),
(5, '本州', '大阪道頓堀', '大阪', 34.66870000, 135.50130000, '螃蟹道樂與跑跑人看板', '難波站 → 步行5分鐘', 'imges/大阪道頓堀.jpg'),
(6, '本州', '京都清水寺', '京都', 34.99490000, 135.78500000, '世界文化遺產，木造舞台', '京都站 → 市巴士清水坂', 'imges/京都清水寺.jpg'),
(7, '本州', '奈良梅花鹿公園', '奈良', 34.68510000, 135.84300000, '與可愛的小鹿近距離互動', '近鐵奈良站 → 步行10分鐘', 'imges/奈良梅花鹿公園.jpg'),
(8, '本州', '富士山河口湖', '山梨', 35.50500000, 138.76670000, '絕美逆富士倒影', '河口湖站 → 區間巴士', 'imges/富士山河口湖.jpg'),
(9, '九州四國', '福岡屋台', '福岡', 33.59020000, 130.40170000, '夜晚屋台美食', '博多站 → 中洲', 'imges/福岡屋台.jpg'),
(10, '九州四國', '由布院溫泉', '大分', 33.26420000, 131.35520000, '晨霧瀰漫的金鱗湖與溫泉街', '由布院站 → 步行溫泉街', 'imges/由布院溫泉.jpg'),
(11, '九州四國', '長崎原爆資料館', '長崎', 32.77250000, 129.86430000, '祈禱世界和平的歷史之地', '長崎路面電車 → 原爆資料館站', 'imges/長崎原爆資料館.jpg'),
(12, '九州四國', '高松栗林公園', '香川', 34.32980000, 134.04430000, '米其林三星級的大名庭園', '栗林公園北口站 → 步行3分鐘', 'imges/高松栗林公園.jpg');

-- --------------------------------------------------------

--
-- 資料表結構 `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `question` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `answer` char(1) NOT NULL,
  `explanation` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `quiz_questions`
--

INSERT INTO `quiz_questions` (`id`, `category`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `answer`, `explanation`, `created_at`) VALUES
(1, 'entry', '入境日本時，每人免稅煙草的限額是多少？', '200支', '400支', '100支', '500支', 'A', '日本入境規定每位成人免稅煙草限額為200支。', '2026-01-07 07:43:45'),
(2, 'entry', '入境日本時，關於現金申報的規定，攜帶超過多少金額需要申報？', '50萬日圓', '100萬日圓', '200萬日圓', '不論多少都免申報', 'B', '攜帶超過100萬日圓（或等值外幣、有價證券）入境或出境日本時，必須向海關申報。', '2026-01-07 07:44:12'),
(3, 'entry', '關於入境日本填寫的 Visit Japan Web，主要包含哪兩項申報？', '機票與飯店', '疫苗與保險', '入境審查與海關申報', '護照與簽證', 'C', 'Visit Japan Web 目前主要整合了入境審查（外國人入境紀錄）與海關申報（攜帶物品申報）。', '2026-01-07 07:44:12'),
(4, 'entry', '下列哪項物品是嚴禁攜帶入境日本的？', '泡麵', '真空包裝的熟肉', '新鮮水果與肉製品', '巧克力', 'C', '日本動植物防疫法規定，禁止攜帶大多數國家的肉類製品及新鮮水果入境，違者將面臨重罰。', '2026-01-07 07:44:12'),
(5, 'internal', '在日本搭乘電扶梯時，東京與大阪的站立習慣通常是？', '東京站右邊，大阪站左邊', '東京站左邊，大阪站右邊', '兩地都站左邊', '兩地都站中間', 'B', '傳統上，東京為主的關東地區習慣站左側，而大阪為主的關西地區則習慣站右側（雖然近年政府推廣不走動、兩側皆可站立）。', '2026-01-07 07:44:12'),
(6, 'internal', '進入日本人的家中或某些傳統餐廳（榻榻米區）時，正確的做法是？', '直接穿鞋進入', '換上室內拖鞋並將外鞋鞋頭朝外擺放', '光腳進入不穿襪子', '鞋子隨便踢在門口', 'B', '在日本進入室內需脫鞋。將鞋頭朝向門外擺放是基本的禮節，方便離開時穿上。', '2026-01-07 07:44:12'),
(7, 'internal', '在日本便利商店買完東西，店員將錢找給你時，通常會？', '直接丟在桌上', '放在收銀小盤（釣錢盤）中', '塞進你的口袋', '要求你找零錢', 'B', '日本服務業習慣將金錢與收據放在小盤子（釣錢盤）中遞給客人，直接用手傳遞的情況較少，這是為了展現禮貌並減少誤觸。', '2026-01-07 07:44:12'),
(8, 'internal', '在神社參拜前，於「手水舍」淨身的正確順序是？', '先洗臉再洗手', '先洗右手再洗左手', '先洗左手、再洗右手、後漱口', '直接跳進去洗澡', 'C', '正確順序為：右手拿勺子洗左手、左手拿勺子洗右手、右手拿勺子倒水在左手掌中漱口，最後將勺子立起讓剩餘的水清洗柄部。', '2026-01-07 07:44:12'),
(9, 'internal', '日本的味增拉麵誕生於何地?', '札幌', '東京', '大阪', '博多', 'A', '味噌拉麵的誕生故事\r\n雖然拉麵最早是從中國傳入日本（當時多為鹽味或醬油味），但**「味噌拉麵」則是道地的日本原創口味，起源於北海道的札幌**。\r\n\r\n創始店： 普遍公認的發源地是札幌的名店**「味之三平」**（味の三平）。\r\n\r\n研發背景： 第一代店主大宮守人先生在 1950 年代左右，希望做出更健康、更有營養的拉麵。他深受「味噌是日本人的靈魂食材」這個想法啟發，經過多次試錯，終於研發出將味噌融入豚骨湯底的配方。\r\n\r\n有趣的小傳聞： 坊間流傳一種說法，據說當時有一位醉酒的客人要求在味噌湯裡加入拉麵，雖然店主曾否認這個偶然性，但這個故事為味噌拉麵增添了不少傳奇色彩。', '2026-01-07 10:19:13'),
(10, 'internal', '在日本西餐廳用餐哪像禮節是錯誤的?', '餐巾掛在脖子上', '包包放在椅背或右邊地上', '右手拿刀左手拿叉', '喝葡萄酒只拿酒杯', 'A', '在日本或國際通用的正式西餐禮儀中，「餐巾掛在脖子上」是錯誤的行為。餐巾的正確使用方式是將其對摺，開口向內放置在大腿上。', '2026-01-07 10:39:12');

-- --------------------------------------------------------

--
-- 資料表結構 `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `real_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `users`
--

INSERT INTO `users` (`id`, `username`, `real_name`, `phone`, `email`, `password`, `created_at`) VALUES
(1, 'cocopiyan', '', NULL, NULL, '$2y$10$7zjcB1u/d51EnSPEtqCLWeKQ3vEmAKcpRjeoWcElqIGdbiqEljb2i', '2026-01-01 09:41:54'),
(2, 'allen', 'allen', '0937532462', 'allen@gmail.com', '$2y$10$b7L16.r9LACWhaJDjr.5ZOuz6hA6u36frDQLIka1.tOdDTv9MAE5u', '2026-01-07 07:33:08');

--
-- 已傾印資料表的索引
--

--
-- 資料表索引 `customer_records`
--
ALTER TABLE `customer_records`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- 在傾印的資料表使用自動遞增(AUTO_INCREMENT)
--

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `customer_records`
--
ALTER TABLE `customer_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
