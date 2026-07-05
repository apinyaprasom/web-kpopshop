CREATE DATABASE IF NOT EXISTS shop_db;
USE shop_db;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  description TEXT,
  price DECIMAL(10,2),
  category VARCHAR(50),
  image VARCHAR(255)
);

INSERT INTO products (name, description, price, category, image) VALUES ('BTS Light Stick', 'Army Bomb แท่งไฟ BTS', 1500, 'KPOP', 'bts_lightstick.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('BLACKPINK Album', 'อัลบั้ม Born Pink เวอร์ชั่นพิเศษ', 1200, 'KPOP', 'bp_album.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('EXO Hoodie', 'เสื้อฮู้ดลาย EXO', 950, 'KPOP', 'exo_hoodie.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('TWICE Photobook', 'โฟโต้บุ๊ค Twice พร้อมโปสเตอร์', 800, 'KPOP', 'twice_photobook.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('Stray Kids Cap', 'หมวกแก๊ป Stray Kids', 600, 'KPOP', 'skz_cap.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('SEVENTEEN Poster', 'โปสเตอร์ Seventeen ขนาด A2', 300, 'KPOP', 'svt_poster.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('NCT T-Shirt', 'เสื้อยืดลาย NCT Dream', 700, 'KPOP', 'nct_tshirt.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('ITZY Keychain', 'พวงกุญแจ ITZY Official', 250, 'KPOP', 'itzy_keychain.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('AESPA Bag', 'กระเป๋าสะพาย Aespa', 1100, 'KPOP', 'aespa_bag.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('ENHYPEN Necklace', 'สร้อยคอ ENHYPEN', 500, 'KPOP', 'enhypen_necklace.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('4EVE Album', 'อัลบั้ม 4EVE Official', 900, 'TPOP', '4eve_album.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('BNK48 Light Stick', 'แท่งไฟ BNK48', 1200, 'TPOP', 'bnk48_lightstick.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('TRINITY Hoodie', 'เสื้อฮู้ด TRINITY', 1000, 'TPOP', 'trinity_hoodie.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('LYKN Poster', 'โปสเตอร์วง LYKN', 350, 'TPOP', 'lykn_poster.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('PiXXiE Photobook', 'โฟโต้บุ๊ค PiXXiE', 750, 'TPOP', 'pixxie_photobook.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('Sizzy T-Shirt', 'เสื้อยืด Sizzy Official', 600, 'TPOP', 'sizzy_tshirt.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('Pretzelle Keychain', 'พวงกุญแจ Pretzelle', 200, 'TPOP', 'pretzelle_keychain.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('PROXIE Cap', 'หมวก Proxie ลิมิเต็ด', 550, 'TPOP', 'proxie_cap.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('LAZ1 Bag', 'กระเป๋า Laz1', 850, 'TPOP', 'laz1_bag.jpg');
INSERT INTO products (name, description, price, category, image) VALUES ('IXO Necklace', 'สร้อยคอ IXO', 450, 'TPOP', 'ixo_necklace.jpg');