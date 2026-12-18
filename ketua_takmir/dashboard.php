<?php
$pemasukan=0;
$pengeluaran=0;
foreach ($db->show("keuangan") as $k) {
  if($k['jenis']=="pemasukan"){
    $pemasukan=$pemasukan+$k['jumlah'];
  }else{
    $pengeluaran=$pengeluaran+$k['jumlah'];
  }
}
$saldo=$pemasukan-$pengeluaran;
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Dashboard Ketua Takmir</h1>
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
              <div class="col-6 col-lg-4 mb-3">
                <div class="kotak-ringkas">
                  <div class="angka"><?="Rp ".$pemasukan?></div>
                  <div class="label">Total Pemasukan</div>
                </div>
              </div>
              <div class="col-6 col-lg-4 mb-3">
                <div class="kotak-ringkas">
                  <div class="angka"><?="Rp ".$pengeluaran?></div>
                  <div class="label">Total Pengeluaran</div>
                </div>
              </div>
              <div class="col-6 col-lg-4 mb-3">
                <div class="kotak-ringkas">
                  <div class="angka"><?="Rp ".$saldo?></div>
                  <div class="label">Saldo Kas</div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Pengumuman Terbaru</h3>
                  </div>
                  <div class="card-body">
                    <table class='table table-striped table-hover'>
                    <tr><th>Judul</th><th>Isi</th><th>Waktu</th></tr>
                    <?php
                    $data=$db->sql("select * from pengumuman order by waktu desc limit 3");
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      echo"<tr><td>$d[judul]</td><td>$d[isipengumuman]</td><td>$d[waktu]</td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='3' align='center'>Belum ada pengumuman.</td></tr>";
                    }
                    ?>
                    </table>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
        <!--end::App Content-->
      </main>
