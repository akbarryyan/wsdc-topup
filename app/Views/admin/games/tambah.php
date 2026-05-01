<?php $this->extend("admin/template"); ?>
<?= $this->section("content") ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view("partials/aside-admin") ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url(
          "id-id/admin/dashboard/games"
        ) ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
              <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
            </svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Tambah Games</h3>
                </div>
                <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url(
                  "id-id/admin/dashboard/games/tambah"
                ) ?>" method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Nama Games</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="nama" placeholder="Masukkan nama games">
                    </div>
                    <span class="text-xs text-destructive" id="namaErr"></span>
                  </div>
                  <div class="col-span-2"><label for="sub_nama" class="block text-xs font-medium text-foreground pb-2">Sub Nama Games</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="sub_nama" placeholder="Masukkan sub nama games">
                    </div>
                    <span class="text-xs text-destructive" id="subErr"></span>
                  </div>
                  <div class="col-span-2"><label for="brand" class="block text-xs font-medium text-foreground pb-2">Brand</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="brand" placeholder="Masukkan brand games">
                    </div>
                    <span class="text-xs text-destructive" id="brandErr"></span>
                  </div>
                  <div class="col-span-2"><label for="game_type" class="block text-xs font-medium text-foreground pb-2">Type</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="game_type" placeholder="Masukkan type games">
                    </div>
                    <span class="text-xs text-destructive" id="typeErr"></span>
                  </div>
                  <div class="col-span-2"><label for="kategori" class="block text-xs font-medium text-foreground pb-2">Kategori</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="kategori">
                        <?php foreach ($kategori as $k): ?>
                          <option value="<?= $k["nama"] ?>"><?= $k["nama"] ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <span class="text-xs text-destructive" id="kategoriErr"></span>
                  </div>
                  <div class="col-span-2"><label for="tipe" class="block text-xs font-medium text-foreground pb-2">Tipe Populer?</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="tipe">
                        <option value="Tidak">Tidak</option>
                        <option value="Populer">Ya</option>
                      </select>
                    </div>
                    <span class="text-xs text-destructive" id="tipeErr"></span>
                  </div>
                  <div class="col-span-2"><label for="informasi" class="block text-xs font-medium text-foreground pb-2">Descripsi</label>
                    <div class="flex flex-col items-start">
                      <textarea class="w-full rounded-md border border-border bg-input p-2 text-xs text-foreground accent-background focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary placeholder:text-xs placeholder:text-muted-foreground" rows="5" name="informasi">Masukkan descripsi games</textarea>
                    </div>
                    <span class="text-xs text-destructive" id="descripsiErr"></span>
                  </div>
                  <div class="col-span-2"><label for="panduan" class="block text-xs font-medium text-foreground pb-2">Panduan ID</label>
                    <div class="flex flex-col items-start">
                      <textarea class="w-full rounded-md border border-border bg-input p-2 text-xs text-foreground accent-background focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary placeholder:text-xs placeholder:text-muted-foreground" rows="5" name="panduan">Masukkan panduan ID</textarea>
                    </div>
                    <span class="text-xs text-destructive" id="panduanErr"></span>
                  </div>
                  <div class="col-span-2"><label for="tipe_target" class="block text-xs font-medium text-foreground pb-2">Tipe Target Input</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="tipe_target">
                        <option value="Id">Satu Input</option>
                        <option value="Id-Server">Dua Input</option>
                        <option value="joki">Joki</option>
                      </select>
                    </div>
                    <span class="text-xs text-destructive" id="targetErr"></span>
                  </div>
                  <div class="col-span-2"><label for="tipe_target" class="block text-xs font-medium text-foreground pb-2">Field 1 (Kolom Inputan)</label>
                    <div class="flex flex-col-3 items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="inputs_1_title" placeholder="Title">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="inputs_1_name" placeholder="Name">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="inputs_1_type">
                        <option value="text">Text</option>
                        <option value="number">Number</option>
                        <option value="password">Password</option>
                        <option value="select">Select</option>
                      </select>
                    </div>
                    <button type="button" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 w-full" id="addMoreBtn">Add More</button>
                    <span class="text-xs text-destructive" id="targetErr"></span>
                  </div>
                  <div class="col-span-2" id="fieldsContainer"></div>
                  <div class="col-span-2"><label for="validasi_status" class="block text-xs font-medium text-foreground pb-2">Validasi Nickname</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="validasi_status">
                        <option value="NO">No</option>
                        <option value="YA">Ya</option>
                      </select>
                    </div>
                    <span class="text-xs text-destructive" id="nicknameErr"></span>
                  </div>
                  <div class="col-span-2"><label for="validasi_kode" class="block text-xs font-medium text-foreground pb-2">Validasi Kode</label>
                    <div class="flex flex-col">
                      <div class="flex items-center gap-x-4">
                        <div class="flex-1">
                          <div class="flex w-full flex-col items-start"><input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="text" placeholder="Masukkan validasi kode" name="validasi_kode"></div>
                        </div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" href="https://pastebin.com/raw/3dEUWfrs">Kode</a>
                      </div>
                      <div></div>
                    </div>
                    <span class="text-xs text-destructive" id="kodeErr"></span>
                  </div>
                  <div class="col-span-2">
                    <label for="gambar" class="block text-xs font-medium text-foreground pb-2">Logo</label>

                    <div class="mt-2">
                      <img id="logoPreview" src="" alt="Preview Logo" class="max-h-32 rounded-md hidden">
                    </div>

                    <div class="w-full relative mt-2">
                      <label for="gambar" class="flex items-center justify-between gap-2 cursor-pointer rounded-md border border-border bg-input px-3 py-2 text-xs text-muted-foreground hover:bg-accent transition-all duration-200">
                        <span class="truncate" id="logoLabel">Pilih file logo...</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0-8l-3 3m3-3l3 3M12 4v4m0-4l-3 3m3-3l3 3" />
                        </svg>
                      </label>
                      <input type="file" name="gambar" id="gambar" class="hidden" accept="image/*" />
                    </div>
                    <span class="text-xs text-destructive mt-1 block" id="logoErr"></span>
                  </div>
                  <div class="col-span-2">
                    <label for="banner" class="block text-xs font-medium text-foreground pb-2">Banner</label>

                    <div class="mt-2">
                      <img id="bannerPreview" src="" alt="Preview Logo" class="max-h-32 rounded-md hidden">
                    </div>

                    <div class="w-full relative mt-2">
                      <label for="banner" class="flex items-center justify-between gap-2 cursor-pointer rounded-md border border-border bg-input px-3 py-2 text-xs text-muted-foreground hover:bg-accent transition-all duration-200">
                        <span class="truncate" id="bannerLabel">Pilih file banner...</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0-8l-3 3m3-3l3 3M12 4v4m0-4l-3 3m3-3l3 3" />
                        </svg>
                      </label>
                      <input type="file" name="banner" id="banner" class="hidden" accept="image/*" />
                    </div>
                    <span class="text-xs text-destructive mt-1 block" id="bannerErr"></span>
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
    document.addEventListener("DOMContentLoaded", function() {
      const profilForm = document.getElementById("formTambah");
      if (profilForm) {
        profilForm.addEventListener("submit", function(e) {
          let hasError = false;

          const nama = profilForm.querySelector('[name="nama"]');
          const sub_nama = profilForm.querySelector('[name="sub_nama"]');
          const brand = profilForm.querySelector('[name="brand"]');
          const game_type = profilForm.querySelector('[name="game_type"]');
          const kategori = profilForm.querySelector('[name="kategori"]');
          const tipe = profilForm.querySelector('[name="tipe"]');
          const informasi = profilForm.querySelector('[name="informasi"]');
          const panduan = profilForm.querySelector('[name="panduan"]');
          const validasi_status = profilForm.querySelector('[name="validasi_status"]');
          const validasi_kode = profilForm.querySelector('[name="validasi_kode"]');
          const gambar = profilForm.querySelector('[name="gambar"]');
          const banner = profilForm.querySelector('[name="banner"]');

          if (!nama.value.trim()) {
            document.getElementById('namaErr').textContent = 'Nama games adalah field yang wajib di isi';
            hasError = true;
          }
          if (!sub_nama.value.trim()) {
            document.getElementById('subErr').textContent = 'Sub nama adalah field yang wajib di isi';
            hasError = true;
          }
          if (!brand.value.trim()) {
            document.getElementById('brandErr').textContent = 'Brand adalah field yang wajib di isi';
            hasError = true;
          }
          if (!game_type.value.trim()) {
            document.getElementById('typeErr').textContent = 'Type adalah field yang wajib di isi';
            hasError = true;
          }
          if (!kategori.value.trim()) {
            document.getElementById('kategoriErr').textContent = 'Kategori adalah field yang wajib di isi';
            hasError = true;
          }
          if (!tipe.value.trim()) {
            document.getElementById('tipeErr').textContent = 'Tipe adalah field yang wajib di isi';
            hasError = true;
          }
          if (!informasi.value.trim()) {
            document.getElementById('descripsiErr').textContent = 'Deskripsi adalah field yang wajib di isi';
            hasError = true;
          }
          if (!panduan.value.trim()) {
            document.getElementById('panduanErr').textContent = 'Panduan ID adalah field yang wajib di isi';
            hasError = true;
          }
          if (!validasi_status.value.trim()) {
            document.getElementById('nicknameErr').textContent = 'Validasi status adalah field yang wajib di isi';
            hasError = true;
          }
          if (!validasi_kode.value.trim()) {
            document.getElementById('kodeErr').textContent = 'Validasi kode adalah field yang wajib di isi, contoh: (-).';
            hasError = true;
          }
          if (!gambar.files[0]) {
            document.getElementById('logoErr').textContent = 'Logo adalah field yang wajib di isi';
            hasError = true;
          }
          if (!banner.files[0]) {
            document.getElementById('bannerErr').textContent = 'Banner adalah field yang wajib di isi';
            hasError = true;
          }

          if (hasError) e.preventDefault();
        });
      }
    });
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const gambarInput = document.getElementById('gambar');
      const labelSpanGambar = document.getElementById('logoLabel');
      const previewImg = document.getElementById('logoPreview');

      const banner = document.getElementById('banner');
      const bannerLabel = document.getElementById('bannerLabel');
      const bannerPreview = document.getElementById('bannerPreview');

      gambarInput.addEventListener('change', function() {
        const file = this.files[0];
        labelSpanGambar.textContent = file?.name || 'Pilih file logo...';

        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewImg.classList.remove('hidden');
          };
          reader.readAsDataURL(file);
        } else {
          previewImg.classList.add('hidden');
          previewImg.src = '';
        }
      });

      banner.addEventListener('change', function() {
        const file = this.files[0];
        bannerLabel.textContent = file?.name || 'Pilih file logo...';

        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            bannerPreview.src = e.target.result;
            bannerPreview.classList.remove('hidden');
          };
          reader.readAsDataURL(file);
        } else {
          bannerPreview.classList.add('hidden');
          bannerPreview.src = '';
        }
      });
    });
  </script>
<script>
    let fieldCount = 1;
    const addMoreBtn = document.getElementById('addMoreBtn');
    const fieldsContainer = document.getElementById('fieldsContainer');

    addMoreBtn.addEventListener('click', () => {
        fieldCount++;
        
        const newFieldWrapper = document.createElement('div');
        newFieldWrapper.classList.add('mb-4');

        const label = document.createElement('label');
        label.classList.add('block', 'text-xs', 'font-medium', 'text-foreground', 'pb-2');
        label.textContent = `Field ${fieldCount} (Kolom Inputan)`;

        const newFieldGroup = document.createElement('div');
        newFieldGroup.classList.add('flex', 'flex-col-3', 'items-start');

        newFieldGroup.innerHTML = `
            <input type="text" 
                name="inputs_${fieldCount}_title" 
                placeholder="Title"
                class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md">

            <input type="text" 
                name="inputs_${fieldCount}_name" 
                placeholder="Name"
                class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md">

            <select 
                name="inputs_${fieldCount}_type"
                class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md">
                <option value="text">Text</option>
                <option value="number">Number</option>
                <option value="password">Password</option>
                <option value="select">Select</option>
            </select>
        `;

        newFieldWrapper.appendChild(label);
        newFieldWrapper.appendChild(newFieldGroup);
        fieldsContainer.appendChild(newFieldWrapper);

        const newSelect = newFieldGroup.querySelector(`select[name="inputs_${fieldCount}_type"]`);

        newSelect.addEventListener('change', (event) => {

            const oldWrapper = newFieldWrapper.querySelector('.select-extra-wrapper');
            if (oldWrapper) oldWrapper.remove();

            if (event.target.value === 'select') {

                const selectWrapper = document.createElement('div');
                selectWrapper.classList.add('flex', 'flex-col-2', 'items-start', 'mt-2', 'select-extra-wrapper');

                const labelInput = document.createElement('input');
                labelInput.type = "text";
                labelInput.name = `inputs_${fieldCount}_label`;
                labelInput.placeholder = "Label (ex: Asia,America)";
                labelInput.className = "relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md";

                const valueInput = document.createElement('input');
                valueInput.type = "text";
                valueInput.name = `inputs_${fieldCount}_value`;
                valueInput.placeholder = "Value (ex: os_asia,os_usa)";
                valueInput.className = "relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md";

                selectWrapper.appendChild(labelInput);
                selectWrapper.appendChild(valueInput);

                newFieldWrapper.appendChild(selectWrapper);
            }
        });
    });
</script>


  <?= $this->endSection() ?>
