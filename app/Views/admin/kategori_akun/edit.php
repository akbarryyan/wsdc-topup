<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url('id-id/admin/dashboard/kategori-akun') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4"><path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path></svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Edit Kategori Akun</h3>
                </div>
                <form id="formEditKategoriAkun" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/admin/dashboard/kategori-akun/update/' . $kategoriAkun['id']) ?>" method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <div class="col-span-2">
                    <label class="block text-xs font-medium text-foreground pb-2">Nama</label>
                    <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="nama" value="<?= esc($kategoriAkun['nama']) ?>">
                    <span class="text-xs text-destructive" id="namaErr"></span>
                  </div>
                  <div class="col-span-2">
                    <label class="block text-xs font-medium text-foreground pb-2">Sub Nama</label>
                    <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="sub_nama" value="<?= esc($kategoriAkun['sub_nama']) ?>">
                    <span class="text-xs text-destructive" id="subNamaErr"></span>
                  </div>
                  <div class="col-span-2">
                    <label class="block text-xs font-medium text-foreground pb-2">Kode</label>
                    <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="kode" value="<?= esc($kategoriAkun['kode']) ?>">
                    <span class="text-xs text-destructive" id="kodeErr"></span>
                  </div>
                  <div class="col-span-2">
                    <label class="block text-xs font-medium text-foreground pb-2">Deskripsi</label>
                    <textarea class="w-full rounded-md border border-border bg-input p-2 text-xs text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" rows="5" name="deskripsi"><?= esc($kategoriAkun['deskripsi']) ?></textarea>
                    <span class="text-xs text-destructive" id="deskripsiErr"></span>
                  </div>
                  <div class="col-span-2">
                    <label class="block text-xs font-medium text-foreground pb-2">Status</label>
                    <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary !rounded-md" name="status">
                      <option value="active" <?= $kategoriAkun['status'] === 'active' ? 'selected' : '' ?>>active</option>
                      <option value="inactive" <?= $kategoriAkun['status'] === 'inactive' ? 'selected' : '' ?>>inactive</option>
                    </select>
                  </div>
                  <div class="col-span-2">
                    <label class="block text-xs font-medium text-foreground pb-2">Thumbnail</label>
                    <div class="mt-2">
                      <?php if (!empty($kategoriAkun['thumbnail'])): ?>
                        <img id="thumbnailPreview" src="<?= base_url('/img/kategori-akun/' . $kategoriAkun['thumbnail']) ?>" alt="Preview Thumbnail" class="max-h-32 rounded-md">
                      <?php else: ?>
                        <img id="thumbnailPreview" src="" alt="Preview Thumbnail" class="max-h-32 rounded-md hidden">
                      <?php endif; ?>
                    </div>
                    <div class="w-full relative mt-2">
                      <label for="thumbnail" class="flex items-center justify-between gap-2 cursor-pointer rounded-md border border-border bg-input px-3 py-2 text-xs text-muted-foreground hover:bg-accent transition-all duration-200">
                        <span class="truncate" id="thumbnailLabel"><?= !empty($kategoriAkun['thumbnail']) ? esc($kategoriAkun['thumbnail']) : 'Pilih file thumbnail...' ?></span>
                      </label>
                      <input type="file" name="thumbnail" id="thumbnail" class="hidden" accept="image/*" />
                    </div>
                  </div>
                  <div class="col-span-2">
                    <label class="block text-xs font-medium text-foreground pb-2">Banner</label>
                    <div class="mt-2">
                      <?php if (!empty($kategoriAkun['banner'])): ?>
                        <img id="bannerPreview" src="<?= base_url('/img/kategori-akun/' . $kategoriAkun['banner']) ?>" alt="Preview Banner" class="max-h-32 rounded-md">
                      <?php else: ?>
                        <img id="bannerPreview" src="" alt="Preview Banner" class="max-h-32 rounded-md hidden">
                      <?php endif; ?>
                    </div>
                    <div class="w-full relative mt-2">
                      <label for="banner" class="flex items-center justify-between gap-2 cursor-pointer rounded-md border border-border bg-input px-3 py-2 text-xs text-muted-foreground hover:bg-accent transition-all duration-200">
                        <span class="truncate" id="bannerLabel"><?= !empty($kategoriAkun['banner']) ? esc($kategoriAkun['banner']) : 'Pilih file banner...' ?></span>
                      </label>
                      <input type="file" name="banner" id="banner" class="hidden" accept="image/*" />
                    </div>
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
    const form = document.getElementById("formEditKategoriAkun");
    const thumbnailInput = document.getElementById("thumbnail");
    const bannerInput = document.getElementById("banner");

    function bindPreview(input, previewId, labelId, fallbackText) {
      input.addEventListener("change", function () {
        const preview = document.getElementById(previewId);
        const label = document.getElementById(labelId);
        const file = this.files[0];

        if (!file) {
          label.textContent = fallbackText;
          return;
        }

        label.textContent = file.name;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove("hidden");
      });
    }

    bindPreview(thumbnailInput, "thumbnailPreview", "thumbnailLabel", "Pilih file thumbnail...");
    bindPreview(bannerInput, "bannerPreview", "bannerLabel", "Pilih file banner...");

    form.addEventListener("submit", function (e) {
      let hasError = false;
      const fields = {
        nama: "Nama wajib diisi",
        sub_nama: "Sub nama wajib diisi",
        kode: "Kode wajib diisi",
        deskripsi: "Deskripsi wajib diisi"
      };

      document.getElementById("namaErr").textContent = "";
      document.getElementById("subNamaErr").textContent = "";
      document.getElementById("kodeErr").textContent = "";
      document.getElementById("deskripsiErr").textContent = "";

      Object.keys(fields).forEach(function (name) {
        const input = form.querySelector('[name="' + name + '"]');
        if (!input.value.trim()) {
          const errorId = name === "sub_nama" ? "subNamaErr" : name + "Err";
          document.getElementById(errorId).textContent = fields[name];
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
