<?php $this->extend("admin/template"); ?>
<?= $this->section("content") ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view("partials/aside-admin") ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url(
          "id-id/admin/dashboard/metode-pembayaran"
        ) ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
              <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
            </svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Tambah Metode</h3>
                </div>
                <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url(
                  "id-id/admin/dashboard/metode/tambah"
                ) ?>" method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <div class="col-span-2">
                    <label for="gambar" class="block text-xs font-medium text-foreground pb-2">Logo</label>
                    
                    <div class="mt-2">
                      <img id="logoPreview" src="" alt="Preview Logo" class="max-h-32 rounded-md hidden">
                    </div>
                  
                    <div class="w-full relative mt-2">
                      <label for="gambar" class="flex items-center justify-between gap-2 cursor-pointer rounded-md border border-border bg-input px-3 py-2 text-xs text-muted-foreground hover:bg-accent transition-all duration-200">
                        <span class="truncate" id="logoLabel">Pilih file logo...</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0-8l-3 3m3-3l3 3M12 4v4m0-4l-3 3m3-3l3 3" /></svg>
                      </label>
                      <input type="file" name="gambar" id="gambar" class="hidden" accept="image/*"/>
                    </div>
                    <span class="text-xs text-destructive mt-1 block" id="logoErr"></span>
                  </div>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Nama Metode</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="nama" placeholder="Masukkan nama metode"></div>
                      <span class="text-xs text-destructive" id="namaErr"></span>
                  </div>
                  <div class="col-span-2"><label for="keterangan" class="block text-xs font-medium text-foreground pb-2">Keterangan</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="keterangan" placeholder="Masukkan keterangan"></div>
                      <span class="text-xs text-destructive" id="keteranganErr"></span>
                  </div>
                  <div class="col-span-2"><label for="kode" class="block text-xs font-medium text-foreground pb-2">Kode</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="kode" placeholder="Masukkan kode">
                    </div>
                    <span class="text-xs text-destructive" id="kodeErr"></span>
                  </div>
                  <div class="col-span-2"><label for="kategori" class="block text-xs font-medium text-foreground pb-2">Kategori</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="kategori">
                        <option value="saldo">Saldo</option>
                        <option value="qris">Qris</option>
                        <option value="ewallet">Ewallet</option>
                        <option value="virtual-account">Virtual Account</option>
                        <option value="retail">Retail</option>
                        <option value="pulsa">Pulsa</option>
                      </select></div>
                      <span class="text-xs text-destructive" id="kategoriErr"></span>
                  </div>
                  <div class="col-span-2"><label for="kategori" class="block text-xs font-medium text-foreground pb-2">Manage</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="web_manage">
                        <option value="web-topup">Web Topup</option>
                        <option value="topup-saldo">Topup Saldo</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-span-2"><label for="kode" class="block text-xs font-medium text-foreground pb-2">Provider</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="provider" placeholder="Masukkan Provider"></div>
                      <span class="text-xs text-destructive" id="providerErr"></span>
                  </div>
                  <div class="">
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
  document.addEventListener("DOMContentLoaded", function () {
    const profilForm = document.getElementById("formTambah");
    if (profilForm) {
      profilForm.addEventListener("submit", function (e) {
        let hasError = false;
  
        const nama = profilForm.querySelector('[name="nama"]');
        const keterangan = profilForm.querySelector('[name="keterangan"]');
        const kode = profilForm.querySelector('[name="kode"]');
        const kategori = profilForm.querySelector('[name="kategori"]');
        const gambar = profilForm.querySelector('[name="gambar"]');
        const provider = profilForm.querySelector('[name="provider"]');
        
        if (!gambar.files[0]) {
          document.getElementById('logoErr').textContent = 'Logo adalah field yang wajib di isi';
          hasError = true;
        }
        if (!nama.value.trim()) {
          document.getElementById('namaErr').textContent = 'Nama metode adalah field yang wajib di isi';
          hasError = true;
        }
        if (!keterangan.value.trim()) {
          document.getElementById('keteranganErr').textContent = 'Keterangan adalah field yang wajib di isi';
          hasError = true;
        }
        if (!kode.value.trim()) {
          document.getElementById('kodeErr').textContent = 'Kode adalah field yang wajib di isi';
          hasError = true;
        }
        if (!kategori.value.trim()) {
          document.getElementById('kategoriErr').textContent = 'Kategori adalah field yang wajib di isi';
          hasError = true;
        }
        if (!provider.value.trim()) {
          document.getElementById('providerErr').textContent = 'Provider adalah field yang wajib di isi';
          hasError = true;
        }
  
        if (hasError) e.preventDefault();
      });
    }
  });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const gambarInput = document.getElementById('gambar');
  const labelSpanGambar = document.getElementById('logoLabel');
  const previewImg = document.getElementById('logoPreview');
  
  gambarInput.addEventListener('change', function () {
    const file = this.files[0];
    labelSpanGambar.textContent = file?.name || 'Pilih file logo...';

    if (file) {
      const reader = new FileReader();
      reader.onload = function (e) {
        previewImg.src = e.target.result;
        previewImg.classList.remove('hidden');
      };
      reader.readAsDataURL(file);
    } else {
      previewImg.classList.add('hidden');
      previewImg.src = '';
    }
  });
});
</script>


<?= $this->endSection() ?>
