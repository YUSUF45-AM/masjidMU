<?php

$id=$_GET['id'];
$pesan="";
if(!empty($id)){
  $data=$db->get("users",['id'=>$id]);
}

if($_POST['csimpan']){
  $tuser=$_POST['tuser'];
  $tpass=$_POST['tpass'];
  $trole=$_POST['trole'];

  if(empty($id)){
    if($db->countWhere("users",['user'=>$tuser])>0){
      $pesan="Username <b>$tuser</b> sudah dipakai, silakan pilih username lain.";
    }else{
      $hasil=$db->insert("users",[
      'user'=>$tuser,
      'pass'=>md5($tpass),
      'role'=>$trole
      ]);
    }
  }else{
    if($tuser!=$data['user'] && $db->countWhere("users",['user'=>$tuser])>0){
      $pesan="Username <b>$tuser</b> sudah dipakai, silakan pilih username lain.";
    }elseif($data['user']==$_SESSION['user'] && $trole!="admin"){
      $pesan="Role akun yang sedang dipakai tidak boleh diubah dari admin.";
    }else{
      if(empty($tpass)){
        $hasil=$db->save("users",[
        'user'=>$tuser,
        'role'=>$trole
        ],['id'=>$id]);
      }else{
        $hasil=$db->save("users",[
        'user'=>$tuser,
        'pass'=>md5($tpass),
        'role'=>$trole
        ],['id'=>$id]);
      }
    }
  }

  if($hasil==1){
    echo "<script>window.location.assign('./?page=akun');</script>";
  }elseif(empty($pesan)){
    $pesan="Data gagal disimpan. Periksa kembali isian Anda.";
  }

  // jika gagal, isi form tetap seperti yang diketik
  $data['user']=$tuser;
  $data['role']=$trole;
}
?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"><?php if(empty($id)){echo "Tambah Akun";}else{echo "Edit Akun";} ?></h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="./?page=akun">Kelola Akun</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php if(empty($id)){echo "Tambah Akun";}else{echo "Edit Akun";} ?></li>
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
                    <h3 class="card-title">Form Akun</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <?php
                    if(!empty($pesan)){
                      echo "<div class='alert alert-danger py-2'>$pesan</div>";
                    }
                    ?>
                    <form method="post" action="#">
                      <table class="w-100">
                        <tr><td class="py-2" style="width:200px">Username</td><td class="py-2">
          <input type="text" name="tuser" class="form-control" required maxlength="20" value="<?=$data['user']?>">
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Password</td><td class="py-2">
          <input type="password" name="tpass" class="form-control" <?php if(empty($id)){echo "required";} ?>>
          <?php if(!empty($id)){echo "<small class='text-muted'>Kosongkan jika tidak ingin mengganti password.</small>";} ?>
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Role</td><td class="py-2">
                          <select name="trole" class="form-control" required>
                            <option value="admin" <?php if($data['role']=="admin"){echo "selected";} ?>>Admin</option>
                            <option value="ketua_takmir" <?php if($data['role']=="ketua_takmir"){echo "selected";} ?>>Ketua Takmir</option>
                            <option value="bendahara" <?php if($data['role']=="bendahara"){echo "selected";} ?>>Bendahara</option>
                            <option value="pengurus" <?php if($data['role']=="pengurus"){echo "selected";} ?>>Pengurus</option>
                            <option value="jamaah" <?php if($data['role']=="jamaah"){echo "selected";} ?>>Jamaah</option>
                          </select>
                        </td></tr>
                        <tr><td></td><td class="py-2">
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          <a href="./?page=akun" class="btn btn-secondary">Batal</a>
                        </td></tr>
                      </table>
                    </form>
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
