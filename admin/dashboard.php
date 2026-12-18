<?php
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Dashboard Admin</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12 mb-3">
                <div class="sapaan">
                  Assalamu'alaikum, <b><?=$_SESSION['user']?></b>. Selamat datang di Sistem Informasi Pengelolaan Masjid.
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-6 col-lg-4 mb-3">
                <div class="kotak-ringkas">
                  <div class="angka"><?=count($db->show("users"))?></div>
                  <div class="label">Total Akun</div>
                </div>
              </div>
              <div class="col-6 col-lg-4 mb-3">
                <div class="kotak-ringkas">
                  <div class="angka"><?=count($db->show("jamaah"))?></div>
                  <div class="label">Jumlah Jamaah</div>
                </div>
              </div>
              <div class="col-6 col-lg-4 mb-3">
                <div class="kotak-ringkas">
                  <div class="angka"><?=count($db->show("pengurus"))?></div>
                  <div class="label">Jumlah Pengurus</div>
                </div>
              </div>
            </div>

          </div>
        </div>
        <!--end::App Content-->
      </main>
