<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Klinik Gigi</title>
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
                        <a class="nav-link active" href="<?php echo base_url('admin/dashboard'); ?>">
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
            <div class="card mt-4 fade-target">
                <div class="card-header">
                    <h5 class="card-title mb-0">Dashboard</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="p-3 border rounded mb-3">
                                <h3><?php echo $stats['total']; ?></h3>
                                <p>Total Reservasi</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded mb-3">
                                <h3><?php echo $stats['diterima']; ?></h3>
                                <p>Reservasi Diterima</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded mb-3">
                                <h3><?php echo $stats['menunggu']; ?></h3>
                                <p>Reservasi Menunggu</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Daftar Reservasi Terbaru</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($reservasi)): ?>
                        <p>Belum ada reservasi terbaru.</p>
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