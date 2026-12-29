# Yegna Guzo

A tour and travel booking website for Ethiopia, built with PHP and MySQL.

## Features

- Browse, search and favorite tours, destinations and hotels
- Register, log in and manage your profile
- Book a tour, pay by Telebirr or Mastercard and upload a payment screenshot
- Cancellations with refund percentages, ratings and reviews
- Admin panel for tours, hotels, bookings, users, reviews and site content

## Requirements

XAMPP (Apache, PHP 8 and MariaDB). The SQL file uses MariaDB syntax
(`ADD COLUMN IF NOT EXISTS`), so plain MySQL will not import it.

## Setup

1. Clone into the XAMPP web folder. Keep the folder name `Yega-Guzo`:

   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/girumtekle/yegna-guzo-tourism-website.git Yega-Guzo
   ```

2. Start Apache and MySQL in XAMPP.
3. In phpMyAdmin, import `database/yegna_guzo.sql`.
4. Open the website: http://localhost/Yega-Guzo/
5. Admin panel: http://localhost/Yega-Guzo/admin/login.php

## Before going online

- Change the admin password.
- Use a database user with a strong password in `config/config.php`, and do not commit it.
- Use HTTPS.
- Replace the sample tours, hotels, phone and payment numbers.

## Project structure

| Folder | Contents |
|---|---|
| `admin/` | Admin panel |
| `assets/` | CSS, JavaScript and images |
| `config/` | Database settings |
| `database/` | Schema and sample data |
| `includes/` | Shared PHP code |
| `uploads/receipts/` | Payment screenshots (not tracked by Git) |
