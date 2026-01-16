<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1><?= $judul; ?></h1>
        </div>
    </section>

    <section class="content">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Edit Paket</h3>
            </div>
            <form action="" method="post">
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Paket</label>
                        <input type="text" name="nama_paket" class="form-control" value="<?= $data_paket->nama_paket; ?>">
                        <small class="text-danger"><?= form_error('nama_paket'); ?></small>
                    </div>
                    <div class="form-group">
                        <label>Jenis</label>
                        <select name="jenis" class="form-control">
                            <?php 
                                $jenis = ['kiloan', 'selimut', 'bed_cover', 'kaos', 'lainnya'];
                                foreach($jenis as $j):
                            ?>
                                <option value="<?= $j; ?>" <?= ($j == $data_paket->jenis) ? 'selected' : ''; ?>>
                                    <?= ucfirst(str_replace('_', ' ', $j)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-danger"><?= form_error('jenis'); ?></small>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $data_paket->harga; ?>">
                        <small class="text-danger"><?= form_error('harga'); ?></small>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url('paket'); ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
</div>
