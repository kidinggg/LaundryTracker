<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Transaksi Baru (POS)</h1>
        </div>
    </div>

    <section class="content">
        <div class="row">
            <!-- LEFT COLUMN: PACKAGES GRID -->
            <div class="col-lg-7">
                <div class="card shadow mb-4 h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-cubes"></i> Pilih Paket Laundry</h6>
                    </div>
                    <div class="card-body" style="background-color: #f8f9fc;">
                        <form action="<?= base_url('transaksi/add_to_cart'); ?>" method="post" id="form-paket">
                            <input type="hidden" name="id_paket" id="id_paket">
                            <input type="hidden" name="nama_paket" id="nama_paket">
                            <input type="hidden" name="harga" id="harga_paket">
                            
                            <!-- Packages Grid -->
                            <div class="row">
                                <?php foreach($paket as $p): ?>
                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="card border-left-primary shadow-sm h-100 package-card" style="cursor: pointer; transition: transform 0.2s;"
                                         onclick="selectPackage(<?= $p->id_paket; ?>, '<?= $p->nama_paket; ?>', <?= $p->harga; ?>)">
                                        <div class="card-body p-3">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                <?= ucfirst(str_replace('_', ' ', $p->jenis)); ?>
                                            </div>
                                            <div class="h6 mb-0 font-weight-bold text-gray-800"><?= $p->nama_paket; ?></div>
                                            <div class="mt-2 text-success font-weight-bold">
                                                Rp <?= number_format($p->harga, 0, ',', '.'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <!-- Qty Input Area -->
                            <div id="qty-input-area" class="mt-3 p-3 bg-white border rounded shadow-sm" style="display:none;">
                                <h5 id="selected-pkg-name" class="font-weight-bold text-primary"></h5>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Jumlah</label>
                                    <div class="col-sm-9">
                                        <input type="number" name="qty" id="qty" class="form-control form-control-lg" value="1" min="0.1" step="0.1" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Catatan</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="keterangan" class="form-control" placeholder="Optional...">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success btn-lg btn-block"><i class="fas fa-cart-plus"></i> Tambahkan</button>
                                <button type="button" class="btn btn-secondary btn-block" onclick="$('#qty-input-area').slideUp()">Batal</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: CART & CHECKOUT -->
            <div class="col-lg-5">
                <!-- Cart -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-white border-bottom-warning">
                        <h6 class="m-0 font-weight-bold text-warning"><i class="fas fa-shopping-cart"></i> Keranjang</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($this->cart->total_items() == 0): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">Keranjang kosong.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($this->cart->contents() as $items): ?>
                                        <tr>
                                            <td>
                                                <div class="font-weight-bold"><?= $items['name']; ?></div>
                                                <small class="text-muted"><?= isset($items['keterangan']) ? $items['keterangan'] : ''; ?></small>
                                            </td>
                                            <td><?= $items['qty']; ?></td>
                                            <td><?= number_format($items['subtotal'], 0, ',', '.'); ?></td>
                                            <td>
                                                <a href="<?= base_url('transaksi/remove_cart/'.$items['rowid']); ?>" class="text-danger"><i class="fas fa-times"></i></a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                                <?php if($this->cart->total_items() > 0): ?>
                                <tfoot class="bg-light font-weight-bold">
                                    <tr>
                                        <td colspan="2" class="text-right">Total:</td>
                                        <td colspan="2" class="text-primary">Rp <?= number_format($this->cart->total(), 0, ',', '.'); ?></td>
                                    </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Checkout Form -->
                <div class="card shadow">
                    <div class="card-header py-3 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-cash-register"></i> Checkout</h6>
                    </div>
                    <form action="<?= base_url('transaksi/simpan'); ?>" method="post">
                        <div class="card-body">
                            <input type="hidden" name="kode_invoice" value="<?= $kode_invoice; ?>">
                            
                            <div class="form-group mb-2">
                                <label class="font-weight-bold">Pelanggan</label>
                                <select name="id_pelanggan" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <?php foreach($pelanggan as $pl): ?>
                                    <option value="<?= $pl->id_pelanggan; ?>"><?= $pl->nama; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group mb-2">
                                <label class="font-weight-bold">Metode Pembayaran</label>
                                <select name="metode_bayar" class="form-control font-weight-bold text-primary" required>
                                    <option value="tunai">TUNAI (Cash)</option>
                                    <option value="qris">QRIS / TRANSFER</option>
                                </select>
                                <small class="text-muted">Pilih "QRIS" untuk masuk laporan Non-Tunai.</small>
                            </div>

                            <div class="form-group mb-2">
                                <label>Deadline</label>
                                <input type="datetime-local" name="batas_waktu" class="form-control" 
                                       value="<?= date('Y-m-d\TH:i', strtotime('+2 days')); ?>" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-6">
                                    <label>Biaya Tambahan</label>
                                    <input type="number" name="biaya_tambahan" class="form-control" value="0">
                                </div>
                                <div class="col-6">
                                    <label>Diskon</label>
                                    <input type="number" name="diskon" class="form-control" value="0">
                                </div>
                            </div>
                        </div>
                         <div class="card-footer">
                            <?php if($this->cart->total_items() > 0): ?>
                             <button type="submit" class="btn btn-primary btn-lg btn-block shadow-lg">
                                 PROSES SEKARANG
                             </button>
                             <?php else: ?>
                             <button type="button" class="btn btn-secondary btn-block" disabled>Keranjang Kosong</button>
                             <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    function selectPackage(id, nama, harga) {
        $('#id_paket').val(id);
        $('#nama_paket').val(nama);
        $('#harga_paket').val(harga);
        $('#selected-pkg-name').text(nama);
        $('#qty-input-area').hide().slideDown();
        $('#qty').focus();
    }
</script>
