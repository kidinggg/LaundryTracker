<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Detail Transaksi</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="card shadow-lg">
                        <div class="card-header bg-primary text-white">
                             <h3 class="card-title"><i class="fas fa-file-invoice"></i> Invoice #<?= $tr->kode_invoice; ?></h3>
                             <div class="card-tools">
                                 <button type="button" class="btn btn-tool" onclick="window.print()"><i class="fas fa-print text-white"></i></button>
                             </div>
                        </div>
                        <div class="card-body p-5">
                            <!-- Info Row -->
                            <div class="row invoice-info mb-4">
                                <div class="col-sm-4 invoice-col">
                                    <h5 class="text-primary font-weight-bold"><?= $setting->nama_aplikasi; ?></h5>
                                    <address>
                                        <?= nl2br($setting->alamat); ?><br>
                                        Phone: <?= $setting->no_telp; ?>
                                    </address>
                                </div>
                                <div class="col-sm-4 invoice-col">
                                    To:
                                    <address>
                                        <strong><?= $tr->nama_pelanggan; ?></strong><br>
                                        (Customer ID: <?= $tr->id_pelanggan; ?>)<br>
                                        Kasir: <?= $tr->nama_petugas; ?>
                                    </address>
                                </div>
                                <div class="col-sm-4 invoice-col">
                                    <b>Invoice #<?= $tr->kode_invoice; ?></b><br>
                                    <br>
                                    <b>Tgl Terima:</b> <?= date('d/m/Y H:i', strtotime($tr->tgl)); ?><br>
                                    <b>Batas Waktu:</b> <?= date('d/m/Y H:i', strtotime($tr->batas_waktu)); ?><br>
                                    <b>Status:</b> <span class="badge bg-secondary"><?= strtoupper($tr->status); ?></span><br>
                                </div>
                            </div>

                            <!-- Table Row -->
                            <div class="row">
                                <div class="col-12 table-responsive">
                                    <table class="table table-striped">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>Qty</th>
                                                <th>Paket Laundry</th>
                                                <th>Keterangan</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $grand_total = 0;
                                            foreach($detail as $d): 
                                                $grand_total += $d->total_harga;
                                            ?>
                                            <tr>
                                                <td><?= $d->qty; ?></td>
                                                <td><?= $d->nama_paket; ?></td>
                                                <td><?= $d->keterangan; ?></td>
                                                <td>Rp <?= number_format($d->total_harga, 0, ',', '.'); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- Payment Row -->
                            <div class="row mt-4">
                                <!-- Accepted Payments -->
                                <div class="col-md-6">
                                    <p class="lead">Metode Pembayaran: 
                                        <span class="badge bg-dark"><?= strtoupper($tr->metode_bayar); ?></span>
                                    </p>
                                    
                                    <?php if($tr->metode_bayar != 'tunai'): ?>
                                        <div class="alert alert-secondary text-sm">
                                            <b>Info Transfer:</b><br>
                                            <?= nl2br($setting->info_bank); ?>
                                        </div>
                                    <?php endif; ?>

                                    <p class="lead mt-3">Status Pembayaran:</p>
                                    <?php if($tr->dibayar == 'dibayar'): ?>
                                        <div class="alert alert-success"><i class="fas fa-check-circle"></i> LUNAS (<?= $tr->tgl_bayar; ?>)</div>
                                    <?php else: ?>
                                        <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> BELUM DIBAYAR</div>
                                        <a href="<?= base_url('transaksi/bayar/'.$tr->id_transaksi); ?>" class="btn btn-success"><i class="fas fa-money-bill-wave"></i> Bayar Sekarang</a>
                                    <?php endif; ?>
                                </div>
                                <!-- Totals -->
                                <div class="col-md-6">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tr>
                                                <th style="width:50%">Subtotal:</th>
                                                <td>Rp <?= number_format($grand_total, 0, ',', '.'); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Biaya Tambahan:</th>
                                                <td>Rp <?= number_format($tr->biaya_tambahan, 0, ',', '.'); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Diskon:</th>
                                                <td>Rp <?= number_format($tr->diskon, 0, ',', '.'); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Pajak:</th>
                                                <td>Rp <?= number_format($tr->pajak, 0, ',', '.'); ?></td>
                                            </tr>
                                            <tr class="bg-light">
                                                <th><h3>Total:</h3></th>
                                                <td><h3>Rp <?= number_format($grand_total + $tr->biaya_tambahan + $tr->pajak - $tr->diskon, 0, ',', '.'); ?></h3></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Print Button -->
                            <div class="row no-print mt-3">
                                <div class="col-12">
                                    <a href="#" onclick="window.print()" class="btn btn-default float-right"><i class="fas fa-print"></i> Print Invoice</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
