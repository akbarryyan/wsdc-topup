<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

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
      <section class="mb-8 space-y-2">
        <?php if (session()->getFlashdata('success')) : ?>
          <div class="relative rounded-md border bg-gradient-to-r bg-success to-info p-4 text-info-foreground">
            <div>
              <div class="text-xl font-bold">Sukses!</div> <?= session()->getFlashdata('success') ?>
            </div>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')) : ?>
          <div class="relative rounded-md border bg-gradient-to-r bg-destructive to-info p-4 text-info-foreground">
            <div>
              <div class="text-xl font-bold">Gagal!</div> <?= session()->getFlashdata('error') ?>
            </div>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('info')) : ?>
          <div class="relative rounded-md border bg-gradient-to-r from-info/50 to-info p-4 text-info-foreground">
            <div>
              <div class="text-xl font-bold">Warning!</div> <?= session()->getFlashdata('info') ?>
            </div>
          </div>
        <?php endif; ?>
      </section>
      <div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/admin/dashboard/website/update') ?>" method="post" enctype="multipart/form-data">
                  <div class="col-span-2">
                    <label for="web_icon" class="block text-xs font-medium text-foreground pb-2">Icon</label>

                    <div class="mt-2">
                      <img id="iconPreview"
                        src="<?= !empty($settings['web_icon']) ? base_url('/img/web/' . $settings['web_icon']) : '' ?>"
                        alt="Preview Icon"
                        class="rounded-md max-w-full max-h-40 object-contain <?= empty($settings['web_icon']) ? 'hidden' : '' ?>">
                    </div>

                    <div class="w-full relative mt-2">
                      <label for="web_icon"
                        class="flex items-center justify-between gap-2 cursor-pointer rounded-md border border-border bg-input px-3 py-2 text-xs text-muted-foreground hover:bg-accent transition-all duration-200">
                        <span class="truncate" id="labelIcon"><?= !empty($settings['web_icon']) ? $settings['web_icon'] : 'Pilih file icon...' ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0-8l-3 3m3-3l3 3M12 4v4m0-4l-3 3m3-3l3 3" />
                        </svg>
                      </label>
                      <input type="file" name="web_icon" id="web_icon" class="hidden" accept="image/*" />
                    </div>
                  </div>
                  <div class="col-span-2">
                    <label for="web_logo" class="block text-xs font-medium text-foreground pb-2">Logo</label>

                    <div class="mt-2">
                      <img id="logoPreview"
                        src="<?= !empty($settings['web_logo']) ? base_url('/img/web/' . $settings['web_logo']) : '' ?>"
                        alt="Preview Logo"
                        class="rounded-md max-w-full max-h-40 object-contain <?= empty($settings['web_logo']) ? 'hidden' : '' ?>">
                    </div>

                    <div class="w-full relative mt-2">
                      <label for="web_logo"
                        class="flex items-center justify-between gap-2 cursor-pointer rounded-md border border-border bg-input px-3 py-2 text-xs text-muted-foreground hover:bg-accent transition-all duration-200">
                        <span class="truncate" id="labelLogo"><?= !empty($settings['web_logo']) ? $settings['web_logo'] : 'Pilih file logo...' ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0-8l-3 3m3-3l3 3M12 4v4m0-4l-3 3m3-3l3 3" />
                        </svg>
                      </label>
                      <input type="file" name="web_logo" id="web_logo" class="hidden" accept="image/*" />
                    </div>
                  </div>
                  <div class="col-span-2">
                    <label for="web_footer" class="block text-xs font-medium text-foreground pb-2">Footer</label>

                    <div class="mt-2">
                      <img id="footerPreview"
                        src="<?= !empty($settings['web_footer']) ? base_url('/img/web/' . $settings['web_footer']) : '' ?>"
                        alt="Preview Logo"
                        class="rounded-md max-w-full max-h-40 object-contain <?= empty($settings['web_footer']) ? 'hidden' : '' ?>">
                    </div>

                    <div class="w-full relative mt-2">
                      <label for="web_footer"
                        class="flex items-center justify-between gap-2 cursor-pointer rounded-md border border-border bg-input px-3 py-2 text-xs text-muted-foreground hover:bg-accent transition-all duration-200">
                        <span class="truncate" id="labelFotter"><?= !empty($settings['web_footer']) ? $settings['web_footer'] : 'Pilih file logo...' ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0-8l-3 3m3-3l3 3M12 4v4m0-4l-3 3m3-3l3 3" />
                        </svg>
                      </label>
                      <input type="file" name="web_footer" id="web_footer" class="hidden" accept="image/*" />
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_title" class="block text-xs font-medium text-foreground pb-2">Title</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="web_title" placeholder="Masukkan title" value="<?= $settings['web_title'] ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_author" class="block text-xs font-medium text-foreground pb-2">Author</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="web_author" placeholder="Masukkan author" value="<?= $settings['web_author'] ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_keywords" class="block text-xs font-medium text-foreground pb-2">Keywords</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="web_keywords" placeholder="Masukkan keywords" value="<?= $settings['web_keywords'] ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_description" class="block text-xs font-medium text-foreground pb-2">Deskripsi</label>
                    <div class="flex flex-col items-start">
                      <textarea class="w-full rounded-md border border-border bg-input p-2 text-xs text-foreground accent-background focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary placeholder:text-xs placeholder:text-muted-foreground" rows="5" name="web_description"><?= htmlspecialchars($settings['web_description']); ?></textarea>
                    </div>
                  </div>
                  <div class="col-span-2"><label for="whatsapp_admin" class="block text-xs font-medium text-foreground pb-2">WhatsApp Admin</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="whatsapp_admin" placeholder="Masukkan nomor admin" value="<?= $settings['whatsapp_admin'] ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="whatsapp_cs" class="block text-xs font-medium text-foreground pb-2">WhatsApp CS</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="whatsapp_cs" placeholder="Masukkan nomor cs" value="<?= $settings['whatsapp_cs'] ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="instagram" class="block text-xs font-medium text-foreground pb-2">Instagram</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="instagram" placeholder="Masukkan instagram" value="<?= $settings['instagram'] ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="tiktok" class="block text-xs font-medium text-foreground pb-2">Tiktok</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="tiktok" placeholder="Masukkan tiktok" value="<?= $settings['tiktok'] ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="telegram" class="block text-xs font-medium text-foreground pb-2">Telegram</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="telegram" placeholder="Masukkan telegram" value="<?= $settings['telegram'] ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="email" class="block text-xs font-medium text-foreground pb-2">Email CS</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="email" placeholder="Masukkan email" value="<?= $settings['email'] ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="akun_game_info_link" class="block text-xs font-medium text-foreground pb-2">Link Info Akun Game</label>
                    <div class="flex flex-col items-start">
                      <input type="url" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="akun_game_info_link" placeholder="https://linktr.ee/..." value="<?= esc($settings['akun_game_info_link'] ?? 'https://linktr.ee/SSakunk7') ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="alamat_jalan" class="block text-xs font-medium text-foreground pb-2">Alamat Jalan</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="alamat_jalan" placeholder="Masukkan alamat jalan" value="<?= $settings['alamat_jalan'] ?>" required>
                    </div>
                  </div>
                  <div class="col-span-2"><label for="alamat_jalan" class="block text-xs font-medium text-foreground pb-2">Invoice</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="invoice" placeholder="INV" value="<?= $settings['invoice'] ?>" required>
                    </div>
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
      const iconInput = document.getElementById("web_icon");
      const iconPreview = document.getElementById("iconPreview");
      const iconLabel = document.getElementById("labelIcon");

      const logoInput = document.getElementById("web_logo");
      const logoPreview = document.getElementById("logoPreview");
      const logoLabel = document.getElementById("labelLogo");

      const footerInput = document.getElementById("web_footer");
      const footerPreview = document.getElementById("footerPreview");
      const footerLabel = document.getElementById("labelFotter");

      iconInput?.addEventListener("change", function() {
        if (this.files && this.files[0]) {
          iconPreview.src = URL.createObjectURL(this.files[0]);
          iconPreview.classList.remove("hidden");
          iconLabel.textContent = this.files[0].name;
        }
      });

      logoInput?.addEventListener("change", function() {
        if (this.files && this.files[0]) {
          logoPreview.src = URL.createObjectURL(this.files[0]);
          logoPreview.classList.remove("hidden");
          logoLabel.textContent = this.files[0].name;
        }
      });

      footerInput?.addEventListener("change", function() {
        if (this.files && this.files[0]) {
          footerPreview.src = URL.createObjectURL(this.files[0]);
          footerPreview.classList.remove("hidden");
          footerLabel.textContent = this.files[0].name;
        }
      });
    });
  </script>

  <?= $this->endSection(); ?>
