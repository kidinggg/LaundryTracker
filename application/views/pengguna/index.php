<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Manajemen Pengguna</h1>
        </div>
    </div>
    
    <section class="content">
        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-plus"></i> Tambah User</button>
        <a href="<?= base_url('pengguna/tambah'); ?>" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Tambah User (Full)</a>

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>NO</th>
                            <th>NAMA</th>
                            <th>USERNAME</th>
                            <th>ROLE</th>
                            <th>FOTO</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no=1;
                        foreach($user as $u): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $u->nama; ?></td> <!-- Fixed: 'nama' -->
                            <td><?= $u->username; ?></td>
                            <td><span class="badge badge-info"><?= strtoupper($u->role); ?></span></td>
                            <td>
                                <?php if($u->foto): ?>
                                    <img src="<?= base_url('assets/img/profile/'.$u->foto); ?>" width="50">
                                <?php else: ?>
                                    No Img
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('pengguna/edit/'.$u->id_user); ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                <a href="<?= base_url('pengguna/hapus/'.$u->id_user); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
