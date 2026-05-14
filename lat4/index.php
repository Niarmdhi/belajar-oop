<?php
include "Mahasiswa.php";
include "Mahasiswatransfer.php";
include "Matakuliah.php";


$makul_1 = new Matakuliah();
$makul_2 = new Matakuliah();

$daftar_nilai = [
     "1" => ["sks" => 2,"nilai" => "A"],
     "2" => ["sks" => 3,"nilai" => "B"],
     "3" => ["sks" => 2,"nilai" => "C"],

];

$mahasiswa_1 = new Mahasiswatransfer($daftar_nilai);

$makul_1->setData("A11.15677", "Pemrograman Berbasis Web");
$makul_2->setData("A11.15683", "Pemrograman Web Lanjut");

$mahasiswa_1->setData("A11.15677", "Nia Ramadhani", [$makul_1,$makul_2], "2006-10-16");

echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";