<?php
function demKyTuXuatHien($chuoi, $kyTu) {
    return substr_count($chuoi, $kyTu);
}

$chuoi = "programming";
$kyTu = "g";
echo "Số lần ký tự '$kyTu' xuất hiện trong '$chuoi' là: " . demKyTuXuatHien($chuoi, $kyTu);
?>
