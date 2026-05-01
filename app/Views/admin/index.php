<?php $this->extend('admin/template'); ?>
<?php $this->section('content'); ?>

<div class="relative bg-background text-foreground">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div class="grid grid-cols-1 gap-8 lg:gap-8 xl:grid-cols-2">
        <div class="col-span-1 lg:col-span-2">
          <h1 class="pb-4 text-lg font-semibold">Transaksi Hari Ini</h1>
          <div class="mt-4 grid grid-cols-2 gap-4 xl:mt-8 xl:grid-cols-4 xl:gap-8">
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-warning bg-warning/50 duration-200 ease-in-out hover:bg-warning/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($rupiahPembelianPendingToday ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium"><?php echo number_format($totalPembelianPendingToday, 0, ',', '.'); ?>x</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-info bg-info/50 duration-200 ease-in-out hover:bg-info/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($rupiahPembelianProsesToday ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium"><?php echo number_format($totalPembelianProsesToday, 0, ',', '.'); ?>x</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-success bg-success/50 duration-200 ease-in-out hover:bg-success/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($rupiahPembelianSuksesToday ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium"><?php echo number_format($totalPembelianSuksesToday, 0, ',', '.'); ?>x</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-destructive bg-destructive/50 duration-200 ease-in-out hover:bg-destructive/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($rupiahPembelianGagalToday ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium"><?php echo number_format($totalPembelianGagalToday, 0, ',', '.'); ?>x</div>
            </div>
          </div>
        </div>
        <div class="col-span-1 lg:col-span-2">
          <h1 class="pb-4 text-lg font-semibold">Transaksi Keseluruhan</h1>
          <div class="mt-4 grid grid-cols-2 gap-4 xl:mt-8 xl:grid-cols-4 xl:gap-8">
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-warning bg-warning/50 duration-200 ease-in-out hover:bg-warning/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($rupiahPembelianPending ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium"><?php echo number_format($totalPembelianPending, 0, ',', '.'); ?>x</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-info bg-info/50 duration-200 ease-in-out hover:bg-info/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($rupiahPembelianProses ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium"><?php echo number_format($totalPembelianProses, 0, ',', '.'); ?>x</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-success bg-success/50 duration-200 ease-in-out hover:bg-success/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($rupiahPembelianSukses ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium"><?php echo number_format($totalPembelianSukses, 0, ',', '.'); ?>x</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-destructive bg-destructive/50 duration-200 ease-in-out hover:bg-destructive/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($rupiahPembelianGagal ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium"><?php echo number_format($totalPembelianGagal, 0, ',', '.'); ?>x</div>
            </div>
          </div>
        </div>
        <div class="col-span-1 lg:col-span-2">
          <h1 class="pb-4 text-lg font-semibold">Keuntungan</h1>
          <div class="grid grid-cols-2 gap-4 xl:gap-8">
            <div class="flex flex-col items-center justify-center rounded-lg border bg-card p-6 col-span-2 duration-200 ease-in-out hover:bg-card/75 xl:col-span-1">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($totalKeuntunganToday ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium">Hari Ini</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border bg-card p-6 col-span-2 duration-200 ease-in-out hover:bg-card/75 xl:col-span-1">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($totalKeuntungan ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium">Keseluruhan</div>
            </div>
          </div>
        </div>
        <div class="col-span-1 lg:col-span-2">
          <h1 class="pb-4 text-lg font-semibold">Data Lainnya</h1>
          <div class="grid grid-cols-1 gap-4 xl:gap-8">
            <div class="flex flex-col items-center justify-center rounded-lg border bg-card p-6 col-span-2 duration-200 ease-in-out hover:bg-card/75 xl:col-span-1">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($totalAmountTupupSukses ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm font-medium"><?php echo number_format($totalTupupSukses, 0, ',', '.'); ?>x</div>
              <div class="pt-4 text-sm font-medium">Total deposit</div>
            </div>
          </div>
          <div class="mt-4 grid grid-cols-2 gap-4 xl:mt-8 xl:grid-cols-4 xl:gap-8">
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 duration-200 ease-in-out bg-card hover:bg-card/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= number_format($totalSaldoUser ?? 0, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm">Saldo Member</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 duration-200 ease-in-out bg-card hover:bg-card/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?php echo number_format($totalUser, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm">Total Member</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 duration-200 ease-in-out bg-card hover:bg-card/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?php echo number_format($totalGames, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm">Games</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 duration-200 ease-in-out bg-card hover:bg-card/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?php echo number_format($totalProduk, 0, ',', '.'); ?></div>
              <div class="pt-4 text-sm">Produk</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <script>
      showToastrJquery("success", "<?= session()->getFlashdata('success') ?>");

      function showToastrJquery(type, message, scrollTo = null) {
        toastr[type](message, '', {
          positionClass: 'toast-top-center',
          timeOut: 3000
        });
        if (scrollTo) {
          $('html,body').animate({
            scrollTop: $(scrollTo).offset().top - 150
          }, 400);
        }
      }
    </script>
  <?php endif; ?>

  <?php $this->endSection(); ?>