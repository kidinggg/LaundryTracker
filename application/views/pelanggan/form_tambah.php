<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Tambah Pelanggan</h1>
        </div>
    </div>
    
    <section class="content">
        <div class="card col-md-8 shadow">
            <form action="<?= base_url('pelanggan/tambah'); ?>" method="post">
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>No. Telepon / WA</label>
                        <input type="text" name="telp" class="form-control" required>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <a href="<?= base_url('pelanggan'); ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </section>
</div>
