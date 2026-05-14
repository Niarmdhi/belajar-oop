<?php
include "Mahasiswa.php";
include "Matakuliah.php";

$mahasiswa_1 = new Mahasiswa();
$makul_1 = new Matakuliah();
$makul_2 = new Matakuliah();

$makul_1->setData("A11.15677", "Pemrograman Berbasis Web");
$makul_2->setData("A11.15683", "Pemrograman Web Lanjut");

$mahasiswa_1->setData("A11.15677", "Nia Ramadhani", [$makul_1,$makul_2]);

echo "<pre>";
print_r($mahasiswa_1);
print_r($mahasiswa_1->nama);
print_r($mahasiswa_1->nim);
echo "</pre>";