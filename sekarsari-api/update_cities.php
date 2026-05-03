<?php
$cities = [
    'Surabaya' => 'Jawa Timur',
    'Malang' => 'Jawa Timur',
    'Sidoarjo' => 'Jawa Timur',
    'Bandung' => 'Jawa Barat',
    'Semarang' => 'Jawa Tengah',
    'Yogyakarta' => 'D.I. Yogyakarta',
    'Bali' => 'Bali'
];

foreach ($cities as $name => $province) {
    $city = \App\Models\City::where('name', $name)->first();
    if ($city) {
        $city->province_name = $province;
        $city->save();
        echo "Updated $name to $province\n";
    } else {
        echo "City $name not found\n";
    }
}
