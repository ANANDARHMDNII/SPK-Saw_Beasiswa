<?php
require 'config/koneksi.php';

if (isset($_POST['simpan'])) {
    $id_alternatif = $_POST['id_alternatif'];
    $c1 = $_POST['c1'];
    $c2 = $_POST['c2'];
    $c3 = $_POST['c3'];
    $c4 = $_POST['c4'];

    // Cek apakah alternatif sudah memiliki nilai sebelumnya
    $cek = mysqli_query($conn, "SELECT * FROM nilai WHERE id_alternatif='$id_alternatif'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
                alert('Nilai untuk alternatif ini sudah ada!');
                window.location='tambahnilai.php';
              </script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO nilai (id_alternatif, c1, c2, c3, c4) 
                                      VALUES ('$id_alternatif', '$c1', '$c2', '$c3', '$c4')");
        if ($query) {
            echo "<script>
                    alert('Data berhasil disimpan!');
                    window.location='nilaimatriks.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menyimpan data!');
                    window.location='tambahnilai.php';
                  </script>";
        }
    }
}
?>
