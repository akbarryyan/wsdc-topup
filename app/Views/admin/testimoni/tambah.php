<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" href="<?= base_url('id-id/admin/dashboard/testimoni') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path></svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-6">
              <div><h3 class="text-base font-semibold leading-6 text-foreground">Tambah Testimoni</h3></div>
              <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/admin/dashboard/testimoni/tambah') ?>" method="post">
                <?= csrf_field() ?>
                <div class="col-span-2 md:col-span-1">
                  <label class="block text-xs font-medium text-foreground pb-2">Username</label>
                  <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="username" placeholder="Contoh: udi123" value="<?= old('username') ?>">
                </div>
                <div class="col-span-2 md:col-span-1">
                  <label class="block text-xs font-medium text-foreground pb-2">WhatsApp</label>
                  <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="whatsapp" placeholder="Contoh: 08123456789" value="<?= old('whatsapp') ?>">
                </div>
                <div class="col-span-2 md:col-span-1">
                  <label class="block text-xs font-medium text-foreground pb-2">Game</label>
                  <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="game" placeholder="Contoh: FREE FIRE" value="<?= old('game') ?>">
                  <span class="text-xs text-destructive" id="gameErr"></span>
                </div>
                <div class="col-span-2 md:col-span-1">
                  <label class="block text-xs font-medium text-foreground pb-2">Produk</label>
                  <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="produk" placeholder="Contoh: 1075 Diamond (Indonesia)" value="<?= old('produk') ?>">
                </div>
                <div class="col-span-2 md:col-span-1">
                  <label class="block text-xs font-medium text-foreground pb-2">Order ID</label>
                  <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="order_id" placeholder="Opsional" value="<?= old('order_id') ?>">
                </div>
                <div class="col-span-2 md:col-span-1">
                  <label class="block text-xs font-medium text-foreground pb-2">Rating</label>
                  <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                      <option value="<?= $i ?>" <?= old('rating', '5') == (string) $i ? 'selected' : '' ?>><?= $i ?> Bintang</option>
                    <?php endfor; ?>
                  </select>
                </div>
                <div class="col-span-2">
                  <label class="block text-xs font-medium text-foreground pb-2">Status</label>
                  <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="status">
                    <option value="ya" <?= old('status', 'ya') === 'ya' ? 'selected' : '' ?>>Tampilkan</option>
                    <option value="tidak" <?= old('status') === 'tidak' ? 'selected' : '' ?>>Simpan sebagai draft</option>
                  </select>
                </div>
                <div class="col-span-2">
                  <label class="block text-xs font-medium text-foreground pb-2">Isi Testimoni</label>
                  <textarea class="w-full rounded-md border-0 bg-input p-2 text-xs text-foreground accent-background ring-0 placeholder:text-xs placeholder:text-muted-foreground focus:border-transparent focus:ring-transparent" rows="5" name="note" placeholder="Tulis testimoni pelanggan di sini..."><?= old('note') ?></textarea>
                  <span class="text-xs text-destructive" id="noteErr"></span>
                </div>
                <div class="col-span-2">
                  <span class="text-xs text-destructive" id="identityErr"></span>
                </div>
                <div>
                  <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="submit">Simpan</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("formTambah");

    form.addEventListener("submit", function(e) {
      let hasError = false;
      const username = form.querySelector('[name="username"]').value.trim();
      const whatsapp = form.querySelector('[name="whatsapp"]').value.trim();
      const game = form.querySelector('[name="game"]').value.trim();
      const note = form.querySelector('[name="note"]').value.trim();

      document.getElementById("identityErr").textContent = "";
      document.getElementById("gameErr").textContent = "";
      document.getElementById("noteErr").textContent = "";

      if (!username && !whatsapp) {
        document.getElementById("identityErr").textContent = "Username atau WhatsApp wajib diisi.";
        hasError = true;
      }

      if (!game) {
        document.getElementById("gameErr").textContent = "Game wajib diisi.";
        hasError = true;
      }

      if (!note) {
        document.getElementById("noteErr").textContent = "Isi testimoni wajib diisi.";
        hasError = true;
      }

      if (hasError) {
        e.preventDefault();
      }
    });
  });
</script>

<?= $this->endSection(); ?>
