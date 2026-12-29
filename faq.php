<?php
require_once __DIR__ . "/includes/functions.php";
$pageTitle = "FAQ";
$sections = [
    "How do I book a tour?" => 'Create an account, choose a tour, press Book now, pay, and attach your payment screenshot.',
    "How can I pay?" => 'By Telebirr or Mastercard, to the number shown on the booking page.',
    "When is my booking confirmed?" => 'After our team checks your payment screenshot.',
    "Who gets the Ethiopian discount?" => 'Travelers whose account nationality is Ethiopian. We may ask to see an ID.',
    "How do I cancel?" => 'Open your profile, go to Booking history and ask for cancellation.',
];
require __DIR__ . "/includes/info_page.php";
