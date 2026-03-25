<?php

function addNumbers($num1, $num2){
    return $num1 + $num2;
}

echo "hasil penjumlahan 1 + 1 adalah", addNumbers(1, 1), "<br>";
echo "Hasil penjumlahan 2 + 2 adalah", addNumbers(2,2),"<br>";

function stringLength($str){
    return strlen($str);
}

$nama = "Arsyad";
$nim = "245150207111052";
echo "Panjang kata ", $nama," adalah ", stringLength($nama),"<br>";
echo "Panjang kata ", $nim," adalah ", stringLength($nim),"<br>";