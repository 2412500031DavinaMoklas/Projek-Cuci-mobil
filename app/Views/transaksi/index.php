<?= view('layout/header') ?>

<div class="container-fluid">
  <div class="row">

    <?= view('layout/sidebar') ?>

    <main class="col-md-9 col-lg-10 px-md-4 py-4">

        <h3 class="fw-semibold mb-4">Transactions (POS)</h3>

        <div class="row g-4">
            <div class="col-lg-8">
                <?= view('transaksi/_customer') ?>
                <?= view('transaksi/_services') ?>
            </div>
            <div class="col-lg-4">
                <?= view('transaksi/_order_summary') ?>
            </div>
        </div>

    </main>

  </div>
</div>

<?= view('layout/footer') ?>
<?= view('transaksi/_script') ?>
