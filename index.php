<?php
session_start();
error_reporting(0);
$pesan="";
if(isset($_SESSION['login'])){
  if(isset($_SESSION['admin'])){
    header("location: ./admin");
  }elseif (isset($_SESSION['ketua_takmir'])) {
    header("location: ./ketua_takmir");
  }elseif (isset($_SESSION['bendahara'])) {
    header("location: ./bendahara");
  }elseif (isset($_SESSION['pengurus'])) {
    header("location: ./pengurus");
  }elseif (isset($_SESSION['jamaah'])) {
    header("location: ./jamaah");
  }
}else{
  require_once 'config.php';
  $db=new Database();

  if($_POST['clogin']){
    $user=$_POST['tuser'];
    $pass=md5($_POST['tpass']);

    $ada=$db->countWhere("users",['user'=>$user,'pass'=>$pass]);
    if($ada>0){
      $data=$db->get("users",['user'=>$user]);
      $role=$data['role'];

      $_SESSION['login']=true;
      $_SESSION['user']=$user;

      if($role=="admin"){
        $_SESSION['admin']=true;
        header("location: ./admin");
      }elseif($role=="ketua_takmir"){
        $_SESSION['ketua_takmir']=true;
        header("location: ./ketua_takmir");
      }elseif($role=="bendahara"){
        $_SESSION['bendahara']=true;
        header("location: ./bendahara");
      }elseif($role=="pengurus"){
        $_SESSION['pengurus']=true;
        header("location: ./pengurus");
      }elseif($role=="jamaah"){
        $_SESSION['jamaah']=true;
        header("location: ./jamaah");
      }
    }else{
      $pesan="Username atau password salah.";
    }
  }
}
?>

<!doctype html>
<html lang="id" data-bs-theme="light" data-lte-color-mode="off">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Login | Sistem Informasi Pengelolaan Masjid</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="assets/css/adminlte.css" />
    <link rel="stylesheet" href="assets/css/masjid.css" />
  </head>
  <body class="login-page bg-body-secondary">
    <main class="login-box">
      <h1 class="login-logo">
        <a href="./"><b>SIM Masjid</b>
          <small>Sistem Informasi Pengelolaan Masjid</small></a>
      </h1>
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Masukkan Username dan Password</p>

          <?php
          if(!empty($pesan)){
            echo "<div class='alert alert-danger py-2'>$pesan</div>";
          }
          ?>

          <form action="#" method="post">
            <label class="visually-hidden" for="loginEmail">Username</label>
            <div class="input-group mb-3">
              <input id="loginEmail" name="tuser" type="text" class="form-control" placeholder="Username" required />
              <div class="input-group-text">
                <span class="bi bi-person"></span>
              </div>
            </div>
            <label class="visually-hidden" for="loginPassword">Password</label>
            <div class="input-group mb-3">
              <input
                name="tpass"
                id="loginPassword"
                type="password"
                class="form-control"
                placeholder="Password"
                required
              />
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            <div class="d-grid gap-2">
              <input type="submit" class="btn btn-primary" value="Masuk" name="clogin">
            </div>
          </form>
        </div>
      </div>
    </main>

    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="assets/js/adminlte.js"></script>
  </body>
</html>
