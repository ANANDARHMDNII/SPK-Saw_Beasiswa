<?php
session_start();
if (!isset($_SESSION['username'])) {
?>
<script>
  alert('Anda Belum Login');
  window.location='index.php';
</script>
<?php
  exit();
}
?>

<?php
require 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Nilai Alternatif</title>
  <style>
    body {
      font-family: Verdana, sans-serif;
      background-color: #f7f7f7;
      margin: 20px;
    }
    .card {
      width: 80%;
      margin: 0 auto;
      background: white;
      border-radius: 10px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }
    .card-header {
      background-color: #167395;
      color: white;
      text-align: center;
      font-size: 20px;
      font-weight: bold;
      padding: 15px;
      border-radius: 10px 10px 0 0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #951660ff;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    .btn {
      padding: 8px 14px;
      border: none;
      border-radius: 5px;
      color: white;
      cursor: pointer;
    }
    .btn-tambah {
      background-color: #167395;
      margin: 15px;
      display: inline-block;
      text-decoration: none;
    }
    .btn-tambah:hover {
      opacity: 0.9;
    }
  </style>
</head>
<body>

<div class="card">
  <div class="card-header">Data Nilai Alternatif</div>
  <div class="card-body">
<a href="tambahnilai.php" class="btn btn-tambah">+ Tambah Nilai</a>

    <table>

        <thead>
    <tr>
        <th>No</th>
        <th>Nama Alternatif</th>
        <th>C1</th>
        <th>C2</th>
        <th>C3</th>
        <th>C4</th>
        <th>Action</th>
    </tr>
    </thead>

      <tbody>
        <?php
        $no = 1;
        $sql = mysqli_query($conn, "
          SELECT n.*, a.nama_alternatif 
          FROM nilai n 
          JOIN alternatif a ON n.id_alternatif = a.id_alternatif
        ");
        if (mysqli_num_rows($sql) > 0) {
          while ($data = mysqli_fetch_assoc($sql)) {
            echo "<tr>
        <td>{$no}</td>
        <td>{$data['nama_alternatif']}</td>
        <td>{$data['c1']}</td>
        <td>{$data['c2']}</td>
        <td>{$data['c3']}</td>
        <td>{$data['c4']}</td>
        <td>
          <a href='hapusnilai.php?id={$data['id_nilai']}' 
             class='btn btn-hapus' 
             style='background-color:#d9534f;text-decoration:none;padding:6px 12px;border-radius:4px;color:white;'>
             Hapus
          </a>
        </td>
      </tr>";

            $no++;
          }
        } else {
          echo "<tr><td colspan='6'>Belum ada data nilai.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
