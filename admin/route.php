<?php
$p=$_GET['page'];

switch ($p) {
	case 'akun': require_once 'akun.php'; break;
	case 'tambah-akun': require_once 'form-akun.php'; break;

	case 'edit-akun':
		require_once 'form-akun.php';
		break;

	case 'hapus-akun':
		require_once 'del-akun.php';
		break;



	default:
		require_once 'dashboard.php';
		break;
}
