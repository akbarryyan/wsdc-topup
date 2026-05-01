<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <form class="grid grid-cols-3 gap-4 md:gap-8">
        <div class="col-span-3 space-y-4 xl:col-span-2">
          <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url('id-id/dashboard/reload') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
              </svg><span>Riwayat</span></a></div>
          <div class="block space-y-8 xl:hidden">
            <div class="border0 rounded-lg border bg-card/50 p-6">
              <div class="flex items-center justify-between gap-4">
                <div>
                  <div class="font- flex items-center gap-3 font-bjcredits text-sm"><img alt="Coin" loading="lazy" width="24" height="24" decoding="async" data-nimg="1" src="<?= base_url('/img/metode/' . ((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['gambar'] ?? 'default.png')) ?>" style="color: transparent;"><span><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?></span></div>
                </div>
                <div class="flex items-center justify-center space-x-2"><a class="bg-murky-600 rounded-md p-2" href="<?= base_url('id-id/dashboard/reload') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg></a></div>
              </div>
              <div class="mt-4">
                <h3 class="font-bjcredits text-[24px] font-bold lg:text-[26px]"><span class="text-primary"><?= number_format($user['balance'], 0, ',', '.') ?></span> <span><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?></span> <sup class="text-sm font-medium">IDR</sup></h3>
              </div>
            </div>
          </div>
          <div class="rounded-lg border bg-background/50">
            <div class="rounded-t-lg border-b bg-background/75 px-4 py-3 sm:px-6">
              <h3 class="text-sm font-semibold leading-6 text-foreground"><span>Top-up Saldo <span class="font-bjcredits"><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?></span></span></h3>
            </div>
            <div class="p-4 pb-6 sm:px-6">
              <div class="pt-4 hidden" id="inputNominal">
                <div class="flex items-center space-x-2 pt-2">
                  <div class="grow">
                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="number" id="hargaInput"></div>
                  </div>
                </div>
              </div>
              <div>
                <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-2 xl:grid-cols-3" role="none">
                  <?php
                  $hargaList = [10000, 50000, 100000, 200000, 300000, 500000, 1000000, 5000000];
                  $name = (new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'];

                  foreach ($hargaList as $harga) :
                  ?>
                    <button type="button"
                      onclick="selectProduct(this)"
                      id="productBtnBGRL<?= $harga ?>"
                      data-kode="BGRL<?= $harga ?>"
                      data-harga="<?= $harga ?>"
                      class="relative flex cursor-pointer rounded-xl border border-transparent bg-muted p-2.5 text-muted-foreground shadow-sm outline-none md:p-4">

                      <span class="flex flex-1">
                        <span class="flex flex-col justify-between">
                          <span class="block text-xs font-semibold">
                            <?= esc($name) ?> <?= number_format($harga, 0, ',', '.') ?>
                          </span>
                          <div>
                            <span class="mt-1 flex items-center text-xs font-semibold" id="headlessui-description-:re:">
                              Rp <?= number_format($harga, 0, ',', '.') ?>
                            </span>
                          </div>
                        </span>
                      </span>

                      <div id="selectedIndicatorBGRL<?= $harga ?>" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                    </button>
                  <?php endforeach; ?>

                  <button type="button" onclick="selectProduct(this)" id="productBtnBGRLCustom" data-kode="BGRLCustom" data-harga="1000" class="relative flex cursor-pointer rounded-xl border border-transparent bg-muted p-2.5 text-muted-foreground shadow-sm outline-none md:p-4"><span class="flex flex-1"><span class="flex flex-col justify-between"><span class="block text-xs font-semibold"><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?> Custom</span>
                        <div><span class="mt-1 flex items-center text-xs font-semibold" id="headlessui-description-:re:">Custom</span></div>
                      </span></span>
                    <div id="selectedIndicatorBGRLCustom" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div class="rounded-lg border bg-background/50">
            <div class="rounded-t-lg border-b bg-background/75 px-4 py-3 sm:px-6">
              <h3 class="text-sm font-semibold leading-6 text-foreground">Metode Pembayaran</h3>
            </div>
            <div class="p-4 pb-6 sm:px-6">
              <div>
                <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-2 xl:grid-cols-3" role="none">
                    <?php foreach ($metode as $m) : ?>
                        <button type="button"
                                onclick="handleMetodeSelection(this)"
                                id="metodeBtn<?= $m['kode'] ?>"
                                data-kode="<?= $m['kode'] ?>"
                                data-nama="<?= $m['nama'] ?>"
                                class="relative flex w-full cursor-pointer items-center justify-between rounded-lg border border-transparent bg-muted p-2.5 text-muted-foreground shadow-sm outline-none md:p-4">
                            
                            <span class="flex w-full">
                                <span class="flex w-full flex-col justify-between">
                                    <div class="">
                                        <img src="<?= base_url('/img/metode/') . $m['gambar']; ?>" alt="<?= $m['nama'] ?>" class="max-h-5">
                                    </div>
                                    <div class="flex w-full items-center justify-between">
                                        <div class="mt-2 w-full">
                                            <div class="mt-1.5 flex items-center gap-2">
                                                <div class="relative z-30 text-xs font-semibold leading-4" id="selectedMetodeHarga<?= $m['kode'] ?>">Rp 0</div>
                                            </div>
                                            <div class="mt-0.5 h-px w-full bg-secondary/20"></div>
                                            <div>
                                                <span class="flex block text-xxs italic text-muted-foreground">
                                                    Di cek otomatis
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </span>
                            </span>
                    
                            <div id="selectedMetodeIndicator<?= $m['kode'] ?>" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                        </button>
                    <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
          <div class="border-murky-600 w-full border-t"></div><button onclick="placeTopup(event)" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 flex w-full items-center justify-center space-x-2" type="submit"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"></path>
            </svg><span>Topup Sekarang!</span></button>
        </div>
        <div class="hidden xl:block">
          <div class="sticky top-20 space-y-8">
            <div class="border0 rounded-lg border bg-card/50 p-6">
              <div class="flex items-center justify-between gap-4">
                <div>
                  <div class="font- flex items-center gap-3 font-bjcredits text-sm"><img alt="Coin" loading="lazy" width="24" height="24" decoding="async" data-nimg="1" src="<?= base_url('/img/metode/' . ((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['gambar'] ?? 'default.png')) ?>" style="color: transparent;"><span><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?></span></div>
                </div>
                <div class="flex items-center justify-center space-x-2"><a class="bg-murky-600 rounded-md p-2" href="<?= base_url('id-id/dashboard/reload') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg></a></div>
              </div>
              <div class="mt-4">
                <h3 class="font-bjcredits text-[24px] font-bold lg:text-[26px]"><span class="text-primary"><?= number_format($user['balance'], 0, ',', '.') ?></span> <span><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?></span> <sup class="text-sm font-medium">IDR</sup></h3>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>

  <?php if (session()->getFlashdata('error')): ?>
    <script>
      showToastrJquery("error", "<?= session()->getFlashdata('error') ?>");

      function showToastrJquery(type, message, scrollTo = null) {
        toastr[type](message, '', {
          positionClass: 'toast-top-center',
          timeOut: 3000
        });
        if (scrollTo) {
          $('html,body').animate({
            scrollTop: $(scrollTo).offset().top - 150
          }, 400);
        }
      }
    </script>
  <?php endif; ?>

  <script>
    let isHargaButtonClicked = false;
    let isCustomInputUsed = false;
    var selectedMetodeCode = "";
    var selectedMetodeName = "";

    function selectProduct(element) {
      isHargaButtonClicked = true;
      isCustomInputUsed = false;
      const kodeProduk = element.dataset.kode;
      const hargaJual = element.dataset.harga;

      document.querySelectorAll('[id^="productBtn"]').forEach(btn => {
        btn.classList.remove('bj-shadow', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-card');
      });

      document.querySelectorAll('[id^="selectedIndicator"]').forEach(indicator => {
        if (indicator) indicator.classList.add('hidden');
      });

      element.classList.add('bj-shadow', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-card');

      const selected = document.getElementById('selectedIndicator' + kodeProduk);
      if (selected) selected.classList.remove('hidden');

      const inputCustom = document.getElementById('inputNominal');
      if (inputCustom) {
        if (kodeProduk === 'BGRLCustom') {
          isHargaButtonClicked = false;
          isCustomInputUsed = true;
          inputCustom.classList.remove('hidden');
        } else {
          isHargaButtonClicked = true;
          isCustomInputUsed = false;
          inputCustom.classList.add('hidden');
        }
      }

      const inputNominal = document.getElementById('hargaInput');
      if (inputNominal) {
        inputNominal.value = hargaJual !== 'custom' ? hargaJual : '';
      }

      <?php foreach ($metode as $m): ?>
        const metodeEl<?= $m['kode'] ?> = document.getElementById('selectedMetodeHarga<?= $m['kode'] ?>');
        if (metodeEl<?= $m['kode'] ?>) {
          metodeEl<?= $m['kode'] ?>.textContent = 'Rp ' + Number(inputNominal.value || 0).toLocaleString();
        }
      <?php endforeach; ?>
    }

    function handleMetodeSelection(element) {
      const kodeMetode = element.dataset.kode;
      const namaMetode = element.dataset.nama;

      document.querySelectorAll('[id^="metodeBtn"]').forEach(btn => {
        btn.classList.remove('bj-shadow', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-card');
      });

      document.querySelectorAll('[id^="selectedMetodeIndicator"]').forEach(indicator => {
        indicator.classList.add('hidden');
      });

      element.classList.add('bj-shadow', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-card');
      document.getElementById('selectedMetodeIndicator' + kodeMetode).classList.remove('hidden');

      selectedMetodeCode = kodeMetode;
      selectedMetodeName = namaMetode;
    }

    function placeTopup(e) {
      const hargaInput = document.getElementById("hargaInput");
      let nominal = '';
      e.preventDefault();

      if (isHargaButtonClicked) {
        nominal = hargaInput.value;
        if (!nominal || parseInt(nominal) < 1000) {
          showToastrJquery("error", "Pilih salah satu jumlah saldo");
          return;
        }
      } else if (isCustomInputUsed) {
        nominal = hargaInput.value;
        if (!nominal) {
          showToastrJquery("error", "Jumlah saldo tidak boleh kosong");
          return;
        } else if (parseInt(nominal) < 1000) {
          showToastrJquery("error", "Jumlah saldo tidak boleh kurang dari 1.000");
          return;
        }
      } else {
        showToastrJquery("error", "Pilih salah satu jumlah saldo");
        return;
      }

      if (!selectedMetodeCode) {
        showToastrJquery("error", "Harap pilih Metode Pembayaran");
        return;
      }

      if (!selectedMetodeName) {
        showToastrJquery("error", "Terdapat kesalahan pada metode pembayaran");
        return;
      }

      fetch('<?= base_url('id-id/dashboard/reload/topup/prosesPayment') ?>', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            nominal: nominal,
            metodeName: selectedMetodeName,
            metodeCode: selectedMetodeCode,
          }),
        })
        .then(paymentResponse => {
          if (!paymentResponse.ok) {
            throw new Error(`Network response was not ok (HTTP status: ${paymentResponse.status})`);
          }
          return paymentResponse.json();
        })
        .then(responseData => {
          handlePaymentResponse(responseData);
        })
        .catch(error => {
          handlePaymentError(error);
        });

      function handlePaymentResponse(responseData) {
        if (responseData.success && responseData.topupID) {
          const topupID = responseData.topupID;
          window.location.href = `<?= base_url('id-id/dashboard/reload/') ?>${topupID}`;
        } else {
          const errorMessage = responseData.message || "Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi nanti.";
          showToastrJquery("error", errorMessage);
        }
      }

      function handlePaymentError(error) {
        const errorMessage = error.message || "Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi nanti.";
        showToastrJquery("error", errorMessage);
      }

      function showToastrJquery(type, message, scrollTo = null) {
        toastr[type](message, '', {
          positionClass: 'toast-top-center',
          timeOut: 3000
        });
        if (scrollTo) {
          $('html,body').animate({
            scrollTop: $(scrollTo).offset().top - 150
          }, 400);
        }
      }
    }
  </script>

  <?= $this->endSection() ?>
