<?php
session_start();
if(!isset($_SESSION['username'])) {
    echo "<script>alert('Anda Belum Login, Silahkan Login'); window.location = 'index.php';</script>";
    exit;
}
session_write_close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>User Dashboard</title>
  <link rel="icon" href="assets/img/icon.png">

  <!-- Bootstrap & Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      background-color: #f9f9fb;
      font-family: "Poppins", sans-serif;
      overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
      background: linear-gradient(180deg, #8e1c76, #e95cae);
      min-height: 100vh;
      color: white;
      width: 240px;
      position: fixed;
      top: 0;
      left: 0;
      padding: 20px 0;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
      z-index: 1000;
    }

    .sidebar a {
      color: #fff;
      text-decoration: none;
      padding: 10px 20px;
      display: block;
      border-radius: 10px;
      margin: 5px 15px;
      transition: 0.3s;
    }

    .sidebar a:hover, .sidebar a.active {
      background: rgba(255,255,255,0.2);
    }

    .sidebar .sidebar-brand {
      font-size: 1.4rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 25px;
    }

    /* Main content */
    .main-content {
      margin-left: 250px;
      padding: 30px;
    }

    .welcome-header {
      background: linear-gradient(135deg, #b72c83, #ee8dc1);
      color: white;
      border-radius: 20px;
      padding: 40px 30px;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
      text-align: center;
      margin-bottom: 35px;
      animation: fadeIn 1.2s ease;
    }

    .welcome-header h2 { font-weight: 700; }
    .welcome-header .desc { opacity: 0.9; margin-bottom: 15px; }

    /* Info Cards */
    .info-card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: transform 0.2s; }
    .info-card:hover { transform: translateY(-5px); }
    .info-card .icon { font-size: 2rem; color: #fff; padding: 10px 15px; border-radius: 10px; display: inline-block; }

    /* Footer */
    footer { text-align: center; margin-top: 40px; font-size: 14px; color: gray; }
    footer i { color: #b72c83; }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }
      .main-content {
        margin-left: 0;
        padding: 20px;
      }
    }
  </style>
</head>

<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-brand">
      <i class="bi bi-brain"></i> SPK
    </div>
    <a href="dashboard.php" class="<?= !isset($_GET['url']) ? 'active' : '' ?>"><i class="bi bi-house"></i> Home</a>
    <a href="dashboard.php?url=alternatif" class="<?= (isset($_GET['url']) && $_GET['url']=='alternatif') ? 'active' : '' ?>"><i class="bi bi-database"></i> Data Alternatif</a>
    <a href="dashboard.php?url=kriteria" class="<?= (isset($_GET['url']) && $_GET['url']=='kriteria') ? 'active' : '' ?>"><i class="bi bi-list-check"></i> Data Kriteria</a>
    <a href="dashboard.php?url=matriks" class="<?= (isset($_GET['url']) && $_GET['url']=='matriks') ? 'active' : '' ?>"><i class="bi bi-grid"></i> Matriks Keputusan</a>
    <a href="dashboard.php?url=ternormalisasi" class="<?= (isset($_GET['url']) && $_GET['url']=='ternormalisasi') ? 'active' : '' ?>"><i class="bi bi-table"></i> Matriks Ternormalisasi</a>
    <a href="dashboard.php?url=preferensi" class="<?= (isset($_GET['url']) && $_GET['url']=='preferensi') ? 'active' : '' ?>"><i class="bi bi-bar-chart"></i> Nilai Preferensi</a>
    <hr class="text-light mx-3">
    <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal"><i class="bi bi-box-arrow-right"></i> Keluar</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <?php if(!isset($_GET['url'])): ?>
      <div class="welcome-header">
        <h2>SISTEM PENDUKUNG KEPUTUSAN UNIVERSITAS TERBAIK</h2>
        <p class="desc">Metode SAW (Simple Additive Weighting)</p>
        <div class="fw-semibold">Selamat datang, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></strong> — mari kita temukan universitas terbaik berdasarkan data!</div>
      </div>

      <!-- Info Cards -->
      <div class="row g-4 mb-4">
        <div class="col-md-3">
          <div class="card info-card">
            <div class="card-body text-center">
              <div class="icon bg-primary"><i class="bi bi-building"></i></div>
              <h5 class="mt-3 mb-1">Jumlah Universitas</h5>
              <h4 class="fw-bold text-primary">120</h4>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card info-card">
            <div class="card-body text-center">
              <div class="icon bg-success"><i class="bi bi-funnel"></i></div>
              <h5 class="mt-3 mb-1">Kriteria</h5>
              <h4 class="fw-bold text-success">5</h4>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card info-card">
            <div class="card-body text-center">
              <div class="icon bg-warning"><i class="bi bi-people"></i></div>
              <h5 class="mt-3 mb-1">Pengguna Aktif</h5>
              <h4 class="fw-bold text-warning">15</h4>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card info-card">
            <div class="card-body text-center">
              <div class="icon bg-danger"><i class="bi bi-graph-up"></i></div>
              <h5 class="mt-3 mb-1">Evaluasi</h5>
              <h4 class="fw-bold text-danger">230</h4>
            </div>
          </div>
        </div>
      </div>

      <!-- Chart Example -->
      <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold text-secondary">Perbandingan Rata-rata Nilai</div>
        <div class="card-body">
          <canvas id="chartNilai" height="100"></canvas>
        </div>
      </div>

    <?php else: ?>
      <div class="card shadow-sm p-4">
        <?php
          $page = $_GET['url'];
          $map = [
            'alternatif' => 'alternatif.php',
            'kriteria' => 'kriteria.php',
            'matriks' => 'mtrx_keputusan.php',
            'ternormalisasi' => 'mtrx_ternormalisasi.php',

            'preferensi' => 'nilaipreferensi.php',
            'tambahalternatif' => 'tambahalternatif.php',
            'editalternatif' => 'editalternatif.php',
            'hapusalternatif' => 'hapusalternatif.php',
            'tambahnilai' => 'tambahnilai.php',
          ];

          if(array_key_exists($page, $map) && file_exists($map[$page])) {
              include $map[$page];
          } else {
              echo "<h5>Halaman tidak ditemukan.</h5>";
          }
        ?>
      </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer>
      Created With <i class="bi bi-peace-fill"></i> By 
      <a href="https://www.instagram.com/mickoandrnn/" target="_blank" class="fw-semibold text-secondary text-decoration-none">ARTL Web</a>
    </footer>
  </div>

  <!-- Logout Modal -->
  <div class="modal fade" id="logoutModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">Konfirmasi Keluar</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <p>Yakin ingin keluar dari halaman ini?</p>
          <a href="logout.php" class="btn btn-danger">Logout</a>
          <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

 <script>
  const ctx = document.getElementById('chartNilai')?.getContext('2d');
  if(ctx){
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: [
          'Universitas Indonesia',
          'Politeknik Elektronika Negeri Surabaya',
          'Institut Teknologi Bandung',
          'Politeknik Negeri Jakarta',
          'Universitas Pelita Bangsa'
        ],
        datasets: [{
          label: 'Nilai Rata-rata',
          data: [8.5, 9.2, 7.8, 8.9, 9.5],
          backgroundColor: ['#ff5c8d','#e95cae','#c058d3','#9f65e1','#6f6af8']
        }]
      },
      options: { 
        responsive:true, 
        plugins:{legend:{display:false}}, 
        scales:{ 
          y:{ beginAtZero:true, ticks:{ color:'#555' } }, 
          x:{ ticks:{ color:'#555' } } 
        } 
      }
    });
  }
</script>


</body>
</html>
