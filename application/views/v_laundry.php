<div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>
              Data Laundry
              <small style="font-size: 15px; color: #777;">Kelola Transaksi Pelanggan</small>
            </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
              <li class="breadcrumb-item active">Data Laundry</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>

        <div class="mb-3" style="margin-bottom: 15px;">
            <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
                <i class="fa fa-plus"></i> Tambah Data Laundry
            </button>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Daftar Cucian Masuk</h3>
            </div>
            <div class="box-body">
                
                <table id="example1" class="table table-striped text-nowrap">
                    <thead>
                        <tr style="border-bottom: 2px solid #dee2e6;">
                            <th style="width: 5%">No</th>
                            <th>Pelanggan</th>
                            <th>Alamat</th>
                            <th>Layanan</th>
                            <th>Berat/Qty</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-center" style="width: 10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($laundry as $l): ?>
                        <tr>
                            <td class="align-middle"><?= $no++ ?></td>
                            <td class="align-middle">
                                <span style="font-weight: 600;"><?= $l->nama_pelanggan ?></span><br>
                                <small class="text-muted"><i class="fas fa-phone mr-1"></i> <?= $l->no_telpon ?></small>
                            </td>
                            <td class="align-middle text-muted"><small><?= $l->alamat ?></small></td>
                            <td class="align-middle"><?= $l->jenis_pakaian ?></td>
                            <td class="align-middle">
                                <?= $l->berat ?> <small class="text-muted"><?= (strpos($l->jenis_pakaian, 'Kiloan') !== false) ? 'Kg' : 'Pcs' ?></small>
                            </td>
                            <td class="align-middle text-primary font-weight-bold">
                                Rp <?= number_format($l->total_harga, 0, ',', '.') ?>
                            </td>
                            <td class="align-middle">
                                <?php 
                                    $warna = 'secondary';
                                    if($l->status == 'Selesai') $warna = 'success';
                                    if($l->status == 'Dalam Proses') $warna = 'warning';
                                ?>
                                <span class="badge badge-<?= $warna ?> px-2 py-1"><?= $l->status ?></span>
                            </td>
                            <td class="align-middle">
                                <small class="d-block text-muted">In: <?= $l->tanggal_masuk ?></small>
                            </td>
                            
                            <td class="text-center align-middle">
                                <a href="<?= base_url('laundry/edit/'.$l->id) ?>" class="text-info mr-2" title="Edit Data">
                                    <i class="fas fa-edit fa-lg"></i>
                                </a>

                                <?php if($this->session->userdata('role') == 'admin') { ?>
                                    <a href="<?= base_url('laundry/hapus/'.$l->id) ?>" class="text-danger tombol-hapus" title="Hapus Data">
                                        <i class="fas fa-trash-alt fa-lg"></i>
                                    </a>
                                <?php } ?>
                            </td>

                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="modalLabel">Input Transaksi Laundry</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      
      <div class="modal-body">
        <form action="<?= base_url('laundry/tambah') ?>" method="post">
            
            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Lengkap" required>
            </div>

            <div class="form-group">
                <label>No. Telepon / WA</label>
                <input type="text" inputmode="numeric" name="no_telpon" class="form-control" placeholder="08xxxxxxxx" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap..." required></textarea>
            </div>

            <div class="form-group">
                <label>Jenis Layanan</label>
                <select name="jenis_pakaian" id="jenis_pakaian" class="form-control" required onchange="hitungHarga()">
                    <option value="" data-harga="0">-- Pilih Layanan --</option>
                    <optgroup label="Layanan Kiloan">
                        <option value="Cuci Komplit (Kiloan)" data-harga="7000">Cuci Komplit (7rb/Kg)</option>
                        <option value="Cuci Kering (Kiloan)" data-harga="5000">Cuci Kering (5rb/Kg)</option>
                        <option value="Setrika Saja (Kiloan)" data-harga="4000">Setrika Saja (4rb/Kg)</option>
                    </optgroup>
                    <optgroup label="Layanan Satuan">
                        <option value="Cuci Sepatu" data-harga="35000">Cuci Sepatu (35rb/psg)</option>
                        <option value="Cuci Tas" data-harga="40000">Cuci Tas (40rb/pcs)</option>
                        <option value="Cuci Bed Cover" data-harga="50000">Cuci Bed Cover (50rb/pcs)</option>
                        <option value="Cuci Karpet" data-harga="100000">Cuci Karpet (100rb/pcs)</option>
                    </optgroup>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Berat (Kg) / Jumlah (Pcs)</label>
                        <input type="number" step="0.01" name="berat" id="berat" class="form-control" placeholder="0" required onkeyup="hitungHarga()" onchange="hitungHarga()">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Total Harga</label>
                        <input type="number" name="total_harga" id="total_harga" class="form-control" placeholder="0" required>
                        <small class="text-muted">Otomatis dihitung, bisa diedit.</small>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Dalam Proses">Dalam Proses</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Sudah Diambil">Sudah Diambil</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Tanggal Keluar (Estimasi)</label>
                <input type="date" name="tanggal_keluar" class="form-control">
            </div>

      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Data</button>
      </div>
      </form>
    </div>
  </div>
</div>

<script>
    function hitungHarga() {
        var hargaSatuan = $('#jenis_pakaian').find(':selected').data('harga');
        var berat = $('#berat').val();
        var total = berat * hargaSatuan;
        $('#total_harga').val(total);
    }
</script>