SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `fashion_store`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `fashion_store`;

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `nama_kategori`) VALUES
(1, 'Kaos'),
(2, 'Kemeja'),
(3, 'Hoodie'),
(4, 'Celana'),
(5, 'Jaket'),
(6, 'Sepatu'),
(7, 'Aksesori');

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pelanggan') DEFAULT 'pelanggan',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `nama`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'putra', 'ptr', 'putra@gmail.com', '$2y$12$F/RkXD/nuMoAGk0BJmeN1.NHbBdn4cqYi0ERCKLeMKzPDNQXdLOCe', 'pelanggan', '2026-12-16 09:28:33'),
(2, 'Admin PUTSTORE', 'admin', 'admin@PUTSTORE.com', '$2y$12$XqZjNKyxF73e4cWc9lqhOePS2FnJsxOCgQgrgfpBW3gte13f8o2bS', 'admin', '2026-12-16 09:50:34');

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `ukuran` varchar(50) DEFAULT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `category_id`, `nama_produk`, `deskripsi`, `harga`, `ukuran`, `warna`, `stok`, `gambar`, `created_at`) VALUES
(1, 1, 'Heavyweight Oversized Tee', 'Kaos polos hitam berpotongan oversized/boxy modern dengan kerah crewneck tebal yang tidak mudah melar. Menggunakan bahan katun premium yang adem dan menyerap keringat, nyaman dipakai sendiri maupun sebagai inner jaket.', 199000.00, 'M, L, XL', 'Black', 20, 'kaos.jpg', '2026-12-16 01:51:34'),
(2, 2, 'Button-Down Oxford Shirt', 'Kemeja lengan panjang model button-down collar berwarna beige/cream yang hangat dan bersih. Terbuat dari katun Oxford yang adem, bertekstur halus, dan tidak mudah kusut — cocok untuk gaya smart-casual, presentasi, maupun acara semi-formal.', 549000.00, 'M, L, XL', 'Beige', 15, 'kemeja.jpg', '2026-12-16 01:51:34'),
(3, 3, 'Basic Hoodie', 'Hoodie pria dengan desain minimalis dan nyaman.', 800000.00, 'L, XL, XXL', 'Black', 12, 'hoodie.jpg', '2026-12-16 01:51:34'),
(4, 4, 'Straight Fit Black Denim', 'Celana jeans pria potongan straight fit berwarna hitam washed yang timeless dan maskulin. Bahan denim kokoh namun tetap nyaman dipakai seharian, dilengkapi detail rivet tembaga klasik dan potongan lurus yang membuat proporsi tubuh terlihat lebih rapi.', 249000.00, '29, 30, 31, 32', 'Blue Denim', 18, 'celana.jpg', '2026-12-16 01:51:34'),
(5, 5, 'Navy Harrington Zip Jacket', 'Jaket luar (outerwear) model harrington berkerah klasik berwarna navy gelap. Dilengkapi ritsleting depan logam yang halus serta dua saku samping miring (welt pockets), ideal dipadukan di atas kaos polos maupun kemeja untuk tampilan smart-casual.', 399000.00, 'M, L, XL', 'Navy', 9, 'jacket.jpg', '2026-12-16 01:51:34'),
(6, 6, 'Samba OG Men\'s Sneaker Shoes', 'Sneaker klasik ikonik Adidas Samba OG dengan perpaduan upper kulit putih bersih, detail tiga garis hitam khas, aksen suede abu-abu pada bagian depan (T-toe), dan sol karet berwarna gum yang timeless. Nyaman dipakai seharian dan sangat mudah dipadukan dengan celana jeans, chino, maupun trousers untuk gaya streetwear hingga smart-casual.', 2200000.00, '36, 37, 38, 39, 40, 41, 42, 43', 'White', 10, '1797514138_adidas_Samba_OG.jpg', '2026-12-16 10:43:23'),
(7, 5, 'Sand Beige Collared Zip Jacket', 'Jaket luar (outerwear) berkerah klasik dengan warna beige/cream yang bersih dan modern. Dilengkapi ritsleting depan logam yang halus serta dua saku samping miring (welt pockets). Potongannya rapi dan fleksibel — mudah dipadukan di atas kaos polos hitam/putih maupun kemeja untuk gaya smart-casual yang dewasa dan berkelas.', 1370000.00, 'M, L, XL', 'Cream', 16, '1797514127_Collared_Zip_Jacket.jpg', '2026-12-16 13:22:21'),
(8, 7, 'G-Sport Polo – Classic Blue Dial Stainless Steel', 'Jam tangan pria analog dengan perpaduan rantai silver stainless steel model jubilee dan dial biru tua bertekstur sunburst yang elegan. Ditenagai mesin Quartz yang presisi, cocok untuk aktivitas kantor, acara formal, hingga gaya kasual yang rapi.', 5500000.00, 'All Size', 'Silver', 13, '1797515444_G_Sport_Polo.jpg', '2026-12-17 13:50:44'),
(9, 7, 'Stealth Black – Minimalist Gunmetal Watch', 'Jam tangan pria minimalis bergaya modern dengan balutan warna gunmetal / all-black yang maskulin. Desain dial bersih tanpa logo berlebih dan rantai stainless steel solid memberikan kesan dewasa, tegas, dan timeless untuk dipakai harian maupun acara formal.', 1999000.00, 'All Size', 'Black', 9, '1797515776_MENSTYLE_Stealth_Black.jpg', '2026-12-17 13:56:16'),
(10, 6, 'Footwear – Classic Black Chunky Loafers', 'Tampil rapi, modern, dan penuh percaya diri di setiap langkah. Sepatu Chunky Penny Loafers ini memadukan desain klasik model slip-on dengan sentuhan modern streetwear melalui sol karet bergerigi (lug sole) yang tebal dan kokoh.\n\nDibuat dengan finishing hitam mengilap yang mudah dibersihkan, sepatu ini sangat fleksibel untuk dipadukan dengan celana chino, celana bahan (trousers), maupun jeans — cocok untuk ngampus, ngantor, hangout, hingga acara semi-formal.', 3990000.00, '39, 40, 41, 42, 43', 'Black', 10, '1797516039_Chunky_Penny_Loafers.jpg', '2026-12-17 14:00:39'),
(11, 4, 'Light Wash Relaxed Straight Jeans', 'Celana jeans pria warna biru light wash klasik dengan potongan relaxed straight / loose fit yang nyaman dan kekinian. Memberikan kesan santai, bersih, dan vintage yang mudah dipadukan dengan kaos oversized, hoodie, maupun kemeja untuk gaya kasual harian hingga streetwear.', 499000.00, '29, 30, 31, 32', 'Blue', 10, '1797518069_Light_Wash_Relaxed_Straight_Jeans.png', '2026-12-17 14:34:29'),
(12, 3, 'Heather Grey Heavyweight Hoodie', 'Hoodie pullover warna abu-abu terang (heather grey) dengan siluet relaxed fit dan ujung tali logam (metal aglets) yang rapi. Menggunakan bahan cotton fleece tebal yang lembut dan hangat di bagian dalam — sangat fleksibel dipakai untuk hangout, ngampus, maupun layering bersama jaket.', 349000.00, 'L, XL, XXL', 'Grey', 10, '1797518271_Heather_Grey_Heavyweight_Hoodie.png', '2026-12-17 14:37:51'),
(13, 2, 'Sky Blue Striped Oxford Shirt', 'Kemeja lengan panjang motif garis vertikal (stripe) warna biru muda dan putih yang segar dan rapi. Terbuat dari bahan katun yang adem dan ringan, sangat cocok untuk memberikan kesan bersih, smart-casual, maupun semi-formal saat ngampus, presentasi, ngantor, atau kencan santai.', 500000.00, 'M, L, XL', 'Blue', 17, '1797518369_Sky_Blue_Striped_Oxford_Shirt.png', '2026-12-17 14:39:29'),
(14, 1, 'Charcoal Heavyweight Oversized Tee', 'Kaos polos pria warna abu-abu tua dengan potongan oversized/boxy modern dan kerah crewneck tebal yang tidak mudah melar. Menggunakan bahan katun heavyweight yang adem dan berstruktur, sehingga tetap terlihat rapi saat dipakai sendiri maupun sebagai inner jaket.', 170000.00, 'M, L, XL', 'Grey', 10, '1797518525_Charcoal_Heavyweight_Oversized_Tee.png', '2026-12-17 14:41:42');

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tanggal_pesanan` timestamp NULL DEFAULT current_timestamp(),
  `total_harga` decimal(12,2) NOT NULL,
  `status` enum('Pending','Diproses','Selesai','Dibatalkan') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `orders` (`id`, `user_id`, `tanggal_pesanan`, `total_harga`, `status`) VALUES
(1, 1, '2026-12-16 09:45:07', 199000.00, 'Pending');

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `jumlah`, `harga`) VALUES
(1, 1, 5, 1, 199000.00);

ALTER TABLE `categories` ADD PRIMARY KEY (`id`);
ALTER TABLE `orders` ADD PRIMARY KEY (`id`), ADD KEY `user_id` (`user_id`);
ALTER TABLE `order_items` ADD PRIMARY KEY (`id`), ADD KEY `order_id` (`order_id`), ADD KEY `product_id` (`product_id`);
ALTER TABLE `products` ADD PRIMARY KEY (`id`), ADD KEY `category_id` (`category_id`);
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `categories` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
ALTER TABLE `orders` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `order_items` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `products` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
ALTER TABLE `users` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE;

ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE;

COMMIT;
