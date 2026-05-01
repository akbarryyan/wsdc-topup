<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<?php
function medal($rank) {
    if ($rank === 1) return ' 🥇';
    if ($rank === 2) return ' 🥈';
    if ($rank === 3) return ' 🥉';
    return '';
}
?>

<main class="relative bg-background">
  <section id="leaderboard" class="relative pb-12 pt-24">
    <div class="container">
      <div class="mx-auto max-w-4xl text-center">
        <h2 class="text-base font-semibold leading-7 text-primary">Leaderboard</h2>
        <p class="mt-2 text-3xl font-bold tracking-tight text-foreground sm:text-4xl">Top 10 Pembelian Terbanyak di <?= strtoupper($web['web_title']) ?></p>
      </div>
      <p class="text-murky-400 mx-auto mt-6 max-w-3xl text-center text-lg leading-8">Berikut ini adalah daftar 10 pembelian terbanyak yang dilakukan oleh pelanggan kami. Data ini diambil dari sistem kami dan selalu diperbaharui.</p>
      <div class="isolate mx-auto mt-10 grid max-w-md grid-cols-1 gap-8 md:grid-cols-2 lg:mx-0 lg:max-w-none xl:grid-cols-3">
        <div>
          <h2 class="ml-3 inline-flex rounded-t-md border border-b-0 bg-muted px-4 py-1 text-xs leading-6">Top 10 - Hari Ini</h2>
          <div class="relative rounded-lg bg-muted/50 p-6 ring-1 ring-muted">
            <ul class="space-y-3 text-sm leading-6 text-foreground">
              <?php foreach ($leaderboardToday as $i => $row): ?>
              <li class="flex items-center justify-between gap-x-3">
                <div><?= ($i + 1) ?>. <?= esc($row['username']) . medal($i + 1) ?></div>
                <div>Rp&nbsp;<?= number_format($row['total_pembayaran'], 0, ',', '.') ?></div>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <div>
          <h2 class="ml-3 inline-flex rounded-t-md border border-b-0 bg-muted px-4 py-1 text-xs leading-6">Top 10 - Minggu Ini</h2>
          <div class="relative rounded-lg bg-muted/50 p-6 ring-1 ring-muted">
            <ul class="space-y-3 text-sm leading-6 text-foreground">
              <?php foreach ($leaderboardWeek as $i => $row): ?>
              <li class="flex items-center justify-between gap-x-3">
                <div><?= ($i + 1) ?>. <?= esc($row['username']) . medal($i + 1) ?></div>
                <div>Rp&nbsp;<?= number_format($row['total_pembayaran'], 0, ',', '.') ?></div>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <div>
          <h2 class="ml-3 inline-flex rounded-t-md border border-b-0 bg-muted px-4 py-1 text-xs leading-6">Top 10 - Bulan Ini</h2>
          <div class="relative rounded-lg bg-muted/50 p-6 ring-1 ring-muted">
            <ul class="space-y-3 text-sm leading-6 text-foreground">
              <?php foreach ($leaderboardMonth as $i => $row): ?>
              <li class="flex items-center justify-between gap-x-3">
                <div><?= ($i + 1) ?>. <?= esc($row['username']) . medal($i + 1) ?></div>
                <div>Rp&nbsp;<?= number_format($row['total_pembayaran'], 0, ',', '.') ?></div>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?= $this->endSection() ?>