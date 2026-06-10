<?php

header('Content-Type: application/json');

$kota = $_GET['kota'] ?? 'Jakarta';

$geoUrl =
    "https://geocoding-api.open-meteo.com/v1/search?name="
    . urlencode($kota)
    . "&count=1&language=id&format=json";

$geo = json_decode(file_get_contents($geoUrl), true);

if (!isset($geo['results'][0])) {

    echo json_encode([
        "error" => "Kota tidak ditemukan"
    ]);

    exit;
}

$lat = $geo['results'][0]['latitude'];
$lon = $geo['results'][0]['longitude'];

$weatherUrl =
    "https://api.open-meteo.com/v1/forecast?"
    . "latitude={$lat}"
    . "&longitude={$lon}"
    . "&current=temperature_2m,relative_humidity_2m,rain"
    . "&timezone=Asia/Jakarta";

echo file_get_contents($weatherUrl);
