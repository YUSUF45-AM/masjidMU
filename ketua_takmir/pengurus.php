<script>
function konfirmasi(id) {
  if(confirm("Apakah data akan dihapus?")==true){
    window.location.assign("./?page=hapus-pengurus&id="+id);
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
                <h1 class="mb-0 fs-3">Data Pengurus</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data Pengurus</li>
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
                    <h3 class="card-title">Daftar Data Pengurus</h3>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#">
                    <table>
                      <tr><td><a href="./?page=tambah-pengurus" class="btn btn-success btn-xs">Tambah</a></td>
                        <td><input type="text" name="tcari" class="form-control" placeholder="Cari nama pengurus" value="<?=$tcari?>"></td><td>
                          <input type="submit" name="ccari" value="Cari" class="btn btn-success">
                        </td></tr>
                    </table>
                    </form>

                    <div class="table-responsive mt-3">
                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Nama</th><th>Jabatan</th><th>Telepon</th><th>Opsi</th></tr>
                    <?php
                    if(empty($tcari)){
                      $data=$db->sql("select * from pengurus order by id");
                    }else{
                      $data=$db->sql("select * from pengurus where nama like '%$tcari%' order by id");
                    }
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      echo"<tr><td>$n</td><td>$d[nama]</td><td>$d[jabatan]</td><td>$d[telepon]</td><td>
                      <a href='./?page=edit-pengurus&id=$d[id]' class='btn btn-warning'>Edit</a> 
                      <a href='javascript:konfirmasi($d[id])' class='btn btn-danger'>Hapus</a></td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='5' align='center'>Tidak ditemukan data berdasarkan kata kunci <font color='red'>$tcari</font></td></tr>";
                    }else{
                      if(!empty($tcari)){
                      echo "<tr><td colspan='5' align='center'> Ditemukan <font color='green'>$n</font> data berdasarkan kata kunci <font color='green'>$tcari</font></td></tr>";
                      }else{
                        echo "<tr><td colspan='5' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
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
