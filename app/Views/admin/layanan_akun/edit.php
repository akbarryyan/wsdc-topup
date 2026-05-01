<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url('id-id/admin/dashboard/layanan-akun') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4"><path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path></svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Edit Layanan Akun</h3>
                </div>
                <form id="formEditLayananAkun" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/admin/dashboard/layanan-akun/update/' . $layananAkun['id']) ?>" method="post">
                  <?= csrf_field() ?>
                  <div class="col-span-2">
                    <label class="block text-xs font-medium text-foreground pb-2">Kategori Akun</label>
                    <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="kategori_akun_id">
                      <option value="">Pilih kategori akun</option>
                      <?php foreach ($kategoriAkun as $item): ?>
                        <option value="<?= $item['id'] ?>" <?= (int) $layananAkun['kategori_akun_id'] === (int) $item['id'] ? 'selected' : '' ?>><?= esc($item['nama']) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <span class="text-xs text-destructive" id="kategoriAkunErr"></span>
                  </div>
                  <div class="col-span-2"><label class="block text-xs font-medium text-foreground pb-2">Nama Layanan</label><input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="nama_layanan" value="<?= esc($layananAkun['nama_layanan']) ?>"><span class="text-xs text-destructive" id="namaLayananErr"></span></div>
                  <div class="col-span-2"><label class="block text-xs font-medium text-foreground pb-2">Harga</label><input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="harga" value="<?= esc($layananAkun['harga']) ?>"><span class="text-xs text-destructive" id="hargaErr"></span></div>
                  <div class="col-span-2"><label class="block text-xs font-medium text-foreground pb-2">Harga Member</label><input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="harga_member" value="<?= esc($layananAkun['harga_member']) ?>"><span class="text-xs text-destructive" id="hargaMemberErr"></span></div>
                  <div class="col-span-2"><label class="block text-xs font-medium text-foreground pb-2">Harga Platinum</label><input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="harga_platinum" value="<?= esc($layananAkun['harga_platinum']) ?>"><span class="text-xs text-destructive" id="hargaPlatinumErr"></span></div>
                  <div class="col-span-2"><label class="block text-xs font-medium text-foreground pb-2">Harga Gold</label><input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="harga_gold" value="<?= esc($layananAkun['harga_gold']) ?>"><span class="text-xs text-destructive" id="hargaGoldErr"></span></div>
                  <div class="col-span-2">
                    <label class="block text-xs font-medium text-foreground pb-2">Status</label>
                    <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="status">
                      <option value="active" <?= $layananAkun['status'] === 'active' ? 'selected' : '' ?>>active</option>
                      <option value="inactive" <?= $layananAkun['status'] === 'inactive' ? 'selected' : '' ?>>inactive</option>
                    </select>
                  </div>
                  <div>
                    <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="submit">Update</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("formEditLayananAkun");
    form.addEventListener("submit", function (e) {
      let hasError = false;
      const required = [
        ["kategori_akun_id", "kategoriAkunErr", "Kategori akun wajib dipilih"],
        ["nama_layanan", "namaLayananErr", "Nama layanan wajib diisi"],
        ["harga", "hargaErr", "Harga wajib diisi"],
        ["harga_member", "hargaMemberErr", "Harga member wajib diisi"],
        ["harga_platinum", "hargaPlatinumErr", "Harga platinum wajib diisi"],
        ["harga_gold", "hargaGoldErr", "Harga gold wajib diisi"]
      ];

      required.forEach(function (item) {
        document.getElementById(item[1]).textContent = "";
        const input = form.querySelector('[name="' + item[0] + '"]');
        if (!input.value.trim()) {
          document.getElementById(item[1]).textContent = item[2];
          hasError = true;
        }
      });

      if (hasError) {
        e.preventDefault();
      }
    });
  });
</script>

<?= $this->endSection(); ?>
