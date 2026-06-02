CREATE DATABASE restoran;
USE restoran;

CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    PASSWORD VARCHAR(255) NOT NULL,
    ROLE ENUM('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=INNODB;

CREATE TABLE menu(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL
) ENGINE=INNODB;

CREATE TABLE pesanan(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    menu_id INT NOT NULL,
    jumlah INT NOT NULL,
    total INT NOT NULL,
    status_pesanan VARCHAR(50) DEFAULT 'Menunggu',
    metode_pembayaran VARCHAR(50),
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_pesanan_users
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_pesanan_menu
        FOREIGN KEY (menu_id) REFERENCES menu(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=INNODB;

INSERT INTO users
(nama, username, PASSWORD, ROLE)
VALUES
('Administrator', 'admin', MD5('admin123'), 'admin'),
('Rifka', 'user', MD5('user123'), 'user');

INSERT INTO menu(nama_menu, harga, stok)
VALUES
('Nasi Goreng', 20000, 50),
('Mie Goreng', 18000, 50),
('Ayam Geprek', 25000, 50),
('Sate Ayam', 30000, 50),
('Bakso', 15000, 50),
('Es Teh', 5000, 100),
('Jus Alpukat', 12000, 50);

ALTER TABLE pesanan
ADD nama_pelanggan VARCHAR(100) AFTER menu_id,
ADD alamat TEXT AFTER nama_pelanggan,
ADD metode_kirim VARCHAR(50) AFTER alamat,
ADD detail_pesanan TEXT AFTER metode_kirim,
ADD total_bayar INT AFTER total;