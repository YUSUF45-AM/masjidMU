<?php
$p=$_GET['page'];

switch ($p) {
	case 'keuangan': require_once 'keuangan.php'; break;
	case 'tambah-keuangan': require_once 'form-keuangan.php'; break;

	case 'edit-keuangan':
		require_once 'form-keuangan.php';
		break;

	case 'hapus-keuangan':
		require_once 'del-keuangan.php';
		break;


	default:
		require_once 'dashboard.php';
		break;
}
