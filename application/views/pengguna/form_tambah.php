<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Tambah User Baru</h1>
        </div>
    </div>
    
    <section class="content">
        <div class="card col-md-8 shadow">
            <?php echo form_open_multipart('pengguna/tambah'); ?>
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required> <!-- Fixed: name='nama' -->
                    </div>
                    
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                        <?php echo form_error('username', '<small class="text-danger">', '</small>'); ?>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="kasir">Kasir</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                       <label>Foto Profil</label>
                       <input type="file" name="foto" class="form-control">
                    </div>

                </div>
                <div class="card-footer text-right">
                    <a href="<?= base_url('pengguna'); ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan User</button>
                </div>
            <?php echo form_close(); ?>
        </div>
    </section>
</div>
