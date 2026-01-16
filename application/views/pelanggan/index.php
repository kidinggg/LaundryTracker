<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Data Pelanggan</h1>
        </div>
    </div>
    
    <section class="content">
        <a href="<?= base_url('pelanggan/tambah'); ?>" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Tambah Pelanggan</a>

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>NO</th>
                            <th>NAMA</th>
                            <th>ALAMAT</th>
                            <th>TELEPON</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no=1;
                        foreach($pelanggan as $p): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $p->nama; ?></td>
                            <td><?= $p->alamat; ?></td>
                            <td><?= $p->telp; ?></td>
                            <td>
                                <a href="<?= base_url('pelanggan/edit/'.$p->id_pelanggan); ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                <a href="<?= base_url('pelanggan/hapus/'.$p->id_pelanggan); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
