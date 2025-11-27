<?php
require_once 'koneksi.php';

$id = $_GET['id'];

// Ambil data untuk konfirmasi
$sql = "SELECT t.*, k.jenis FROM transaksi t 
        JOIN kendaraan k ON t.id_kendaraan = k.id 
        WHERE t.id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi - Sistem Parkir Mall</title>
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
    .confirmation-card { text-align: center; max-width: 500px; margin: 0 auto; }
    .confirmation-icon { font-size: 4em; margin-bottom: 20px; }
    .confirmation-text { font-size: 1.1em; margin: 25px 0; color: #5a4a6a; text-align: center; }
    .transaction-info { margin: 20px 0; }
    .info-row-compact { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #dfd1fa; font-size: 14px; }
    .info-label { font-weight: 600; color: #5a4a6a; }
    .info-value { font-weight: 500; }
    .nopol { font-family: 'Courier New', monospace; font-weight: bold; font-size: 1.1em; color: #5a4a6a; }
    .price-total { color: #2a7a4a; font-weight: 700; font-size: 1.2em; }
    .form-buttons-compact { display: flex; gap: 10px; justify-content: center; margin-top: 20px; }
    .btn { display: inline-block; padding: 12px 25px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; text-decoration: none; text-align: center; cursor: pointer; transition: all 0.3s ease; margin: 5px; }
    .btn-success { background: linear-gradient(135deg, #c7d9f4, #a0c5fc); color: #2a4a7a; }
    .btn-success:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(160, 197, 252, 0.4); }
    .btn-secondary { background: #dfd1fa; color: #5a4a6a; }
    .btn-secondary:hover { background: #eacee9; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ KONFIRMASI</h1>
            <p>Sistem Parkir Mall</p>
        </div>

        <div class="card compact-card confirmation-card">
            <div class="confirmation-icon">✅</div>
            <h2>Transaksi Selesai</h2>
            
            <div class="transaction-info">
                <div class="info-row-compact">
                    <span class="info-label">No Polisi:</span>
                    <span class="info-value nopol"><?php echo $data['nopol']; ?></span>
                </div>
                <div class="info-row-compact">
                    <span class="info-label">Jenis:</span>
                    <span class="info-value"><?php echo $data['jenis']; ?></span>
                </div>
                <div class="info-row-compact">
                    <span class="info-label">Biaya:</span>
                    <span class="info-value price-total">Rp <?php echo number_format($data['biaya'], 0, ',', '.'); ?></span>
                </div>
            </div>

            <p class="confirmation-text">Simpan transaksi ke histori?</p>

            <div class="form-buttons-compact">
                <a href="hapus.php?id=<?php echo $id; ?>&confirm=1" class="btn btn-success">
                    ✅ Ya, Simpan
                </a>
                <a href="index.php" class="btn btn-secondary">
                    ❌ Batal
                </a>
            </div>
        </div>
    </div>
</body>
</html>