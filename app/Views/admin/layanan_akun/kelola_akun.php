<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <section class="mb-8 space-y-2">
        <?php if (session()->getFlashdata('success')) : ?>
          <div class="relative rounded-md border bg-gradient-to-r bg-success to-info p-4 text-info-foreground"><div><div class="text-xl font-bold">Sukses!</div> <?= session()->getFlashdata('success') ?></div></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')) : ?>
          <div class="relative rounded-md border bg-gradient-to-r bg-destructive to-info p-4 text-info-foreground"><div><div class="text-xl font-bold">Gagal!</div> <?= session()->getFlashdata('error') ?></div></div>
        <?php endif; ?>
      </section>

      <section class="mb-6 flex items-start justify-between gap-4">
        <div>
          <a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" href="<?= base_url('id-id/admin/dashboard/layanan-akun') ?>" style="outline: none;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4"><path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path></svg>
            <span>Kembali</span>
          </a>
          <h1 class="mt-4 text-base font-semibold leading-6 text-foreground">Kelola Akun</h1>
          <p class="mt-2 text-sm text-muted-foreground">
            Layanan: <span class="font-semibold text-foreground"><?= esc($layananAkun['nama_layanan']) ?></span>
            - Kategori: <span class="font-semibold text-foreground"><?= esc($layananAkun['kategori_akun_nama'] ?? '-') ?></span>
          </p>
        </div>
      </section>

      <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-border/50 bg-card p-6 shadow-sm">
          <h2 class="text-sm font-semibold text-foreground">Input Data Akun</h2>
          <p class="mt-2 text-xs text-muted-foreground">Satu akun per baris dengan format <code>email:password</code> atau <code>username:password</code>.</p>

          <form class="mt-4 space-y-4" action="<?= base_url('id-id/admin/dashboard/layanan-akun/kelola-akun/' . $layananAkun['id']) ?>" method="post">
            <div>
              <label for="data_akun" class="mb-2 block text-xs font-medium text-foreground">Data Akun</label>
              <textarea id="data_akun" name="data_akun" rows="14" class="block w-full rounded-lg border border-border/50 bg-background px-3 py-2 text-sm text-foreground focus:border-primary focus:outline-none" placeholder="akunsatu@gmail.com:1234321&#10;akundua@gmail.com:1234321&#10;usernameakun:546754"><?= old('data_akun') ?></textarea>
            </div>
            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100">Simpan Data Akun</button>
          </form>
        </div>

        <div class="rounded-xl border border-border/50 bg-card p-6 shadow-sm">
          <h2 class="text-sm font-semibold text-foreground">Stok Akun Tersimpan</h2>
          <p class="mt-2 text-xs text-muted-foreground">Total stok: <?= count($stokAkun) ?> akun.</p>

          <div class="mt-4 max-h-[420px] overflow-auto rounded-lg border border-border/50">
            <table class="min-w-full divide-y divide-muted">
              <thead class="bg-muted/50">
                <tr>
                  <th class="px-3 py-3 text-left text-xs font-semibold text-foreground">Credential</th>
                  <th class="px-3 py-3 text-left text-xs font-semibold text-foreground">Password</th>
                  <th class="px-3 py-3 text-left text-xs font-semibold text-foreground">Status</th>
                  <th class="px-3 py-3 text-left text-xs font-semibold text-foreground">Created At</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($stokAkun)) : ?>
                  <tr><td colspan="4" class="px-3 py-6 text-center text-xs text-muted-foreground">Belum ada stok akun untuk layanan ini.</td></tr>
                <?php endif; ?>
                <?php foreach ($stokAkun as $item) : ?>
                  <tr class="even:bg-muted/30">
                    <td class="px-3 py-3 text-xs font-medium text-foreground"><?= esc($item['credential']) ?></td>
                    <td class="px-3 py-3 text-xs font-medium text-foreground"><?= esc($item['password_akun']) ?></td>
                    <td class="px-3 py-3 text-xs font-medium text-foreground">
                      <span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 <?= $item['status'] === 'available' ? 'bg-emerald-300 text-emerald-800' : 'bg-amber-300 text-amber-800' ?>">
                        <?= esc($item['status']) ?>
                      </span>
                    </td>
                    <td class="px-3 py-3 text-xs font-medium text-foreground"><?= esc($item['created_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
