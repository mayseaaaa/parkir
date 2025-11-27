<?php
session_start();
require_once 'koneksi.php';

if ($_POST) {
    $nama = $_POST['nama'];
    $nopol = $_POST['nopol'];
    $id_kendaraan = $_POST['id_kendaraan'];
    
    $tgl_masuk = date('Y-m-d');
    $jam_masuk = date('H:i:s');
    
    $sql = "INSERT INTO transaksi (tgl_masuk, jam_masuk, nopol, id_kendaraan) 
            VALUES ('$tgl_masuk', '$jam_masuk', '$nopol', '$id_kendaraan')";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['last_id'] = mysqli_insert_id($conn);
        header("Location: index.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Parkir - Sistem Parkir Mall</title>
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        line-height: 1.6; 
        background: linear-gradient(135deg, #eacee9 0%, #dfd1fa 100%); 
        color: #5a4a6a; 
        min-height: 100vh; 
        padding: 20px; 
    }
    .container { max-width: 1200px; margin: 0 auto; }
    .header { text-align: center; margin-bottom: 30px; color: #5a4a6a; }
    .header h1 { font-size: 2.5em; margin-bottom: 10px; text-shadow: 2px 2px 4px rgba(0,0,0,0.1); }
    .header p { font-size: 1.1em; opacity: 0.8; }
    .card { background: #f8f7fa; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 25px; border: 1px solid rgba(255,255,255,0.5); }
    .compact-card { padding: 20px; max-width: 500px; margin-left: auto; margin-right: auto; }
    .compact-card h2 { font-size: 1.3em; margin-bottom: 15px; text-align: center; color: #5a4a6a; }
    .form { max-width: 600px; margin-left: auto; margin-right: auto; }
    .form-compact { max-width: 100%; }
    .form-group { margin-bottom: 20px; }
    .form-group-compact { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #5a4a6a; text-align: left; } /* DIUBAH: text-align: left */
    .form-group-compact label { font-size: 0.9em; margin-bottom: 5px; text-align: left; } /* DIUBAH: text-align: left */
    .form-group input, .form-group select { width: 100%; padding: 12px 15px; border: 2px solid #c1cafd; border-radius: 8px; font-size: 16px; transition: all 0.3s ease; background: white; } /* DIUBAH: hapus text-align: center */
    .form-group-compact input, .form-group-compact select { padding: 10px 12px; font-size: 14px; } /* DIUBAH: hapus text-align: center */
    .form-group input:focus, .form-group select:focus { outline: none; border-color: #a0c5fc; box-shadow: 0 0 0 3px rgba(160, 197, 252, 0.2); }
    .readonly-input { background: #f8f7fa !important; color: #5a4a6a !important; font-weight: 600; padding: 10px; font-size: 13px; text-align: center; }
    .form-buttons { display: flex; gap: 15px; align-items: center; flex-wrap: wrap; margin-top: 30px; justify-content: center; }
    .form-buttons-compact { display: flex; gap: 10px; justify-content: center; margin-top: 20px; }
    .form-buttons-compact .btn { padding: 10px 20px; font-size: 14px; }
    .btn { display: inline-block; padding: 12px 25px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; text-decoration: none; text-align: center; cursor: pointer; transition: all 0.3s ease; margin: 5px; }
    .btn-primary { background: linear-gradient(135deg, #a0c5fc, #c1cafd); color: #2a4a7a; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(160, 197, 252, 0.4); }
    .btn-secondary { background: #dfd1fa; color: #5a4a6a; }
    .btn-secondary:hover { background: #eacee9; transform: translateY(-2px); }
    .alert-error { background: #f8d8e4; border: 1px solid #f4b9d6; color: #8a4a5a; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚗 INPUT DATA PARKIR</h1>
            <p>Sistem Manajemen Parkir Mall</p>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="card compact-card">
            <h2>📝 Form Input Kendaraan</h2>
            <form method="POST" class="form form-compact">
                <div class="form-group form-group-compact">
                    <label for="nama">Nama Petugas:</label>
                    <input type="text" id="nama" name="nama" required placeholder="Masukkan nama petugas">
                </div>
                
                <div class="form-group form-group-compact">
                    <label for="nopol">Nomor Polisi:</label>
                    <input type="text" id="nopol" name="nopol" required placeholder="Contoh: B 1234 ABC">
                </div>
                
                <div class="form-group form-group-compact">
                    <label for="id_kendaraan">Jenis Kendaraan:</label>
                    <select id="id_kendaraan" name="id_kendaraan" required>
                        <option value="">Pilih Jenis Kendaraan</option>
                        <option value="1">🏍️ Motor - Rp 3.000/jam</option>
                        <option value="2">🚗 Mobil - Rp 5.000/jam</option>
                    </select>
                </div>
                
                <div class="form-group form-group-compact">
                    <label>Waktu Masuk (Otomatis):</label>
                    <input type="text" value="<?php echo date('d-m-Y H:i:s'); ?> - WIB" readonly class="readonly-input compact">
                </div>
                
                <div class="form-buttons form-buttons-compact">
                    <button type="submit" class="btn btn-primary">💾 Simpan Data</button>
                    <a href="index.php" class="btn btn-secondary">📋 Lihat Data</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>