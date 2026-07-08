<?php

function hitung_biaya_jasa($total_harga)
{
    if ($total_harga <= 10000000) {
        return $total_harga * 0.01;
    }

    return $total_harga * 0.02;
}

function hitung_diskon_voucher($total_harga, $voucher_code)
{
    $voucher_code = strtoupper($voucher_code);

    if ($voucher_code == 'PROMO2025') {
        return $total_harga * 0.10;
    } elseif ($voucher_code == 'PROMO2026') {
        return $total_harga * 0.15;
    } elseif ($voucher_code == 'AKHIRTAHUN') {
        return $total_harga * 0.25;
    }

    return 0;
}

function hitung_free_mouse($total_harga)
{
    if ($total_harga > 15000000) {
        return 150000;
    }

    return 0;
}