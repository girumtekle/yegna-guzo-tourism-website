<?php
require_once __DIR__ . "/includes/functions.php";
$pageTitle = "Cancellation rules";
$sections = [
    "Before confirmation" => 'A booking that is not yet confirmed gets a 100% refund.',
    "Within 48 hours of booking" => '100% refund when travel is 7 or more days away.',
    "30 or more days before travel" => setting("refund_30_days") . "% refund.",
    "15 to 29 days before travel" => setting("refund_15_days") . "% refund.",
    "7 to 14 days before travel" => setting("refund_7_days") . "% refund.",
    "Under 7 days" => setting("refund_under_7_days") . "% refund.",
    "Unavoidable events" => 'If a disaster or conflict stops the trip, or we cancel it, you get a full refund.',
    "Refund time" => 'Refunds are paid within 14 days after approval.',
];
require __DIR__ . "/includes/info_page.php";
