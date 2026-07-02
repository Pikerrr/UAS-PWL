<?php

if (!function_exists('hitung_ppn')) {

    function hitung_ppn($total_harga)
    {
        return $total_harga * 0.11;
    }
}

if (!function_exists('hitung_biaya_admin')) {

    function hitung_biaya_admin($total_harga)
    {
        if ($total_harga <= 20000000) {
            return $total_harga * 0.006;
        }

        if ($total_harga <= 40000000) {
            return $total_harga * 0.008;
        }

        return $total_harga * 0.01;
    }
}

if (!function_exists('hitung_diskon_voucher')) {

    function hitung_diskon_voucher($total_harga, $voucher)
    {
        $voucher = strtoupper(trim($voucher));

        $persen = 0;

        switch ($voucher) {

            case 'FLASH10':
                $persen = 10;
                break;

            case 'FLASH15':
                $persen = 15;
                break;

            case 'MEMBER20':
                $persen = 20;
                break;

            default:
                return [
                    'kode' => null,
                    'diskon' => 0
                ];
        }

        return [
            'kode' => $voucher,
            'diskon' => $total_harga * ($persen / 100)
        ];
    }
}
