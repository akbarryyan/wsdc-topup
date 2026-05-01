<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>

    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>

        <!-- Tombol Kembali -->
        <div>
          <a
            class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium border border-border/50 bg-transparent hover:bg-accent/75 h-8 px-4 pl-3 gap-x-2"
            href="<?= base_url('id-id/admin/dashboard/produk') ?>"
          >
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
              class="h-4 w-4">
              <path fill-rule="evenodd"
                d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10z"
                clip-rule="evenodd"></path>
            </svg>
            <span>Kembali</span>
          </a>
        </div>

        <!-- Form -->
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">

            <div class="space-y-6">
              <h3 class="text-base font-semibold leading-6 text-foreground">
                Edit Layanan & Gambar Produk
              </h3>

              <form
                id="formMassal"
                class="grid grid-cols-2 gap-4"
                action="<?= base_url('id-id/admin/dashboard/produk/update-type') ?>"
                method="post"
                enctype="multipart/form-data"
              >

                <!-- Hidden IDs Produk -->
                <?php foreach ($produkList as $produk): ?>
                  <input type="hidden" name="ids[]" value="<?= $produk['id'] ?>">
                <?php endforeach; ?>

                <!-- Dropdown Layanan -->
                <div class="col-span-2">
                  <label for="tipe" class="block text-xs font-medium text-foreground pb-2">
                    Pilih Layanan
                  </label>

                  <select
                    name="tipe"
                    id="tipe"
                    class="w-full rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:border-primary focus:ring-1 focus:ring-primary"
                  >
                    <option value="">-- Pilih Layanan --</option>

                    <?php if (!empty($layanan)): ?>
                      <?php foreach ($layanan as $l): ?>
                        <option value="<?= $l['id']; ?>">
                          <?= $l['nama']; ?>
                        </option>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <option value="">Tidak ada layanan tersedia</option>
                    <?php endif; ?>

                  </select>

                  <span class="text-xs text-destructive mt-1 block" id="tipeErr"></span>
                </div>

                <!-- Upload Logo -->
                <div class="col-span-2">
                  <label for="logo" class="block text-xs font-medium text-foreground pb-2">
                    Upload Logo Produk (Opsional)
                  </label>

                  <!-- Preview -->
                  <div class="mt-2">
                    <img id="logoPreview"
                      src=""
                      class="max-h-24 rounded-md hidden"
                      alt="Preview Logo">
                  </div>

                  <!-- Input -->
                  <div class="w-full relative mt-2">
                    <label
                      for="logo"
                      class="flex items-center justify-between gap-2 cursor-pointer rounded-md border border-border bg-input px-3 py-2 text-xs text-muted-foreground hover:bg-accent transition-all"
                    >
                      <span class="truncate" id="logoLabel">Pilih file logo...</span>

                      <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4 text-foreground"
                        fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0-8l-3 3m3-3l3 3" />
                      </svg>
                    </label>

                    <input
                      type="file"
                      name="logo"
                      id="logo"
                      class="hidden"
                      accept="image/*"
                    />
                  </div>

                  <span class="text-xs text-destructive mt-1 block" id="logoErr"></span>
                </div>

                <!-- Tombol Simpan -->
                <div class="col-span-2">
                  <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-6 text-sm font-medium"
                  >
                    Simpan Perubahan
                  </button>
                </div>

              </form>

            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- VALIDASI -->
<script>
document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("formMassal");
  const tipe = document.getElementById("tipe");

  form.addEventListener("submit", function(e){

    let error = false;

    if (!tipe.value) {
      document.getElementById("tipeErr").textContent =
        "Layanan wajib dipilih!";
      error = true;
    } else {
      document.getElementById("tipeErr").textContent = "";
    }

    if (error) e.preventDefault();
  });

});
</script>

<!-- PREVIEW LOGO -->
<script>
document.addEventListener("DOMContentLoaded", function () {

  const input = document.getElementById("logo");
  const label = document.getElementById("logoLabel");
  const preview = document.getElementById("logoPreview");

  input.addEventListener("change", function(){

    const file = this.files[0];
    label.textContent = file?.name || "Pilih file logo...";

    if (file) {
      const reader = new FileReader();
      reader.onload = function(e){
        preview.src = e.target.result;
        preview.classList.remove("hidden");
      };
      reader.readAsDataURL(file);
    } else {
      preview.src = "";
      preview.classList.add("hidden");
    }

  });

});
</script>

<?= $this->endSection(); ?>