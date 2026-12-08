
<?= $this->include('layout/header') ?>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <?= $this->include('layout/topbar') ?>

    <?= $this->include('layout/sidebar') ?>

    <div class="content-wrapper">

        <section class="content pt-3">
            <div class="container-fluid">

                <?= $this->renderSection('content') ?>

            </div>
        </section>

    </div>

    <?= $this->include('layout/footer') ?>

</div>

</body>
</html>
