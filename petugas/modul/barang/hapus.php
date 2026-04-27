<?php
include "sesi_petugas.php";
if(isset($_GET['posisi_库位'])){
	include "../koneksi.php";
	$id=$_GET['posisi_库位'];
	
		$sql1   = "DELETE FROM tb_barang WHERE posisi_库位= '$id'";
	
		
	$hapus1 = mysqli_query($koneksi,$sql1);
	if($hapus1){
//			echo 'Data Kelas Berhasil di Hapus ';
//			echo '<a href="index.php">Kembali</a>';
		header("Location: ?m=barang&s=awal");
	}else{
		echo 'Data Kelas GAGAL di Hapus';
		echo '<a href="index.php">Kembali</a>';
	}
}
?>
