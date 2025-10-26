<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title); ?> | Arsip Desa Caringin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 70px;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar Styling */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1030;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
        }

        /* Sidebar Styling */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1020;
            width: var(--sidebar-width);
            padding-top: 56px;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 3px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed .sidebar-header strong {
            display: none;
        }

        .sidebar.collapsed .nav-link {
            text-align: center;
            padding: 0.75rem 0.5rem;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
            font-size: 1.2rem;
        }

        .sidebar-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header strong {
            color: #ecf0f1;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            color: #bdc3c7;
            padding: 0.75rem 1.5rem;
            margin: 0.2rem 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            min-width: 20px;
        }

        .sidebar .nav-link:hover:not(.active) {
            background-color: rgba(52, 152, 219, 0.2);
            color: #ecf0f1;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--accent-color) 0%, #2980b9 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }

        /* Content Area */
        .content-wrapper {
            margin-left: var(--sidebar-width);
            padding-top: 76px;
            transition: all 0.3s ease;
            min-height: calc(100vh - 76px);
        }

        .content-wrapper.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            background: white;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px 12px 0 0 !important;
            border: none;
            padding: 1.25rem;
        }

        .card-header h6 {
            color: white;
            font-weight: 600;
            margin: 0;
        }

        .border-left-primary {
            border-left: 4px solid #4e73df !important;
        }

        .border-left-success {
            border-left: 4px solid #1cc88a !important;
        }

        .border-left-info {
            border-left: 4px solid #36b9cc !important;
        }

        .border-left-warning {
            border-left: 4px solid #f6c23e !important;
        }

        /* Statistics Cards */
        .stat-card .card-body {
            padding: 1.5rem;
        }

        .stat-card .text-xs {
            font-size: 0.8rem;
        }

        .stat-card .h5 {
            font-size: 1.8rem;
            font-weight: 700;
        }

        /* Toggle Button */
        .sidebar-toggle {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            padding: 0.5rem;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .sidebar-toggle:hover {
            background-color: rgba(255,255,255,0.1);
        }

        /* Responsive Design */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
                width: var(--sidebar-width);
            }

            .content-wrapper {
                margin-left: 0;
            }

            .sidebar.mobile-open + .content-wrapper {
                margin-left: 0;
            }

            .mobile-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1010;
            }

            .mobile-overlay.show {
                display: block;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        /* Custom Scrollbar */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay"></div>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <button class="sidebar-toggle me-2 d-lg-none" type="button">
                <i class="bi bi-list"></i>
            </button>
            
            <a class="navbar-brand" href="#">
                <i class="bi bi-archive-fill me-2"></i>Sistem Arsip Desa Caringin
            </a>
            
            <div class="ms-auto">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-2"></i> 
                            <span class="d-none d-md-inline"><?= user()->username; ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= base_url('logout'); ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="sidebar">
        <div class="sidebar-header">
            <strong>MENU UTAMA</strong>
        </div>
        <ul class="nav nav-pills flex-column mt-2">
            <li class="nav-item">
                <a href="<?= base_url('admin/dashboard'); ?>" class="nav-link <?= (uri_string() == 'admin/dashboard') ? 'active' : '' ?>">
                    <i class="bi bi-grid-fill"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/arsip/new'); ?>" class="nav-link <?= (uri_string() == 'admin/arsip/new') ? 'active' : '' ?>">
                    <i class="bi bi-folder-plus"></i> <span>Tambah Arsip</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= base_url('admin/arsip'); ?>" class="nav-link <?= (str_contains(uri_string(), 'admin/arsip') && !str_contains(uri_string(), 'new')) ? 'active' : '' ?>">
                    <i class="bi bi-folder-symlink-fill"></i> <span>Manajemen Arsip</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-folder-check"></i> <span>Arsip Keluar</span>
                </a>
            </li>
        </ul>
        
        <div class="sidebar-header mt-3">
            <strong>MANAJEMEN</strong>
        </div>
        <ul class="nav nav-pills flex-column mt-2">
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-tags-fill"></i> <span>Kategori</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-people-fill"></i> <span>Data User</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="content-wrapper">
        <div class="container-fluid p-4">
            <div class="fade-in">
                <h1 class="h3 mb-4 text-gray-800 fw-bold">
                    <i class="bi bi-grid-3x3-gap-fill me-2 text-primary"></i><?= esc($title); ?>
                </h1>
                
                <?= $this->renderSection('content'); ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/responsive/3.0.2/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.2/js/responsive.bootstrap5.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#tabel-arsip').DataTable({
            responsive: true, // Membuat tabel responsif
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });

            // Sidebar toggle functionality
            const sidebar = $('.sidebar');
        const mobileOverlay = $('.mobile-overlay');

        // Mobile toggle (FIX: Menghapus 'if' yang salah)
        // Ini akan mentarget tombol hamburger '.sidebar-toggle'
        $('.sidebar-toggle').on('click', function() {
            sidebar.toggleClass('mobile-open');
            mobileOverlay.toggleClass('show');
        });

        // Close sidebar when clicking on overlay (mobile)
        mobileOverlay.on('click', function() {
            sidebar.removeClass('mobile-open');
            mobileOverlay.removeClass('show');
        });

        // Update active nav link
        $('.sidebar .nav-link').on('click', function() {
            $('.sidebar .nav-link').removeClass('active');
            $(this).addClass('active');

            // Close sidebar on mobile after clicking a link
            // (FIX: ganti breakpoint ke 992)
            if ($(window).width() < 992) { 
                sidebar.removeClass('mobile-open');
                mobileOverlay.removeClass('show');
            }
        });

        // Handle window resize (FIX: ganti breakpoint ke 992)
        // Ini untuk memastikan sidebar tertutup jika layar dibesarkan
        $(window).on('resize', function() {
            if ($(window).width() >= 992) {
                sidebar.removeClass('mobile-open');
                mobileOverlay.removeClass('show');
            }
        });

            const flashPesan = "<?= session()->getFlashdata('pesan'); ?>";
        const flashStatus = "<?= session()->getFlashdata('status'); ?>";

        // Cek jika flashPesan ada isinya
        if (flashPesan) {
            Swal.fire({
                icon: flashStatus,
                title: (flashStatus == 'success') ? 'Berhasil!' : 'Gagal!',
                text: flashPesan,
                showConfirmButton: false,
                timer: 2500
            });
        }

            // Update active nav link
            $('.sidebar .nav-link').on('click', function() {
                $('.sidebar .nav-link').removeClass('active');
                $(this).addClass('active');
                
                // Close sidebar on mobile after clicking a link
                if ($(window).width() < 768) {
                    sidebar.removeClass('mobile-open');
                    mobileOverlay.removeClass('show');
                }
            });

            // Handle window resize
$(window).on('resize', function() {
    if ($(window).width() >= 992) {
        sidebar.removeClass('mobile-open');
        mobileOverlay.removeClass('show');
    }
});
        });
    </script>
    <?= $this->renderSection('page_scripts'); ?>
</body>
</html>