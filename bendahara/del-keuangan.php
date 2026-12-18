<?php

$id=$_GET['id'];

if(!empty($id)){

	$db->del("keuangan",['id'=>$id]);
	echo"<script>window.location.assign('./?page=keuangan');</script>";
}

?>
