<?php
if(!isset($_SESSION['username']))
{
?>
<script type="text/javascript">
    alert ('Anda Belum Login');
    window.location='index.php';
</script>
<?php
}
?> 

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Matriks Keputusan</title>

  <!-- Tambahkan Bootstrap dan FontAwesome jika belum ada di parent -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

  <style>
    table {
      border-collapse: collapse;
      border-spacing: 0;
      width: 100%;
      border: 1px solid #ddd;
    }

    th, td {
      text-align: center;
      padding: 12px;
    }

    body {
      font-family: "Verdana";
      color: black;
    }

    .btn {
      padding: 6px 12px;
      text-decoration: none;
      color: white;
      border-radius: 5px;
      border: none;
    }

    .btn-primary {
      background-color: #951660;
    }

    .btn-danger {
      background-color: #c43939;
    }

    .card-header {
      text-align: center; 
      background-color: #951660; 
      color: white; 
      font-weight: bold;
      padding: 12px;
    }

    .card {
      border: 1px solid #ddd;
      border-radius: 8px;
      background: white;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
  </style>
</head>

<body>
  <div class="card shadow mb-5">
    <div class="card-header">Matriks Keputusan (X)</div>
    <div class="card-body">

      <!-- Tombol untuk menuju tambahnilai -->
      <a href="dashboard.php?url=tambahnilai" class="btn btn-primary">
        <i class="fas fa-plus"></i> Isi Nilai
      </a>
      <br><br>

      <div class="table-responsive">
        <table class="table table-bordered">
          <thead style="background-color: #f9f9f9;">
            <tr>
              <th>No</th>
              <th>Alternatif</th>
              <th colspan="4">Kriteria (C1 - C4)</th>
              <th>Action</th>
            </tr>
          </thead>

          <?php
          require 'config/koneksi.php';
          $no = 0;

          $sql = mysqli_query($conn, "
              SELECT x.id_alternatif, y.nama_alternatif,
                  SUM(IF(x.id_kriteria=1,x.nilai,0)) AS C1,
                  SUM(IF(x.id_kriteria=2,x.nilai,0)) AS C2,
                  SUM(IF(x.id_kriteria=3,x.nilai,0)) AS C3,
                  SUM(IF(x.id_kriteria=4,x.nilai,0)) AS C4
              FROM matriks x 
              JOIN alternatif y USING (id_alternatif)
              GROUP BY x.id_alternatif
              ORDER BY x.id_alternatif
          "); 

          $X = array(1 => array(), 2 => array(), 3 => array(), 4 => array());
          while ($data = mysqli_fetch_object($sql)) {
              $no++;
              array_push($X[1], round($data->C1, 2));
              array_push($X[2], round($data->C2, 2));
              array_push($X[3], round($data->C3, 2));
              array_push($X[4], round($data->C4, 2));
          ?>
            <tbody>
              <tr>
                <td><?php echo $no; ?></td> 
                <td>A<sub><?php echo $data->id_alternatif; ?></sub> <?php echo $data->nama_alternatif; ?></td> 
                <td><?php echo round($data->C1, 2); ?></td>
                <td><?php echo round($data->C2, 2); ?></td>
                <td><?php echo round($data->C3, 2); ?></td>
                <td><?php echo round($data->C4, 2); ?></td>
                <td>
                  <a href="#modalDelete" 
                     data-toggle="modal" 
                     onclick="$('#modalDelete #formDelete').attr('action', 'hapusnilai.php?id=<?php echo $data->id_alternatif ?>')" 
                     class="btn btn-danger">
                    <i class="fa fa-trash-alt"></i> Hapus
                  </a>
                </td>
              </tr>
            </tbody>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>

  <!-- Modal Delete -->
  <div class="modal fade" id="modalDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="background: #951660;">
          <h5 class="modal-title" id="exampleModalLabel" style="font-weight: bold; color: white;">Ingin Hapus Data Ini?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close" style="color: white;">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body text-center">
          <form id="formDelete" action="" method="POST">
            <button class="btn btn-danger" type="submit">Hapus</button>
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS + jQuery -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
