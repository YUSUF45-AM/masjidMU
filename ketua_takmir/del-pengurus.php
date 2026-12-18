<?php

$id=$_GET['id'];

if(!empty($id)){

	$db->del("pengurus",['id'=>$id]);
	echo"<script>window.location.assign('./?page=pengurus');</script>";
}

?>
