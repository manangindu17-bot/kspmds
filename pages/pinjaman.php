<?php
include 'config/database.php';

// Cek session
if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit();
}

// Handle tambah pinjaman
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'tambah') {
    $id_anggota = $_POST['id_anggota'];
    $no_pinjaman = 'PIN-' . date('YmdHis');
    $nominal = $_POST['nominal_pinjaman'];
    $bunga_persen = $_POST['bunga_persen'] ?? 12;
    $nominal_bunga = ($nominal * $bunga_persen) / 100;
    $jumlah_cicilan = $_POST['jumlah_cicilan'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];

    $query = "INSERT INTO pinjaman (id_anggota, no_pinjaman, nominal_pinjaman, nominal_bunga, jumlah_cicilan, tanggal_pinjam, status) 
              VALUES ('$id_anggota', '$no_pinjaman', '$nominal', '$nominal_bunga', '$jumlah_cicilan', '$tanggal_pinjam', 'aktif')";
    
    if ($conn->query($query)) {
        $id_pinjaman = $conn->insert_id;
        
        // Create cicilan records
        $nominal_cicilan = ($nominal + $nominal_bunga) / $jumlah_cicilan;
        for ($i = 1; $i <= $jumlah_cicilan; $i++) {
            $conn->query("INSERT INTO pembayaran_pinjaman (id_pinjaman, no_cicilan, nominal_cicilan, status) 
                         VALUES ('$id_pinjaman', '$i', '$nominal_cicilan', 'belum')");
        }
        
        $success = "Pinjaman berhasil ditambahkan! (No: $no_pinjaman)";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Handle bayar cicilan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'bayar') {
    $id_pembayaran = $_POST['id_pembayaran'];
    $tanggal_bayar = $_POST['tanggal_bayar'];
    
    $query = "UPDATE pembayaran_pinjaman SET status='lunas', tanggal_bayar='$tanggal_bayar' WHERE id_pembayaran='$id_pembayaran'";
    
    if ($conn->query($query)) {
        $success = "Pembayaran cicilan berhasil dicatat!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Get pinjaman list
$query_pinjaman = $conn->query("SELECT p.*, a.nama FROM pinjaman p JOIN anggota a ON p.id_anggota = a.id_anggota ORDER BY p.id_pinjaman DESC");

// Get list anggota
$result_anggota = $conn->query("SELECT id_anggota, no_anggota, nama FROM anggota WHERE status='aktif' ORDER BY nama");

// Format currency
function format_currency($value) {
    return 'Rp ' . number_format($value, 0, ',', '.');
}

$title = "Pinjaman - KSP Mulia Dana Sejahtera";
include 'includes/header.php';
?>

<div class="container-fluid mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <?php include 'includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <div class="row mb-4">
                <div class="col-md-12">
                    <h2><i class="fas fa-money-bill-wave"></i> Kelola Pinjaman</h2>
                    <hr>
                </div>
            </div>

            <!-- Alert Messages -->
            <?php if (isset($success)) { ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php } ?>
            
            <?php if (isset($error)) { ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php } ?>

            <!-- Form Buat Pinjaman -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Buat Pinjaman Baru</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="tambah">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Anggota</label>
                                <select class="form-control" name="id_anggota" required>
                                    <option value="">-- Pilih Anggota --</option>
                                    <?php while ($row = $result_anggota->fetch_assoc()) { ?>
                                        <option value="<?php echo $row['id_anggota']; ?>">
                                            <?php echo $row['no_anggota'] . ' - ' . $row['nama']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nominal Pinjaman</label>
                                <input type="number" class="form-control" name="nominal_pinjaman" placeholder="Rp 0" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Bunga (%)</label>
                                <input type="number" class="form-control" name="bunga_persen" placeholder="12" value="12" step="0.1">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah Cicilan</label>
                                <input type="number" class="form-control" name="jumlah_cicilan" placeholder="12" value="12" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Pinjam</label>
                                <input type="date" class="form-control" name="tanggal_pinjam" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Buat Pinjaman
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Pinjaman -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Daftar Pinjaman</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No. Pinjaman</th>
                                    <th>Nama Anggota</th>
                                    <th>Nominal</th>
                                    <th>Bunga</th>
                                    <th>Cicilan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $query_pinjaman = $conn->query("SELECT p.*, a.nama FROM pinjaman p JOIN anggota a ON p.id_anggota = a.id_anggota ORDER BY p.id_pinjaman DESC");
                                while ($row = $query_pinjaman->fetch_assoc()) { 
                                ?>
                                    <tr>
                                        <td><?php echo $row['no_pinjaman']; ?></td>
                                        <td><?php echo $row['nama']; ?></td>
                                        <td><?php echo format_currency($row['nominal_pinjaman']); ?></td>
                                        <td><?php echo format_currency($row['nominal_bunga']); ?></td>
                                        <td><?php echo $row['jumlah_cicilan']; ?> bulan</td>
                                        <td><?php echo date('d-m-Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['status'] == 'aktif' ? 'warning' : ($row['status'] == 'lunas' ? 'success' : 'danger'); ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['id_pinjaman']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Detail Modal -->
                                    <div class="modal fade" id="detailModal<?php echo $row['id_pinjaman']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail Pinjaman - <?php echo $row['no_pinjaman']; ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h6>Informasi Pinjaman</h6>
                                                    <table class="table table-sm">
                                                        <tr>
                                                            <td><strong>Nama Anggota</strong></td>
                                                            <td><?php echo $row['nama']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Nominal Pinjaman</strong></td>
                                                            <td><?php echo format_currency($row['nominal_pinjaman']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Bunga</strong></td>
                                                            <td><?php echo format_currency($row['nominal_bunga']); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Total Hutang</strong></td>
                                                            <td><?php echo format_currency($row['nominal_pinjaman'] + $row['nominal_bunga']); ?></td>
                                                        </tr>
                                                    </table>

                                                    <hr>
                                                    <h6>Riwayat Pembayaran Cicilan</h6>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Cicilan</th>
                                                                    <th>Nominal</th>
                                                                    <th>Status</th>
                                                                    <th>Tanggal Bayar</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php 
                                                                $query_cicilan = $conn->query("SELECT * FROM pembayaran_pinjaman WHERE id_pinjaman='{$row['id_pinjaman']}' ORDER BY no_cicilan");
                                                                while ($cicilan = $query_cicilan->fetch_assoc()) {
                                                                ?>
                                                                    <tr>
                                                                        <td><?php echo $cicilan['no_cicilan']; ?></td>
                                                                        <td><?php echo format_currency($cicilan['nominal_cicilan']); ?></td>
                                                                        <td>
                                                                            <span class="badge bg-<?php echo $cicilan['status'] == 'lunas' ? 'success' : 'warning'; ?>">
                                                                                <?php echo ucfirst($cicilan['status']); ?>
                                                                            </span>
                                                                        </td>
                                                                        <td><?php echo $cicilan['tanggal_bayar'] ? date('d-m-Y', strtotime($cicilan['tanggal_bayar'])) : '-'; ?></td>
                                                                        <td>
                                                                            <?php if ($cicilan['status'] == 'belum') { ?>
                                                                                <form method="POST" style="display:inline;">
                                                                                    <input type="hidden" name="action" value="bayar">
                                                                                    <input type="hidden" name="id_pembayaran" value="<?php echo $cicilan['id_pembayaran']; ?>">
                                                                                    <input type="hidden" name="tanggal_bayar" value="<?php echo date('Y-m-d'); ?>">
                                                                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Catat pembayaran cicilan ini?')">
                                                                                        <i class="fas fa-check"></i>
                                                                                    </button>
                                                                                </form>
                                                                            <?php } ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php } ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
