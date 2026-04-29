<?php
include 'config/database.php';

// Cek session
if (!isset($_SESSION['id_user'])) {
    header('Location: login.php');
    exit();
}

// Handle tambah anggota
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'tambah') {
    $no_anggota = $_POST['no_anggota'];
    $nama = $_POST['nama'];
    $no_identitas = $_POST['no_identitas'];
    $alamat = $_POST['alamat'];
    $no_telepon = $_POST['no_telepon'];
    $email = $_POST['email'];
    $tanggal_daftar = $_POST['tanggal_daftar'];

    $query = "INSERT INTO anggota (no_anggota, nama, no_identitas, alamat, no_telepon, email, tanggal_daftar) 
              VALUES ('$no_anggota', '$nama', '$no_identitas', '$alamat', '$no_telepon', '$email', '$tanggal_daftar')";
    
    if ($conn->query($query)) {
        $success = "Anggota berhasil ditambahkan!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Handle edit anggota
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id_anggota = $_POST['id_anggota'];
    $nama = $_POST['nama'];
    $no_identitas = $_POST['no_identitas'];
    $alamat = $_POST['alamat'];
    $no_telepon = $_POST['no_telepon'];
    $email = $_POST['email'];

    $query = "UPDATE anggota SET nama='$nama', no_identitas='$no_identitas', alamat='$alamat', 
              no_telepon='$no_telepon', email='$email' WHERE id_anggota='$id_anggota'";
    
    if ($conn->query($query)) {
        $success = "Anggota berhasil diperbarui!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Handle delete anggota
if (isset($_GET['delete'])) {
    $id_anggota = $_GET['delete'];
    $query = "DELETE FROM anggota WHERE id_anggota='$id_anggota'";
    if ($conn->query($query)) {
        $success = "Anggota berhasil dihapus!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Get anggota list
$query = "SELECT * FROM anggota ORDER BY id_anggota DESC";
$result = $conn->query($query);

// Get anggota for edit
$edit_anggota = null;
if (isset($_GET['edit'])) {
    $id_anggota = $_GET['edit'];
    $query = "SELECT * FROM anggota WHERE id_anggota='$id_anggota'";
    $result_edit = $conn->query($query);
    $edit_anggota = $result_edit->fetch_assoc();
}

$title = "Data Anggota - KSP Mulia Dana Sejahtera";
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
                    <h2><i class="fas fa-users"></i> Data Anggota</h2>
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

            <!-- Form Tambah/Edit Anggota -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <?php echo isset($edit_anggota) ? 'Edit Anggota' : 'Tambah Anggota Baru'; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo isset($edit_anggota) ? 'edit' : 'tambah'; ?>">
                        <?php if (isset($edit_anggota)) { ?>
                            <input type="hidden" name="id_anggota" value="<?php echo $edit_anggota['id_anggota']; ?>">
                        <?php } ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Anggota</label>
                                <input type="text" class="form-control" name="no_anggota" 
                                       value="<?php echo $edit_anggota['no_anggota'] ?? ''; ?>" 
                                       <?php echo isset($edit_anggota) ? 'readonly' : 'required'; ?>>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" name="nama" 
                                       value="<?php echo $edit_anggota['nama'] ?? ''; ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Identitas (KTP)</label>
                                <input type="text" class="form-control" name="no_identitas" 
                                       value="<?php echo $edit_anggota['no_identitas'] ?? ''; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" name="no_telepon" 
                                       value="<?php echo $edit_anggota['no_telepon'] ?? ''; ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?php echo $edit_anggota['email'] ?? ''; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Daftar</label>
                                <input type="date" class="form-control" name="tanggal_daftar" 
                                       value="<?php echo $edit_anggota['tanggal_daftar'] ?? date('Y-m-d'); ?>" 
                                       <?php echo isset($edit_anggota) ? 'readonly' : 'required'; ?>>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="3"><?php echo $edit_anggota['alamat'] ?? ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> 
                            <?php echo isset($edit_anggota) ? 'Update' : 'Simpan'; ?>
                        </button>
                        <?php if (isset($edit_anggota)) { ?>
                            <a href="index.php?page=anggota" class="btn btn-secondary">Batal</a>
                        <?php } ?>
                    </form>
                </div>
            </div>

            <!-- Tabel Anggota -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Daftar Anggota</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>No. Anggota</th>
                                    <th>Nama</th>
                                    <th>No. Identitas</th>
                                    <th>Telepon</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo $row['no_anggota']; ?></td>
                                        <td><?php echo $row['nama']; ?></td>
                                        <td><?php echo $row['no_identitas']; ?></td>
                                        <td><?php echo $row['no_telepon']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['status'] == 'aktif' ? 'success' : 'danger'; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="index.php?page=anggota&edit=<?php echo $row['id_anggota']; ?>" 
                                               class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="index.php?page=anggota&delete=<?php echo $row['id_anggota']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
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
</div>

<?php include 'includes/footer.php'; ?>
