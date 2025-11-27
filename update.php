<?php
require_once 'koneksi.php';

$id = $_GET['id'];

// Ambil data transaksi
$sql = "SELECT t.*, k.jenis, tar.biaya 
        FROM transaksi t 
        JOIN kendaraan k ON t.id_kendaraan = k.id 
        JOIN tarif tar ON k.id = tar.id_kendaraan 
        WHERE t.id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan");
}

if ($_POST) {
    $tgl_keluar = date('Y-m-d');
    $jam_keluar = date('H:i:s');
    
    // Hitung lama parkir
    $datetime_masuk = strtotime($data['tgl_masuk'] . ' ' . $data['jam_masuk']);
    $datetime_keluar = strtotime($tgl_keluar . ' ' . $jam_keluar);
    $selisih = $datetime_keluar - $datetime_masuk;
    $lama_jam = ceil($selisih / 3600); // Pembulatan ke atas
    
    // Minimum 1 jam
    if ($lama_jam < 1) {
        $lama_jam = 1;
    }
    
    // Hitung biaya
    $biaya_per_jam = $data['biaya'];
    $total_biaya = $lama_jam * $biaya_per_jam;
    
    // Update transaksi
    $update_sql = "UPDATE transaksi 
                  SET tgl_keluar = '$tgl_keluar', 
                      jam_keluar = '$jam_keluar', 
                      lama = $lama_jam, 
                      biaya = $total_biaya 
                  WHERE id = $id";
    
    if (mysqli_query($conn, $update_sql)) {
        header("Location: struk.php?id=$id");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// Cek jika tombol proses keluar ditekan
if (isset($_POST['ok'])) {
    header("Location: struk.php?id=$id");
    exit();
}

// Hitung estimasi biaya untuk ditampilkan
$datetime_masuk = strtotime($data['tgl_masuk'] . ' ' . $data['jam_masuk']);
$datetime_sekarang = time();
$selisih = $datetime_sekarang - $datetime_masuk;
$estimasi_jam = ceil($selisih / 3600);
if ($estimasi_jam < 1) $estimasi_jam = 1;
$estimasi_biaya = $estimasi_jam * $data['biaya'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Keluar - Sistem Parkir Mall</title>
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
    .vehicle-info-compact { display: grid; gap: 10px; }
    .info-row-compact { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #dfd1fa; font-size: 14px; }
    .info-label { font-weight: 600; color: #5a4a6a; }
    .info-value { font-weight: 500; }
    .nopol { font-family: 'Courier New', monospace; font-weight: bold; font-size: 1.1em; color: #5a4a6a; }
    .badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; display: inline-block; text-align: center; }
    .badge-motor { background: #f9e9df; color: #8a5a4a; }
    .badge-mobil { background: #c7d9f4; color: #2a4a7a; }
    .price { color: #2a7a4a; font-weight: 600; }
    .calculation-card { background: linear-gradient(135deg, #c7d9f4, #a0c5fc); border-left: 5px solid #c1cafd; text-align: center; }
    .calculation-info-compact { margin: 15px 0; }
    .calc-row-compact { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; font-size: 14px; }
    .calc-value { font-weight: 600; }
    .price-total { color: #2a7a4a; font-weight: 700; font-size: 1.2em; }
    .calculation-note { font-size: 0.8em; color: #5a4a6a; font-style: italic; margin-top: 10px; text-align: center; }
    .form-compact { max-width: 100%; }
    .form-group-compact { margin-bottom: 15px; }
    .form-group-compact label { display: block; margin-bottom: 5px; font-weight: 600; color: #5a4a6a; text-align: center; font-size: 0.9em; }
    .readonly-input { background: #f8f7fa !important; color: #5a4a6a !important; font-weight: 600; text-align: center; padding: 10px; font-size: 13px; width: 100%; border: 2px solid #c1cafd; border-radius: 8px; }
    .form-buttons-compact { display: flex; gap: 10px; justify-content: center; margin-top: 20px; }
    .btn { display: inline-block; padding: 12px 25px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; text-decoration: none; text-align: center; cursor: pointer; transition: all 0.3s ease; margin: 5px; }
    .btn-success { background: linear-gradient(135deg, #c7d9f4, #a0c5fc); color: #2a4a7a; }
    .btn-success:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(160, 197, 252, 0.4); }
    .btn-secondary { background: #dfd1fa; color: #5a4a6a; }
    .btn-secondary:hover { background: #eacee9; transform: translateY(-2px); }
    .alert-error { background: #f8d8e4; border: 1px solid #f4b9d6; color: #8a4a5a; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💰 PROSES KELUAR PARKIR</h1>
            <p>Sistem Manajemen Parkir Mall</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card compact-card">
            <h2>📋 Data Kendaraan</h2>
            <div class="vehicle-info-compact">
                <div class="info-row-compact">
                    <span class="info-label">No Polisi:</span>
                    <span class="info-value nopol"><?php echo $data['nopol']; ?></span>
                </div>
                <div class="info-row-compact">
                    <span class="info-label">Jenis:</span>
                    <span class="info-value badge <?php echo $data['jenis'] == 'Motor' ? 'badge-motor' : 'badge-mobil'; ?>">
                        <?php echo $data['jenis']; ?>
                    </span>
                </div>
                <div class="info-row-compact">
                    <span class="info-label">Masuk:</span>
                    <span class="info-value"><?php echo date('d/m/Y', strtotime($data['tgl_masuk'])) . ' ' . $data['jam_masuk']; ?></span>
                </div>
                <div class="info-row-compact">
                    <span class="info-label">Biaya/jam:</span>
                    <span class="info-value price">Rp <?php echo number_format($data['biaya'], 0, ',', '.'); ?></span>
                </div>
            </div>
        </div>

        <div class="card compact-card calculation-card">
            <h2>🧮 Perhitungan Biaya</h2>
            <div class="calculation-info-compact">
                <div class="calc-row-compact">
                    <span>Estimasi Lama:</span>
                    <span class="calc-value"><?php echo $estimasi_jam; ?> jam</span>
                </div>
                <div class="calc-row-compact">
                    <span>Estimasi Biaya:</span>
                    <span class="calc-value price-total">Rp <?php echo number_format($estimasi_biaya, 0, ',', '.'); ?></span>
                </div>
            </div>
            <div class="calculation-note">
                *Biaya final dihitung saat tombol ditekan
            </div>
        </div>

        <div class="card compact-card">
            <h2>⏰ Waktu Keluar</h2>
            <form method="POST" class="form-compact">
                <div class="form-group-compact">
                    <label>Waktu Keluar  :  </label>
                    <input type="text" value="<?php echo date('d-m-Y H:i:s'); ?> - WIB" readonly class="readonly-input compact">
                </div>
                
                <div class="form-buttons-compact">
                    <button type="submit" class="btn btn-success" name="ok">
                        ✅ Proses Keluar & Bayar
                    </button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>