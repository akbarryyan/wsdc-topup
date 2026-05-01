<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div class="grid grid-cols-1 gap-8 lg:gap-8 xl:grid-cols-2">
        <div class="rounded-lg border bg-card/50 p-6">
          <figure class="flex items-center justify-between">
            <figcaption class="flex items-center justify-start space-x-3.5 text-left">
              <?php if ($user['google_picture']): ?>
                <img src="<?= $user['google_picture'] ?>" class="h-14 w-14 rounded-full">
              <?php else: ?>
                <img src="https://api.dicebear.com/7.x/initials/svg?seed=<?= urlencode($user['username']) ?>&backgroundColor=f66325&fontColor=ffffff" class="h-14 w-14 rounded-full">
              <?php endif; ?>

              <div>
                <div class="flex items-center gap-x-2 pb-1 font-semibold text-foreground"><span><?= $user['nama'] ?></span></div><span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium capitalize ring-1 ring-inset bg-info/10 text-info ring-info/30"><?= $user['role'] ?></span>
              </div>
            </figcaption><a class="bg-murky-600 flex items-center justify-center rounded-md p-2" href="<?= base_url('id-id/dashboard/settings') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg></a>
          </figure>
          <div class="border-murky-600 mt-6 flex items-center space-x-2 border-t pt-6"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"></path>
            </svg><span id="whatsappText"><?= $user['whatsapp'] ?? '---' ?></span></div>
            </div>
        <div>
          <div class="border0 rounded-lg border bg-card/50 p-6">
            <div class="flex items-center justify-between gap-4">
              <div>
                <div class="font-bjcredits flex items-center gap-3 text-sm"><img alt="Coin" loading="lazy" width="24" height="24" decoding="async" data-nimg="1" src="<?= base_url('/img/metode/' . ((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['gambar'] ?? 'default.png')) ?>" style="color: transparent;"><span><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?></span></div>
              </div>
              <div class="flex items-center justify-center space-x-2">
                <a class="bg-murky-600 rounded-md p-2" href="<?= base_url('id-id/dashboard/history') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg></a>
                <a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button" href="<?= base_url('id-id/dashboard/reload/topup') ?>" style="outline: none;">Topup</a>
              </div>
            </div>
            <div class="mt-4">
              <h3 class="font-bjcredits text-[24px] font-bold lg:text-[26px]"><span class="text-primary"><?= number_format($user['balance'], 0, ',', '.') ?></span> <span><?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?></span> <sup class="text-sm font-medium">IDR</sup></h3>
            </div>
          </div>
        </div>
        <div class="col-span-1 lg:col-span-2">
          <h1 class="pb-4 text-lg font-semibold">Transaksi Hari Ini</h1>
          <div class="grid grid-cols-2 gap-4 xl:gap-8">
            <div class="flex flex-col items-center justify-center rounded-lg border bg-card p-6 col-span-2 duration-200 ease-in-out hover:bg-card/75 xl:col-span-1">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= $totalTransaksiNew ?></div>
              <div class="pt-4 text-sm font-medium">Total Transaksi</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border bg-card p-6 col-span-2 duration-200 ease-in-out hover:bg-card/75 xl:col-span-1">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= $totalNominalPembelian ?></div>
              <div class="pt-4 text-sm font-medium">Total Penjualan</div>
            </div>
          </div>
          <div class="mt-4 grid grid-cols-2 gap-4 xl:mt-8 xl:grid-cols-4 xl:gap-8">
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-warning bg-warning/50 duration-200 ease-in-out hover:bg-warning/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= $totalTrxPendingNew ?></div>
              <div class="pt-4 text-sm font-medium">Menunggu</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-info bg-info/50 duration-200 ease-in-out hover:bg-info/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= $totalTrxProsesNew ?></div>
              <div class="pt-4 text-sm font-medium">Dalam Proses</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-success bg-success/50 duration-200 ease-in-out hover:bg-success/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= $totalTrxSuksesNew ?></div>
              <div class="pt-4 text-sm font-medium">Sukses</div>
            </div>
            <div class="flex flex-col items-center justify-center rounded-lg border p-6 border-destructive bg-destructive/50 duration-200 ease-in-out hover:bg-destructive/75">
              <div class="flex items-center justify-center text-4xl font-semibold"><?= $totalTrxGagalNew ?></div>
              <div class="pt-4 text-sm font-medium">Gagal</div>
            </div>
          </div>
        </div>
        <div class="col-span-1 lg:col-span-2">
          <h1 class="pb-4 text-lg font-semibold">Riwayat Transaksi Terbaru Hari Ini</h1>
          <div class="space-y-4">
            <div class="-mx-4 overflow-x-auto ring-1 ring-muted sm:mx-0 sm:rounded-lg">
              <table class="min-w-full divide-y divide-muted" id="history">
                <thead>
                  <tr>
                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                      <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Nomor Invoice</div>
                    </th>
                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                      <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Metode Pembayaran</div>
                    </th>
                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                      <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Produk</div>
                    </th>
                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                      <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Tujuan</div>
                    </th>
                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                      <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Harga</div>
                    </th>
                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                      <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Tanggal</div>
                    </th>
                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                      <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Status</div>
                    </th>
                  </tr>
                </thead>
                <tbody id="history-body">
                  <?php if (!empty($newTransaksi)): ?>
                    <?php foreach ($newTransaksi as $key => $t): ?>
                      <tr class="even:bg-muted/50">
                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                          <div class="whitespace-nowrap"><a class="whitespace-nowrap text-primary" href="<?= base_url('id-id/invoices/' . $t['order_id']) ?>" style="outline: none;"><?= $t['order_id'] ?></a></div>
                        </td>
                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                          <div class="whitespace-nowrap"><?= esc($t['metode_pembayaran']); ?></div>
                        </td>
                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                          <div class="whitespace-nowrap">
                            <?= $t['produk'] ?>
                          </div>
                        </td>
                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                          <div class="whitespace-nowrap">
                            <button type="button" class="flex items-center space-x-2 rounded-md border border-murky-400 bg-murky-600 px-2.5 py-1 hover:bg-murky-700" onclick="salinId()">
                              <div class="max-w-[172px] truncate md:w-auto md:max-w-none !max-w-[8rem]" id="textId"><?= esc($t['uid']); ?><?php if ($t['server'] !== "NoServer") : ?><?= ' - ' . esc($t['server']); ?>
                              <?php endif; ?></div><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"></path>
                              </svg>
                            </button>
                          </div>
                        </td>
                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                          <div class="whitespace-nowrap"><span><?= "Rp " . number_format($t['harga_jual'], 0, ',', '.') ?></span></div>
                        </td>
                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                          <div class="whitespace-nowrap"><?= $t['created_at'] ?></div>
                        </td>
                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                          <div class="whitespace-nowrap">
                            <?php if ($t['status_pembelian'] == 'success' || $t['status_pembelian'] == 'Sukses'): ?>
                              <div class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-emerald-200 text-emerald-900"><?= $t['status_pembelian'] ?></div>
                            <?php elseif ($t['status_pembelian'] == 'Proses'): ?>
                              <div class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-info text-info-foreground"><?= $t['status_pembelian'] ?></div>
                            <?php elseif ($t['status_pembelian'] == 'Pending'): ?>
                              <div class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-yellow-300 text-yellow-800"><?= $t['status_pembelian'] ?></div>
                            <?php else: ?>
                              <div class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-rose-300 text-rose-800"><?= $t['status_pembelian'] ?></div>
                            <?php endif; ?>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="7" class="py-24 px-4 text-center sm:px-6"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="mx-auto h-12 w-12 text-white">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"></path>
                        </svg>
                        <h3 class="mt-2 font-semibold text-white">Data tidak ditemukan!</h3>
                        <p class="mt-1 text-sm text-murky-300">Tidak ada aktivitas data.</p>
                      </td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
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
    function salinId() {
      const teks = document.getElementById("textId").textContent;
      navigator.clipboard.writeText(teks)
        .then(() => {
          showToastrJquery('success', 'Berhasil di copy ke clipboard!');
        })
        .catch(err => {
          showToastrJquery('error', 'Gagal menyalin ke clipboard!');
        });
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
    
document.addEventListener("DOMContentLoaded", function () {
    const el = document.getElementById("whatsappText");
    if (!el) return;

    let raw = el.textContent.trim();

    if (!raw || raw === "---") {
        el.textContent = "---";
        return;
    }

    let digits = raw.replace(/\D/g, "");

    if (digits.startsWith("0")) {
        digits = "62" + digits.slice(1);
    }

    if (!digits.startsWith("62")) {
        digits = "62" + digits;
    }

    digits = digits.slice(0, 14);

    const rest = digits.slice(2);
    const chunks = rest.match(/.{1,4}/g) || [];
    const result = "+62 " + chunks.join(" ");

    el.textContent = result;
});
  </script>

  <?= $this->endSection() ?>
