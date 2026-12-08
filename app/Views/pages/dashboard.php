
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="content-header">
    <h1>Dashboard</h1>
    <p>Selamat Datang di Dashboard Mahasiswa</p>
</div>

<div class="row">

    <div class="col-lg-4 col-12">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>0032</h3>
                <p>Nomor Induk Mahasiswa</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>Aktif</h3>
                <p>Status Mahasiswa</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>2026</h3>
                <p>Tahun Akademik</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar"></i>
            </div>
        </div>
    </div>

</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Informasi Dashboard</h3>
    </div>

    <div class="card-body">
        Selamat datang di sistem informasi mahasiswa.
        Dashboard ini dibuat menggunakan CodeIgniter 4
        dan template AdminLTE.
    </div>
</div>

<?= $this->endSection() ?>
