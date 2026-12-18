<?php

$id=$_GET['id'];

if(!empty($id)){
	$data=$db->get("users",['id'=>$id]);

	if($data['user']==$_SESSION['user']){
		echo"<script>alert('Akun yang sedang dipakai tidak boleh dihapus.');window.location.assign('./?page=akun');</script>";
	}else{
		$db->del("users",['id'=>$id]);
		echo"<script>window.location.assign('./?page=akun');</script>";
	}
}

?>
