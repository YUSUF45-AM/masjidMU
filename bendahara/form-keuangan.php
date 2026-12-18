<?php

$id=$_GET['id'];
$pesan="";
if(!empty($id)){
  $data=$db->get("keuangan",['id'=>$id]);
}

if($_POST['csimpan']){
  $ttanggal=$_POST['ttanggal'];
  $tjenis=$_POST['tjenis'];
  $tketerangan=$_POST['tketerangan'];
  $tjumlah=$_POST['tjumlah'];

  if(empty($id)){
    $hasil=$db->insert("keuangan",[
    'tanggal'=>$ttanggal,
    'jenis'=>$tjenis,
    'keterangan'=>$tketerangan,
    'jumlah'=>$tjumlah
    ]);
  }else{
    $hasil=$db->save("keuangan",[
      'tanggal'=>$ttanggal,
      'jenis'=>$tjenis,
      'keterangan'=>$tketerangan,
      'jumlah'=>$tjumlah
    ],['id'=>$id]);
  }

  if($hasil==1){
    echo "<script>window.location.assign('./?page=keuangan');</script>";
  }else{
    $pesan="Data gagal disimpan. Periksa kembali isian Anda.";
    if(!empty($id)){
      $pesan=$pesan." Tanda petik (') belum bisa dipakai saat mengubah data.";
    }
    $data['tanggal']=$ttanggal;
    $data['jenis']=$tjenis;
    $data['keterangan']=$tketerangan;
    $data['jumlah']=$tjumlah;
  }
}
?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"><?php if(empty($id)){echo "Tambah Keuangan";}else{echo "Edit Keuangan";} ?></h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="./?page=keuangan">Data Keuangan</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php if(empty($id)){echo "Tambah Keuangan";}else{echo "Edit Keuangan";} ?></li>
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
                    <h3 class="card-title">Form Keuangan</h3>
                  </div>
                  <div class="card-body">
                    <?php
                    if(!empty($pesan)){
                      echo "<div class='alert alert-danger py-2'>$pesan</div>";
                    }
                    ?>
                    <form method="post" action="#">
                      <table class="w-100">
                        <tr><td class="py-2" style="width:200px">Tanggal</td><td class="py-2">
                          <input type="date" name="ttanggal" class="form-control" required value="<?php if(empty($data['tanggal'])){echo date('Y-m-d');}else{echo $data['tanggal'];} ?>">
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Jenis</td><td class="py-2">
                          <select name="tjenis" class="form-control" required>
                            <option value="pemasukan" <?php if($data['jenis']=="pemasukan"){echo "selected";} ?>>Pemasukan</option>
                            <option value="pengeluaran" <?php if($data['jenis']=="pengeluaran"){echo "selected";} ?>>Pengeluaran</option>
                          </select>
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Keterangan</td><td class="py-2">
                          <input type="text" name="tketerangan" class="form-control" required maxlength="100" value="<?=$data['keterangan']?>">
                        </td></tr>
                        <tr><td class="py-2" style="width:200px">Jumlah (Rp)</td><td class="py-2">
                          <input type="number" name="tjumlah" class="form-control" required min="1" value="<?=$data['jumlah']?>">
                        </td></tr>
                        <tr><td></td><td class="py-2">
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          <a href="./?page=keuangan" class="btn btn-secondary">Batal</a>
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
