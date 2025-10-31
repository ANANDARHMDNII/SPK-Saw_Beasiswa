<?php
require 'config/koneksi.php';
?>

<div style="max-width: 700px; margin: 40px auto;">
  <div class="card shadow" style="border-radius: 12px; overflow: hidden;">

    <!-- HEADER -->
    <div style="
      background-color: #951660ff;
      color: white;
      text-align: center;
      font-weight: bold;
      font-size: 20px;
      padding: 15px 10px;
    ">
      Isi Nilai Matriks Alternatif
    </div>

    <!-- BODY -->
    <div style="padding: 25px 35px; background-color: white;">
      <form action="simpannilai.php" method="post">

        <!-- PILIH ALTERNATIF -->
        <div style="margin-bottom: 20px;">
          <label style="display: block; font-weight: bold; color: black; margin-bottom: 5px;">
            Nama Alternatif
          </label>
          <select name="id_alternatif" required
                  style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
            <option value="" hidden>Pilih Alternatif</option>
            <?php
            $sql = mysqli_query($conn, "SELECT * FROM alternatif");
            while ($data = mysqli_fetch_array($sql)) {
              echo "<option value='{$data['id_alternatif']}'>{$data['nama_alternatif']}</option>";
            }
            ?>
          </select>
        </div>

        <!-- INPUT NILAI -->
        <div style="margin-bottom: 20px;">
          <label style="display: block; font-weight: bold; color: black; margin-bottom: 5px;">
            Nilai Kriteria
          </label>

          <div style="display: flex; flex-direction: column; gap: 10px;">
            <input type="number" step="any" name="c1" placeholder="Nilai C1" required
                   style="padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
            <input type="number" step="any" name="c2" placeholder="Nilai C2" required
                   style="padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
            <input type="number" step="any" name="c3" placeholder="Nilai C3" required
                   style="padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
            <input type="number" step="any" name="c4" placeholder="Nilai C4" required
                   style="padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
          </div>
        </div>

        <!-- BUTTON -->
        <div style="text-align: center;">
          <button type="submit" name="simpan"
                  style="background-color: #951660ff; color: white; font-weight: bold;
                         border: none; padding: 10px 25px; border-radius: 6px; cursor: pointer;">
            <i class="fas fa-save"></i> Simpan
          </button>
        </div>

      </form>
    </div>

  </div>
</div>
