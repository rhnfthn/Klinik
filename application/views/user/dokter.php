<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Dokter - Klinik Gigi</title>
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
        .doctor-card {
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        .doctor-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .doctor-card .card-body {
            padding: 15px;
        }
        .doctor-card .card-title {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .doctor-card .card-subtitle {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 10px;
        }
        .doctor-card .card-text {
            font-size: 0.875rem;
            color: #343a40;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar" class="sidebar">
            <div class="p-4">
                <h3 class="mb-3">User Panel</h3>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="<?php echo base_url('user/dashboard'); ?>">
                            <i class="bi bi-house-door me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link active" href="<?php echo base_url('user/dokter'); ?>">
                            <i class="bi bi-person-badge me-2"></i> Dokter
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="<?php echo base_url('user/reservasi'); ?>">
                            <i class="bi bi-calendar-plus me-2"></i> Reservasi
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
            <div class="card shadow mb-4 fade-target">
                <div class="card-header">
                    <h5 class="card-title mb-0">Daftar Dokter</h5>
                </div>
                <div class="card-body">
                    <div class="container">
                        <div class="row">
                            <?php if (empty($dokter)): ?>
                                <div class="col-12">
                                    <p>Belum ada data dokter yang tersedia.</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($dokter as $dr): ?>
                                    <div class="col-md-4">
                                        <div class="card doctor-card">
                                            <?php if ($dr->gambar): ?>
                                                <img src="<?php echo base_url('uploads/dokter/' . $dr->gambar); ?>" class="card-img-top" alt="<?php echo $dr->nama; ?>">
                                            <?php else: ?>
                                                <img src="<?php echo base_url('assets/img/default-doctor.png'); ?>" class="card-img-top" alt="Default Dokter">
                                            <?php endif; ?>
                                            <div class="card-body">
                                                <h5 class="card-title"><?php echo $dr->nama; ?></h5>
                                                <h6 class="card-subtitle mb-2 text-muted"><?php echo $dr->spesialis; ?></h6>
                                                <p class="card-text"><?php echo $dr->deskripsi; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fadeTargets = document.querySelectorAll('.fade-target');
            fadeTargets.forEach(target => {
                target.classList.add('is-loaded');
            });
        });
    </script>
</body>
</html> 