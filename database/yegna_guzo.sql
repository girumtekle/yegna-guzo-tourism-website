CREATE DATABASE IF NOT EXISTS yegna_guzo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE yegna_guzo;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
CREATE TABLE IF NOT EXISTS users (
  id int(11) NOT NULL AUTO_INCREMENT,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  phone varchar(40) DEFAULT NULL,
  password_hash varchar(255) NOT NULL,
  role enum('user', 'admin') DEFAULT 'user',
  created_at timestamp NULL DEFAULT current_timestamp(),
  nationality varchar(80) DEFAULT NULL,
  username varchar(60) DEFAULT NULL,
  gender varchar(20) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY email (email),
  UNIQUE KEY username (username)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS user_profiles (
  user_id int(11) NOT NULL,
  passport_number varchar(60) DEFAULT NULL,
  passport_expiry date DEFAULT NULL,
  visa_information text DEFAULT NULL,
  emergency_name varchar(120) DEFAULT NULL,
  emergency_phone varchar(40) DEFAULT NULL,
  companions text DEFAULT NULL,
  PRIMARY KEY (user_id),
  CONSTRAINT user_profiles_ibfk_1 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS tours (
  id int(11) NOT NULL AUTO_INCREMENT,
  title varchar(160) NOT NULL,
  destination varchar(120) NOT NULL,
  short_description varchar(255) DEFAULT NULL,
  description text DEFAULT NULL,
  price decimal(10, 2) NOT NULL,
  duration varchar(60) DEFAULT NULL,
  travel_type varchar(40) DEFAULT NULL,
  available_places int(11) DEFAULT 10,
  image varchar(500) DEFAULT NULL,
  featured tinyint(4) DEFAULT 0,
  status enum('active', 'inactive') DEFAULT 'active',
  created_at timestamp NULL DEFAULT current_timestamp(),
  extra text DEFAULT NULL,
  package varchar(30) DEFAULT 'Standard',
  discount int(11) DEFAULT 0,
  discount_status varchar(10) DEFAULT 'inactive',
  PRIMARY KEY (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS hotels (
  id int(11) NOT NULL AUTO_INCREMENT,
  name varchar(160) NOT NULL,
  destination varchar(120) NOT NULL,
  description text DEFAULT NULL,
  price decimal(10, 2) DEFAULT 0.00,
  image varchar(500) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS bookings (
  id int(11) NOT NULL AUTO_INCREMENT,
  tour_id int(11) NOT NULL,
  user_id int(11) NOT NULL,
  travel_date date DEFAULT NULL,
  travelers int(11) DEFAULT NULL,
  customer_name varchar(120) DEFAULT NULL,
  customer_email varchar(190) DEFAULT NULL,
  customer_phone varchar(40) DEFAULT NULL,
  total_price decimal(12, 2) DEFAULT NULL,
  message text DEFAULT NULL,
  status varchar(30) NOT NULL DEFAULT 'pending',
  created_at timestamp NULL DEFAULT current_timestamp(),
  payment_method varchar(30) DEFAULT NULL,
  payment_ref varchar(80) DEFAULT NULL,
  refund_percent int(11) DEFAULT NULL,
  package varchar(20) DEFAULT 'Standard',
  payment_status varchar(10) DEFAULT 'unpaid',
  previous_status varchar(30) DEFAULT NULL,
  cancel_reason varchar(255) DEFAULT NULL,
  receipt varchar(120) DEFAULT NULL,
  PRIMARY KEY (id),
  KEY tour_id (tour_id),
  CONSTRAINT bookings_ibfk_1 FOREIGN KEY (tour_id) REFERENCES tours (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS ratings (
  id int(11) NOT NULL AUTO_INCREMENT,
  tour_id int(11) NOT NULL,
  user_id int(11) NOT NULL,
  rating tinyint(4) NOT NULL,
  comment text DEFAULT NULL,
  status enum('pending', 'approved', 'rejected') DEFAULT 'pending',
  created_at timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY tour_id (tour_id),
  CONSTRAINT ratings_ibfk_1 FOREIGN KEY (tour_id) REFERENCES tours (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS inquiries (
  id int(11) NOT NULL AUTO_INCREMENT,
  name varchar(120) DEFAULT NULL,
  email varchar(190) DEFAULT NULL,
  subject varchar(190) DEFAULT NULL,
  message text DEFAULT NULL,
  created_at timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS settings (
  k varchar(60) NOT NULL,
  v text DEFAULT NULL,
  PRIMARY KEY (k)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS login_attempts (
  id int(11) NOT NULL AUTO_INCREMENT,
  k char(40) NOT NULL,
  created_at timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY k (k, created_at)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- add columns that an older database may not have
ALTER TABLE users
ADD COLUMN IF NOT EXISTS name varchar(120) NOT NULL;
ALTER TABLE users
ADD COLUMN IF NOT EXISTS email varchar(190) NOT NULL;
ALTER TABLE users
ADD COLUMN IF NOT EXISTS phone varchar(40) DEFAULT NULL;
ALTER TABLE users
ADD COLUMN IF NOT EXISTS password_hash varchar(255) NOT NULL;
ALTER TABLE users
ADD COLUMN IF NOT EXISTS role enum('user', 'admin') DEFAULT 'user';
ALTER TABLE users
ADD COLUMN IF NOT EXISTS created_at timestamp NULL DEFAULT current_timestamp();
ALTER TABLE users
ADD COLUMN IF NOT EXISTS nationality varchar(80) DEFAULT NULL;
ALTER TABLE users
ADD COLUMN IF NOT EXISTS username varchar(60) DEFAULT NULL;
ALTER TABLE users
ADD COLUMN IF NOT EXISTS gender varchar(20) DEFAULT NULL;
ALTER TABLE user_profiles
ADD COLUMN IF NOT EXISTS passport_number varchar(60) DEFAULT NULL;
ALTER TABLE user_profiles
ADD COLUMN IF NOT EXISTS passport_expiry date DEFAULT NULL;
ALTER TABLE user_profiles
ADD COLUMN IF NOT EXISTS visa_information text DEFAULT NULL;
ALTER TABLE user_profiles
ADD COLUMN IF NOT EXISTS emergency_name varchar(120) DEFAULT NULL;
ALTER TABLE user_profiles
ADD COLUMN IF NOT EXISTS emergency_phone varchar(40) DEFAULT NULL;
ALTER TABLE user_profiles
ADD COLUMN IF NOT EXISTS companions text DEFAULT NULL;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS title varchar(160) NOT NULL;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS destination varchar(120) NOT NULL;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS short_description varchar(255) DEFAULT NULL;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS description text DEFAULT NULL;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS price decimal(10, 2) NOT NULL;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS duration varchar(60) DEFAULT NULL;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS travel_type varchar(40) DEFAULT NULL;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS available_places int(11) DEFAULT 10;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS image varchar(500) DEFAULT NULL;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS featured tinyint(4) DEFAULT 0;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS status enum('active', 'inactive') DEFAULT 'active';
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS created_at timestamp NULL DEFAULT current_timestamp();
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS extra text DEFAULT NULL;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS package varchar(30) DEFAULT 'Standard';
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS discount int(11) DEFAULT 0;
ALTER TABLE tours
ADD COLUMN IF NOT EXISTS discount_status varchar(10) DEFAULT 'inactive';
ALTER TABLE hotels
ADD COLUMN IF NOT EXISTS name varchar(160) NOT NULL;
ALTER TABLE hotels
ADD COLUMN IF NOT EXISTS destination varchar(120) NOT NULL;
ALTER TABLE hotels
ADD COLUMN IF NOT EXISTS description text DEFAULT NULL;
ALTER TABLE hotels
ADD COLUMN IF NOT EXISTS price decimal(10, 2) DEFAULT 0.00;
ALTER TABLE hotels
ADD COLUMN IF NOT EXISTS image varchar(500) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS tour_id int(11) NOT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS travel_date date DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS travelers int(11) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS customer_name varchar(120) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS customer_email varchar(190) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS customer_phone varchar(40) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS total_price decimal(12, 2) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS message text DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS status varchar(30) NOT NULL DEFAULT 'pending';
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS created_at timestamp NULL DEFAULT current_timestamp();
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS payment_method varchar(30) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS payment_ref varchar(80) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS refund_percent int(11) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS package varchar(20) DEFAULT 'Standard';
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS payment_status varchar(10) DEFAULT 'unpaid';
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS previous_status varchar(30) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS cancel_reason varchar(255) DEFAULT NULL;
ALTER TABLE bookings
ADD COLUMN IF NOT EXISTS receipt varchar(120) DEFAULT NULL;
ALTER TABLE ratings
ADD COLUMN IF NOT EXISTS tour_id int(11) NOT NULL;
ALTER TABLE ratings
ADD COLUMN IF NOT EXISTS rating tinyint(4) NOT NULL;
ALTER TABLE ratings
ADD COLUMN IF NOT EXISTS comment text DEFAULT NULL;
ALTER TABLE ratings
ADD COLUMN IF NOT EXISTS status enum('pending', 'approved', 'rejected') DEFAULT 'pending';
ALTER TABLE ratings
ADD COLUMN IF NOT EXISTS created_at timestamp NULL DEFAULT current_timestamp();
ALTER TABLE inquiries
ADD COLUMN IF NOT EXISTS name varchar(120) DEFAULT NULL;
ALTER TABLE inquiries
ADD COLUMN IF NOT EXISTS email varchar(190) DEFAULT NULL;
ALTER TABLE inquiries
ADD COLUMN IF NOT EXISTS subject varchar(190) DEFAULT NULL;
ALTER TABLE inquiries
ADD COLUMN IF NOT EXISTS message text DEFAULT NULL;
ALTER TABLE inquiries
ADD COLUMN IF NOT EXISTS created_at timestamp NULL DEFAULT current_timestamp();
ALTER TABLE settings
ADD COLUMN IF NOT EXISTS k varchar(60) NOT NULL;
ALTER TABLE settings
ADD COLUMN IF NOT EXISTS v text DEFAULT NULL;
ALTER TABLE login_attempts
ADD COLUMN IF NOT EXISTS k char(40) NOT NULL;
ALTER TABLE login_attempts
ADD COLUMN IF NOT EXISTS created_at timestamp NULL DEFAULT current_timestamp();
ALTER TABLE bookings
MODIFY status varchar(30) NOT NULL DEFAULT 'pending';
-- starting data, added only when missing
SET @fresh = (
    SELECT COUNT(*) = 0
    FROM tours
  );
SET @no_admin = (
    SELECT COUNT(*) = 0
    FROM users
    WHERE role = 'admin'
  );
INSERT INTO users (
    id,
    name,
    email,
    phone,
    password_hash,
    role,
    created_at,
    nationality,
    username,
    gender
  )
SELECT 1,
  'Yegna Guzo Admin',
  'admin@yegnaguzo.com',
  NULL,
  '$2y$10$3b0ikhZArxHJgbeHepWuPOS5PtSco9FeNwg/PJVoTnyoOm48FGIiy',
  'admin',
  '2026-12-25 19:54:28',
  NULL,
  'ygadmin',
  NULL
FROM DUAL
WHERE @no_admin;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 1,
  'Lalibela Rock Churches',
  'Lalibela',
  'Sample journey: Lalibela Rock Churches',
  'This is sample text. Replace it with your real tour plan for Lalibela Rock Churches.',
  18500.00,
  '3 days',
  'Heritage',
  15,
  'assets/images/lalibela-cross.jpg',
  0,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 2,
  'Danakil Camel Caravan',
  'Danakil',
  'Sample journey: Danakil Camel Caravan',
  'This is sample text. Replace it with your real tour plan for Danakil Camel Caravan.',
  32000.00,
  '4 days',
  'Adventure',
  15,
  'assets/images/camel-caravan.jpg',
  1,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 3,
  'Blue Nile Falls',
  'Bahir Dar',
  'Sample journey: Blue Nile Falls',
  'This is sample text. Replace it with your real tour plan for Blue Nile Falls.',
  12000.00,
  '2 days',
  'Nature',
  15,
  'assets/images/blue-nile-falls.jpg',
  1,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 4,
  'Highland Waterfall Trip',
  'Ethiopian Highlands',
  'Sample journey: Highland Waterfall Trip',
  'This is sample text. Replace it with your real tour plan for Highland Waterfall Trip.',
  6500.00,
  '1 day',
  'Nature',
  15,
  'assets/images/waterfall-flag.jpg',
  1,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 5,
  'Simien Mountains Trek',
  'Simien Mountains',
  'Sample journey: Simien Mountains Trek',
  'This is sample text. Replace it with your real tour plan for Simien Mountains Trek.',
  24000.00,
  '4 days',
  'Adventure',
  15,
  'assets/images/simien-viewpoint.jpg',
  0,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 6,
  'Dallol Colours',
  'Danakil',
  'Sample journey: Dallol Colours',
  'This is sample text. Replace it with your real tour plan for Dallol Colours.',
  29000.00,
  '3 days',
  'Adventure',
  15,
  'assets/images/dallol-pools.jpg',
  0,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 7,
  'Gondar Castles',
  'Gondar',
  'Sample journey: Gondar Castles',
  'This is sample text. Replace it with your real tour plan for Gondar Castles.',
  14000.00,
  '2 days',
  'Heritage',
  15,
  'assets/images/gondar-castle.jpg',
  0,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 8,
  'Wonchi Crater Lake',
  'Wonchi',
  'Sample journey: Wonchi Crater Lake',
  'This is sample text. Replace it with your real tour plan for Wonchi Crater Lake.',
  5500.00,
  '1 day',
  'Nature',
  15,
  'assets/images/wonchi-lake.jpg',
  0,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 9,
  'Omo Valley Cultures',
  'Omo Valley',
  'Sample journey: Omo Valley Cultures',
  'This is sample text. Replace it with your real tour plan for Omo Valley Cultures.',
  38000.00,
  '6 days',
  'Culture',
  15,
  'assets/images/omo-valley.jpg',
  0,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 10,
  'Addis Ababa City Lights',
  'Addis Ababa',
  'Sample journey: Addis Ababa City Lights',
  'This is sample text. Replace it with your real tour plan for Addis Ababa City Lights.',
  3500.00,
  '1 day',
  'Culture',
  15,
  'assets/images/addis-towers-sunset.jpg',
  0,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 11,
  'Coffee Ceremony',
  'Addis Ababa',
  'Sample journey: Coffee Ceremony',
  'This is sample text. Replace it with your real tour plan for Coffee Ceremony.',
  1500.00,
  'Half day',
  'Culture',
  15,
  'assets/images/coffee-ceremony.jpg',
  0,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO tours (
    id,
    title,
    destination,
    short_description,
    description,
    price,
    duration,
    travel_type,
    available_places,
    image,
    featured,
    status,
    created_at,
    extra,
    package,
    discount,
    discount_status
  )
SELECT 12,
  'Lodge Retreat',
  'Ethiopian Highlands',
  'Sample journey: Lodge Retreat',
  'This is sample text. Replace it with your real tour plan for Lodge Retreat.',
  16000.00,
  '2 days',
  'Relaxation',
  15,
  'assets/images/hillside-resort.jpg',
  0,
  'active',
  '2026-12-25 19:54:28',
  'Sample: guide and transport details, what to bring, and meeting point.',
  'Standard',
  0,
  'inactive'
FROM DUAL
WHERE @fresh;
INSERT INTO hotels (id, name, destination, description, price, image)
SELECT 1,
  'Sample Addis Hotel',
  'Addis Ababa',
  'Sample description. Add the real rooms, meals and location in the admin panel.',
  4500.00,
  'assets/images/addis-streetlights.jpg'
FROM DUAL
WHERE @fresh;
INSERT INTO hotels (id, name, destination, description, price, image)
SELECT 2,
  'Sample Lalibela Lodge',
  'Lalibela',
  'Sample description. Add the real rooms, meals and location in the admin panel.',
  3800.00,
  'assets/images/lalibela-church.jpg'
FROM DUAL
WHERE @fresh;
INSERT INTO hotels (id, name, destination, description, price, image)
SELECT 3,
  'Sample Highland Resort',
  'Ethiopian Highlands',
  'Sample description. Add the real rooms, meals and location in the admin panel.',
  6000.00,
  'assets/images/hillside-resort.jpg'
FROM DUAL
WHERE @fresh;
INSERT INTO hotels (id, name, destination, description, price, image)
SELECT 4,
  'Sample Dome Lodge',
  'Wonchi',
  'Sample description. Add the real rooms, meals and location in the admin panel.',
  5200.00,
  'assets/images/dome-lodge.jpg'
FROM DUAL
WHERE @fresh;
INSERT INTO hotels (id, name, destination, description, price, image)
SELECT 5,
  'Sample Bahir Dar Hotel',
  'Bahir Dar',
  'Sample hotel. Replace with a real hotel in this place.',
  4000.00,
  'assets/images/blue-nile-falls.jpg'
FROM DUAL
WHERE @fresh;
INSERT INTO hotels (id, name, destination, description, price, image)
SELECT 6,
  'Sample Danakil Hotel',
  'Danakil',
  'Sample hotel. Replace with a real hotel in this place.',
  4000.00,
  'assets/images/camel-caravan.jpg'
FROM DUAL
WHERE @fresh;
INSERT INTO hotels (id, name, destination, description, price, image)
SELECT 7,
  'Sample Gondar Hotel',
  'Gondar',
  'Sample hotel. Replace with a real hotel in this place.',
  4000.00,
  'assets/images/gondar-castle.jpg'
FROM DUAL
WHERE @fresh;
INSERT INTO hotels (id, name, destination, description, price, image)
SELECT 8,
  'Sample Omo Valley Hotel',
  'Omo Valley',
  'Sample hotel. Replace with a real hotel in this place.',
  4000.00,
  'assets/images/omo-valley.jpg'
FROM DUAL
WHERE @fresh;
INSERT INTO hotels (id, name, destination, description, price, image)
SELECT 9,
  'Sample Simien Mountains Hotel',
  'Simien Mountains',
  'Sample hotel. Replace with a real hotel in this place.',
  4000.00,
  'assets/images/simien-viewpoint.jpg'
FROM DUAL
WHERE @fresh;
INSERT IGNORE INTO settings (k, v)
VALUES (
    'about_site',
    'Yegna Guzo is an Ethiopian tour website. You can explore destinations, compare tours and hotels, book a trip, pay by Telebirr or Mastercard, send your payment screenshot and follow your booking from your profile.'
  );
INSERT IGNORE INTO settings (k, v)
VALUES (
    'about_values',
    'Clear information, respectful travel, reliable communication and practical trip planning.'
  );
INSERT IGNORE INTO settings (k, v)
VALUES (
    'about_where',
    'Discover Ethiopia\'s heritage, landscapes, culture and communities with our sample journeys.'
  );
INSERT IGNORE INTO settings (k, v)
VALUES (
    'about_who',
    'Yegna Guzo brings tour information, booking requests and traveler feedback together in one place.'
  );
INSERT IGNORE INTO settings (k, v)
VALUES ('address', 'Addis Ababa, Ethiopia');
INSERT IGNORE INTO settings (k, v)
VALUES (
    'card_note',
    'Send the payment to this number, then upload your screenshot.'
  );
INSERT IGNORE INTO settings (k, v)
VALUES ('email', 'info@yegnaguzo.example');
INSERT IGNORE INTO settings (k, v)
VALUES ('ethiopian_discount', '0');
INSERT IGNORE INTO settings (k, v)
VALUES ('hero_1', 'assets/images/camels-reflection.jpg');
INSERT IGNORE INTO settings (k, v)
VALUES ('hero_2', 'assets/images/addis-towers-sunset.jpg');
INSERT IGNORE INTO settings (k, v)
VALUES ('hero_3', 'assets/images/city-boulevard.jpg');
INSERT IGNORE INTO settings (k, v)
VALUES ('hero_4', 'assets/images/addis-city-day.jpg');
INSERT IGNORE INTO settings (k, v)
VALUES (
    'hero_kicker',
    'DISCOVER ETHIOPIA WITH YEGNA GUZO'
  );
INSERT IGNORE INTO settings (k, v)
VALUES ('hero_line1', 'Find Your Next');
INSERT IGNORE INTO settings (k, v)
VALUES ('hero_line2', 'Adventure.');
INSERT IGNORE INTO settings (k, v)
VALUES (
    'hero_text',
    'Explore remarkable places, rich cultures and unforgettable experiences. Begin in Addis Ababa and discover more of Ethiopia with local knowledge.'
  );
INSERT IGNORE INTO settings (k, v)
VALUES ('hours', 'Mon - Sat, 8:30 - 17:30');
INSERT IGNORE INTO settings (k, v)
VALUES (
    'mastercard_number',
    'Add your Mastercard receiving number in Admin'
  );
INSERT IGNORE INTO settings (k, v)
VALUES ('package_family', '100');
INSERT IGNORE INTO settings (k, v)
VALUES ('package_premium', '130');
INSERT IGNORE INTO settings (k, v)
VALUES ('package_standard', '100');
INSERT IGNORE INTO settings (k, v)
VALUES ('phone', '+251 900 000 000');
INSERT IGNORE INTO settings (k, v)
VALUES ('refund_15_days', '75');
INSERT IGNORE INTO settings (k, v)
VALUES ('refund_30_days', '100');
INSERT IGNORE INTO settings (k, v)
VALUES ('refund_7_days', '50');
INSERT IGNORE INTO settings (k, v)
VALUES ('refund_under_7_days', '0');
INSERT IGNORE INTO settings (k, v)
VALUES ('telebirr_number', '0912345678');
INSERT IGNORE INTO settings (k, v)
VALUES ('telegram', '@your_telegram');
-- run once: remove the example discounts of the earlier version (the admin chooses discounts)
SET @once = (
    SELECT COUNT(*) = 0
    FROM settings
    WHERE k = 'discount_reset'
  );
UPDATE settings
SET v = '0'
WHERE @once
  AND k = 'ethiopian_discount'
  AND v = '10';
UPDATE settings
SET v = '100'
WHERE @once
  AND k = 'package_family'
  AND v = '90';
INSERT IGNORE INTO settings (k, v)
VALUES ('discount_reset', '1');
SET FOREIGN_KEY_CHECKS = 1;