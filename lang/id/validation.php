<?php

return [
    'required' => 'Kolom :attribute harus diisi.',
    'exists' => ':attribute tidak ditemukan.',
    'integer' => ':attribute harus berupa angka.',
    'min' => [
        'numeric' => ':attribute minimal harus :min.',
        'string' => ':attribute minimal harus :min karakter.',
    ],
    'max' => [
        'numeric' => ':attribute maksimal harus :max.',
        'string' => ':attribute maksimal harus :max karakter.',
    ],
    'unique' => ':attribute sudah digunakan.',
    'date' => ':attribute harus berupa tanggal yang valid.',
    'after' => ':attribute harus tanggal setelah :date.',
    'string' => ':attribute harus berupa teks.',
    'numeric' => ':attribute harus berupa angka.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'attributes' => [
        'barang_id' => 'Barang',
        'jumlah' => 'Jumlah',
        'kode_inventaris' => 'Kode Inventaris',
    ],
];
