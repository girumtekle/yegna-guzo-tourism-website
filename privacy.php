<?php
require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Privacy policy";
$sections = [
    "What we collect" => 'Your name, email, phone, nationality, gender if given, passport and emergency contact details if given, bookings, reviews, messages and payment screenshots.',
    "Why we use it" => 'To manage your account, arrange your tours, check payments and answer you.',
    "Who can see it" => 'You and our administrators. We do not sell your information.',
    "Security" => 'Passwords are stored as one-way hashes. No card numbers are collected from travelers.',
    "Your choices" => 'Contact us to see, correct or delete your information.',
];
require __DIR__ . "/includes/info_page.php";
