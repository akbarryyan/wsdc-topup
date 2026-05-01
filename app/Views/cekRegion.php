<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<main class="relative bg-[#0f172a] pt-24 md:pt-24">

  <div class="max-w-6xl mx-auto px-4
              pb-16 md:pb-24
              text-center">

    <!-- TITLE -->
    <h1 class="text-2xl md:text-4xl font-bold text-white">
      Cek Region Mobile Legends
    </h1>

    <p class="mt-4 text-gray-400 text-sm md:text-base max-w-xl mx-auto">
      Masukkan ID dan Server untuk mengetahui region akun Mobile Legends.
    </p>

    <!-- CARD -->
    <div class="mt-12 mx-auto
                w-full max-w-md md:max-w-lg
                rounded-2xl
                bg-[#111827]
                border border-white/20
                p-6 md:p-8
                text-left">

      <div class="space-y-6">

        <!-- INPUT ID -->
        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">
            Masukkan ID
          </label>
          <input 
            type="text"
            id="uid"
            autocomplete="off"
            placeholder="Contoh: 123456789"
            class="w-full rounded-xl
                   bg-transparent
                   border border-white/20
                   px-4 py-3 text-sm md:text-base
                   text-white placeholder-gray-500
                   focus:outline-none
                   focus:border-white
                   transition"
          >
        </div>

        <!-- INPUT SERVER -->
        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">
            Masukkan Server
          </label>
          <input 
            type="text"
            id="server"
            autocomplete="off"
            placeholder="Contoh: 1234"
            class="w-full rounded-xl
                   bg-transparent
                   border border-white/20
                   px-4 py-3 text-sm md:text-base
                   text-white placeholder-gray-500
                   focus:outline-none
                   focus:border-white
                   transition"
          >
        </div>

        <!-- BUTTON -->
        <button 
          onclick="cekRegion()"
          class="w-full rounded-xl
                 bg-orange-500
                 hover:bg-orange-600
                 py-3 md:py-3.5
                 text-sm md:text-base
                 font-semibold text-white
                 transition">
          Cek Region
        </button>

      </div>

      <!-- RESULT -->
      <div id="result"
           class="mt-6 hidden rounded-xl
                  border border-white/20
                  bg-transparent
                  p-4 text-sm md:text-base text-white">
      </div>

    </div>

  </div>

</main>

<script>

function getCountryInfo(code) {
  const countries = {
    ID: { name: "Indonesia", flag: "🇮🇩" },
    SG: { name: "Singapore", flag: "🇸🇬" },
    MY: { name: "Malaysia", flag: "🇲🇾" },
    PH: { name: "Philippines", flag: "🇵🇭" },
    TH: { name: "Thailand", flag: "🇹🇭" },
    VN: { name: "Vietnam", flag: "🇻🇳" },
    KH: { name: "Cambodia", flag: "🇰🇭" },
    LA: { name: "Laos", flag: "🇱🇦" },
    MM: { name: "Myanmar", flag: "🇲🇲" },
    BR: { name: "Brazil", flag: "🇧🇷" },
    US: { name: "United States", flag: "🇺🇸" },
    TR: { name: "Turkey", flag: "🇹🇷" },
    RU: { name: "Russia", flag: "🇷🇺" },
    AE: { name: "United Arab Emirates", flag: "🇦🇪" },
    EG: { name: "Egypt", flag: "🇪🇬" },
    ES: { name: "Spain", flag: "🇪🇸" }
  };

  return countries[code] || null;
}

function cekRegion() {
  const uid = document.getElementById('uid').value.trim();
  const server = document.getElementById('server').value.trim();
  const resultBox = document.getElementById('result');

  if (!uid || !server) {
    showResult(false, "ID dan Server wajib diisi.");
    return;
  }

  resultBox.classList.remove("hidden");
  resultBox.innerHTML = "Memproses cek region...";

  fetch("<?= base_url('id-id/cek-region-mlbb') ?>", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({ uid: uid, server: server })
  })
  .then(response => response.json())
  .then(data => {

    if (data.success === false) {
      showResult(false, data.message || "Gagal cek region.");
      return;
    }

    const nickname = data.data?.nickname || "-";
    const regionCode = data.data?.region || "-";
    const country = getCountryInfo(regionCode);

    let regionDisplay = country
      ? `${country.flag} ${country.name}`
      : regionCode;

    showResult(true, `
      <div class="space-y-2">
        <div><span class="text-gray-400">Nickname :</span> <span class="font-semibold">${nickname}</span></div>
        <div><span class="text-gray-400">Region :</span> <span class="font-semibold">${regionDisplay}</span></div>
      </div>
    `);

  })
  .catch(() => {
    showResult(false, "Terjadi kesalahan server.");
  });
}

function showResult(success, message) {
  const resultBox = document.getElementById('result');
  resultBox.classList.remove("border-red-500");

  if (!success) {
    resultBox.classList.add("border-red-500");
  }

  resultBox.innerHTML = message;
}

</script>

<?= $this->endSection() ?>