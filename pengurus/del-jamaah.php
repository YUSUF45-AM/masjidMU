<?php

$id=$_GET['id'];

if(!empty($id)){

	$db->del("jamaah",['id'=>$id]);
	echo"<script>window.location.assign('./?page=jamaah');</script>";
}

?>
