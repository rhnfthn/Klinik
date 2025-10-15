<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi - Klinik Gigi</title>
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
                <h3 class="mb-3">User Panel</h3>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="<?php echo base_url('user/dashboard'); ?>">
                            <i class="bi bi-house-door me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="<?php echo base_url('user/dokter'); ?>">
                            <i class="bi bi-person-badge me-2"></i> Dokter
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link active" href="<?php echo base_url('user/reservasi'); ?>">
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
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Daftar Reservasi</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($reservasi)): ?>
                                <p>Anda belum memiliki reservasi.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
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
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Buat Reservasi</h5>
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
                            <form action="<?php echo base_url('user/add_reservasi'); ?>" method="post">
                                <div class="mb-3">
                                    <label for="dokter_id" class="form-label">Pilih Dokter</label>
                                    <select class="form-select" id="dokter_id" name="dokter_id" required>
                                        <option value="">-- Pilih Dokter --</option>
                                        <?php foreach ($dokter as $dr): ?>
                                            <option value="<?php echo $dr->id; ?>"><?php echo $dr->nama; ?> (<?php echo $dr->spesialis; ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="layanan_id" class="form-label">Pilih Layanan</label>
                                    <select class="form-select" id="layanan_id" name="layanan_id" required>
                                        <option value="">-- Pilih Layanan --</option>
                                        <?php foreach ($layanan as $lay): ?>
                                            <option value="<?php echo $lay->id; ?>">Rp <?php echo number_format($lay->harga, 0, ',', '.'); ?> - <?php echo $lay->nama_layanan; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $this->session->userdata('nama_lengkap'); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="umur" class="form-label">Umur</label>
                                    <input type="number" class="form-control" id="umur" name="umur" required>
                                </div>
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="no_hp" class="form-label">Nomor HP</label>
                                    <input type="text" class="form-control" id="no_hp" name="no_hp" required>
                                </div>
                                <div class="mb-3">
                                    <label for="keluhan" class="form-label">Keluhan</label>
                                    <textarea class="form-control" id="keluhan" name="keluhan" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal" class="form-label">Tanggal Reservasi</label>
                                    <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                                </div>
                                <div class="mb-3">
                                    <label for="waktu" class="form-label">Waktu Reservasi</label>
                                    <input type="time" class="form-control" id="waktu" name="waktu" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Buat Reservasi</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.classList.add('is-loaded');
            });
        });
    </script>
</body>
</html> 