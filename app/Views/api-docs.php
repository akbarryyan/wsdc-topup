<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<main class="relative bg-background">
  <div class="pt-24">
    <div class="container min-h-dvh">
      <div class="flex flex-col gap-8">
        <div class="max-w-3xl">
          <div class="inline-flex items-center border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-primary-foreground hover:bg-primary/80 rounded-md">Version
            <!-- -->1.0.0
          </div>
          <h1 class="pt-4 text-xl font-semibold uppercase">Dokumentasi API <?= strtoupper($web['web_title']) ?></h1>
          <p class="pt-2 text-sm font-medium">Halo, selamat datang di Dokumentasi Integrasi
            <!-- --><?= strtoupper($web['web_title']) ?>
            <!-- -->.
          </p>
        </div>
        <hr>
        <div class="max-w-3xl">
          <h2 class="text-lg font-semibold">Getting Started</h2>
          <p class="pt-2 text-sm font-medium">Untuk anda yang sudah mempunyai web topup game, anda dapat menghubungkan website topup game anda menggunakan Open API dari <?= strtoupper($web['web_title']) ?>.</p>
        </div>
      </div>
      <div class="pt-8">
        <h3 class="text-base font-semibold">BASE URL:</h3>
        <ul class="pt-1">
          <li class="flex gap-8">
            <div class="w-[100px]">Production</div>
            <div>:
              <!-- --><?= rtrim(base_url(), '/') ?>
            </div>
          </li>
        </ul>
      </div>
      <div class="flex flex-col">
        <div class="flex w-full flex-col gap-3 pt-16">
          <h2 class="font-semibold">API</h2>
          <div class="mx-auto w-full rounded-2xl bg-muted/50 p-2">
            <button class="flex w-full justify-between rounded-lg bg-muted px-4 py-2 text-left text-sm font-medium text-muted-foreground hover:bg-muted/75 focus:outline-none focus-visible:ring focus-visible:ring-muted/75" type="button" onclick="toggleElementProfil()">
              <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:gap-12">
                <div>
                  <div class="inline-flex items-center border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-secondary-foreground hover:bg-secondary/80 rounded-md">POST</div>
                </div>
                <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:gap-8">
                  <div class="font-mono">/api/v1/profile</div>
                  <div>Profil</div>
                </div>
              </div><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="transform h-5 w-5 text-muted-foreground" id="toggleIconPropil">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"></path>
              </svg>
            </button>
            <div class="grid grid-cols-1 gap-2 px-1 pb-1 pt-2.5 text-sm lg:grid-cols-2 hidden" id="contain-profil">
              <div class="flex flex-col gap-4 rounded-xl p-2">
                <div class="font-semibold">Query Parameters</div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">api_id</div>
                    <div>API ID</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                    <div></div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">api_key</div>
                    <div>API KEY</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                    <div></div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">signature</div>
                    <div>API ID + API KEY</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                  </div>
                </div>
              </div>
              <div class="flex flex-col gap-4 rounded-xl p-2">
                <div>
                  <div class="font-semibold text-success">Response Success</div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": true,
  "msg": "berhasil mendapatkan data profile",
  "data": {
      "username": "Bangirull",
      "balance": 0,
      "role": "Basic"
  }
}</code></pre>
                  </div>
                </div>
                <div>
                  <div class="font-semibold text-destructive">Response Gagal</div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": false,
  "msg": "API ID atau API KEY tidak ditemukan",
}</code></pre>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="mx-auto w-full rounded-2xl bg-muted/50 p-2">
            <button class="flex w-full justify-between rounded-lg bg-muted px-4 py-2 text-left text-sm font-medium text-muted-foreground hover:bg-muted/75 focus:outline-none focus-visible:ring focus-visible:ring-muted/75" type="button" onclick="toggleElementService()">
              <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:gap-12">
                <div>
                  <div class="inline-flex items-center border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-secondary-foreground hover:bg-secondary/80 rounded-md">POST</div>
                </div>
                <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:gap-8">
                  <div class="font-mono">/api/v1/service</div>
                  <div>Daftar Layanan</div>
                </div>
              </div><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="transform h-5 w-5 text-muted-foreground" id="toggleIconService">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"></path>
              </svg>
            </button>
            <div class="grid grid-cols-1 gap-2 px-1 pb-1 pt-2.5 text-sm lg:grid-cols-2 hidden" id="contain-service">
              <div class="flex flex-col gap-4 rounded-xl p-2">
                <div class="font-semibold">Query Parameters</div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">api_id</div>
                    <div>API ID</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                    <div></div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">api_key</div>
                    <div>API KEY</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                    <div></div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">signature</div>
                    <div>API ID + API KEY</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                  </div>
                </div>
              </div>
              <div class="flex flex-col gap-4 rounded-xl p-2">
                <div>
                  <div class="font-semibold text-success">Response Success</div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": true,
  "msg": "berhasil mendapatkan data layanan",
  "data": {
      "id": "1",
      "game": "Mobile Legends",
      "nama_layanan": "14 Diamonds ( 13 + 1 Bonus )",
      "harga": {
          "basic": 3310,
          "gold": 3250,
          "platinum": 3120,
      },
      "status": "Aktif"
  }
}</code></pre>
                  </div>
                </div>
                <div>
                  <div class="font-semibold text-destructive">Response Gagal</div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": false,
  "msg": "API ID atau API KEY tidak ditemukan",
}</code></pre>
                  </div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": false,
  "msg": "Signature Tidak Valid. Silakan periksa kredensial API Anda",
}</code></pre>
                  </div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": false,
  "msg": "IP 127.0.0.1 tidak ada dalam whitelist",
}</code></pre>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="mx-auto w-full rounded-2xl bg-muted/50 p-2">
            <button class="flex w-full justify-between rounded-lg bg-muted px-4 py-2 text-left text-sm font-medium text-muted-foreground hover:bg-muted/75 focus:outline-none focus-visible:ring focus-visible:ring-muted/75" type="button" onclick="toggleElementOrder()">
              <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:gap-12">
                <div>
                  <div class="inline-flex items-center border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-secondary-foreground hover:bg-secondary/80 rounded-md">POST</div>
                </div>
                <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:gap-8">
                  <div class="font-mono">/api/v1/order</div>
                  <div>Order</div>
                </div>
              </div><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="transform h-5 w-5 text-muted-foreground" id="toggleIconOrder">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"></path>
              </svg>
            </button>
            <div class="grid grid-cols-1 gap-2 px-1 pb-1 pt-2.5 text-sm lg:grid-cols-2 hidden" id="contain-order">
              <div class="flex flex-col gap-4 rounded-xl p-2">
                <div class="font-semibold">Query Parameters</div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">api_id</div>
                    <div>API ID</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                    <div></div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">api_key</div>
                    <div>API KEY</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                    <div></div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">signature</div>
                    <div>API ID + API KEY</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">order_id</div>
                    <div>Unik ID</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">service_id</div>
                    <div>Kode Layanan</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">target_id</div>
                    <div>ID Tujuan</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">target_server</div>
                    <div>Server/Zone Tujuan (Bila Ada)</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-success">opsional</div>
                  </div>
                </div>
              </div>
              <div class="flex flex-col gap-4 rounded-xl p-2">
                <div>
                  <div class="font-semibold text-success">Response Success</div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": true,
  "msg": "Pesanan berhasil! Pesanan sedang diproses",
  "data": {
      "order_id": "BGRL1234567890",
      "nama_layanan": "14 Diamonds ( 13 + 1 Bonus )",
      "service_id": "1",
      "target_id": "98765",
      "target_server": "1234",
      "status": "Proses",
      "note": ""
  }
}</code></pre>
                  </div>
                </div>
                <div>
                  <div class="font-semibold text-destructive">Response Gagal</div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": false,
  "msg": "API ID atau API KEY tidak ditemukan",
}</code></pre>
                  </div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": false,
  "msg": "order_id sudah tersedia pada sistem kami",
  "data": {
      "status": "Error",
  }
}</code></pre>
                  </div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": false,
  "msg": "service_id tidak ditemukan",
}</code></pre>
                  </div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": false,
  "msg": "Saldo anda tidak mencukupi"
}</code></pre>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="mx-auto w-full rounded-2xl bg-muted/50 p-2">
            <button class="flex w-full justify-between rounded-lg bg-muted px-4 py-2 text-left text-sm font-medium text-muted-foreground hover:bg-muted/75 focus:outline-none focus-visible:ring focus-visible:ring-muted/75" type="button" onclick="toggleElementStatus()">
              <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:gap-12">
                <div>
                  <div class="inline-flex items-center border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-secondary-foreground hover:bg-secondary/80 rounded-md">POST</div>
                </div>
                <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:gap-8">
                  <div class="font-mono">/api/v1/status</div>
                  <div>Status</div>
                </div>
              </div><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="transform h-5 w-5 text-muted-foreground" id="toggleIconStatus">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"></path>
              </svg>
            </button>
            <div class="grid grid-cols-1 gap-2 px-1 pb-1 pt-2.5 text-sm lg:grid-cols-2 hidden" id="contain-status">
              <div class="flex flex-col gap-4 rounded-xl p-2">
                <div class="font-semibold">Query Parameters</div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">api_id</div>
                    <div>API ID</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                    <div></div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">api_key</div>
                    <div>API KEY</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                    <div></div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">signature</div>
                    <div>API ID + API KEY</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <div class="font-mono font-semibold">order_id</div>
                    <div>Unik ID</div>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-red-500">required</div>
                  </div>
                </div>
              </div>
              <div class="flex flex-col gap-4 rounded-xl p-2">
                <div>
                  <div class="font-semibold text-success">Response Success</div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": true,
  "msg": "Detail transaksi berhasil didapatkan",
  "data": {
      "order_id": "BGRL1234567890",
      "status": "Sukses / Proses / Pending / Gagal",
      "note": ""
  }
}</code></pre>
                  </div>
                </div>
                <div>
                  <div class="font-semibold text-destructive">Response Gagal</div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": false,
  "msg": "API ID atau API KEY tidak ditemukan",
}</code></pre>
                  </div>
                  <div class="relative">
                    <pre class="mt-2 text-wrap rounded-xl bg-muted/50 p-3 text-muted-foreground">
<code>{
  "result": false,
  "msg": "order_id tidak ditemukan",
  "data": {
      "order_id": "",
      "status": "Error"
  }
}</code></pre>
                  </div>
                </div>
              </div>
            </div>
          </div>
</main>

<script>
  function toggleElementProfil() {
    const containProfil = document.getElementById("contain-profil");
    const icon = document.getElementById("toggleIconPropil");

    const isHidden = containProfil.classList.contains("hidden");

    if (isHidden) {
      containProfil.classList.remove("hidden");
      icon.classList.add("rotate-180");
    } else {
      containProfil.classList.add("hidden");
      icon.classList.remove("rotate-180");
    }
  }

  function toggleElementService() {
    const containProfil = document.getElementById("contain-service");
    const icon = document.getElementById("toggleIconService");

    const isHidden = containProfil.classList.contains("hidden");

    if (isHidden) {
      containProfil.classList.remove("hidden");
      icon.classList.add("rotate-180");
    } else {
      containProfil.classList.add("hidden");
      icon.classList.remove("rotate-180");
    }
  }

  function toggleElementOrder() {
    const containProfil = document.getElementById("contain-order");
    const icon = document.getElementById("toggleIconOrder");

    const isHidden = containProfil.classList.contains("hidden");

    if (isHidden) {
      containProfil.classList.remove("hidden");
      icon.classList.add("rotate-180");
    } else {
      containProfil.classList.add("hidden");
      icon.classList.remove("rotate-180");
    }
  }

  function toggleElementStatus() {
    const containProfil = document.getElementById("contain-status");
    const icon = document.getElementById("toggleIconStatus");

    const isHidden = containProfil.classList.contains("hidden");

    if (isHidden) {
      containProfil.classList.remove("hidden");
      icon.classList.add("rotate-180");
    } else {
      containProfil.classList.add("hidden");
      icon.classList.remove("rotate-180");
    }
  }

  function toggleElementNickname() {
    const containProfil = document.getElementById("contain-nickname");
    const icon = document.getElementById("toggleIconNickname");

    const isHidden = containProfil.classList.contains("hidden");

    if (isHidden) {
      containProfil.classList.remove("hidden");
      icon.classList.add("rotate-180");
    } else {
      containProfil.classList.add("hidden");
      icon.classList.remove("rotate-180");
    }
  }

  function toggleElementRekening() {
    const containProfil = document.getElementById("contain-rekening");
    const icon = document.getElementById("toggleIconRekening");

    const isHidden = containProfil.classList.contains("hidden");

    if (isHidden) {
      containProfil.classList.remove("hidden");
      icon.classList.add("rotate-180");
    } else {
      containProfil.classList.add("hidden");
      icon.classList.remove("rotate-180");
    }
  }
  
  function toggleElementPln() {
    const containProfil = document.getElementById("contain-pln");
    const icon = document.getElementById("toggleIconPln");

    const isHidden = containProfil.classList.contains("hidden");

    if (isHidden) {
      containProfil.classList.remove("hidden");
      icon.classList.add("rotate-180");
    } else {
      containProfil.classList.add("hidden");
      icon.classList.remove("rotate-180");
    }
  }
</script>


<?= $this->endSection() ?>