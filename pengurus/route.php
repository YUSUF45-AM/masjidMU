<?php
$p=$_GET['page'];

switch ($p) {
	case 'jamaah': require_once 'jamaah.php'; break;
	case 'tambah-jamaah': require_once 'form-jamaah.php'; break;

	case 'edit-jamaah':
		require_once 'form-jamaah.php';
		break;

	case 'hapus-jamaah':
		require_once 'del-jamaah.php';
		break;

	case 'kegiatan': require_once 'kegiatan.php'; break;
	case 'tambah-kegiatan': require_once 'form-kegiatan.php'; break;

	case 'edit-kegiatan':
		require_once 'form-kegiatan.php';
		break;

	case 'hapus-kegiatan':
		require_once 'del-kegiatan.php';
		break;

	case 'pengumuman': require_once 'pengumuman.php'; break;
	case 'tambah-pengumuman': require_once 'form-pengumuman.php'; break;

	case 'edit-pengumuman':
		require_once 'form-pengumuman.php';
		break;

	case 'hapus-pengumuman':
		require_once 'del-pengumuman.php';
		break;


	default:
		require_once 'dashboard.php';
		break;
}
