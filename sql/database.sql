-- Marksline database. Import with phpMyAdmin or: mysql -u root < sql/database.sql
CREATE DATABASE IF NOT EXISTS marksline CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE marksline;

DROP TABLE IF EXISTS enquiries;
DROP TABLE IF EXISTS properties;

CREATE TABLE properties (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  type ENUM('House','Apartment','Land','Commercial') NOT NULL,
  listing_type ENUM('Sale','Rent') NOT NULL,
  location VARCHAR(120) NOT NULL,
  price BIGINT UNSIGNED NOT NULL,          -- naira; rent is per year
  bedrooms TINYINT UNSIGNED NOT NULL DEFAULT 0,
  bathrooms TINYINT UNSIGNED NOT NULL DEFAULT 0,
  size_sqm INT UNSIGNED NOT NULL,
  image VARCHAR(80) NOT NULL,
  alt VARCHAR(200) NOT NULL,
  description TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE enquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(12) NOT NULL UNIQUE,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL,
  phone VARCHAR(25) NOT NULL,
  property_id INT UNSIGNED NOT NULL,
  request_type ENUM('viewing','info') NOT NULL,
  preferred_date DATE NULL,
  message VARCHAR(500) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO properties (id,title,type,listing_type,location,price,bedrooms,bathrooms,size_sqm,image,alt,description) VALUES
(1,'3-Bedroom Bungalow','House','Sale','Oke-Mosan, Abeokuta',38000000,3,3,420,'p1.svg','Single-storey bungalow with a red roof and a front gate','A quiet, fenced bungalow with a tiled interior, a boys quarters and a borehole.'),
(2,'4-Bedroom Duplex','House','Sale','Onikolobo, Abeokuta',72000000,4,5,600,'p2.svg','Two-storey semi-detached duplex with a dark flat roof','Spacious duplex with a large living room, a fitted kitchen and a covered parking space for three cars.'),
(3,'2-Bedroom Flat','Apartment','Rent','Kuto, Abeokuta',900000,2,2,110,'p3.svg','Four-storey apartment block with rows of windows','Bright flat on the second floor of a gated block. Rent is per year. Water and security included.'),
(4,'Residential Land, 600 sqm','Land','Sale','Alabata Road, Abeokuta',6500000,0,0,600,'p4.svg','Fenced plot of land with a for sale sign','Dry, flat plot with a survey plan and a Governor''s consent in progress. Close to the main road.'),
(5,'Shop Space on a Busy Road','Commercial','Rent','Lafenwa, Abeokuta',1500000,0,1,80,'p5.svg','Row of shops with a gold awning and glass fronts','Ground-floor shop with a glass front, a store room and a toilet. Rent is per year.'),
(6,'3-Bedroom Terrace','House','Rent','Idi-Aba, Abeokuta',1800000,3,3,240,'p6.svg','Terraced house with a green roof and a red front door','Clean terrace with a small garden, prepaid meter and a quiet street. Rent is per year.');
