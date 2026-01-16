<div class="login-box">
  <div class="login-logo">
    <a href="<?= base_url() ?>"><b>Laundry</b>Tracker</a>
  </div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Silakan Login untuk Masuk</p>

      <form action="<?= base_url('auth/proses_login') ?>" method="post">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            </div>
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
          </div>
      </form>

      <p class="mb-0" style="margin-top: 15px;">
        <a href="<?= base_url('auth/registration') ?>" class="text-center">Belum punya akun? Daftar Akun Baru</a>
      </p>

    </div>
    </div>
</div>