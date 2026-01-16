<div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Data Laundry</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Edit</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Form Update Data</h3>
            </div>
            
            <form action="<?= base_url('laundry/update') ?>" method="post">
            <div class="box-body">
                <input type="hidden" name="id" value="<?= $laundry->id ?>">

                <div class="form-group">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control" value="<?= $laundry->nama_pelanggan ?>" required>
                </div>

                <div class="form-group">
                    <label>No. Telepon / WA</label>
                    <input type="text" inputmode="numeric" name="no_telpon" class="form-control" placeholder="08xxxxxxxx" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required><?= $laundry->alamat ?></textarea>
                </div>

                <div class="form-group">
                    <label>Jenis Layanan</label>
                    <select name="jenis_pakaian" id="jenis_pakaian" class="form-control" required onchange="hitungHarga()">
                        <option value="" data-harga="0">-- Pilih Layanan --</option>
                        
                        <optgroup label="Layanan Kiloan">
                            <option value="Cuci Komplit (Kiloan)" data-harga="7000" <?= $laundry->jenis_pakaian == 'Cuci Komplit (Kiloan)' ? 'selected' : '' ?>>Cuci Komplit (7rb)</option>
                            <option value="Cuci Kering (Kiloan)" data-harga="5000" <?= $laundry->jenis_pakaian == 'Cuci Kering (Kiloan)' ? 'selected' : '' ?>>Cuci Kering (5rb)</option>
                            <option value="Setrika Saja (Kiloan)" data-harga="4000" <?= $laundry->jenis_pakaian == 'Setrika Saja (Kiloan)' ? 'selected' : '' ?>>Setrika Saja (4rb)</option>
                        </optgroup>

                        <optgroup label="Layanan Satuan">
                            <option value="Cuci Sepatu" data-harga="35000" <?= $laundry->jenis_pakaian == 'Cuci Sepatu' ? 'selected' : '' ?>>Cuci Sepatu (35rb)</option>
                            <option value="Cuci Tas" data-harga="40000" <?= $laundry->jenis_pakaian == 'Cuci Tas' ? 'selected' : '' ?>>Cuci Tas (40rb)</option>
                            <option value="Cuci Bed Cover" data-harga="50000" <?= $laundry->jenis_pakaian == 'Cuci Bed Cover' ? 'selected' : '' ?>>Cuci Bed Cover (50rb)</option>
                            <option value="Cuci Karpet" data-harga="100000" <?= $laundry->jenis_pakaian == 'Cuci Karpet' ? 'selected' : '' ?>>Cuci Karpet (100rb)</option>
                        </optgroup>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Berat / Jumlah</label>
                            <input type="number" step="0.01" name="berat" id="berat" class="form-control" value="<?= $laundry->berat ?>" required onkeyup="hitungHarga()" onchange="hitungHarga()">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Total Harga</label>
                            <input type="number" name="total_harga" id="total_harga" class="form-control" value="<?= $laundry->total_harga ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="Dalam Proses" <?= ($laundry->status == 'Dalam Proses') ? 'selected' : '' ?>>Dalam Proses</option>
                        <option value="Selesai" <?= ($laundry->status == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                        <option value="Sudah Diambil" <?= ($laundry->status == 'Sudah Diambil') ? 'selected' : '' ?>>Sudah Diambil</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" value="<?= $laundry->tanggal_masuk ?>" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" class="form-control" value="<?= $laundry->tanggal_keluar ?>">
                </div>
            </div>

            <div class="box-footer">
                <a href="<?= base_url('laundry') ?>" class="btn btn-default">Kembali</a>
                <button type="submit" class="btn btn-success">Update Data</button>
            </div>
            </form>
        </div>
    </section>
</div>

<script>
    function hitungHarga() {
        var hargaSatuan = $('#jenis_pakaian').find(':selected').data('harga');
        var berat = $('#berat').val();
        var total = berat * hargaSatuan;
        $('#total_harga').val(total);
    }
</script>