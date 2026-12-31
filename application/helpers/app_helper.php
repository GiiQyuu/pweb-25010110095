<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('val_message_id')) {
    function val_message_id() {
        return array(
            'required'              => '{field} wajib diisi.',
            'min_length'            => '{field} minimal {param} karakter.',
            'max_length'            => '{field} maksimal {param} karakter.',
            'is_unique'             => '{field} sudah digunakan.',
            'alpha_numeric'         => '{field} hanya boleh berisi huruf dan angka.',
            'integer'               => '{field} harus berupa bilangan bulat.',
            'greater_than'          => '{field} harus lebih besar dari {param}.',
            'greater_than_equal_to' => '{field} minimal bernilai {param}.',
            'in_list'               => '{field} yang dipilih tidak valid.',
            'valid_email'           => '{field} harus berupa alamat email yang valid.',
        );
    }
}

if (!function_exists('rupiah')) {
    function rupiah($angka) {
        return 'Rp ' . number_format((float)$angka, 0, ',', '.');
    }
}

if (!function_exists('gambar_url')) {
    function gambar_url($nama_file = null) {
        $path = FCPATH . 'assets/img/produk/' . $nama_file;
        if (!empty($nama_file) && file_exists($path)) {
            return base_url('assets/img/produk/' . $nama_file);
        }
        return base_url('assets/img/default.png');
    }
}