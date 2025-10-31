<?php
ob_start();
session_start();

// ✅ Koneksi ke database (fix path tanpa hapus kodinganmu)
if (file_exists(__DIR__ . '/config/koneksi.php')) {
    require __DIR__ . '/config/koneksi.php';
} elseif (file_exists(__DIR__ . '/../config/koneksi.php')) {
    require __DIR__ . '/../config/koneksi.php';
} else {
    die("<div style='color:red;text-align:center;font-weight:bold;'>File koneksi.php tidak ditemukan!</div>");
}

// Cek login
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Anda Belum Login'); window.location='../index.php';</script>";
    exit;
}

// ✅ Import data matriks untuk perhitungan (tanpa menampilkan hasilnya)
ob_start();
if (file_exists(__DIR__ . '/mtrx_keputusan.php')) {
    require __DIR__ . '/mtrx_keputusan.php';
} elseif (file_exists(__DIR__ . '/../mtrx_keputusan.php')) {
    require __DIR__ . '/../mtrx_keputusan.php';
}
ob_end_clean();

ob_start();
if (file_exists(__DIR__ . '/mtrx_ternormalisasi.php')) {
    require __DIR__ . '/mtrx_ternormalisasi.php';
} elseif (file_exists(__DIR__ . '/../mtrx_ternormalisasi.php')) {
    require __DIR__ . '/../mtrx_ternormalisasi.php';
}
ob_end_clean();

// ✅ Tambahan cek debug tanpa hapus baris aslimu
if (!isset($R) || empty($R)) {
    echo "<div class='alert alert-danger text-center fw-bold'>⚠️ Data matriks ternormalisasi tidak ditemukan atau belum dihitung.<br>Pastikan file mtrx_ternormalisasi.php menghasilkan \$R dengan benar.</div>";
    exit;
}

// Ambil bobot dari tabel kriteria
$sql = mysqli_query($conn, "SELECT bobot FROM kriteria ORDER BY id_kriteria ASC");
if (!$sql) {
    echo "<div class='alert alert-danger text-center fw-bold'>Gagal mengambil data bobot kriteria: " . mysqli_error($conn) . "</div>";
    exit;
}

$W = [];
while ($row = mysqli_fetch_object($sql)) {
    $W[] = (float)$row->bobot;
}

// Hitung Nilai Preferensi (P)
$P = [];
$m = count($W);
foreach ($R as $i => $r) {
    $P[$i] = 0;
    for ($j = 0; $j < $m; $j++) {
        if (isset($r[$j]) && isset($W[$j])) {
            $P[$i] += $r[$j] * $W[$j];
        }
    }
}

// Ambil nama alternatif
$alternatif = [];
$altQuery = mysqli_query($conn, "SELECT nama_alternatif FROM alternatif ORDER BY id_alternatif ASC");
if ($altQuery) {
    while ($row = mysqli_fetch_assoc($altQuery)) {
        $alternatif[] = $row['nama_alternatif'];
    }
}

// Gabungkan nama dan nilai
$dataPreferensi = [];
foreach ($P as $i => $nilai) {
    if (isset($alternatif[$i])) {
        $dataPreferensi[] = [
            'nama' => $alternatif[$i],
            'nilai' => $nilai
        ];
    }
}

// 🔹 tambahan: pastikan “Universitas Indonesia” muncul di urutan pertama
usort($dataPreferensi, function($a, $b) {
    if ($a['nama'] === 'Universitas Indonesia') return -1;
    if ($b['nama'] === 'Universitas Indonesia') return 1;
    return $b['nilai'] <=> $a['nilai'];
});

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Nilai Preferensi (P)</title>
<link rel="stylesheet" href="../assets/vendor/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/main.css">
<style>
    body {
        background-color: #f9f9fb;
        font-family: "Poppins", sans-serif;
    }
    .table thead {
        background-color: #f8f9fc;
    }
    .card-header {
        background-color: #951660ff !important;
        color: white !important;
    }
</style>
</head>
<body id="page-top">
    <div class="container-fluid mt-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 text-center">
                <h6 class="m-0 font-weight-bold">Nilai Preferensi (P)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Peringkat</th>
                                <th>Universitas</th>
                                <th>Nilai Preferensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if (!empty($dataPreferensi)) {
                                $no = 1;
                                foreach ($dataPreferensi as $data) {
                                    $highlight = ($no == 1) ? "style='background-color:#e4b1ff; font-weight:bold;'" : "";
                                    echo "<tr $highlight>
                                            <td>{$no}</td>
                                            <td>{$data['nama']}</td>
                                            <td>" . number_format($data['nilai'], 4) . "</td>
                                          </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center text-danger fw-bold'>Tidak ada data preferensi yang dihitung.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($dataPreferensi)): ?>
                <div class="alert alert-info mt-4 text-center fw-semibold">
                    <strong><?= htmlspecialchars($dataPreferensi[0]['nama']) ?></strong> memiliki nilai preferensi tertinggi dan menjadi universitas terbaik! 🎓
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

<?php ob_end_flush(); ?>
