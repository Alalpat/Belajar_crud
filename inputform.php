<?php
require_once('koneksidb.php');

if(isset($_POST['btnsimpan'])=='btnsimpan'){
    $Nama = trim($_POST['Nama']);
    $Alamat = trim($_POST['Alamat']);
    $Telp = trim($_POST['Telp']);
    $Email = trim($_POST['Email']);

    $query_sql = "INSERT INTO tb_member (Nama, Alamat, Telp, Email)
    VALUES ('$Nama', '$Alamat', '$Telp', '$Email');";
    
    $sql = mysqli_query($koneksidb, $query_sql) or die(mysqli_error($koneksidb));
    if($sql){
        echo "<script> alert('Berhasil simpan Registrasi.') </script>";
        echo "<script>window.location.href='inputform.php'</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Latihan Boostrap</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    
    <div class="container mt-5 d-flex justify-content-center">
        
        <div class="col-md-6 border p-4 rounded bg-light shadow-sm"> 
            
            <form method="post" name="form1">
                
                <div class="mb-3">
                    <label for="Nama" class="form-label fw-semibold">Nama:</label>
                    <input type="text" class="form-control" id="Nama" name="Nama" placeholder="Masukan Nama Anda" required>
                </div>

                <div class="mb-3">
                    <label for="Alamat" class="form-label fw-semibold">Alamat:</label>
                    <input type="text" class="form-control" id="Alamat" name="Alamat" placeholder="Masukan Alamat" required>
                </div>

                <div class="mb-3">
                    <label for="Telp" class="form-label fw-semibold">Telp:</label>
                    <input type="text" class="form-control" id="Telp" name="Telp" placeholder="Masukan No Telp" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                </div>

                <div class="mb-3">
                    <label for="Email" class="form-label fw-semibold">Email:</label>
                    <input type="email" class="form-control" id="Email" name="Email" placeholder="Contoh@gmail.com" required>
                </div>

                <div class="d-flex gap-2 mt-4">
                    
                    <button type="submit" name="btnsimpan" class="btn btn-success px-4">Simpan</button>
                    
                    <button type="reset" class="btn btn-danger px-4">Reset</button>
                    
                    <a href="dataregistrasi2.php" class="btn btn-primary text-white ms-auto">
                        <button type="button" class="btn btn-primary text-white ms-auto">Data Registrasi</button>
                    </a>
                </div>

            </form>
        </div>
    </div>
</body>
</html>