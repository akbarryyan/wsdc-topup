<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url('id-id/dashboard/reload/topup') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
              <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
            </svg><span>Kembali</span></a></div>
        <div class="py-12 md:py-8 print:py-8">
          <?php if ($invoice['status'] == 'Paid' || $invoice['status'] == 'PAID'): ?>
            <div class="max-w-3xl">
              <h1 class="text-base font-medium text-primary">Terima Kasih!</h1>
              <p class="mt-2 text-4xl font-bold tracking-tight">Pembayaran anda terkonfirmasi.</p>
              <p class="mt-2 text-base text-foreground">Deposit Saldo sudah dikirim.</p>
            </div>
          <?php else: ?>
            <div class="max-w-3xl">
              <h1 class="text-base font-medium text-primary">Terima Kasih!</h1>
              <p class="mt-2 text-4xl font-bold tracking-tight">Harap lengkapi pembayaran.</p>
              <p class="mt-2 text-base text-foreground">Deposit Saldo kamu menunggu pembayaran sebelum dikirim.</p>
            </div>
          <?php endif; ?>
          <div class="mt-12 flex flex-col items-start justify-between gap-8  md:flex-row">
            <dl class="text-sm font-medium">
              <dt class="text-foreground">Nomor Invoice</dt>
              <dd class="mt-2 flex items-center space-x-4"><button type="button" class="flex items-center space-x-2 rounded-md border border-murky-400 bg-murky-600 px-2.5 py-1 hover:bg-murky-700" onclick="salinInvoice()">
                  <div class="max-w-[172px] truncate md:w-auto md:max-w-none" id="invoice-number"><?= $invoice['topup_id'] ?></div><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"></path>
                  </svg>
                </button></dd>
            </dl>
            <?php if ($invoice['status'] == 'Paid' || $invoice['status'] == 'PAID'): ?>
              <dl class="w-full text-left text-sm font-medium md:w-auto md:text-right">
                <dt class="text-foreground">Pesanan berhasil dikirim</dt>
                <dd class="mt-2 text-primary">
                  <div class="rounded-md bg-success px-4 py-2 text-center text-foreground print:p-0 print:text-left print:text-slate-800">Deposit Saldo sudah dikirim</div>
                </dd>
              </dl>
            <?php else: ?>
              <dl class="w-full text-left text-sm font-medium md:w-auto md:text-right">
                <dt class="text-foreground">Pesanan ini akan kedaluwarsa pada</dt>
                <dd class="mt-2 text-primary">
                  <div class="rounded-md bg-destructive px-4 py-2 text-center text-foreground print:p-0 print:text-left print:text-slate-800" id="batasPembayaran">00 Jam 00 Menit 00 Detik</div>
                </dd>
              </dl>
            <?php endif; ?>
          </div>
          <div class="mt-10">
            <h2 class="sr-only">Your topup Saldo Deposit</h2>
            <div>
              <dl class="flex w-full flex-col items-center justify-start gap-x-8 text-sm sm:pb-8 pb-4 
    <?= (!in_array($invoice['status'], ['PAID'])) ? 'border-t pt-8 sm:flex-row' : '' ?>">

                <div class="w-full sm:pt-0">
                  <?php if (!in_array($invoice['status'], ['PAID'])): ?>
                    <?php if (!empty($invoice['batas_pembayaran']) && strtotime($invoice['batas_pembayaran']) > time()): ?>

                      <!-- Metode Pembayaran -->
                      <dt class="text-lg font-medium text-foreground print:text-sm print:text-slate-800">Metode Pembayaran</dt>
                      <dd class="text-foreground">
                        <div class="flex items-start space-x-4 print:text-slate-800">
                          <div class="text-sm text-foreground"><?= htmlspecialchars($invoice['metode']) ?></div>
                        </div>
                      </dd>

                      <?php
$kode = trim($invoice['kode_pembayaran']);

$isQris = str_contains($kode, '.png');
$isUrl  = str_contains($kode, 'http');
?>

<?php if ($isQris): ?>

  <div class="mt-8 text-center">

    <h3 class="text-base font-semibold text-white mb-4">
      QRIS
    </h3>

    <div class="flex justify-center">
      <div class="bg-white p-4 rounded-2xl shadow-lg">
        <img src="<?= $kode ?>" 
             class="w-72 h-72 object-contain"
             alt="Deposit via QRIS">
      </div>
    </div>

  </div>

<?php elseif ($isUrl): ?>

  <div class="mt-8 text-center">

    <h3 class="text-base font-semibold text-white mb-4">
      Deposit via E-Wallet
    </h3>

    <div class="mt-4 flex justify-center">

      <a href="<?= $kode ?>" target="_blank"
         style="
           background: #f97316;
           color: white;
           padding: 14px 20px;
           border-radius: 16px;
           font-weight: 600;
           display: inline-block;
           width: 100%;
           max-width: 420px;
           text-align: center;
           box-shadow: 0 6px 15px rgba(249, 115, 22, 0.4);
         ">
        Klik Disini Untuk Melakukan Pembayaran
      </a>
    </div>
  </div>


<?php else: ?>

  <div class="mt-8">

    <h3 class="text-base font-semibold text-white mb-4">
      Deposit via Virtual Account
    </h3>

    <div class="flex items-center
                rounded-2xl border border-murky-500
                bg-murky-700 px-5 py-4">

      <span id="kodePayment"
            class="text-white font-bold text-lg tracking-wide">
        <?= $kode ?>
      </span>

      <button type="button"
              id="btnSalin"
              onclick="salinKodePayment()"
              class="ml-4 px-4 py-2 rounded-xl
                     bg-orange-500 text-white font-semibold
                     hover:bg-orange-600 transition">
        Salin
      </button>

    </div>

  </div>

<?php endif; ?>
                    <?php endif; ?>
                  <?php endif; ?>

                  <!-- Status & Pesan -->
                  <div class="border-secondary-600 
        <?= (!empty($invoice['batas_pembayaran']) && strtotime($invoice['batas_pembayaran']) > time()) ? 'mt-8 border-t pt-8' : '' ?> 
        grid w-full grid-cols-2 gap-4 text-left text-foreground">

                    <div>Status Pembayaran</div>
                    <div class="justify-between">
                      <?php if (strtoupper($invoice['status']) === 'PAID'): ?>
                        <span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-emerald-200 text-emerald-900">
                          <?= $invoice['status'] ?>
                        </span>
                      <?php else: ?>
                        <span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-rose-300 text-rose-800">
                          <?= $invoice['status'] ?>
                        </span>
                      <?php endif; ?>
                    </div>

                    <div>Pesan</div>
                    <div>
                      <?php if (strtoupper($invoice['status']) === 'PAID'): ?>
                        Pembayaran berhasil pada <?= $invoice['updated_at'] ?>.
                      <?php else: ?>
                        <?= $invoice['note'] ?? 'Menunggu pembayaran...' ?>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </dl>

              <h3 class="sr-only">Summary</h3>
              <dl class="space-y-6 border-y py-8 text-sm">
                <div class="flex justify-between">
                  <dt class="font-medium text-foreground">Total Topup</dt>
                  <dd class="text-foreground">Rp <?= number_format($invoice['nominal'], 0, ',', '.') ?></dd>
                </div>
                <div class="flex justify-between">
                  <dt class="font-medium text-foreground">Fee</dt>
                  <dd class="text-foreground">Rp <?= number_format($invoice['fee'], 0, ',', '.') ?></dd>
                </div>
              </dl>
              <dl class="space-y-6 py-6 text-sm">
                <div class=" flex items-center justify-between">
                  <dt class="text-lg font-semibold text-foreground">Total Pembayaran</dt>
                  <dd class="text-lg font-semibold text-primary" onclick="salinTotal()"><button type="button" class="flex items-center space-x-2 rounded-md border border-murky-400 bg-murky-600 px-2.5 py-1 hover:bg-murky-700">
                      <div class="max-w-[172px] truncate md:w-auto md:max-w-none" id="total-payment">Rp <?= number_format($invoice['total_pembayaran'], 0, ',', '.') ?></div><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"></path>
                      </svg>
                    </button></dd>
                </div>
                <div class="border-l-4 border-warning bg-warning/30 p-4 print:hidden">
                  <div>
                    <div class="text-warning print:hidden">
                      <?= $invoice['cara_bayar'] ?>
                    </div>
                  </div>
                </div>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <script>
      showToastrJquery("success", "<?= session()->getFlashdata('success') ?>");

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
    var batasPembayaran = new Date("<?= $invoice['batas_pembayaran'] ?>").getTime();
    var x = setInterval(function() {
      var sekarang = new Date().getTime();
      var selisih = batasPembayaran - sekarang;

      var jam = Math.floor(selisih / (1000 * 60 * 60));
      var menit = Math.floor((selisih % (1000 * 60 * 60)) / (1000 * 60));
      var detik = Math.floor((selisih % (1000 * 60)) / 1000);

      if (selisih > 0) {
        document.getElementById("batasPembayaran").innerHTML =
          jam + " Jam, " + menit + " Menit, " + detik + " Detik ";
      } else {
        clearInterval(x);
        document.getElementById("batasPembayaran").innerHTML = "Pembayaran Kadaluarsa";
      }
    }, 1000);

    function salinInvoice() {
      const teks = document.getElementById("invoice-number").textContent;
      navigator.clipboard.writeText(teks)
        .then(() => {
          showToastrJquery('success', 'Berhasil di copy ke clipboard!');
        })
        .catch(err => {
          showToastrJquery('error', 'Gagal di copy ke clipboard!');
        });
    }

    function salinKodePayment() {
      const teks = document.getElementById("kodePayment").textContent;
      navigator.clipboard.writeText(teks)
        .then(() => {
          showToastrJquery('success', 'Berhasil di copy ke clipboard!');
        })
        .catch(err => {
          showToastrJquery('error', 'Gagal di copy ke clipboard!');
        });
    }

    function salinTotal() {
      const teks = document.getElementById("total-payment").textContent;

      const hanyaAngka = teks.replace(/[^\d]/g, "");

      navigator.clipboard.writeText(hanyaAngka).then(() => {
        showToastrJquery('success', 'Berhasil di copy ke clipboard!');
      }).catch(err => {
        showToastrJquery('error', 'Gagal di copy ke clipboard!');
      });
    }

    window.addEventListener("DOMContentLoaded", function() {
      const img = document.getElementById("imageToDownload");
      const canvas = document.getElementById("canvasTarget");
      const ctx = canvas.getContext("2d");

      img.onload = function() {
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
      };

      if (img.complete) {
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
      }
    });
  </script>

<script>
function salinKodePayment() {
  const teks = document.getElementById("kodePayment").textContent.trim();
  const btn  = document.getElementById("btnSalin");

  navigator.clipboard.writeText(teks).then(() => {

    btn.textContent = "Tersalin ✓";
    btn.classList.remove("bg-orange-500");
    btn.classList.add("bg-green-500");

    setTimeout(() => {
      btn.textContent = "Salin";
      btn.classList.remove("bg-green-500");
      btn.classList.add("bg-orange-500");
    }, 2000);

  }).catch(() => {
    btn.textContent = "Gagal!";
    btn.classList.remove("bg-orange-500");
    btn.classList.add("bg-red-500");

    setTimeout(() => {
      btn.textContent = "Salin";
      btn.classList.remove("bg-red-500");
      btn.classList.add("bg-orange-500");
    }, 2000);
  });
}
</script>

  <?= $this->endSection() ?>