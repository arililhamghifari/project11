<?php
include "koneksi.php";

// ambil data dan sanitasi
function bersih($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Ambil password asli dari input form
$nim            = bersih($_POST['nim'] ?? '');
$nama           = bersih($_POST['nama'] ?? '');
$tempatlahir    = bersih($_POST['tempatlahir'] ?? '');
$tanggalLahir   = bersih($_POST['tanggalLahir'] ?? '');
$tglLahir = date("Y-m-d", strtotime($tanggalLahir));
$jmlSaudara     = bersih($_POST['jmlSaudara'] ?? '');
$alamat         = bersih($_POST['alamat'] ?? '');
$kota           = bersih($_POST['kota'] ?? '');
$jk             = bersih($_POST['jk'] ?? '');                 // L / P
$statusKeluarga = bersih($_POST['statusKeluarga'] ?? '');     // K / B
$hobi           = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";
$email          = bersih($_POST['email'] ?? '');
$xraw_password  = bersih($_POST['password'] ?? '');           // input password

// Lakukan validasi pada password asli (panjang, kompleksitas, dll)
if (empty($xraw_password) || strlen($xraw_password) < 10) {
    die("Password minimal 10 karakter.");
}

// Hashing password menggunakan password_hash()
$hashed_password = password_hash($xraw_password, PASSWORD_BCRYPT);

$sql = "INSERT INTO mhs (nim,nama,tempatlahir,tanggalLahir,jmlSaudara,alamat,kota,jenisKelamin,
        statusKeluarga,hobi,email,pass) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ssssssssssss", $nim, $nama, $tempatlahir, $tglLahir, $jmlSaudara, $alamat, 
                                $kota, $jk, $statusKeluarga, $hobi, $email, $hashed_password);

if ($stmt->execute()) {
    echo "Data berhasil disimpan! <br>";
    echo "<a href='tampilDataMhs.php'>Lihat Data</a>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}

$koneksi->close();
$stmt->close();
?>
