<?php

// Fungsi hitung PPN 12% 
function hitung_ppn($total_harga) {
    return $total_harga * 0.12; 
}

// Fungsi hitung Biaya Admin berjenjang 
function hitung_biaya_admin($total_harga) {
    if ($total_harga <= 15000000) {
        return $total_harga * 0.005; // 0.5%
    } elseif ($total_harga <= 35000000) {
        return $total_harga * 0.007; // 0.7%
    } else {
        return $total_harga * 0.009; // 0.9%
    }
}

// Fungsi hitung Diskon Kupon 
function hitung_diskon_kupon($total_harga, $kupon_code) {
    $kupon = [
        'HEMAT20'  => 0.20,
        'HEMAT30'  => 0.30,
        'MEMBER25' => 0.25
    ];
    
    if (array_key_exists($kupon_code, $kupon)) {
        return $total_harga * $kupon[$kupon_code];
    }
    return 0; // Jika tidak valid, diskon 0 
}