<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Pengaturan Aplikasi</h1>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-cogs"></i> Konfigurasi Sistem</h6>
                    </div>
                    <form action="<?= base_url('pengaturan'); ?>" method="post">
                        <div class="card-body">
                            <div class="form-group">
                                <label>Nama Aplikasi / Laundry</label>
                                <input type="text" name="nama_aplikasi" class="form-control" value="<?= $setting->nama_aplikasi; ?>" required>
                                <small class="text-muted">Akan muncul di Header dan Invoice.</small>
                            </div>
                            
                            <div class="form-group">
                                <label>Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="3" required><?= $setting->alamat; ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Nomor Telepon / WhatsApp</label>
                                <input type="text" name="no_telp" class="form-control" value="<?= $setting->no_telp; ?>">
                            </div>

                            <div class="form-group">
                                <label>Info Bank / Catatan Footer Invoice</label>
                                <textarea name="info_bank" class="form-control" rows="3"><?= $setting->info_bank; ?></textarea>
                                <small class="text-muted">Contoh: 'BCA 12345 a.n Owner'. Muncul jika pembayaran QRIS/Transfer.</small>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-md-4">
               <div class="card shadow">
                   <div class="card-header bg-info text-white">
                       <h6 class="m-0">Info</h6>
                   </div>
                   <div class="card-body">
                       <p>Pengaturan ini bersifat global dan akan mempengaruhi seluruh tampilan aplikasi dan cetakan struk/invoice.</p>
                   </div>
               </div>
            </div>
        </div>
    </section>
</div>
