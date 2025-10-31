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

// Cek apakah ada parameter id
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus data berdasarkan id_nilai
    $hapus = mysqli_query($conn, "DELETE FROM nilai WHERE id_nilai='$id'");

    if ($hapus) {
        echo "<script>
            alert('Data berhasil dihapus!');
			window.location='tampilnilai.php';

        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data!');
            window.history.back();
        </script>";
    }
} else {
    // Kalau tidak ada id di URL
    echo "<script>
        alert('ID tidak ditemukan!');
        window.history.back();
    </script>";
}
?>
