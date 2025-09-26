<?php
require_once "form.php";

echo "<h2>Form Input Produk Tas MamNich</h2>";

$form = new Form("proses.php", "POST");

$form->inputText("nama_tas", "Nama Tas");
$form->inputNumber("harga", "Harga (Rp)");

// Tambahan input password
$form->inputPassword("password_admin", "Password Admin");

// Radio kategori
$form->inputRadio("kategori", "Kategori Tas", [
    "selempang" => "Tas Selempang",
    "backpack" => "Backpack",
    "totebag" => "Totebag",
    "handbag" => "Handbag"
]);

// Checkbox bahan
$form->inputCheckbox("bahan", "Bahan Tas", [
    "goni" => "Goni",
    "kanvas" => "Kanvas",
    "songket" => "Songket",
    "tenun" => "Tenun"
]);

// Dropdown stok
$form->inputSelect("stok", "Status Stok", [
    "tersedia" => "Tersedia",
    "habis" => "Habis"
]);

// Textarea deskripsi
$form->inputTextarea("deskripsi", "Deskripsi Produk");

// Tombol submit
$form->submitButton("Simpan Data Produk");

echo $form->display();
?>
