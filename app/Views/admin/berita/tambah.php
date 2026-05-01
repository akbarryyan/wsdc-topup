<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<style>
  .ck-editor__editable_inline {
    min-height: 250px;
    max-height: 500px;
    overflow-y: auto;
    box-sizing: border-box;
  }

  .ck-editor {
    width: 100% !important;
    max-width: 100% !important;
  }

  .ck.ck-editor__main>.ck-editor__editable {
    padding: 0.75rem !important;
    border: none !important;
    border-radius: 0.5rem !important;
    background-color: #1e1e1e;
    color: #fff;
  }
</style>


<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url('id-id/admin/dashboard/berita') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
              <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
            </svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Tambah Berita</h3>
                </div>
                <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/admin/dashboard/berita/tambah') ?>" method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <div class="col-span-2">
                    <label for="gambar" class="block text-xs font-medium text-foreground pb-2">Logo</label>

                    <div class="mt-2">
                      <img id="logoPreview" src="" alt="Preview Logo" class="max-h-32 rounded-md h-9 w-9 w-12 hidden">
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
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Judul</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="judul" placeholder="Masukkan judul">
                    </div>
                    <span class="text-xs text-destructive" id="judulErr"></span>
                  </div>
                  <div class="col-span-2"><label for="deskripsi" class="block text-xs font-medium text-foreground pb-2">Deskripsi / Isi</label>
                    <div class="flex flex-col items-start">
                      <textarea class="w-full rounded-md border-0 bg-input p-2 text-xs text-foreground" rows="5" name="deskripsi" id="deskripsi"></textarea>
                    </div>
                    <span class="text-xs text-destructive" id="deskripsiErr"></span>
                  </div>
                  <div class="col-span-2"><label for="games" class="block text-xs font-medium text-foreground pb-2">tag</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="games" placeholder="Masukkan tag max. 1">
                    </div>
                    <span class="text-xs text-destructive" id="gamesErr"></span>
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
    let deskripsiEditor;

    document.addEventListener("DOMContentLoaded", function() {
      ClassicEditor
        .create(document.querySelector('#deskripsi'))
        .then(editor => {
          deskripsiEditor = editor;
        })
        .catch(error => {
          console.error(error);
        });

      const profilForm = document.getElementById("formTambah");
      if (profilForm) {
        profilForm.addEventListener("submit", function(e) {
          let hasError = false;

          const gambar = profilForm.querySelector('[name="gambar"]');
          const judul = profilForm.querySelector('[name="judul"]');
          const games = profilForm.querySelector('[name="games"]');

          const deskripsiValue = deskripsiEditor.getData().trim();

          if (!gambar.files[0]) {
            document.getElementById('logoErr').textContent = 'Logo adalah field yang wajib di isi';
            hasError = true;
          } else {
            document.getElementById('logoErr').textContent = '';
          }

          if (!judul.value.trim()) {
            document.getElementById('judulErr').textContent = 'Judul adalah field yang wajib di isi';
            hasError = true;
          } else {
            document.getElementById('judulErr').textContent = '';
          }

          if (!deskripsiValue) {
            document.getElementById('deskripsiErr').textContent = 'Deskripsi adalah field yang wajib di isi';
            hasError = true;
          } else {
            document.getElementById('deskripsiErr').textContent = '';
          }

          if (!games.value.trim()) {
            document.getElementById('gamesErr').textContent = 'Games adalah field yang wajib di isi. contoh: free fire';
            hasError = true;
          } else {
            document.getElementById('gamesErr').textContent = '';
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
    });
  </script>



  <?= $this->endSection(); ?>