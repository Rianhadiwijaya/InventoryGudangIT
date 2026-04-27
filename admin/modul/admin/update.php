<?php

include '../koneksi.php';

//proses input
if (isset($_POST['simpan'])) {
  $nomor=$_POST['nomor'];
  $id_admin=$_POST['id_admin'];
  $username = $_POST['username'];
  $nama = $_POST['nama'];
  $telepon = $_POST['telepon'];

  // =============================
  // SINKRONISASI PASSWORD
  // =============================
  if($_POST['password'] == ""){
      // Ambil password lama
      $sql_pw = mysqli_query($koneksi, "SELECT password FROM tb_admin WHERE nomor='$nomor'");
      $pw = mysqli_fetch_array($sql_pw);
      $password = $pw['password'];
  } else {
      $password = md5($_POST['password']);
  }

  // Jika user mencentang ubah foto
  if(isset($_POST['ubahfoto'])){
    $foto     = $_FILES['inpfoto']['name'];
    $tmp      = $_FILES['inpfoto']['tmp_name'];
    $fotobaru = date('dmYHis').$foto;
    $path     = "../images/admin/".$fotobaru;

    if(move_uploaded_file($tmp, $path)){
      $sql    = "SELECT * FROM tb_admin WHERE id_admin = '".$id_admin."' ";
      $query  = mysqli_query($koneksi, $sql);
      $hapus_f = mysqli_fetch_array($query);

      // hapus foto lama
      $file = "../images/admin/".$hapus_f['foto'];
      unlink($file);

      // update database + foto
      $sql_f="UPDATE tb_admin 
              SET username='$username',  
                  password='$password', 
                  nama='$nama', 
                  telepon='$telepon', 
                  foto='$fotobaru' 
              WHERE id_admin='$id_admin'";

      $ubah  = mysqli_query($koneksi, $sql_f);
      if($ubah){
        echo "<script>alert('Ubah Data Dengan ID Admin ".$id_admin." Berhasil')</script>";
        header('Location: index.php?m=admin&s=awal');
      } else {
        echo "Maaf, kesalahan menyimpan data.";
      }
    }
    else{
      echo "Maaf, Gambar gagal diupload.";
      echo '<script>window.history.back()</script>';
    }
  }
  else {
    // update tanpa ubah foto
    $sql_d="UPDATE tb_admin 
            SET username='$username', 
                password='$password', 
                nama='$nama', 
                telepon='$telepon' 
            WHERE id_admin='$id_admin'";

    $data = mysqli_query($koneksi, $sql_d);
    if ($data) {
      echo "<script>alert('Ubah Data Dengan ID Admin = ".$id_admin." Berhasil')</script>";
      header('Location: index.php?m=admin&s=awal');
    } else {
      echo "Maaf, terjadi kesalahan saat menyimpan data.";
    }
  }
}

?>
