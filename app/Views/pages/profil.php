
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="content-header">
    <h1>Profil Mahasiswa</h1>
</div>

<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">Data Profil Mahasiswa</h3>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3 text-center">
                <i class="fas fa-user-circle fa-7x text-primary"></i>
                <h4 class="mt-3">Mahasiswa</h4>
            </div>

            <div class="col-md-9">

                <table class="table table-bordered">

                    <tr>
                        <th>NIM</th>
                        <td>0032</td>
                    </tr>

                    <tr>
                        <th>Nama</th>
                        <td>Nama Mahasiswa</td>
                    </tr>

                    <tr>
                        <th>Program Studi</th>
                        <td>Sistem Informasi</td>
                    </tr>

                    <tr>
                        <th>Fakultas</th>
                        <td>Ilmu Komputer</td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge badge-success">Aktif</span>
                        </td>
                    </tr>

                </table>

            </div>

        </div>

    </div>
</div>

<?= $this->endSection() ?>
