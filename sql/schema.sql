-- database + tabel produk (import lewat phpMyAdmin)

CREATE DATABASE IF NOT EXISTS maroon_beauty_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE maroon_beauty_db;

DROP TABLE IF EXISTS products;
CREATE TABLE products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_name VARCHAR(200) NOT NULL,
  category VARCHAR(100) NOT NULL DEFAULT 'Skincare',
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  description TEXT NULL,
  image VARCHAR(500) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_category (category),
  KEY idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO products (product_name, category, price, stock, description, image) VALUES
('Rose Glow Serum', 'Skincare', 389000, 42, 'Hydrating serum with damask rose & 5% niacinamide for radiant skin.', 'https://images.pexels.com/photos/36433296/pexels-photo-36433296.jpeg'),
('Velvet Lip Tint', 'Lips', 215000, 87, 'Long-wearing matte lip tint in 12 luxurious shades.', 'https://images.pexels.com/photos/2547462/pexels-photo-2547462.jpeg'),
('Silk Foundation', 'Face', 475000, 8, 'Buildable medium-coverage foundation with silk powder finish.', 'https://images.pexels.com/photos/4618524/pexels-photo-4618524.jpeg'),
('Pearl Eye Cream', 'Eyes', 525000, 28, 'Brightening eye cream with pearl extract & peptide complex.', 'https://images.pexels.com/photos/16329592/pexels-photo-16329592.jpeg'),
('Botanical Cleansing Balm', 'Skincare', 295000, 64, 'Melt-away cleansing balm with rose hip & jojoba oil.', 'https://images.pexels.com/photos/7796224/pexels-photo-7796224.jpeg'),
('Maroon Noir Eau de Parfum', 'Fragrance', 850000, 16, 'Oriental fragrance with notes of oud, rose & vanilla bean.', 'https://images.pexels.com/photos/12456273/pexels-photo-12456273.jpeg');
