<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Edit User</h1>
        </div>
    </div>
    
    <section class="content">
        <div class="card col-md-8 shadow">
            <?php foreach($user as $u): ?>
            <?php echo form_open_multipart('pengguna/update'); ?>
                <input type="hidden" name="id_user" value="<?= $u->id_user; ?>">
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= $u->nama; ?>" required> <!-- Fixed: name='nama' -->
                    </div>
                    
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $u->username; ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Password (Kosongkan jika tidak diganti)</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="kasir" <?= ($u->role == 'kasir') ? 'selected' : ''; ?>>Kasir</option>
                            <option value="admin" <?= ($u->role == 'admin') ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                       <label>Ganti Foto</label>
                       <input type="file" name="foto" class="form-control">
                       <?php if($u->foto): ?>
                           <small>Current: <?= $u->foto; ?></small>
                       <?php endif; ?>
                    </div>

                </div>
                <div class="card-footer text-right">
                    <a href="<?= base_url('pengguna'); ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">Update User</button>
                </div>
            <?php echo form_close(); ?>
            <?php endforeach; ?>
        </div>
    </section>
</div>
