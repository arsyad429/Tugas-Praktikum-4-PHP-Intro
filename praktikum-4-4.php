<?php

$prodi = ["teknik informatika", "teknik komputer", "ilmu komputer", "teknologi informasi", "pendidikan teknologi informasi"];

foreach ($prodi as $elemen){
    echo $elemen."<br>";
} 

echo"=================================="."<br>";
$biodata = [
    "Nama" => "Prabowo",
    "Tabungan" => 150000000.0,
    "Hobi" => "Menanam Sawit",
    "Biji 1?" => True
];


foreach ($biodata as $bio => $value){
    echo $bio.": ".$value."<br>";
}
?>