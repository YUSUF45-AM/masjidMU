<script>
function konfirmasi(id) {
  if(confirm("Apakah data akan dihapus?")==true){
    window.location.assign("./?page=hapus-akun&id="+id);
  }
}
</script>

<?php
$tcari=$_POST['tcari'];
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Kelola Akun</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kelola Akun</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Daftar Akun Pengguna</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <form method="post" action="#">
                    <table>
                      <tr><td><a href="./?page=tambah-akun" class="btn btn-success btn-xs">Tambah</a></td>
                        <td><input type="text" name="tcari" class="form-control" placeholder="Cari username" value="<?=$tcari?>"></td><td>
                          <input type="submit" name="ccari" value="Cari" class="btn btn-success">
                        </td></tr>
                    </table>
                    </form>

                    <div class="table-responsive mt-3">
                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Username</th><th>Role</th><th>Opsi</th></tr>
                    <?php
                    if(empty($tcari)){
                      $data=$db->show("users");
                    }else{
                      $data=$db->sql("select * from users where user like '%$tcari%'");
                    }
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      echo"<tr><td>$n</td><td>$d[user]</td><td>$d[role]</td><td>
                      <a href='./?page=edit-akun&id=$d[id]' class='btn btn-warning'>Edit</a>
                      <a href='javascript:konfirmasi($d[id])' class='btn btn-danger'>Hapus</a></td></tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='4' align='center'>Tidak ditemukan data berdasarkan kata kunci <font color='red'>$tcari</font></td></tr>";
                    }else{
                      if(!empty($tcari)){
                      echo "<tr><td colspan='4' align='center'> Ditemukan <font color='green'>$n</font> data berdasarkan kata kunci <font color='green'>$tcari</font></td></tr>";
                      }else{
                        echo "<tr><td colspan='4' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
                      }
                    }

                    ?>
                  </table>
                  </div>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer"></div>
                  <!-- /.card-footer -->
                </div>
                <!--end::Card-->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
