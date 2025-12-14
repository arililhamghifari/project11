<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Meta tag viewport wajib ada agar responsif di HP -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Mahasiswa</title>
    <style>
        /* 1. Reset dan Pengaturan Font Global */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5; /* Warna background halaman abu muda */
            margin: 0;
            padding: 20px;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
            font-weight: 600;
        }

        /* 2. Styling Container Form (Efek Kartu) */
        form {
            background-color: #ffffff;
            max-width: 500px;
            width: 100%;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Bayangan halus */
            box-sizing: border-box; /* Agar padding tidak melebarkan form */
            line-height: 1.6;
        }

        /* 3. Styling Input Text, Date, Number, Email, Password, Select, dan Textarea */
        /* Kita targetkan spesifik agar Radio & Checkbox tidak ikut berubah */
        input[type="text"],
        input[type="date"],
        input[type="number"],
        input[type="email"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            margin: 5px 0 15px 0; /* Memberi jarak otomatis antar elemen */
            display: block; /* Membuat elemen turun ke baris baru (di bawah label teks) */
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box; /* Penting agar width 100% tidak offset */
            font-family: inherit;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        /* Efek saat input diklik (Fokus) */
        input[type="text"]:focus,
        input[type="date"]:focus,
        input[type="number"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        select:focus,
        textarea:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }

        /* Styling khusus Textarea agar bisa di-resize vertikal saja */
        textarea {
            resize: vertical;
            min-height: 80px;
        }

        /* 4. Styling Radio dan Checkbox */
        /* Ini harus inline (menyamping), beda dengan input teks */
        input[type="radio"],
        input[type="checkbox"] {
            margin-right: 8px;
            transform: scale(1.1); /* Memperbesar sedikit ukuran checkbox/radio */
            cursor: pointer;
        }
        
        /* 5. Styling Tombol Submit */
        input[type="submit"] {
            width: 100%;
            background-color: #27ae60; /* Warna hijau modern */
            color: white;
            padding: 14px 20px;
            margin-top: 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #219150;
        }

        /* 6. PENGATURAN LINE BREAK (Perbaikan Utama) */
        
        /* Default: Biarkan <br> bekerja untuk bagian Radio/Checkbox/Status */
        form br {
            display: block; 
            margin-bottom: 5px;
        }
        
        /* Tapi, sembunyikan <br> yang muncul tepat setelah input 'kotak' (text, email, dll) */
        /* Karena input 'kotak' sudah punya margin bawah sendiri, jadi tidak perlu double spasi */
        input[type="text"] + br,
        input[type="date"] + br,
        input[type="number"] + br,
        input[type="email"] + br,
        input[type="password"] + br,
        select + br,
        textarea + br {
            display: none;
        }

        /* Sembunyikan juga BR kedua jika ada (agar tidak ada jarak kosong terlalu besar) */
        input[type="text"] + br + br,
        input[type="date"] + br + br,
        input[type="number"] + br + br,
        input[type="email"] + br + br,
        input[type="password"] + br + br,
        select + br + br,
        textarea + br + br {
            display: none;
        }
        
        /* Responsif untuk Layar Kecil (HP) */
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<h2>Form Input Mahasiswa</h2>

<form action="simpanDataMhs.php" method="POST">
    NIM: <input type="text" name="nim" required><br><br>
    Nama: <input type="text" name="nama" required><br><br>
    Tempat Lahir: <input type="text" name="tempatlahir" required><br><br>
    Tanggal Lahir: <input type="date" name="tanggalLahir" required><br><br>
    Jumlah Saudara: <input type="number" name="jmlSaudara" required><br><br>
    Alamat:<br>
    <textarea rows="5" cols="50" name="alamat"></textarea><br><br>

    Kota:
    <select name="kota">
        <option>Semarang</option>
        <option>Solo</option>
        <option>Brebes</option>
        <option>Kudus</option>
        <option>Demak</option>
        <option>Salatiga</option>
    </select>
    <br><br>

    Jenis Kelamin:<br>
    <input type="radio" name="jk" value="L" required> Laki-laki
    <input type="radio" name="jk" value="P" required> Perempuan
    <br><br>

    Status:<br>
    <input type="radio" name="statusKeluarga" value="K" required> Kawin
    <input type="radio" name="statusKeluarga" value="B" required> Belum Kawin
    <br><br>

    Hobi (boleh lebih dari satu):<br>
    <input type="checkbox" name="hobi[]" value="Membaca"> Membaca <br>
    <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga <br>
    <input type="checkbox" name="hobi[]" value="Musik"> Musik <br>
    <input type="checkbox" name="hobi[]" value="Traveling"> Traveling <br><br>

    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>

    <input type="submit" value="Simpan">
</form>

</body>
</html>