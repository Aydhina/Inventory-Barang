<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="container">
        <h1>DATA BARANG</h1>

        <a href="#form" data-toggle="modal" class="btn btn-primary" onclick="submit('tambah')">Tambah Data</a>
        <br>

        <table class="table">
            <thead class="bg-primary">
                <tr>
                    <th>NO</th>
                    <th>KODE BARANG</th>
                    <th>NAMA BARANG</th>
                    <th>HARGA</th>
                    <th>STOK</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody id="target">

            </tbody>
        </table>

        <div class="modal fade" id="form" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1>Data Barang</h1>
                    </div>

                    <center>
                        <font color="red">
                            <p id="pesan"></p>
                        </font>
                    </center>

                    <table class="table">
                        <tr>
                            <td>KODE BARANG</td>
                            <td>
                                <input type="text" name="kode_barang" placeholder="Kode Barang" class="form-control">
                                <input type="hidden" name="id" value="">
                            </td>
                        </tr>
                        <tr>
                            <td>NAMA BARANG</td>
                            <td><input type="text" name="nama_barang" placeholder="Nama Barang" class="form-control"></td>
                        </tr>
                        <tr>
                            <td>HARGA</td>
                            <td><input type="text" name="harga" placeholder="Harga" class="form-control"></td>
                        </tr>
                        <tr>
                            <td>STOK</td>
                            <td><input type="text" name="stok" placeholder="Stok" class="form-control"></td>
                        </tr>
                        <tr>
                            <td> </td>
                            <td>
                                <button type="button" id="btn-tambah" onclick="tambahdata()" class="btn btn-primary">Tambah</button>
                                <button type="button" id="btn-ubah" onclick="ubahdata()" class="btn btn-primary">Ubah</button>
                                <button type="button" data-dismiss="modal" class="btn btn-primary">Batal</button>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

    </div>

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
                            '<td>' + (i+1) + '</td>' +
                            '<td>' + hasil[i].kode_barang + '</td>' +
                            '<td>' + hasil[i].nama_barang + '</td>' +
                            '<td>' + hasil[i].harga + '</td>' +
                            '<td>' + hasil[i].stok + '</td>' +
                            '<td> <a href="#form" data-toggle="modal" class="btn btn-primary" onclick="submit(' + hasil[i].id + ')">Ubah</a><a onclick="hapusdata(' + hasil[i].id + ')" class="btn btn-primary">Hapus</a></td>' +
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

                        $("[name='kode_barang']").val('');
                        $("[name='nama_barang']").val('');
                        $("[name='harga']").val('');
                        $("[name='stok']").val('');
                    }
                }
            });
        }

        function submit(x) {
            if (x == 'tambah') {
                $('#btn-tambah').show();
                $('#btn-ubah').hide();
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
            var tanya = confirm('Apakah anda yakin akan menghapus data?');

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




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>

</html>