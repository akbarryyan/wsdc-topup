<?php $this->extend('admin/template'); ?>
<?php $this->section('content') ?>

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
      <div class="pb-8 sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-base font-semibold leading-6 text-foreground">Data Api Provider</h1>
          <p class="text-murky-200 mt-2 text-sm">Menampilkan data Api Provider.</p>
        </div>
      </div>
      <div class="space-y-4 mt-8">
        <div class="-mx-4 overflow-x-auto ring-1 ring-muted sm:mx-0 sm:rounded-lg">
          <table class="min-w-full divide-y divide-muted" id="history">
            <thead>
              <tr>
                <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                  <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">#</div>
                </th>
                <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                  <div class="">Provider</div>
                </th>
                <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                  <div class="">Kode</div>
                </th>
                <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                  <div class="">Api ID</div>
                </th>
                <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                  <div class="">Api Key</div>
                </th>
                <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="">Profit</div></th>
                <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="">Profit Basic</div></th>
                <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="">Profit Gold</div></th>
                <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="">Profit Platinum</div></th>
                <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="">Action</div></th>
              </tr>
            </thead>
            <tbody id="history-body">
              <?php foreach ($api as $index => $a): ?>
              <tr class="even:bg-muted/50">
                <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                  <div class="whitespace-nowrap"><?= $index + 1 ?></div>
                </td>
                <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap"><?= htmlspecialchars($a['provider'], ENT_QUOTES, 'UTF-8') ?></div></td>
                <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap"><?= htmlspecialchars($a['kode'], ENT_QUOTES, 'UTF-8') ?></div></td>
                <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap"><?= htmlspecialchars($a['api_id'], ENT_QUOTES, 'UTF-8') ?></div></td>
                <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap"><?= htmlspecialchars($a['api_key'], ENT_QUOTES, 'UTF-8') ?></div></td>
                <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap"><?= htmlspecialchars($a['profit'], ENT_QUOTES, 'UTF-8') ?></div></td>
                <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap"><?= htmlspecialchars($a['profit_basic'], ENT_QUOTES, 'UTF-8') ?></div></td>
                <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap"><?= htmlspecialchars($a['profit_gold'], ENT_QUOTES, 'UTF-8') ?></div></td>
                <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap"><?= htmlspecialchars($a['profit_platinum'], ENT_QUOTES, 'UTF-8') ?></div></td>
                <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                  <div class="whitespace-nowrap">
                    <a class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-yellow-300 text-yellow-800" href="<?= base_url('id-id/admin/dashboard/api-provider/edit/' . $a['id']); ?>">Edit</a>
                    <?php if ($a['kode'] == 'Vip') : ?>
                    <a href="<?= base_url('sistem/get-produk-vip'); ?>" class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-success text-foreground">Get Product</a>
                    <?php elseif ($a['kode'] == 'DF') : ?>
                    <a href="<?= base_url('sistem/get-produk-digi'); ?>" class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-success text-foreground">Get Product</a>
                    <?php else : ?><?php endif; ?>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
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
  
  function htmlspecialchars(str) {
    if (typeof str === "string") {
        return str.replace(/&/g, "&amp;")
                  .replace(/</g, "&lt;")
                  .replace(/>/g, "&gt;")
                  .replace(/"/g, "&quot;")
                  .replace(/'/g, "&#039;");
    }
    return str;
    }
</script>

<?= $this->endSection() ?>