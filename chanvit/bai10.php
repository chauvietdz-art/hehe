<?php
function tachChuoi($chuoi, $kyTuPhanCach) {
    return explode($kyTuPhanCach, $chuoi);
}

$chuoi = "apple,banana,orange";
$mang = tachChuoi($chuoi, ",");
echo "Mảng sau khi tách: <pre>";
print_r($mang);
echo "</pre>";
?>
