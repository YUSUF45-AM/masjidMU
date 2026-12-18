<?php

$id=$_GET['id'];

if(!empty($id)){

	$db->del("kegiatan",['id'=>$id]);
	echo"<script>window.location.assign('./?page=kegiatan');</script>";
}

?>
