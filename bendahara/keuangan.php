<script>
function konfirmasi(id) {
  if(confirm("Apakah data akan dihapus?")==true){
    window.location.assign("./?page=hapus-keuangan&id="+id);
  }
}
</script>

<?php
$tcari=$_POST['tcari'];
if(empty($tcari)){
  $data=$db->sql("select * from keuangan order by tanggal desc, id desc");
}else{
  $data=$db->sql("select * from keuangan where keterangan like '%$tcari%' order by tanggal desc, id desc");
}
$pemasukan=0;
$pengeluaran=0;
foreach ($data as $d) {
  if($d['jenis']=="pemasukan"){
    $pemasukan=$pemasukan+$d['jumlah'];
  }else{
    $pengeluaran=$pengeluaran+$d['jumlah'];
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
                <h1 class="mb-0 fs-3">Data Keuangan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data Keuangan</li>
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
            <div class="row mb-3">
              <div class="col-12 col-md-4 mb-2">
                <div class="kotak-ringkas"><div class="angka">Rp <?=$pemasukan?></div><div class="label">Total Pemasukan</div></div>
              </div>
              <div class="col-12 col-md-4 mb-2">
                <div class="kotak-ringkas"><div class="angka">Rp <?=$pengeluaran?></div><div class="label">Total Pengeluaran</div></div>
              </div>
              <div class="col-12 col-md-4 mb-2">
                <div class="kotak-ringkas"><div class="angka">Rp <?=$saldo?></div><div class="label">Saldo Kas</div></div>
              </div>
              <div class="col-12"><small class="text-muted">Total dihitung dari data yang sedang ditampilkan.</small></div>
            </div>
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Daftar Data Keuangan</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#">
                    <table>
                      <tr><td><a href="./?page=tambah-keuangan" class="btn btn-success btn-xs">Tambah</a></td>
                        <td><input type="text" name="tcari" class="form-control" placeholder="Cari keterangan" value="<?=$tcari?>"></td><td>
                          <input type="submit" name="ccari" value="Cari" class="btn btn-success">
                        </td></tr>
                    </table>
                    </form>

                    <div class="table-responsive mt-3">
                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Jumlah</th><th>Opsi</th></tr>
                    <?php
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      echo"<tr><td>$n</td><td>$d[tanggal]</td><td>$d[jenis]</td><td>$d[keterangan]</td><td>Rp $d[jumlah]</td><td>
                      <a href='./?page=edit-keuangan&id=$d[id]' class='btn btn-warning'>Edit</a> 
                      <a href='javascript:konfirmasi($d[id])' class='btn btn-danger'>Hapus</a></td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='6' align='center'>Tidak ditemukan data berdasarkan kata kunci <font color='red'>$tcari</font></td></tr>";
                    }else{
                      if(!empty($tcari)){
                      echo "<tr><td colspan='6' align='center'> Ditemukan <font color='green'>$n</font> data berdasarkan kata kunci <font color='green'>$tcari</font></td></tr>";
                      }else{
                        echo "<tr><td colspan='6' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
                      }
                    }

                    ?>
                  </table>
                  </div>
                  </div>
                  <div class="card-footer"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>
