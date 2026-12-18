<?php
// mengambil koneksi
require_once 'config.php';

// membuat objek database
$db=new Database();

// menampilkan data dari tabel users
$data=$db->show("users");
foreach ($data as $d) {
	echo $d['user']."<br>";
}

// menambahkan data ke tabel users
$db->insert("users",[
	'user'=>'dosen2',
	'pass'=>md5('dosen2'),
	'role'=>'dosen'
]);


// mengedit data
$db->save("users",[
	'user'=>'dosen333'
],[
	'user'=>'dosen2'
]);


// menghapus data
$db->del("users",['user'=>'dosen333']);


// menjalankan SQL khusus
$db->sql("select * from users");

?>