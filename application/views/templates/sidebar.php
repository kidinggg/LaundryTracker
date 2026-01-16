<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
      <span class="brand-text font-weight-light pl-3">LaundryTracker</span>
    </a>

    <div class="sidebar">
      
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?= base_url('assets/dist/img/user2-160x160.jpg') ?>" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">
            <?= $this->session->userdata('nama_user'); ?>
          </a>
          <span class="badge badge-success">
            <?= ucfirst($this->session->userdata('role')); ?>
          </span>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
          <li class="nav-item">
            <a href="<?= base_url('dashboard') ?>" class="nav-link <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-user-circle"></i>
              <p>Profil Saya</p>
            </a>
          </li>

          <li class="nav-header">TRANSAKSI</li>

          <li class="nav-item">
            <a href="<?= base_url('laundry') ?>" class="nav-link <?= ($this->uri->segment(1) == 'laundry') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tshirt"></i>
              <p>Data Laundry</p>
            </a>
          </li>

          <?php if($this->session->userdata('role') == 'admin') { ?>
              <li class="nav-header">PENGATURAN</li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-users-cog"></i>
                  <p>Manajemen User</p>
                </a>
              </li>
          <?php } ?>

          <li class="nav-header">SYSTEM</li>

          <li class="nav-item">
            <a href="<?= base_url('auth/logout') ?>" class="nav-link bg-danger" onclick="return confirm('Yakin ingin keluar?')">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>

        </ul>
      </nav>
      </div>
    </aside>