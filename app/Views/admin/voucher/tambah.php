<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url('id-id/admin/dashboard/voucher') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
              <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
            </svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Tambah Voucher</h3>
                </div>
                <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/admin/dashboard/voucher/tambah') ?>" method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Kode</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="kode" placeholder="Masukkan kode voucher"></div>
                      <span class="text-xs text-destructive" id="kodeErr"></span>
                  </div>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Promo %</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="persen_diskon" placeholder="Masukkan persen contoh: 5/0.51 akan menjadi 5.0 dan 0.51"></div>
                      <span class="text-xs text-destructive" id="promoErr"></span>
                  </div>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Minimal Harga Pembelian</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="min_pembelian" placeholder="Masukkan harga contoh: 1000"></div>
                      <span class="text-xs text-destructive" id="minHargaErr"></span>
                  </div>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Maximal Harga Pembelian</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="max_pembelian" placeholder="Masukkan harga contoh: 50000"></div>
                      <span class="text-xs text-destructive" id="maxHargaErr"></span>
                  </div>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Minimal Pembelian Per ID</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="min_per_id" placeholder="Masukkan minimal pembelian ID contoh: 1"></div>
                      <span class="text-xs text-destructive" id="minIdErr"></span>
                  </div>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Untuk games? brand games</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="brand_tersedia" placeholder="Masukkan games brand contoh: mobile-legends-a, free-fire"></div>
                      <span class="text-xs text-destructive">Jika untuk semua games kosongkan</span>
                  </div>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Stock Voucher</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="stok" placeholder="Masukkan stok contoh: 100"></div>
                      <span class="text-xs text-destructive" id="stokErr"></span>
                  </div>
                  <div class="col-span-2"><label for="tipe" class="block text-xs font-medium text-foreground pb-2">Status</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="status">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                        <option value="habis">Habis</option>
                      </select></div>
                      <span class="text-xs text-destructive" id="statusErr"></span>
                  </div>
                  <div class="col-span-2"><label for="harga_fs_platinum" class="block text-xs font-medium text-foreground pb-2">Kadaluarsa</label>
                    <div class="flex flex-col items-start">
                      <input type="date" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="kadaluarsa"></div>
                      <span class="text-xs text-destructive" id="kadaluarsaErr"></span>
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
  
        const kode = profilForm.querySelector('[name="kode"]');
        const persenDiskon = profilForm.querySelector('[name="persen_diskon"]');
        const minPembelian = profilForm.querySelector('[name="min_pembelian"]');
        const maxPembelian = profilForm.querySelector('[name="max_pembelian"]');
        const minPerId = profilForm.querySelector('[name="min_per_id"]');
        const stok = profilForm.querySelector('[name="stok"]');
        const kadaluarsa = profilForm.querySelector('[name="kadaluarsa"]');
        
        if (!kode.value.trim()) {
          document.getElementById('kodeErr').textContent = 'Kode voucher adalah field yang wajib di isi';
          hasError = true;
        }
        if (!persenDiskon.value.trim()) {
          document.getElementById('promoErr').textContent = 'Promo adalah field yang wajib di isi';
          hasError = true;
        }
        if (!minPembelian.value.trim()) {
          document.getElementById('minHargaErr').textContent = 'Minimal pembelian adalah field yang wajib di isi';
          hasError = true;
        }
        if (!maxPembelian.value.trim()) {
          document.getElementById('maxHargaErr').textContent = 'Maximal pembelian adalah field yang wajib di isi';
          hasError = true;
        }
        if (!minPerId.value.trim()) {
          document.getElementById('minIdErr').textContent = 'Minimal Pembelian ID adalah field yang wajib di isi';
          hasError = true;
        }
        if (!stok.value.trim()) {
          document.getElementById('stokErr').textContent = 'Stok adalah field yang wajib di isi';
          hasError = true;
        }
        if (!kadaluarsa.value.trim()) {
          document.getElementById('kadaluarsaErr').textContent = 'Kadaluarsa adalah field yang wajib di isi';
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


<?= $this->endSection(); ?>