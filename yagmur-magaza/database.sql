CREATE DATABASE yagmur_magaza;

USE yagmur_magaza;

CREATE TABLE 251109040_kullanicilar(

id INT AUTO_INCREMENT PRIMARY KEY,
isim VARCHAR(100),
email VARCHAR(100),
sifre VARCHAR(255)

);

CREATE TABLE 251109040_urunler(

id INT AUTO_INCREMENT PRIMARY KEY,
urun_adi VARCHAR(100),
urun_fiyat DECIMAL(10,2),
urun_gorsel VARCHAR(255)

);

CREATE TABLE 251109040_siparisler(

id INT AUTO_INCREMENT PRIMARY KEY,
kullanici_id INT,
urun_id INT,

FOREIGN KEY (kullanici_id) REFERENCES 251109040_kullanicilar(id),

FOREIGN KEY (urun_id) REFERENCES 251109040_urunler(id)

);