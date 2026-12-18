<?php
$p=$_GET['page'];

switch ($p) {
	case 'pengumuman': require_once 'pengumuman.php'; break;

	case 'kegiatan': require_once 'kegiatan.php'; break;

	case 'keuangan': require_once 'keuangan.php'; break;


	default:
		require_once 'dashboard.php';
		break;
}
