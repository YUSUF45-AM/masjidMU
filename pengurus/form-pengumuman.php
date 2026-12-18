<?php

$id=$_GET['id'];
$pesan="";
if(!empty($id)){
  $data=$db->get("pengumuman",['id'=>$id]);
}

if($_POST['csimpan']){
  $tjudul=$_POST['tjudul'];
  $tisi=$_POST['tisi'];
  $waktu=date("Y-m-d H:i:s");

  if(empty($id)){
    $hasil=$db->insert("pengumuman",[
    'judul'=>$tjudul,
    'isipengumuman'=>$tisi,
    'waktu'=>$waktu
    ]);
  }else{
    $hasil=$db->save("pengumuman",[
      'judul'=>$tjudul,
      'isipengumuman'=>$tisi,
      'waktu'=>$waktu
    ],['id'=>$id]);
  }

  if($hasil==1){
    echo "<script>window.location.assign('./?page=pengumuman');</script>";
  }else{
    $pesan="Data gagal disimpan. Periksa kembali isian Anda.";
    if(!empty($id)){
      $pesan=$pesan." Tanda petik (') belum bisa dipakai saat mengubah data.";
    }
    $data['judul']=$tjudul;
    $data['isipengumuman']=$tisi;
  }
}
?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"><?php if(empty($id)){echo "Tambah Pengumuman";}else{echo "Edit Pengumuman";} ?></h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="./?page=pengumuman">Pengumuman</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php if(empty($id)){echo "Tambah Pengumuman";}else{echo "Edit Pengumuman";} ?></li>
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
                    <h3 class="card-title">Form Pengumuman</h3>
                  </div>
                  <div class="card-body">
                    <?php
                    if(!empty($pesan)){
                      echo "<div class='alert alert-danger py-2'>$pesan</div>";
                    }
                    ?>
                    <form method="post" action="#">
                      <table class="w-100">
                        <tr><td class="py-2" style="width:200px">Judul Pengumuman</td><td class="py-2">
                          <input type="text" name="tjudul" class="form-control" required maxlength="50" value="<?=$data['judul']?>">
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Isi Pengumuman</td><td class="py-2">
                          <textarea class="form-control" name="tisi" required maxlength="255" rows="3"><?=$data['isipengumuman'];?></textarea>
                        </td></tr>
                        <tr><td></td><td class="py-2">
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          <a href="./?page=pengumuman" class="btn btn-secondary">Batal</a>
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
