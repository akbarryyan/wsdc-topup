<?php $this->extend('admin/template'); ?>
<?php $this->section('content'); ?>

<div class="relative">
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
                        <h1 class="text-base font-semibold leading-6 text-foreground">Riwayat Pembelian Joki</h1>
                        <p class="text-murky-200 mt-2 text-sm">Menampilkan data riwayat Pembelian Joki.</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="grid gap-4">
                        <div class="border-murky-600 flex flex-col gap-2 rounded-xl border p-4 md:p-6">
                            <div class="grid gap-4 md:grid-cols-3">
                                <div class="flex flex-col gap-2">
                                    <div class="text-xs">Cari</div>
                                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="text" placeholder="Search..." id="table-search" name="table-search"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="-mx-4 overflow-x-auto ring-1 ring-muted sm:mx-0 sm:rounded-lg">
                        <table class="min-w-full divide-y divide-muted" id="table">
                            <thead>
                                <tr>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Nomor Invoice</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Games</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Produk</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Email</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Password</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Login</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Request</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Status Pembayaran</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Status Pembelian</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Keuntungan</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Note</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">Tanggal</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="">Action</div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="table-body"></tbody>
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
            const prevButton = document.getElementById('prev-button');
            const nextButton = document.getElementById('next-button');
            const pagingInfo = document.getElementById('paging-info');
            const infoPage = document.getElementById("infoPage");

            let currentPage = 0;
            let totalPages = 0;
            let totalRecords = 0;
            const pageLength = 10;

            function formatRupiah(angka) {
                const reverse = angka.toString().split('').reverse().join('');
                const ribuan = reverse.match(/\d{1,3}/g);
                return 'Rp ' + ribuan.join('.').split('').reverse().join('');
            }

            function loadTableData(search = '', page = 0) {
                const start = page * pageLength;
                const body = new URLSearchParams();
                body.append('draw', '1');
                body.append('start', start);
                body.append('length', pageLength);
                body.append('search[value]', search);

                fetch('<?= base_url('id-id/admin/dashboard/pembelian-joki/getPembelian') ?>', {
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
                            tr.classList.add('even:bg-muted/50');
                            const baseUrl = "<?= base_url('id-id/invoices/') ?>"
                            tr.innerHTML = `
                    <tr class="even:bg-muted/50"><td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap text-primary">${row.order_id}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.games}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.produk}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.email_joki}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.password_joki}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.login_joki}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.request_joki}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap ${row.status_pembayaran === 'Unpaid' ? 'text-destructive' : row.status_pembayaran === 'Paid' ? 'text-success' : ''}">${row.status_pembayaran}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap ${row.status_pembelian === 'Gagal' ? 'text-destructive' : row.status_pembelian === 'Sukses' ? 'text-success' : row.status_pembelian === 'Proses' ? 'text-info' : row.status_pembelian === 'Pending' ? 'text-warning' : ''}">${row.status_pembelian}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${formatRupiah(row.keuntungan)}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap truncate">${row.note.length > 33 ? row.note.substring(0, 33) + '...' : row.note}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap">${row.created_at}</div></td>
                    <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell"><div class="whitespace-nowrap flex space-x-2">
                        <a href="<?= base_url('id-id/admin/dashboard/pembelian-joki/edit/') ?>${row.id}" class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-yellow-300 text-yellow-800">Edit</a>
                        <a href="<?= base_url('id-id/admin/dashboard/pembelian-joki/hapus/') ?>${row.id}" class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-rose-300 text-rose-800">Hapus</a>
                      </div>
                    </td>
                `;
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

            prevButton.addEventListener('click', function() {
                if (currentPage > 0) {
                    currentPage--;
                    loadTableData(searchInput.value, currentPage);
                }
            });

            nextButton.addEventListener('click', function() {
                currentPage++;
                loadTableData(searchInput.value, currentPage);
            });

            // Initial load
            loadTableData();
        });
    </script>


    <?php $this->endSection(); ?>