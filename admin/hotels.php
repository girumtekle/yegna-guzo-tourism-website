<?php
require_once __DIR__ . '/_crud.php';

function hotel_panel($hotel)
{
    gallery_form('gallery_hotel_' . $hotel['id'], $hotel['name'], array_slice(hotel_gallery($hotel), 1), $hotel['id']);
}
gallery_save('hotels', 'gallery_hotel_');

crud('hotels', 'hotels', ['name', 'destination', 'description', 'price', 'image'], 'hotel_panel');
