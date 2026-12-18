<script>
function konfirmasi(id) {
  if(confirm("Apakah data akan dihapus?")==true){
    window.location.assign("./?page=hapus-kegiatan&id="+id);
  }
}
</script>

<?php
$tcari=$_POST['tcari'];
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Jadwal Kegiatan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Jadwal Kegiatan</li>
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
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Daftar Jadwal Kegiatan</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#">
                    <table>
                      <tr><td><a href="./?page=tambah-kegiatan" class="btn btn-success btn-xs">Tambah</a></td>
                        <td><input type="text" name="tcari" class="form-control" placeholder="Cari judul kegiatan" value="<?=$tcari?>"></td><td>
                          <input type="submit" name="ccari" value="Cari" class="btn btn-success">
                        </td></tr>
                    </table>
                    </form>

                    <div class="table-responsive mt-3">
                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Judul</th><th>Tanggal</th><th>Tempat</th><th>Keterangan</th><th>Opsi</th></tr>
                    <?php
                    if(empty($tcari)){
                      $data=$db->sql("select * from kegiatan order by tanggal desc");
                    }else{
                      $data=$db->sql("select * from kegiatan where judul like '%$tcari%' order by tanggal desc");
                    }
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      echo"<tr><td>$n</td><td>$d[judul]</td><td>$d[tanggal]</td><td>$d[tempat]</td><td>$d[keterangan]</td><td>
                      <a href='./?page=edit-kegiatan&id=$d[id]' class='btn btn-warning'>Edit</a> 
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
