<?php

$id=$_GET['id'];
$pesan="";
if(!empty($id)){
  $data=$db->get("kegiatan",['id'=>$id]);
}

if($_POST['csimpan']){
  $tjudul=$_POST['tjudul'];
  $ttanggal=$_POST['ttanggal'];
  $ttempat=$_POST['ttempat'];
  $tketerangan=$_POST['tketerangan'];

  if(empty($id)){
    $hasil=$db->insert("kegiatan",[
    'judul'=>$tjudul,
    'tanggal'=>$ttanggal,
    'tempat'=>$ttempat,
    'keterangan'=>$tketerangan
    ]);
  }else{
    $hasil=$db->save("kegiatan",[
      'judul'=>$tjudul,
      'tanggal'=>$ttanggal,
      'tempat'=>$ttempat,
      'keterangan'=>$tketerangan
    ],['id'=>$id]);
  }

  if($hasil==1){
    echo "<script>window.location.assign('./?page=kegiatan');</script>";
  }else{
    $pesan="Data gagal disimpan. Periksa kembali isian Anda.";
    if(!empty($id)){
      $pesan=$pesan." Tanda petik (') belum bisa dipakai saat mengubah data.";
    }
    $data['judul']=$tjudul;
    $data['tanggal']=$ttanggal;
    $data['tempat']=$ttempat;
    $data['keterangan']=$tketerangan;
  }
}
?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"><?php if(empty($id)){echo "Tambah Kegiatan";}else{echo "Edit Kegiatan";} ?></h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="./?page=kegiatan">Jadwal Kegiatan</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php if(empty($id)){echo "Tambah Kegiatan";}else{echo "Edit Kegiatan";} ?></li>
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
                    <h3 class="card-title">Form Kegiatan</h3>
                  </div>
                  <div class="card-body">
                    <?php
                    if(!empty($pesan)){
                      echo "<div class='alert alert-danger py-2'>$pesan</div>";
                    }
                    ?>
                    <form method="post" action="#">
                      <table class="w-100">
                        <tr><td class="py-2" style="width:200px">Judul Kegiatan</td><td class="py-2">
                          <input type="text" name="tjudul" class="form-control" required maxlength="50" value="<?=$data['judul']?>">
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Tanggal</td><td class="py-2">
                          <input type="date" name="ttanggal" class="form-control" required value="<?php if(empty($data['tanggal'])){echo date('Y-m-d');}else{echo $data['tanggal'];} ?>">
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Tempat</td><td class="py-2">
                          <input type="text" name="ttempat" class="form-control" required maxlength="50" value="<?=$data['tempat']?>">
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Keterangan</td><td class="py-2">
                          <textarea class="form-control" name="tketerangan" required maxlength="255" rows="3"><?=$data['keterangan'];?></textarea>
                        </td></tr>
                        <tr><td></td><td class="py-2">
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          <a href="./?page=kegiatan" class="btn btn-secondary">Batal</a>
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
