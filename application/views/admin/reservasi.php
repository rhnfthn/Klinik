<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Reservasi - Klinik Gigi</title>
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
                        <a class="nav-link" href="<?php echo base_url('admin/layanan'); ?>">
                            <i class="bi bi-gem me-2"></i> Layanan
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link active" href="<?php echo base_url('admin/reservasi'); ?>">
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
                            <h5 class="card-title mb-0">Daftar Reservasi</h5>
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

                            <?php if (empty($reservasi)): ?>
                                <p>Belum ada reservasi.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Pasien</th>
                                                <th>Dokter</th>
                                                <th>Layanan</th>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($reservasi as $res): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo $res->nama_lengkap; ?></td>
                                            <td><?php echo $res->nama_dokter; ?></td>
                                            <td><?php echo $res->nama_layanan; ?></td>
                                            <td><?php echo $res->tanggal; ?></td>
                                            <td><?php echo $res->waktu; ?></td>
                                            <td>
                                                <?php
                                                    $status_class = '';
                                                    switch ($res->status) {
                                                        case 'menunggu':
                                                            $status_class = 'badge bg-warning text-dark';
                                                            break;
                                                        case 'diterima':
                                                            $status_class = 'badge bg-success';
                                                            break;
                                                        case 'ditolak':
                                                            $status_class = 'badge bg-danger';
                                                            break;
                                                        default:
                                                            $status_class = 'badge bg-secondary';
                                                            break;
                                                    }
                                                ?>
                                                <span class="<?php echo $status_class; ?>">
                                                    <?php echo ucfirst($res->status); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?php echo base_url('admin/update_status_reservasi/' . $res->id . '/diterima'); ?>" class="btn btn-success btn-sm me-1"><i class="bi bi-check-circle"></i> Terima</a>
                                                <a href="<?php echo base_url('admin/update_status_reservasi/' . $res->id . '/ditolak'); ?>" class="btn btn-warning btn-sm me-1"><i class="bi bi-x-circle"></i> Tolak</a>
                                                <a href="<?php echo base_url('admin/reservasi/delete/' . $res->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin ingin menghapus reservasi ini?');"><i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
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