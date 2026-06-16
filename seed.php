<?php
require_once 'koneksi.php';

try {
    // Kosongkan tabel produk agar bersih
    $conn->exec("SET FOREIGN_KEY_CHECKS = 0; TRUNCATE TABLE produk; SET FOREIGN_KEY_CHECKS = 1;");

    // Data Produk
    $products = [
        // 1. Tenda
        [
            'nama_barang' => 'Alpine Ridge 2-Person Tent',
            'kategori' => 'Tenda',
            'deskripsi' => 'Tenda dome kapasitas 2 orang dua lapis (double layer) tahan air, sangat cocok untuk kondisi pegunungan alpen dan cuaca ekstrim.',
            'spesifikasi' => json_encode(['Kapasitas' => '2 Orang', 'Berat' => '2.5 kg', 'Frame' => 'Aluminium Alloy', 'Waterproof' => '3000mm']),
            'harga_sewa' => 50000,
            'harga_beli' => 850000,
            'stok' => 5,
            'is_disposable' => 0,
            'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCEkBWTdW7x1l0-KtOAAGNMD6cx2hr3hej1eBfh560bX_PAG420XMwhEN4V8kwvssbksJ3igJ-delfKxngsPjtBhBPCTrZpP1_oIyYkEifj5wyv8HqkV1zrS9NHyglmepM16tF6TDtWSlzyNchbHBbEnkAORh_lagZtf0ZQe61wkdP7GAJZrLNQQSrF89wvvpqq_uz7zniXyHqijrynX9-PXiRAB9-QWvz9HlSdNiCUK_3-yKyIG8gFCxtbmKulJg0lhoEBQZScttZd'
        ],
        [
            'nama_barang' => 'Tenda Dome 4 Orang Standard',
            'kategori' => 'Tenda',
            'deskripsi' => 'Tenda dome double layer untuk 4 orang. Pintu ganda dengan kelambu, perakitan mudah, sangat cocok untuk kemping keluarga.',
            'spesifikasi' => json_encode(['Kapasitas' => '4 Orang', 'Berat' => '3.8 kg', 'Frame' => 'Fiberglass', 'Waterproof' => '2000mm']),
            'harga_sewa' => 65000,
            'harga_beli' => 1100000,
            'stok' => 8,
            'is_disposable' => 0,
            'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC2TVWhb_sGLQafFNwHyRwFnWaFW87refzN_PC0XHM1QlhShQn0Efv5vj1vY4tCxrcA9OC__yEpW26RJezro1hZreMQzVTJsHrL8PzF7w4YcKybYk6UR5kg5buXsZ2PP3FMIfJ76NDv9BAgfXLU9iSDOCxPz8BVtLvkL-CwUdy6acD5IYjnuQP7ZzhJ-ql5p4qEIysRkxGgWR17p9Dk0Gm3-neB0WwXxyHVR4FMoACGJGWZIYAbUmbKhfDLW2rYdDtwcFoHZkG8aoFp'
        ],
        [
            'nama_barang' => 'Tenda Geodesic Dome 6 Orang',
            'kategori' => 'Tenda',
            'deskripsi' => 'Tenda kubah geodesik berkapasitas besar dengan kestabilan angin tinggi, cocok untuk basecamp kelompok di gunung tinggi.',
            'spesifikasi' => json_encode(['Kapasitas' => '6 Orang', 'Berat' => '6.2 kg', 'Frame' => 'Aluminium', 'Waterproof' => '4000mm']),
            'harga_sewa' => 100000,
            'harga_beli' => 2400000,
            'stok' => 3,
            'is_disposable' => 0,
            'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCEkBWTdW7x1l0-KtOAAGNMD6cx2hr3hej1eBfh560bX_PAG420XMwhEN4V8kwvssbksJ3igJ-delfKxngsPjtBhBPCTrZpP1_oIyYkEifj5wyv8HqkV1zrS9NHyglmepM16tF6TDtWSlzyNchbHBbEnkAORh_lagZtf0ZQe61wkdP7GAJZrLNQQSrF89wvvpqq_uz7zniXyHqijrynX9-PXiRAB9-QWvz9HlSdNiCUK_3-yKyIG8gFCxtbmKulJg0lhoEBQZScttZd'
        ],
        // 2. Tas Carrier
        [
            'nama_barang' => 'Summit Pro 65L Backpack',
            'kategori' => 'Tas Carrier',
            'deskripsi' => 'Ransel ekspedisi tangguh dengan kapasitas besar 65 liter. Dilengkapi hip belt tebal dan frame internal besi penyangga punggung.',
            'spesifikasi' => json_encode(['Kapasitas' => '65 Liter', 'Berat' => '2.1 kg', 'Bahan' => 'Cordura Nylon', 'Raincover' => 'Sudah Termasuk']),
            'harga_sewa' => 45000,
            'harga_beli' => 1350000,
            'stok' => 6,
            'is_disposable' => 0,
            'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDcRR7ILWpE0Y-kJT_8TazrdLPOv-X68EJWwzCmDPcnHqukFUXDCrkgaHkNoO7V9QY6lvSz57E48E23qi3fdmSRL1vO_ZFUbdvNjO6ZpdPbiW6giAtEzUltVydFzDfNn9wGfM8ILkDAFA3dn5lBEyKviwgVTmm8hXkkMwPLaos2jZIbtheDUR_FJQiypAyd0TcUQEYV5P-cbzhTLl7fRaP53WuIurG5athhSGrBWcOFUGE6kWgJvfIp31BILdIZpo04r67rQdx-aUJr'
        ],
        [
            'nama_barang' => 'Carrier 60L Pro',
            'kategori' => 'Tas Carrier',
            'deskripsi' => 'Tas punggung profesional 60 liter dengan sistem suspensi udara di bagian punggung untuk kenyamanan ekstra saat mendaki jauh.',
            'spesifikasi' => json_encode(['Kapasitas' => '60 Liter', 'Berat' => '1.9 kg', 'Bahan' => 'Ripstop Nylon', 'Raincover' => 'Sudah Termasuk']),
            'harga_sewa' => 40000,
            'harga_beli' => 1150000,
            'stok' => 7,
            'is_disposable' => 0,
            'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDJQxI55MHaCwXvTBpcr0SPaxiiePpE-SpyEVNGroFhBXAW2_igZpugPLmTS9OBwBYTAAI6cG8_TilzBWBYuNN_uI6pcysGyRygqukfRZKBaSYykXFn4N0XIsETJqTvTUk9y7_---TeiB2Gt_A1do9JfEwAAyVn_NOF_B-gtyVpzFNf5hDiea6hmXRwEmbNLCAWmDoNrYZyWjt7B5djd-0Q_sSaCG48SH6V8kM6GGPIMx9WXp_36EnaZbv8xHKghGKgTVYEQFSoC-nP'
        ],
        [
            'nama_barang' => 'Carrier 45L Expedition',
            'kategori' => 'Tas Carrier',
            'deskripsi' => 'Tas ransel ukuran sedang, ideal untuk pendakian singkat akhir pekan (2-3 hari). Kompak, ringan, dan kuat.',
            'spesifikasi' => json_encode(['Kapasitas' => '45 Liter', 'Berat' => '1.4 kg', 'Bahan' => 'Polyester 600D', 'Raincover' => 'Sudah Termasuk']),
            'harga_sewa' => 35000,
            'harga_beli' => 850000,
            'stok' => 10,
            'is_disposable' => 0,
            'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCd_6Rc0hWLaxBB2BjaDEig9Uc75LW0HN3-CO7YYBnQEq33rGXquqxZ4MYBDJP0yi89RKDT4qzPhZgHIUmwSp5bpF2tSYq_MucIMxSn6clhdmmr1Wxn9GbZNk29p0tnI47aO-xGjtVSSmfWXUtt3R90K3VjxRseGcY3UMufkmF9xFWeOuWB05_n681yXEoRqHKWH7X4G0c96dMQcAyShUWLiLp6D3tBFHWnMRhP32rif4wWkturD0-agBO_ns4g3GV-o1ILOjWsBZEk'
        ],
        // 3. Alat Masak
        [
            'nama_barang' => 'Ultralight Camp Stove System',
            'kategori' => 'Alat Masak',
            'deskripsi' => 'Sistem kompor ultralight dengan wind-shield (pelindung angin) bawaan. Sangat hemat gas dan ringkas dilipat.',
            'spesifikasi' => json_encode(['Bahan' => 'Titanium & Brass', 'Berat' => '120 gram', 'Bahan Bakar' => 'Butane/Propane Canister', 'Piezo Igniter' => 'Ada']),
            'harga_sewa' => 15000,
            'harga_beli' => 280000,
            'stok' => 15,
            'is_disposable' => 0,
            'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDfUrhY8h55XChRHbdbsISD9bkZ7lDwM5_2SJNFW59ny9Yf4lE6WA0FiOPkwPGy0pI-foZLO276kiSLZ5Huov3Un06EZ63Z7JcaP4WvrayPM0cZE12SSsRTDVktcz6QhIeS0JxtFs6P9auuV58Z9vJyIKC9RflfNYXYXvCkbxA39j1H_iRcGJMxzhVuOXZuKbUBw8Pp1qvDMBN42xdiJfUrf0DbCwLpsTyKUYNVHVFZsQgFjK_DBATDA-dAmtdCIWBfKNIbESDt-xUQ'
        ],
        [
            'nama_barang' => 'Cooking Set / Nesting DS-308',
            'kategori' => 'Alat Masak',
            'deskripsi' => 'Paket panci dan penggorengan camping lengkap untuk 2-3 orang. Terbuat dari anodized aluminium anti lengket.',
            'spesifikasi' => json_encode(['Isi Paket' => '2 Panci, 1 Wajan, 3 Mangkuk, Sendok Sup', 'Bahan' => 'Anodized Aluminium', 'Berat' => '450 gram']),
            'harga_sewa' => 20000,
            'harga_beli' => 320000,
            'stok' => 12,
            'is_disposable' => 0,
            'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCX8xiVr3h_PptGGT7wXtEWjm96bNCd5tWPCdA05py0dnu0ehNs5GoCYZSFCmN41fQHI4qdTOP_3uQDF70cCxTIXnXZX9Zg1pWCdXBob85UM33HOPXhmiulmRT-FuwiVW5AnRI7N_Q4JwEAR9xthl6r3tzKFzTX87ISZRQUZXl6vt3cfBZn3wHJkVQlhdN-2xNJWfG8fJ5ndjC-8TxcPvQu1b9qUOcHE92d-sluLJPlqwqOWLYGVh6uembsBpv6lndyXKnT3Ofp2S1E'
        ],
        [
            'nama_barang' => 'Gas Portable Canister 230g',
            'kategori' => 'Alat Masak',
            'deskripsi' => 'Tabung gas ulir portable untuk kompor camping gunung. Habis pakai sekali jalan.',
            'spesifikasi' => json_encode(['Kapasitas' => '230 gram', 'Tipe Ulir' => 'Lindal Thread', 'Tinggi' => '9 cm']),
            'harga_sewa' => 0, // Gas tidak disewakan
            'harga_beli' => 45000,
            'stok' => 50,
            'is_disposable' => 1, // Barang habis pakai
            'gambar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCX8xiVr3h_PptGGT7wXtEWjm96bNCd5tWPCdA05py0dnu0ehNs5GoCYZSFCmN41fQHI4qdTOP_3uQDF70cCxTIXnXZX9Zg1pWCdXBob85UM33HOPXhmiulmRT-FuwiVW5AnRI7N_Q4JwEAR9xthl6r3tzKFzTX87ISZRQUZXl6vt3cfBZn3wHJkVQlhdN-2xNJWfG8fJ5ndjC-8TxcPvQu1b9qUOcHE92d-sluLJPlqwqOWLYGVh6uembsBpv6lndyXKnT3Ofp2S1E'
        ]
    ];

    $stmt = $conn->prepare("INSERT INTO produk (nama_barang, kategori, deskripsi, spesifikasi, harga_sewa, harga_beli, stok, is_disposable, gambar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($products as $p) {
        $stmt->execute([
            $p['nama_barang'],
            $p['kategori'],
            $p['deskripsi'],
            $p['spesifikasi'],
            $p['harga_sewa'],
            $p['harga_beli'],
            $p['stok'],
            $p['is_disposable'],
            $p['gambar']
        ]);
    }

    echo "Seeding BERHASIL! 9 produk berhasil diinput ke database.";
} catch (PDOException $e) {
    die("Seeding GAGAL: " . $e->getMessage());
}
?>
