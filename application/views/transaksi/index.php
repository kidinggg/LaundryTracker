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
                <h6 class="m-0 font-weight-bold text-primary">Riwayat Transaksi</h6>
                <a href="<?= base_url('transaksi/baru'); ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Transaksi Baru</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 5%">#</th>
                                <th>Invoice</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th>Petugas</th>
                                <th style="width: 10%">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($transaksi as $tr): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="font-weight-bold text-primary"><?= $tr->kode_invoice; ?></td>
                                <td><?= date('d M Y H:i', strtotime($tr->tgl)); ?></td>
                                <td><?= $tr->nama_pelanggan; ?></td>
                                <td>
                                    <?php 
                                        $cls = 'secondary';
                                        if($tr->status == 'baru') $cls = 'info';
                                        if($tr->status == 'proses') $cls = 'warning';
                                        if($tr->status == 'selesai') $cls = 'primary';
                                        if($tr->status == 'diambil') $cls = 'success';
                                    ?>
                                    <span class="badge bg-<?= $cls; ?>"><?= strtoupper($tr->status); ?></span>
                                </td>
                                <td>
                                    <?php if($tr->dibayar == 'dibayar'): ?>
                                        <span class="badge bg-success"><i class="fas fa-check-circle"></i> LUNAS</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><i class="fas fa-times-circle"></i> BELUM BAYAR</span>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?= $tr->nama_petugas; ?></small></td>
                                <td>
                                    <a href="<?= base_url('transaksi/detail/'.$tr->id_transaksi); ?>" class="btn btn-primary btn-sm btn-block"><i class="fas fa-eye"></i> Detail</a>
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
