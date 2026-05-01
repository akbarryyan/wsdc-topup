<?php $this->extend("admin/template"); ?>
<?= $this->section("content") ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view("partials/aside-admin") ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url(
          "id-id/admin/dashboard/api-provider"
        ) ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
              <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
            </svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Edit Provider #<?= $api[
                    "provider"
                  ] ?></h3>
                </div>
                <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url(
                  "id-id/admin/dashboard/api-provider/update/" . $api["id"]
                ) ?>" method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Provider</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="provider" placeholder="Masukkan provider" value="<?= $api[
                        "provider"
                      ] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="providerErr"></span>
                  </div>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Kode</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="kode" placeholder="Masukkan kode" value="<?= $api[
                        "kode"
                      ] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="kodeErr"></span>
                  </div>
                  <?php if ($api["provider"] == "Tokopay"): ?>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Merchant ID</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_id" placeholder="Masukkan merchant id" value="<?= $api[
                          "api_id"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiIdErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Secret Key</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_key" placeholder="Masukkan secret key" value="<?= $api[
                          "api_key"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiKeyErr"></span>
                    </div>
                  <?php elseif ($api["provider"] == "Duitku"): ?>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Kode Merchant</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_id" placeholder="Masukkan merchant id" value="<?= $api[
                          "api_id"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiIdErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Merchant Key</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_key" placeholder="Masukkan secret key" value="<?= $api[
                          "api_key"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiKeyErr"></span>
                    </div>
                  <?php elseif ($api["provider"] == "Tripay"): ?>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Merchant ID</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_id" placeholder="Masukkan merchant id" value="<?= $api[
                          "api_id"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiIdErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Api Key</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_key" placeholder="Masukkan api key" value="<?= $api[
                          "api_key"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiKeyErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Private Key</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="private_key" placeholder="Masukkan private key" value="<?= $api[
                          "private_key"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="privateKeyErr"></span>
                    </div>
                  <?php elseif ($api["provider"] == "Sakurupiah"): ?>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Api ID</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_id" placeholder="Masukkan api id" value="<?= $api[
                          "api_id"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiIdErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Api Key</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_key" placeholder="Masukkan api key" value="<?= $api[
                          "api_key"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiKeyErr"></span>
                    </div>
                  <?php elseif ($api["provider"] == "Vip Reseller"): ?>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Api ID</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_id" placeholder="Masukkan api id" value="<?= $api[
                          "api_id"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiIdErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Api Key</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_key" placeholder="Masukkan api key" value="<?= $api[
                          "api_key"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiKeyErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Profit</label>
                      <div class="flex flex-col items-start">
                        <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="profit" placeholder="Masukkan profit" value="<?= $api[
                          "profit"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="profitErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Profit Basic</label>
                      <div class="flex flex-col items-start">
                        <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="profit_basic" placeholder="Masukkan profit basic" value="<?= $api[
                          "profit_basic"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="profitBasicErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Profit Gold</label>
                      <div class="flex flex-col items-start">
                        <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="profit_gold" placeholder="Masukkan profit gold" value="<?= $api[
                          "profit_gold"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="profitGoldErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Profit Platinum</label>
                      <div class="flex flex-col items-start">
                        <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="profit_platinum" placeholder="Masukkan profit platinum" value="<?= $api[
                          "profit_platinum"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="profitPlatinumErr"></span>
                    </div>
                  <?php elseif ($api["provider"] == "DigiFlazz"): ?>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Username</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_id" placeholder="Masukkan username" value="<?= $api[
                          "api_id"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiIdErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Production Key</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_key" placeholder="Masukkan production key" value="<?= $api[
                          "api_key"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiKeyErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Secret</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="private_key" placeholder="Masukkan secret" value="<?= $api[
                          "private_key"
                        ] ?>">
                      </div>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Profit</label>
                      <div class="flex flex-col items-start">
                        <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="profit" placeholder="Masukkan profit" value="<?= $api[
                          "profit"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="profitErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Profit Basic</label>
                      <div class="flex flex-col items-start">
                        <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="profit_basic" placeholder="Masukkan profit basic" value="<?= $api[
                          "profit_basic"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="profitBasicErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Profit Gold</label>
                      <div class="flex flex-col items-start">
                        <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="profit_gold" placeholder="Masukkan profit gold" value="<?= $api[
                          "profit_gold"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="profitGoldErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Profit Platinum</label>
                      <div class="flex flex-col items-start">
                        <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="profit_platinum" placeholder="Masukkan profit platinum" value="<?= $api[
                          "profit_platinum"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="profitPlatinumErr"></span>
                    </div>
                  <?php elseif ($api["provider"] == "Pakasir"): ?>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Slug / Project</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_id" placeholder="Masukkan slug project" value="<?= $api[
                          "api_id"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiIdErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">API Key</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_key" placeholder="Masukkan api key" value="<?= $api[
                          "api_key"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiKeyErr"></span>
                    </div>
                  <?php elseif ($api["provider"] == "APIGames" || $api["provider"] == "ApiGames" || $api["provider"] == "Apigames" || $api["kode"] == "AG"): ?>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Merchant ID</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_id" placeholder="Masukkan merchant id" value="<?= $api[
                          "api_id"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiIdErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Secret Key</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_key" placeholder="Masukkan secret key" value="<?= $api[
                          "api_key"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiKeyErr"></span>
                    </div>
                  <?php elseif ($api["provider"] == "Fonnte"): ?>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Username</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_id" placeholder="Masukkan username" value="<?= $api[
                          "api_id"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiIdErr"></span>
                    </div>
                    <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Token</label>
                      <div class="flex flex-col items-start">
                        <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="api_key" placeholder="Masukkan token" value="<?= $api[
                          "api_key"
                        ] ?>">
                      </div>
                      <span class="text-xs text-destructive" id="apiKeyErr"></span>
                    </div>
                  <?php endif; ?>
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

    profilForm.querySelectorAll("span.text-destructive").forEach(span => (span.textContent = ''));

    // Pastikan nilai bersih dari spasi
    const providerVal = profilForm.querySelector('[name="provider"]').value.trim();

    const labelMap = {
      'Tokopay': {
        api_id: 'Merchant ID',
        api_key: 'Secret Key'
      },
      'Tripay': {
        api_id: 'Merchant ID',
        api_key: 'API Key',
        private_key: 'Private Key'
      },
      'Sakurupiah': {
        api_id: 'Api ID',
        api_key: 'API Key',
      },
      'Vip Reseller': {
        api_id: 'API ID',
        api_key: 'API Key'
      },
      'DigiFlazz': {
        api_id: 'Username',
        api_key: 'Production Key'
      },
      'Pakasir': {
        api_id: 'Slug / Project',
        api_key: 'API Key'
      },
      'APIGames': {
        api_id: 'Merchant ID',
        api_key: 'Secret Key'
      },
      'ApiGames': {
        api_id: 'Merchant ID',
        api_key: 'Secret Key'
      },
      'Apigames': {
        api_id: 'Merchant ID',
        api_key: 'Secret Key'
      },
      'Fonnte': {
        api_id: 'Username',
        api_key: 'Token'
      }
    };

    // Ambil label dari map
    const labels = labelMap[providerVal] || {
      api_id: 'API ID',
      api_key: 'API Key'
    };

    const requiredFields = [
      { name: 'provider', label: 'Provider', errId: 'providerErr' },
      { name: 'kode', label: 'Kode', errId: 'kodeErr' },
      { name: 'api_id', label: labels.api_id, errId: 'apiIdErr' },
      { name: 'api_key', label: labels.api_key, errId: 'apiKeyErr' }
    ];

    // Tambahkan private_key jika provider Tripay
    if (providerVal === 'Tripay' && labels.private_key) {
      requiredFields.push({
        name: 'private_key',
        label: labels.private_key,
        errId: 'privateKeyErr'
      });
    }

    requiredFields.forEach(field => {
      const input = profilForm.querySelector(`[name="${field.name}"]`);
      if (input && input.offsetParent !== null && !input.value.trim()) {
        document.getElementById(field.errId).textContent = `${field.label} wajib diisi`;
        hasError = true;
      }
    });

    if (['Vip Reseller', 'DigiFlazz'].includes(providerVal)) {
      const profitFields = [
        { name: 'profit', label: 'Profit', errId: 'profitErr' },
        { name: 'profit_basic', label: 'Profit Basic', errId: 'profitBasicErr' },
        { name: 'profit_gold', label: 'Profit Gold', errId: 'profitGoldErr' },
        { name: 'profit_platinum', label: 'Profit Platinum', errId: 'profitPlatinumErr' }
      ];

      profitFields.forEach(field => {
        const input = profilForm.querySelector(`[name="${field.name}"]`);
        if (input && input.offsetParent !== null && !input.value.trim()) {
          document.getElementById(field.errId).textContent = `${field.label} tidak boleh kosong`;
          hasError = true;
        }
      });
    }

    if (hasError) e.preventDefault();
  });
});
</script>

  <?= $this->endSection() ?>
