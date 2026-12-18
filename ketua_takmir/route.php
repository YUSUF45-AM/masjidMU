<?php
$p=$_GET['page'];

switch ($p) {
	case 'keuangan': require_once 'keuangan.php'; break;

	case 'pengurus': require_once 'pengurus.php'; break;
	case 'tambah-pengurus': require_once 'form-pengurus.php'; break;

	case 'edit-pengurus':
		require_once 'form-pengurus.php';
		break;

	case 'hapus-pengurus':
		require_once 'del-pengurus.php';
		break;

	case 'kegiatan': require_once 'kegiatan.php'; break;

	case 'pengumuman': require_once 'pengumuman.php'; break;


	default:
		require_once 'dashboard.php';
		break;
}
