<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"><?= $judul; ?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Paket Laundry</h6>
                <a href="<?= base_url('paket/tambah'); ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Paket</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 5%">#</th>
                                <th>Nama Paket</th>
                                <th>Jenis</th>
                                <th>Harga</th>
                                <th style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($paket as $p): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><span class="font-weight-bold text-dark"><?= $p->nama_paket; ?></span></td>
                                <td>
                                    <?php 
                                        $badge = 'secondary';
                                        if($p->jenis == 'kiloan') $badge = 'info';
                                        if($p->jenis == 'satuan') $badge = 'primary';
                                        if($p->jenis == 'bed_cover') $badge = 'warning';
                                    ?>
                                    <span class="badge bg-<?= $badge; ?>"><?= ucfirst(str_replace('_', ' ', $p->jenis)); ?></span>
                                </td>
                                <td>Rp. <?= number_format($p->harga, 0, ',', '.'); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?= base_url('paket/edit/'.$p->id_paket); ?>" class="btn btn-warning btn-sm text-white" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="<?= base_url('paket/hapus/'.$p->id_paket); ?>" class="btn btn-danger btn-sm delete-btn" title="Hapus"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
