<?php
session_start();
require_once 'koneksi.php';

// Buat tabel histori jika belum ada
$sql_create_histori = "CREATE TABLE IF NOT EXISTS histori LIKE transaksi";
mysqli_query($conn, $sql_create_histori);

// Ambil semua data histori
$sql = "SELECT t.*, k.jenis 
        FROM histori t 
        JOIN kendaraan k ON t.id_kendaraan = k.id 
        ORDER BY t.tgl_keluar DESC, t.jam_keluar DESC";
$result = mysqli_query($conn, $sql);

// Hitung total pendapatan
$sql_total = "SELECT SUM(biaya) as total FROM histori";
$result_total = mysqli_query($conn, $sql_total);
$total_data = mysqli_fetch_assoc($result_total);
$total_pendapatan = $total_data['total'] ? $total_data['total'] : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Parkir - Sistem Parkir Mall</title>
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
    .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
    .card-header h2 { color: #5a4a6a; font-size: 1.5em; }
    .header-actions { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
    .btn { display: inline-block; padding: 12px 25px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; text-decoration: none; text-align: center; cursor: pointer; transition: all 0.3s ease; margin: 5px; }
    .btn-primary { background: linear-gradient(135deg, #a0c5fc, #c1cafd); color: #2a4a7a; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(160, 197, 252, 0.4); }
    .stats-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
    .stat-total, .stat-count { background: linear-gradient(135deg, #c7d9f4, #a0c5fc); padding: 20px; border-radius: 10px; text-align: center; border-left: 4px solid #c1cafd; }
    .stat-icon { font-size: 2.5em; margin-bottom: 10px; }
    .price-total { color: #2a7a4a; font-weight: 700; font-size: 1.2em; }
    .table-responsive { overflow-x: auto; }
    .table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 10px; overflow: hidden; }
    .table th, .table td { padding: 15px 12px; text-align: center; border-bottom: 1px solid #dfd1fa; }
    .table th { background: #c1cafd; font-weight: 600; color: #2a4a7a; position: sticky; top: 0; }
    .table tbody tr:hover { background: #f8f7fa; }
    .nopol { font-family: 'Courier New', monospace; font-weight: bold; font-size: 1.1em; color: #5a4a6a; }
    .badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; display: inline-block; text-align: center; }
    .badge-motor { background: #f9e9df; color: #8a5a4a; }
    .badge-mobil { background: #c7d9f4; color: #2a4a7a; }
    .price { color: #2a7a4a; font-weight: 600; }
    .btn-danger { background: transparent !important; color: #f4b9d6 !important; padding: 8px 12px; border: none !important; box-shadow: none !important; border-radius: 6px; }
    .btn-danger:hover { background: rgba(244, 185, 214, 0.1) !important; transform: translateY(-2px); }
    .btn-sm { padding: 8px 12px; font-size: 14px; }
    .empty-state { text-align: center; padding: 60px 20px; color: #5a4a6a; }
    .empty-icon { font-size: 4em; margin-bottom: 20px; opacity: 0.5; }
    .empty-state h3 { margin-bottom: 10px; color: #5a4a6a; }
    .alert { padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; text-align: center; position: relative; padding-right: 60px; }
    .alert-success { background: #c7d9f4; border: 1px solid #a0c5fc; color: #2a4a7a; }
    .close-btn { position: absolute; top: 50%; right: 15px; transform: translateY(-50%); font-size: 24px; font-weight: bold; cursor: pointer; background: none; border: none; color: #8a4a5a; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; padding: 0; }
    .close-btn:hover { opacity: 0.7; }
    @media (max-width: 768px) {
        .container { padding: 10px; }
        .header h1 { font-size: 2em; }
        .card { padding: 20px; }
        .card-header { flex-direction: column; align-items: center; }
        .header-actions { width: 100%; justify-content: center; }
        .btn { width: 100%; margin: 5px 0; }
        .table { font-size: 14px; }
    }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 HISTORI PARKIR</h1>
            <p>Sistem Manajemen Parkir Mall</p>
        </div>

        <?php if (isset($_GET['message'])): ?>
            <div class="alert alert-success">
                <?php echo $_GET['message']; ?>
                <button class="close-btn" onclick="this.parentElement.style.display='none'">×</button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h2>📈 Riwayat Transaksi</h2>
                <div class="header-actions">
                    <a href="index.php" class="btn btn-primary">📋 Data Aktif</a>
                </div>
            </div>

            <div class="stats-summary">
                <div class="stat-total">
                    <div class="stat-icon">💰</div>
                    <div class="stat-info">
                        <h3>Total Pendapatan</h3>
                        <p class="price-total">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></p>
                    </div>
                </div>
                <div class="stat-count">
                    <div class="stat-icon">📄</div>
                    <div class="stat-info">
                        <h3>Total Transaksi</h3>
                        <p><?php echo mysqli_num_rows($result); ?> transaksi</p>
                    </div>
                </div>
            </div>

            <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>No Polisi</th>
                            <th>Jenis</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                            <th>Lama</th>
                            <th>Biaya</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['tgl_masuk'])); ?></td>
                            <td>
                                <span class="nopol"><?php echo $row['nopol']; ?></span>
                            </td>
                            <td>
                                <span class="badge <?php echo $row['jenis'] == 'Motor' ? 'badge-motor' : 'badge-mobil'; ?>">
                                    <?php echo $row['jenis'] == 'Motor' ? '🏍️ Motor' : '🚗 Mobil'; ?>
                                </span>
                            </td>
                            <td><?php echo $row['jam_masuk']; ?></td>
                            <td><?php echo $row['jam_keluar']; ?></td>
                            <td><?php echo $row['lama']; ?> jam</td>
                            <td class="price">Rp <?php echo number_format($row['biaya'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="hapus_histori.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data histori ini?')">
                                    🗑️
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📊</div>
                <h3>Belum Ada Histori</h3>
                <p>Belum ada transaksi yang disimpan di histori.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Hapus parameter message dari URL setelah alert ditampilkan
        if (window.location.search.includes('message=')) {
            const url = new URL(window.location);
            url.searchParams.delete('message');
            window.history.replaceState({}, '', url);
        }
    </script>
</body>
</html>