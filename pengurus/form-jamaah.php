<?php

$id=$_GET['id'];
$pesan="";
if(!empty($id)){
  $data=$db->get("jamaah",['id'=>$id]);
}

if($_POST['csimpan']){
  $tnama=$_POST['tnama'];
  $talamat=$_POST['talamat'];
  $ttelepon=$_POST['ttelepon'];

  if(empty($id)){
    $hasil=$db->insert("jamaah",[
    'nama'=>$tnama,
    'alamat'=>$talamat,
    'telepon'=>$ttelepon
    ]);
  }else{
    $hasil=$db->save("jamaah",[
      'nama'=>$tnama,
      'alamat'=>$talamat,
      'telepon'=>$ttelepon
    ],['id'=>$id]);
  }

  if($hasil==1){
    echo "<script>window.location.assign('./?page=jamaah');</script>";
  }else{
    $pesan="Data gagal disimpan. Periksa kembali isian Anda.";
    if(!empty($id)){
      $pesan=$pesan." Tanda petik (') belum bisa dipakai saat mengubah data.";
    }
    $data['nama']=$tnama;
    $data['alamat']=$talamat;
    $data['telepon']=$ttelepon;
  }
}
?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"><?php if(empty($id)){echo "Tambah Jamaah";}else{echo "Edit Jamaah";} ?></h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="./?page=jamaah">Data Jamaah</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php if(empty($id)){echo "Tambah Jamaah";}else{echo "Edit Jamaah";} ?></li>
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
                    <h3 class="card-title">Form Jamaah</h3>
                  </div>
                  <div class="card-body">
                    <?php
                    if(!empty($pesan)){
                      echo "<div class='alert alert-danger py-2'>$pesan</div>";
                    }
                    ?>
                    <form method="post" action="#">
                      <table class="w-100">
                        <tr><td class="py-2" style="width:200px">Nama Jamaah</td><td class="py-2">
                          <input type="text" name="tnama" class="form-control" required maxlength="50" value="<?=$data['nama']?>">
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Alamat</td><td class="py-2">
                          <input type="text" name="talamat" class="form-control" required maxlength="100" value="<?=$data['alamat']?>">
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Telepon</td><td class="py-2">
                          <input type="text" name="ttelepon" class="form-control" required maxlength="15" value="<?=$data['telepon']?>">
                        </td></tr>
                        <tr><td></td><td class="py-2">
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          <a href="./?page=jamaah" class="btn btn-secondary">Batal</a>
                        </td></tr>
                      </table>
                    </form>
                  </div>
                  <div class="card-footer"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>
