<?php

return [
    // Eski .env şifreleri (panel_hesaplar boşsa geri uyumluluk) — siparis ile aynı değerler
    'admin_password_hash'        => env('ADMIN_PASSWORD_HASH'),
    'admin_zirkon_password_hash' => env('ADMIN_ZIRKON_PASSWORD_HASH'),

    // Zirkon (kısıtlı) hesap girişte buraya gider
    'siparis_url' => env('PANEL_SIPARIS_URL', 'https://siparis.dianorapanel.com'),

    // Portal kartları. 'yakinda' => true olanlar tıklanamaz görünür.
    'uygulamalar' => [
        [
            'ad'       => 'Siparişler',
            'aciklama' => 'Sipariş takibi, kâr, Trendyol / Ticimax senkronu',
            'url'      => 'https://siparis.dianorapanel.com',
            'ikon'     => 'fa-solid fa-box',
        ],
        [
            'ad'       => 'Sipariş Formu',
            'aciklama' => 'Ürün, gram ve taş bilgileriyle sipariş formu',
            'url'      => 'https://form.dianorapanel.com',
            'ikon'     => 'fa-solid fa-file-pen',
        ],
        [
            'ad'       => 'Fatura & Stok',
            'aciklama' => 'Fatura yükleme, gider pusulası ve stok takibi',
            'url'      => 'https://faturastok.dianorapanel.com',
            'ikon'     => 'fa-solid fa-file-invoice',
        ],
        [
            'ad'       => 'Sertifika',
            'aciklama' => 'Pırlanta sertifikası oluşturma ve yazdırma',
            'url'      => 'https://sertifika.dianorapanel.com',
            'ikon'     => 'fa-solid fa-certificate',
        ],
        [
            'ad'       => 'Fatura Listesi',
            'aciklama' => 'Siparişlerin fatura listesi',
            'url'      => 'https://siparis.dianorapanel.com/fatura-listesi',
            'ikon'     => 'fa-solid fa-receipt',
        ],
    ],
];
