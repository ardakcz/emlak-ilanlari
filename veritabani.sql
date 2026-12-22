CREATE TABLE ilanlar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  baslik VARCHAR(160) NOT NULL,
  ilce VARCHAR(80) NOT NULL,
  oda_sayisi VARCHAR(20) NOT NULL,
  fiyat INT NOT NULL,
  resim VARCHAR(255) NOT NULL
);
INSERT INTO ilanlar (baslik, ilce, oda_sayisi, fiyat, resim) VALUES
('Nilüfer Merkezde Geniş Daire','Nilüfer','3+1',4200000,'img/ilan1.jpg'),
('Görükle Öğrenciye Uygun 1+1','Nilüfer','1+1',1850000,'img/ilan2.jpg'),
('Mudanya Deniz Manzaralı Dublex','Mudanya','4+1',6900000,'img/ilan3.jpg'),
('Osmangazi Metroya Yakın 2+1','Osmangazi','2+1',2950000,'img/ilan4.jpg'),
('Yıldırım Bahçeli Müstakil Ev','Yıldırım','3+1',3600000,'img/ilan5.jpg'),
('Özlüce Site İçi Sıfır Daire','Nilüfer','3+1',5400000,'img/ilan6.jpg');
