<?php $this->extend("admin/template"); ?>
<?= $this->section("content") ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view("partials/aside-admin") ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url(
          "id-id/admin/dashboard/api-docs"
        ) ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
              <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
            </svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Edit Domain #<?= $domains[
                    "id"
                  ] ?></h3>
                </div>
                <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url(
                  "id-id/admin/dashboard/api-docs/update/" . $domains["id"]
                ) ?>" method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <div class="col-span-2"><label for="domain" class="block text-xs font-medium text-foreground pb-2">Nama Domain</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="domain" placeholder="Masukkan domain" value="<?= $domains[
                        "domain"
                      ] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="domainErr"></span>
                  </div>
                  <div class="col-span-2 flash-sale-input">
                    <label for="expired_at" class="block text-xs font-medium text-foreground pb-2">
                      Expired
                    </label>
                    <div class="relative w-full">
                      <input type="date" id="expired_at" name="expired_at" value="<?= isset(
                        $domains["expired_at"]
                      )
                        ? date("Y-m-d", strtotime($domains["expired_at"]))
                        : "" ?>" class="block w-full rounded-md border border-border bg-input px-3 py-2 text-sm text-foreground placeholder-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 transition-all" />
                    </div>
                    <span class="text-xs text-destructive" id="expiredErr"></span>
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
  if (!profilForm) return;

  profilForm.addEventListener("submit", function(e) {
    let hasError = false;

    profilForm.querySelectorAll("span.text-destructive").forEach(span => span.textContent = '');

    const domain = profilForm.querySelector('[name="domain"]');
    const expired_at = profilForm.querySelector('[name="expired_at"]');

    if (!domain.value.trim()) {
      document.getElementById('domainErr').textContent = 'Nama domain wajib diisi';
      hasError = true;
    }

    if (!expired_at.value.trim()) {
      document.getElementById('expiredErr').textContent = 'Tanggal expired wajib diisi';
      hasError = true;
    }

    if (hasError) e.preventDefault();
  });
});
</script>

  <?= $this->endSection() ?>
