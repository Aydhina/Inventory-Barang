<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title; ?></title>
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
    crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body {
      background: #f7f9fc;
      font-family: 'Poppins', sans-serif;
    }

    h1 {
      text-align: center;
      font-weight: 600;
      color: #343a40;
      margin-top: 30px;
      margin-bottom: 25px;
    }

    .container {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0px 3px 15px rgba(0, 0, 0, 0.1);
      margin-top: 40px;
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }

    .btn-warning {
      color: #fff;
    }

    .table thead {
      background: linear-gradient(45deg, #007bff, #00c6ff);
      color: white;
      border-radius: 8px;
    }

    .table tbody tr:hover {
      background-color: #f1f7ff;
    }

    .modal-content {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
      background: linear-gradient(45deg, #007bff, #00c6ff);
      color: white;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }

    .btn-action {
      margin-right: 5px;
    }

    #pesan {
      margin-top: -10px;
      font-weight: bold;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Inventori Barang 📋</h1>

    <div class="text-right mb-3">
      <a href="#form" data-toggle="modal" class="btn btn-success shadow-sm" onclick="submit('tambah')">
        <i class="fas fa-plus-circle"></i> Tambah Data
      </a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr class="text-center">
            <th>NO</th>
            <th>KODE BARANG</th>
            <th>NAMA BARANG</th>
            <th>HARGA</th>
            <th>STOK</th>
            <th>AKSI</th>
          </tr>
        </thead>
        <tbody id="target" class="text-center">
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Form -->
  <div class="modal fade" id="form" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Form Data Barang</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <center><p id="pesan" class="text-danger"></p></center>
          <form>
            <input type="hidden" name="id">
            <div class="form-group">
              <label>Kode Barang</label>
              <input type="text" name="kode_barang" class="form-control" placeholder="Masukkan kode barang">
            </div>
            <div class="form-group">
              <label>Nama Barang</label>
              <input type="text" name="nama_barang" class="form-control" placeholder="Masukkan nama barang">
            </div>
            <div class="form-group">
              <label>Harga</label>
              <input type="number" name="harga" class="form-control" placeholder="Masukkan harga">
            </div>
            <div class="form-group">
              <label>Stok</label>
              <input type="number" name="stok" class="form-control" placeholder="Masukkan stok">
            </div>
          </form>
        </div>

        <div class="modal-footer">
          <button type="button" id="btn-tambah" onclick="tambahdata()" class="btn btn-success">Tambah</button>
          <button type="button" id="btn-ubah" onclick="ubahdata()" class="btn btn-warning text-white">Ubah</button>
          <button type="button" data-dismiss="modal" class="btn btn-secondary">Batal</button>
        </div>
      </div>
    </div>
  </div>

  <!-- JS CRUD -->
  <script type="text/javascript">
    ambilData();

    function ambilData() {
      $.ajax({
        type: 'POST',
        url: '<?php echo base_url() . "index.php/page/ambildata" ?>',
        dataType: 'json',
        success: function(hasil) {
          var baris = '';
          for (var i = 0; i < hasil.length; i++) {
            baris += '<tr>' +
              '<td>' + (i + 1) + '</td>' +
              '<td>' + hasil[i].kode_barang + '</td>' +
              '<td>' + hasil[i].nama_barang + '</td>' +
              '<td>Rp ' + hasil[i].harga.toLocaleString() + '</td>' +
              '<td>' + hasil[i].stok + '</td>' +
              '<td>' +
              '<button href="#form" data-toggle="modal" class="btn btn-warning btn-sm btn-action text-white" onclick="submit(' + hasil[i].id + ')">Ubah</button>' +
              '<button onclick="hapusdata(' + hasil[i].id + ')" class="btn btn-danger btn-sm btn-action">Hapus</button>' +
              '</td>' +
              '</tr>';
          }
          $('#target').html(baris);
        }
      });
    }

    function tambahdata() {
      var kode_barang = $("[name='kode_barang']").val();
      var nama_barang = $("[name='nama_barang']").val();
      var harga = $("[name='harga']").val();
      var stok = $("[name='stok']").val();

      $.ajax({
        type: 'POST',
        data: 'kode_barang=' + kode_barang + '&nama_barang=' + nama_barang + '&harga=' + harga + '&stok=' + stok,
        url: '<?php echo base_url(); ?>index.php/page/tambahdata',
        dataType: 'json',
        success: function(hasil) {
          $("#pesan").html(hasil.pesan);
          if (hasil.pesan == '') {
            $("#form").modal('hide');
            ambilData();
            $("input").val('');
          }
        }
      });
    }

    function submit(x) {
      if (x == 'tambah') {
        $('#btn-tambah').show();
        $('#btn-ubah').hide();
        $("input").val('');
      } else {
        $('#btn-tambah').hide();
        $('#btn-ubah').show();

        $.ajax({
          type: "POST",
          data: 'id=' + x,
          url: '<?php echo base_url() . "index.php/page/ambilId" ?>',
          dataType: 'json',
          success: function(hasil) {
            $('[name="id"]').val(hasil[0].id);
            $('[name="kode_barang"]').val(hasil[0].kode_barang);
            $('[name="nama_barang"]').val(hasil[0].nama_barang);
            $('[name="harga"]').val(hasil[0].harga);
            $('[name="stok"]').val(hasil[0].stok);
          }
        })
      }
    }

    function ubahdata() {
      var id = $("[name='id']").val();
      var kode_barang = $("[name='kode_barang']").val();
      var nama_barang = $("[name='nama_barang']").val();
      var harga = $("[name='harga']").val();
      var stok = $("[name='stok']").val();

      $.ajax({
        type: 'POST',
        data: 'id=' + id + '&kode_barang=' + kode_barang + '&nama_barang=' + nama_barang + '&harga=' + harga + '&stok=' + stok,
        url: '<?php echo base_url() . 'index.php/page/ubahdata' ?>',
        dataType: 'json',
        success: function(hasil) {
          $("#pesan").html(hasil.pesan);
          if (hasil.pesan == '') {
            $("#form").modal('hide');
            ambilData();
          }
        }
      })
    }

    function hapusdata(id) {
      var tanya = confirm('Apakah anda yakin akan menghapus data ini?');
      if (tanya) {
        $.ajax({
          type: 'POST',
          data: 'id=' + id,
          url: '<?php echo base_url() . 'index.php/page/hapusdata' ?>',
          success: function(hasil) {
            ambilData();
          }
        });
      }
    }
  </script>

  <script src="https://kit.fontawesome.com/a076d05399.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
