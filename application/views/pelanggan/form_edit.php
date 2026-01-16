<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Edit Pelanggan</h1>
        </div>
    </div>
    
    <section class="content">
        <div class="card col-md-8 shadow">
            <?php foreach($pelanggan as $p): ?>
            <form action="<?= base_url('pelanggan/update'); ?>" method="post">
                <input type="hidden" name="id_pelanggan" value="<?= $p->id_pelanggan; ?>">
                <div class="card-body">
                    
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= $p->nama; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" required><?= $p->alamat; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>No. Telepon / WA</label>
                        <input type="text" name="telp" class="form-control" value="<?= $p->telp; ?>" required>
                    </div>

                </div>
                <div class="card-footer text-right">
                    <a href="<?= base_url('pelanggan'); ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">Update</button>
                </div>
            </form>
            <?php endforeach; ?>
        </div>
    </section>
</div>
