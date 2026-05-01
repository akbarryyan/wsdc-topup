<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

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
      <div class="flex w-full flex-col space-y-8">
        <div class="sm:flex sm:items-center">
          <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-foreground">Data Produk</h1>
            <p class="text-murky-200 mt-2 text-sm">Menampilkan data Produk.</p>
          </div>
        </div>
        <div class="space-y-4">
          <div class="grid gap-4">
        <div class="border-murky-600 flex flex-col gap-2 rounded-xl border p-4 md:p-6">
            <div class="flex flex-col gap-2">
                <div class="text-xs">Replace Data</div>
                <div class="flex flex-col items-start">
                    <input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="text" id="kata-yang-ingin-diganti" placeholder="Contoh, MOBILELEGEND">
                    <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 mt-2" type="button" id="replace-button">Replace Data</button>
                </div>
            </div>
        </div>
            <div class="border-murky-600 flex flex-col gap-2 rounded-xl border p-4 md:p-6">
              <div class="grid gap-2">
                <div class="flex flex-col gap-2">
                  <div class="text-xs">Cari</div>
                  <div class="flex flex-col-2 items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="text" placeholder="Search..." id="table-search" name="table-search"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="text" placeholder="Search Provider..." id="provider-search" name="provider-search"></div>
                </div>
              </div>
            </div>
          </div>
          <div class="flex space-x-2">
            <a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" href="<?= base_url('id-id/admin/dashboard/produk/tambah') ?>">Tambah Produk</a>
            <a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" href="<?= base_url('delete/delete-produk?token=' . getenv('app.token')) ?>">Delete All Produk</a>
            <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button" onclick="editType()">Edit Layanan</button>
          </div>
          <div class="-mx-4 overflow-x-auto ring-1 ring-muted sm:mx-0 sm:rounded-lg">
            <table class="min-w-full divide-y divide-muted" id="table">
              <thead>
                <tr>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">#</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">ID</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Brand</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Type</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Nama</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Harga Provider</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Harga</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Harga Basic</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Harga Gold</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Harga Platinum</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Profit</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Profit Basic</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Profit Gold</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Profit Platinum</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Kode Produk</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Status</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Status Falsh Sale</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Provider</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Update</div>
                  </th>
                  <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                    <div class="">Action</div>
                  </th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
          <nav class="flex items-center justify-between" aria-label="Pagination">
            <div class="hidden sm:block">
              <p class="text-sm text-foreground" id="paging-info"></p>
            </div>
            <div class="flex flex-1 justify-between sm:justify-end"><button type="button" id="prev-button" class="hover:bg-murky-700 relative inline-flex items-center  rounded-md bg-muted px-4 py-2 text-sm font-semibold text-foreground ring-1 ring-inset ring-transparent focus-visible:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75">Sebelumnya</button>
              <div class="flex items-center justify-center space-x-2"><button type="button" class="relative ml-3 inline-flex h-9 w-9 items-center justify-center rounded-md text-sm font-semibold text-foreground ring-1 ring-inset ring-transparent focus-visible:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 hover:bg-primary-400 bg-primary" id="infoPage">1</button></div>
              <button type="button" id="next-button" class="hover:bg-murky-700 relative ml-3 inline-flex items-center  rounded-md bg-muted px-4 py-2 text-sm font-semibold text-foreground ring-1 ring-inset ring-transparent focus-visible:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75">Selanjutnya</button>
            </div>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const tableBody = document.querySelector('#table tbody');
      const searchInput = document.getElementById('table-search');
      const providerSearch = document.getElementById('provider-search');
      const prevButton = document.getElementById('prev-button');
      const nextButton = document.getElementById('next-button');
      const pagingInfo = document.getElementById('paging-info');
      const infoPage = document.getElementById("infoPage");

      let currentPage = 0;
      let totalPages = 0;
      let totalRecords = 0;
      const pageLength = 10;
      let checkedProdukIds = new Set();

      function formatRupiah(angka) {
        const reverse = angka.toString().split('').reverse().join('');
        const ribuan = reverse.match(/\d{1,3}/g);
        return 'Rp ' + ribuan.join('.').split('').reverse().join('');
      }

      function loadTableData(search = '', page = 0, provider = '') {
        const start = page * pageLength;
        const body = new URLSearchParams();
        body.append('draw', '1');
        body.append('start', start);
        body.append('length', pageLength);
        body.append('search[value]', search);
        body.append('search_provider', provider);

        fetch('<?= base_url('id-id/admin/dashboard/produk/getProduk') ?>', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: body.toString()
          })
          .then(response => response.json())
          .then(result => {
            tableBody.innerHTML = '';
            const data = result.data;
            totalRecords = result.recordsTotal;
            totalPages = Math.ceil(totalRecords / pageLength);
            let index = start + 1;

            data.forEach(row => {
              const tr = document.createElement('tr');
              tr.classList.add("even:bg-muted/50");
              tr.innerHTML = `
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground"><input type="checkbox" class="produkCheckbox" value="${row.id}"></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${index++}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.brand}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.game_type}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.nama}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${formatRupiah(row.harga_provider)}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${formatRupiah(row.harga_jual)}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${formatRupiah(row.harga_basic)}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${formatRupiah(row.harga_gold)}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${formatRupiah(row.harga_platinum)}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${formatRupiah(row.keuntungan)}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${formatRupiah(row.keuntungan_basic)}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${formatRupiah(row.keuntungan_gold)}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${formatRupiah(row.keuntungan_platinum)}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.kode_produk}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.status}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.sts_flash_sale}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.provider}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.updated_at}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap space-x-2">
                        <a href="<?= base_url('id-id/admin/dashboard/produk/edit/') ?>${row.id}" class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-yellow-300 text-yellow-800">Edit</a>
                        <a href="<?= base_url('id-id/admin/dashboard/produk/hapus/') ?>${row.id}" class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-rose-300 text-rose-800">Hapus</a>
                      </div>
                    </td>
                `;

              const checkbox = tr.querySelector('.produkCheckbox');
              if (checkedProdukIds.has(row.id.toString())) {
                checkbox.checked = true;
                checkbox.classList.add("bg-primary/10");
              }

              tr.querySelector('.produkCheckbox').addEventListener('change', function() {
                if (this.checked) {
                  checkedProdukIds.add(this.value);
                  this.classList.add('bg-primary');
                } else {
                  checkedProdukIds.delete(this.value);
                  this.classList.remove('bg-primary');
                }
              });

              tableBody.appendChild(tr);
            });

            const showingStart = start + 1;
            const showingEnd = Math.min(start + pageLength, totalRecords);
            pagingInfo.textContent = `Showing ${showingStart} to ${showingEnd} of ${totalRecords} Entries`;
            infoPage.innerHTML = `${currentPage + 1}`;

            prevButton.disabled = currentPage === 0;
            nextButton.disabled = currentPage >= totalPages - 1;
          });
      }

      searchInput.addEventListener('keyup', function() {
        currentPage = 0;
        loadTableData(this.value, currentPage);
      });

      searchInput.addEventListener('change', function() {
        if (!this.value) {
          currentPage = 0;
          loadTableData('', currentPage);
        }
      });
      
      providerSearch.addEventListener('keyup', function () {
        currentPage = 0;
        loadTableData(searchInput.value, currentPage, providerSearch.value);
      });
    
      providerSearch.addEventListener('change', function () {
        if (!this.value) {
            currentPage = 0;
            loadTableData(searchInput.value, currentPage, '');
        }
      });

      prevButton.addEventListener('click', function() {
        if (currentPage > 0) {
          currentPage--;
          loadTableData(searchInput.value, currentPage, providerSearch.value);
        }
      });

      nextButton.addEventListener('click', function() {
        currentPage++;
        loadTableData(searchInput.value, currentPage, providerSearch.value);
      });

      loadTableData('', 0, '');
      window.editImg = function() {
        const selectedIds = Array.from(checkedProdukIds);
        if (selectedIds.length === 0) {
          showToastrJquery('error', 'Pilih setidaknya satu produk!');
          return;
        }
        const query = selectedIds.join(',');
        window.location.href = '<?= base_url('id-id/admin/dashboard/produk/edit-gambar') ?>?ids=' + encodeURIComponent(query);
      };

      window.editType = function() {
        const selectedIds = Array.from(checkedProdukIds);
        if (selectedIds.length === 0) {
          showToastrJquery('error', 'Pilih setidaknya satu produk!');
          return;
        }
        const query = selectedIds.join(',');
        window.location.href = '<?= base_url('id-id/admin/dashboard/produk/edit-type') ?>?ids=' + encodeURIComponent(query);
      };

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
    });
    
    document.getElementById('replace-button').addEventListener('click', function() {
    const kataYangInginDiganti = document.getElementById('kata-yang-ingin-diganti').value;
    fetch('<?= base_url('id-id/admin/dashboard/produk/replace') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `kata_yang_ingin_diganti=${kataYangInginDiganti}`
    })
    .then(() => {
        window.location.reload();
    })
    .catch(error => console.error(error));
});
  </script>

  <?= $this->endSection(); ?>