<?php 
include '../koneksi.php';
include 'sesi_petugas';
if (isset($_GET['nomor_out'])) {
	$id = $_GET['nomor_out'];

	$sql = "DELETE FROM tb_barang_out WHERE nomor_out='$id'";
	mysqli_query($koneksi, $sql);

	if ($sql) {
		header("location: ?m=barangKeluar&s=awal");
	}else{
		echo "gagal";
	}
}


 ?>