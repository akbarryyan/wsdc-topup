<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <section class="mb-8 space-y-2">
        <?php if (session()->getFlashdata('success')) : ?>
          <div class="relative rounded-md border bg-gradient-to-r bg-success to-info p-4 text-info-foreground">
            <div><div class="text-xl font-bold">Sukses!</div> <?= session()->getFlashdata('success') ?></div>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')) : ?>
          <div class="relative rounded-md border bg-gradient-to-r bg-destructive to-info p-4 text-info-foreground">
            <div><div class="text-xl font-bold">Gagal!</div> <?= session()->getFlashdata('error') ?></div>
          </div>
        <?php endif; ?>
      </section>

      <div class="pb-8 sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-base font-semibold leading-6 text-foreground">Kategori Akun</h1>
          <p class="text-murky-200 mt-2 text-sm">Data kategori untuk kebutuhan jual akun.</p>
        </div>
      </div>

      <div class="space-y-4">
        <div class="flex space-x-2">
          <a href="<?= base_url('id-id/admin/dashboard/kategori-akun/tambah') ?>" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100">Tambah Kategori Akun</a>
        </div>

        <div class="-mx-4 overflow-x-auto ring-1 ring-muted sm:mx-0 sm:rounded-lg">
          <table class="min-w-full divide-y divide-muted">
            <thead>
              <tr>
                <th class="px-3 py-3.5 text-left text-xs font-semibold text-foreground">#</th>
                <th class="px-3 py-3.5 text-left text-xs font-semibold text-foreground">Thumbnail</th>
                <th class="px-3 py-3.5 text-left text-xs font-semibold text-foreground">Banner</th>
                <th class="px-3 py-3.5 text-left text-xs font-semibold text-foreground">Nama</th>
                <th class="px-3 py-3.5 text-left text-xs font-semibold text-foreground">Sub Nama</th>
                <th class="px-3 py-3.5 text-left text-xs font-semibold text-foreground">Kode</th>
                <th class="px-3 py-3.5 text-left text-xs font-semibold text-foreground">Status</th>
                <th class="px-3 py-3.5 text-left text-xs font-semibold text-foreground">Created At</th>
                <th class="px-3 py-3.5 text-left text-xs font-semibold text-foreground">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($kategoriAkun)) : ?>
                <tr class="even:bg-muted/50">
                  <td colspan="9" class="px-3 py-6 text-center text-xs text-muted-foreground">Belum ada data kategori akun.</td>
                </tr>
              <?php endif; ?>
              <?php foreach ($kategoriAkun as $index => $item): ?>
                <tr class="even:bg-muted/50">
                  <td class="px-3 py-3.5 text-xs font-medium text-foreground"><?= $index + 1 ?></td>
                  <td class="px-3 py-3.5 text-xs font-medium text-foreground">
                    <?php if (!empty($item['thumbnail'])): ?>
                      <img src="<?= base_url('/img/kategori-akun/' . $item['thumbnail']) ?>" alt="<?= esc($item['nama']) ?>" class="h-12 w-12 rounded-md object-cover">
                    <?php else: ?>
                      <span class="text-muted-foreground">Belum ada</span>
                    <?php endif; ?>
                  </td>
                  <td class="px-3 py-3.5 text-xs font-medium text-foreground">
                    <?php if (!empty($item['banner'])): ?>
                      <img src="<?= base_url('/img/kategori-akun/' . $item['banner']) ?>" alt="<?= esc($item['nama']) ?>" class="h-12 w-20 rounded-md object-cover">
                    <?php else: ?>
                      <span class="text-muted-foreground">Belum ada</span>
                    <?php endif; ?>
                  </td>
                  <td class="px-3 py-3.5 text-xs font-medium text-foreground"><?= esc($item['nama']) ?></td>
                  <td class="px-3 py-3.5 text-xs font-medium text-foreground"><?= esc($item['sub_nama']) ?></td>
                  <td class="px-3 py-3.5 text-xs font-medium text-foreground"><?= esc($item['kode']) ?></td>
                  <td class="px-3 py-3.5 text-xs font-medium text-foreground">
                    <span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 <?= $item['status'] === 'active' ? 'bg-emerald-300 text-emerald-800' : 'bg-amber-300 text-amber-800' ?>">
                      <?= esc($item['status']) ?>
                    </span>
                  </td>
                  <td class="px-3 py-3.5 text-xs font-medium text-foreground"><?= esc($item['created_at']) ?></td>
                  <td class="px-3 py-3.5 text-xs font-medium text-foreground">
                    <div class="flex flex-wrap gap-2">
                      <a href="<?= base_url('id-id/admin/dashboard/kategori-akun/edit/' . $item['id']) ?>" class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 bg-sky-300 text-sky-800">Edit</a>
                      <a href="<?= base_url('id-id/admin/dashboard/kategori-akun/toggle-status/' . $item['id']) ?>" class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 <?= $item['status'] === 'active' ? 'bg-amber-300 text-amber-800' : 'bg-emerald-300 text-emerald-800' ?>"><?= $item['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></a>
                      <a href="<?= base_url('id-id/admin/dashboard/kategori-akun/hapus/' . $item['id']) ?>" class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 bg-rose-300 text-rose-800">Hapus</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
