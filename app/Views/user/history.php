<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
.dataTables_info {
    display: none;
}
</style>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div class="flex w-full flex-col space-y-8">
        <div class="border0 rounded-lg border bg-card/50 p-6">
          <div class="flex items-center justify-between gap-4">
            <div>
              <div class="font-bjcredits flex items-center gap-3 font-bjcredits text-sm"><img alt="Coin" loading="lazy" width="24" height="24" decoding="async" data-nimg="1" src="<?= base_url('/img/metode/' . ((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['gambar'] ?? 'default.png')) ?>" style="color: transparent;"><span><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?></span></div>
            </div>
            <div class="flex items-center justify-center space-x-2"><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button" href="<?= base_url('id-id/dashboard/reload/topup') ?>" style="outline: none;">Top Up</a></div>
          </div>
          <div class="mt-4">
            <h3 class="font-bjcredits text-[24px] font-bold lg:text-[26px]"><span class="text-primary"><?= number_format($user['balance'], 0, ',', '.') ?></span> <span><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?></span> <sup class="text-sm font-medium">IDR</sup></h3>
          </div>
        </div>
        <div class="pb-8 sm:flex sm:items-center">
          <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-foreground">Riwayat Transaksi</h1>
            <p class="text-murky-200 mt-2 text-sm">Berikut riwayat transaksi yang pernah Kamu lakukan di website ini.</p>
          </div>
        </div>
        <div class="space-y-4">
          <div class="grid gap-4">
            <div class="border-murky-600 flex flex-col gap-2 rounded-xl border p-4 md:p-6">
              <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <div class="col-span-2 flex flex-col gap-2">
                  <div class="text-xs">Cari</div>
                  <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="text" placeholder="Search..." id="table-search"></div>
                </div>
              </div>
            </div>
          </div>
          <div class="-mx-4 overflow-x-auto ring-1 ring-muted sm:mx-0 sm:rounded-lg">
            <table class="min-w-full divide-y divide-muted" id="history">

<thead>
                <tr>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Nomor Invoice</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Metode Pembayaran</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Produk</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Tujuan</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Harga</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Tanggal</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Status</div>
                  </th>
                </tr>
                </thead>
              <tbody id="history-body">
                <?php foreach ($transaksi as $key => $t): ?>
                <tr class="even:bg-muted/50">
                  <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="whitespace-nowrap"><a class="whitespace-nowrap text-primary" href="<?= base_url('id-id/invoices/' . $t['order_id']) ?>" style="outline: none;"><?= $t['order_id'] ?></a></div>
                  </td>
                  <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="whitespace-nowrap"><?= $t['metode_pembayaran'] ?></div>
                  </td>
                  <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="whitespace-nowrap"><?= $t['produk'] ?></div>
                  </td>
                  <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="whitespace-nowrap">
                      <button type="button" class="flex items-center space-x-2 rounded-md border border-murky-400 bg-murky-600 px-2.5 py-1 hover:bg-murky-700" onclick="salinId()"><div class="max-w-[172px] truncate md:w-auto md:max-w-none !max-w-[8rem]" id="textId"><?= esc($t['uid']); ?><?php if ($t['server'] !== "NoServer") : ?><?= ' - ' . esc($t['server']); ?><?php endif; ?></div><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"></path></svg></button>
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
                      <span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-emerald-200 text-emerald-900"><?= $t['status_pembelian'] ?></span>
                      <?php elseif ($t['status_pembelian'] == 'Proses'): ?>
                      <span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-purple-300 text-purple-800"><?= $t['status_pembelian'] ?></span>
                      <?php elseif ($t['status_pembelian'] == 'Pending'): ?>
                      <span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-yellow-300 text-yellow-800"><?= $t['status_pembelian'] ?></span>
                      <?php else: ?>
                      <span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-rose-300 text-rose-800"><?= $t['status_pembelian'] ?></span>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <nav class="flex items-center justify-between" aria-label="Pagination">
            <div class="hidden sm:block">
              <p class="text-sm text-foreground" id="paging-info"></p>
            </div>
            <div class="flex flex-1 justify-between sm:justify-end">
              <button type="button" disabled="" class="hover:bg-murky-700 relative inline-flex items-center  rounded-md bg-muted px-4 py-2 text-sm font-semibold text-foreground ring-1 ring-inset ring-transparent focus-visible:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75" id="prev-button">Sebelumnya</button>
              <div class="flex items-center justify-center space-x-2"><button type="button" class="relative ml-3 inline-flex h-9 w-9 items-center justify-center rounded-md text-sm font-semibold text-foreground ring-1 ring-inset ring-transparent focus-visible:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 hover:bg-primary-400 bg-primary" id="infoPage">1</button></div>
              <button type="button" disabled="" class="hover:bg-murky-700 relative ml-3 inline-flex items-center  rounded-md bg-muted px-4 py-2 text-sm font-semibold text-foreground ring-1 ring-inset ring-transparent focus-visible:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75" id="next-button">Selanjutnya</button>
            </div>
          </nav>
        </div>
      </div>
    </div>
  </div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const rows = Array.from(document.querySelectorAll("#history tbody tr"));
    const searchInput = document.getElementById("table-search");
    const prevBtn = document.getElementById("prev-button");
    const nextBtn = document.getElementById("next-button");
    const pagingInfo = document.getElementById("paging-info");
    const infoPage = document.getElementById("infoPage");
    const tbody = document.getElementById("history-body");

    let currentPage = 0;
    const rowsPerPage = 10;
    let filteredRows = [...rows];

    function updateTable() {
      const start = currentPage * rowsPerPage;
      const end = start + rowsPerPage;
      tbody.innerHTML = "";
    
      const pageRows = filteredRows.slice(start, end);
      pageRows.forEach(row => tbody.appendChild(row));
    
      const currentPageDisplay = currentPage + 1;
    
      // Info
      if (filteredRows.length === 0) {
        pagingInfo.innerHTML = `Tidak ada hasil ditemukan.`;
      } else {
        pagingInfo.innerHTML = `
          Menampilkan <span class="font-medium">${start + 1}</span> sampai 
          <span class="font-medium">${Math.min(end, filteredRows.length)}</span> 
          dari <span class="font-medium">${filteredRows.length}</span> hasil `;
        infoPage.innerHTML = `${currentPageDisplay}`;
      }
    
      prevBtn.disabled = currentPage === 0;
      nextBtn.disabled = end >= filteredRows.length;
    }

    searchInput.addEventListener("input", function () {
      const query = this.value.toLowerCase();

      filteredRows = rows.filter(row =>
        row.innerText.toLowerCase().includes(query)
      );
      currentPage = 0;
      updateTable();
    });

    prevBtn.addEventListener("click", function () {
      if (currentPage > 0) {
        currentPage--;
        updateTable();
      }
    });

    nextBtn.addEventListener("click", function () {
      if ((currentPage + 1) * rowsPerPage < filteredRows.length) {
        currentPage++;
        updateTable();
      }
    });

    updateTable();
  });
</script>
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
      $('html,body').animate({ scrollTop: $(scrollTo).offset().top - 150 }, 400);
    }
  }
</script>

<?= $this->endSection() ?>
