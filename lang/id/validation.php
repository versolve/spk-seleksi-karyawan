<?php

return [
    'required' => ':attribute wajib diisi.',
    'email' => ':attribute harus berupa alamat email yang benar.',
    'numeric' => ':attribute harus berupa angka.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'string' => ':attribute harus berupa teks.',
    'decimal' => ':attribute maksimal memiliki :decimal angka di belakang koma.',
    'in' => 'Pilihan :attribute tidak tersedia.',
    'exists' => ':attribute tidak ditemukan.',
    'unique' => ':attribute sudah dipakai.',
    'between' => ['numeric' => ':attribute harus di antara :min dan :max.'],
    'gt' => ['numeric' => ':attribute harus lebih besar dari :value.'],
    'min' => ['numeric' => ':attribute minimal :min.'],
    'max' => ['numeric' => ':attribute maksimal :max.', 'string' => ':attribute maksimal :max karakter.'],
    'attributes' => [
        'email' => 'Email', 'password' => 'Password', 'posisi' => 'Posisi', 'kuota' => 'Kuota', 'status' => 'Status',
        'deskripsi' => 'Deskripsi', 'kode' => 'Kode', 'nama' => 'Nama', 'jenis' => 'Jenis', 'bobot' => 'Bobot',
        'nilai_min' => 'Nilai minimum', 'nilai_maks' => 'Nilai maksimum', 'keterangan' => 'Keterangan',
        'lowongan_id' => 'Lowongan', 'telepon' => 'Telepon', 'catatan' => 'Catatan', 'keputusan' => 'Keputusan',
    ],
];
