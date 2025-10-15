<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Layanan - Klinik Gigi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo base_url('assets/css/custom.css'); ?>" rel="stylesheet">
    <style>
        body {
            background-color: var(--color-pale-yellow);
        }
        .wrapper {
            display: flex;
        }
        .sidebar {
            min-width: 250px;
            max-width: 250px;
            background: var(--color-dark-teal);
            color: #fff;
            min-height: 100vh;
            padding-top: 20px;
        }
        .sidebar .nav-link {
            color: var(--color-pale-yellow);
        }
        .sidebar .nav-link.active {
            background: var(--color-medium-green);
            border-radius: 5px;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="sidebar">
            <div class="p-4">
                <h3 class="mb-3">Admin Panel</h3>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="<?php echo base_url('admin/dashboard'); ?>">
                            <i class="bi bi-house-door me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="<?php echo base_url('admin/dokter'); ?>">
                            <i class="bi bi-person-badge me-2"></i> Dokter
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link active" href="<?php echo base_url('admin/layanan'); ?>">
                            <i class="bi bi-gem me-2"></i> Layanan
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="<?php echo base_url('admin/reservasi'); ?>">
                            <i class="bi bi-calendar-check me-2"></i> Reservasi
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="<?php echo base_url('auth/logout'); ?>">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Page Content -->
        <div id="content" class="content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow mb-4 fade-target">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Daftar Layanan</h5>
                        </div>
                        <div class="card-body">
                            <?php if($this->session->flashdata('success')): ?>
                                <div class="alert alert-success">
                                    <?php echo $this->session->flashdata('success'); ?>
                                </div>
                            <?php endif; ?>
                            <?php if($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger">
                                    <?php echo $this->session->flashdata('error'); ?>
                                </div>
                            <?php endif; ?>

                            <a href="#" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addLayananModal"><i class="bi bi-plus-circle me-2"></i> Tambah Layanan</a>

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Layanan</th>
                                            <th>Harga</th>
                                            <th>Deskripsi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; foreach($layanan as $layanan): ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $layanan->nama_layanan; ?></td>
                                                <td>Rp <?php echo number_format($layanan->harga, 0, ',', '.'); ?></td>
                                                <td><?php echo $layanan->deskripsi; ?></td>
                                                <td>
                                                    <a href="<?php echo base_url('admin/layanan/edit/' . $layanan->id); ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                                    <a href="<?php echo base_url('admin/layanan/delete/' . $layanan->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin ingin menghapus layanan ini?');"><i class="bi bi-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Layanan -->
    <div class="modal fade" id="addLayananModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo base_url('admin/add_layanan'); ?>" method="post">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_layanan" class="form-label">Nama Layanan</label>
                            <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" required>
                        </div>
                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <input type="number" step="0.01" class="form-control" id="harga" name="harga" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.fade-target');
            cards.forEach(card => {
                card.classList.add('is-loaded');
            });
        });
    </script>
</body>
</html> 