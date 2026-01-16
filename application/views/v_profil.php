<div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Profil Saya</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Profil Saya</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash'); ?>"></div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card card-primary card-outline shadow">
                    <div class="card-body box-profile">
                        
                        <div class="row">
                            <div class="col-md-4 text-center border-right">
                                <div class="mt-4">
                                    <img class="profile-user-img img-fluid img-circle"
                                         src="<?= base_url('assets/dist/img/') . $user['image']; ?>"
                                         alt="User profile picture"
                                         style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #adb5bd;">
                                </div>
                                
                                <h3 class="profile-username text-center mt-3"><?= $user['nama_user']; ?></h3>
                                <p class="text-muted text-center">@<?= $user['username']; ?></p>
                                
                                <div class="text-center mb-3">
                                    <span class="badge badge-primary px-3 py-1"><?= ucfirst($user['role']); ?></span>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="p-3">
                                    <strong><i class="fas fa-phone mr-1"></i> No. Telepon</strong>
                                    <p class="text-muted">
                                        <?= $user['no_telpon'] ? $user['no_telpon'] : '<i class="text-muted small">(Belum diisi)</i>'; ?>
                                    </p>
                                    <hr>

                                    <strong><i class="fas fa-map-marker-alt mr-1"></i> Alamat</strong>
                                    <p class="text-muted">
                                        <?= $user['alamat'] ? $user['alamat'] : '<i class="text-muted small">(Belum diisi)</i>'; ?>
                                    </p>
                                    <hr>

                                    <strong><i class="far fa-calendar-alt mr-1"></i> Terdaftar Sejak</strong>
                                    <p class="text-muted">
                                        <?= date('d F Y', $user['date_created']); ?>
                                    </p>
                                    
                                    <div class="mt-4 text-right">
                                        <a href="<?= base_url('profil/ubahpassword') ?>" class="btn btn-outline-danger mr-2">
                                            <i class="fas fa-key"></i> Ganti Password
                                        </a>
                                        <a href="<?= base_url('profil/edit') ?>" class="btn btn-primary">
                                            <i class="fas fa-user-edit"></i> Edit Profil
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    </div>
                </div>
        </div>
    </section>
</div>