<?php
require_once __DIR__ . '/_crud.php';

function gallery_panel($tour)
{
    gallery_form('gallery_' . $tour['id'], $tour['title'], array_slice(tour_gallery($tour), 1), $tour['id']);
}
gallery_save('tours', 'gallery_');

crud('tours', 'tours', ['title', 'destination', 'short_description', 'description', 'extra', 'price', 'duration',
    'travel_type', 'available_places', 'discount', 'discount_status', 'image', 'featured', 'status'], 'gallery_panel');
