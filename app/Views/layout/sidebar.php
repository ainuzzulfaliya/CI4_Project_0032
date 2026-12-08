
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="<?= site_url('/') ?>" class="brand-link">
        <i class="fas fa-graduation-cap ml-3"></i>
        <span class="brand-text font-weight-light">
            Sistem Mahasiswa
        </span>
    </a>

    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-white"></i>
            </div>
            <div class="info">
                <a href="<?= site_url('profil') ?>" class="d-block">
                    Mahasiswa
                </a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column">

                <li class="nav-item">
                    <a href="<?= site_url('/') ?>" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= site_url('profil') ?>" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Profil Mahasiswa</p>
                    </a>
                </li>

            </ul>
        </nav>

    </div>
</aside>
