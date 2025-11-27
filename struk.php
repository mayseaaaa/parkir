<?php
require_once 'koneksi.php';

$id = $_GET['id'];

// Ambil data transaksi lengkap
$sql = "SELECT t.*, k.jenis 
        FROM transaksi t 
        JOIN kendaraan k ON t.id_kendaraan = k.id 
        WHERE t.id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Parkir - Sistem Parkir Mall</title>
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        background: linear-gradient(135deg, #eacee9 0%, #dfd1fa 100%); 
        color: #5a4a6a; 
        min-height: 100vh; 
        padding: 20px; 
        display: flex; 
        justify-content: center; 
        align-items: center; 
    }
    .container { max-width: 400px; width: 100%; }
    .struk { 
        background: #f8f7fa; 
        padding: 30px; 
        border-radius: 10px; 
        box-shadow: 0 5px 20px rgba(0,0,0,0.3); 
        margin-bottom: 20px; 
        border: 2px solid #c1cafd;
    }
    .struk-header { text-align: center; margin-bottom: 25px; }
    .struk-logo { font-size: 3em; margin-bottom: 10px; }
    .struk-header h1 { font-size: 1.5em; margin-bottom: 10px; color: #5a4a6a; }
    .struk-divider { border-top: 2px dashed #c1cafd; margin: 15px 0; }
    .struk-body { margin: 25px 0; }
    .struk-row { display: flex; justify-content: space-between; margin-bottom: 8px; padding: 5px 0; }
    .nopol { font-family: 'Courier New', monospace; font-weight: bold; color: #5a4a6a; }
    .price-total { color: #2a7a4a; font-weight: 700; font-size: 1.2em; }
    .struk-footer { text-align: center; margin-top: 25px; color: #5a4a6a; }
    .struk-info { font-size: 0.8em; margin-top: 10px; text-align: center; }
    .struk-actions { text-align: center; margin-top: 30px; }
    .btn { display: inline-block; padding: 12px 25px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; text-decoration: none; text-align: center; cursor: pointer; transition: all 0.3s ease; margin: 5px; }
    .btn-success { background: linear-gradient(135deg, #c7d9f4, #a0c5fc); color: #2a4a7a; }
    .btn-success:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(160, 197, 252, 0.4); }
    .btn-primary { background: linear-gradient(135deg, #a0c5fc, #c1cafd); color: #2a4a7a; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(160, 197, 252, 0.4); }
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; padding: 0 !important; }
        .struk { box-shadow: none !important; border: 2px solid #000 !important; }
    }
    </style>
</head>
<body>
    <div class="container struk-container">
        <div class="struk">
            <div class="struk-header">
                <div class="struk-logo">🅿️</div>
                <h1>PARKIR MALL</h1>
                <div class="struk-divider"></div>
            </div>
            
            <div class="struk-body">
                <div class="struk-row">
                    <span>No Polisi:</span>
                    <span class="nopol"><?php echo $data['nopol']; ?></span>
                </div>
                <div class="struk-row">
                    <span>Jenis:</span>
                    <span><?php echo $data['jenis']; ?></span>
                </div>
                <div class="struk-row">
                    <span>Masuk:</span>
                    <span><?php echo date('d/m/y', strtotime($data['tgl_masuk'])) . ' ' . substr($data['jam_masuk'], 0, 5); ?></span>
                </div>
                <div class="struk-row">
                    <span>Keluar:</span>
                    <span><?php echo date('d/m/y', strtotime($data['tgl_keluar'])) . ' ' . substr($data['jam_keluar'], 0, 5); ?></span>
                </div>
                <div class="struk-row">
                    <span>Lama:</span>
                    <span><?php echo $data['lama']; ?> jam</span>
                </div>
                
                <div class="struk-divider"></div>
                
                <div class="struk-row total">
                    <span>TOTAL:</span>
                    <span class="price-total">Rp <?php echo number_format($data['biaya'], 0, ',', '.'); ?></span>
                </div>
            </div>
            
            <div class="struk-footer">
                <p>Terima kasih</p>
                <div class="struk-divider"></div>
                <p class="struk-info">*Bukti pembayaran</p>
            </div>
        </div>
        
        <div class="struk-actions no-print">
            <a href="confirm_delete.php?id=<?php echo $id; ?>" class="btn btn-success">
                ✅ Selesai & Simpan
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                🖨️ Cetak
            </button>
        </div>
    </div>
    
    <script>
        // Otomatis print struk
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>