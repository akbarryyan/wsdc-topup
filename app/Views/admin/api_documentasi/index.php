<?php $this->extend("admin/template"); ?>
<?= $this->section("content") ?>

<div class="relative bg-background">
    <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
        <?= view("partials/aside-admin") ?>
        <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
            <section class="mb-8 space-y-2">
                <?php if (session()->getFlashdata("success")): ?>
                    <div class="relative rounded-md border bg-gradient-to-r bg-success to-info p-4 text-info-foreground">
                        <div>
                            <div class="text-xl font-bold">Sukses!</div> <?= session()->getFlashdata(
                              "success"
                            ) ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata("error")): ?>
                    <div class="relative rounded-md border bg-gradient-to-r bg-destructive to-info p-4 text-info-foreground">
                        <div>
                            <div class="text-xl font-bold">Gagal!</div> <?= session()->getFlashdata(
                              "error"
                            ) ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata("info")): ?>
                    <div class="relative rounded-md border bg-gradient-to-r from-info/50 to-info p-4 text-info-foreground">
                        <div>
                            <div class="text-xl font-bold">Warning!</div> <?= session()->getFlashdata(
                              "info"
                            ) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
            <div>
                <div class="pb-8 sm:flex sm:items-center">
                    <div class="sm:flex-auto">
                        <h1 class="text-base font-semibold leading-6 text-foreground">Whitelist Domains</h1>
                        <p class="text-murky-200 mt-2 text-sm">Menampilkan data Whitelist Domains.</p>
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
                    <div class="flex space-x-2">
                        <a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" href="<?= base_url(
                          "id-id/admin/dashboard/api-docs/tambah"
                        ) ?>">Tambah Domain</a>
                    </div>
                    <div class="-mx-4 overflow-x-auto ring-1 ring-muted sm:mx-0 sm:rounded-lg">
                        <table class="min-w-full divide-y divide-muted" id="history">
                            <thead>
                                <tr>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="cursor-pointer select-none flex whitespace-nowrap items-center justify-between">#</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="">Domain</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="">Expired</div>
                                    </th>
                                    <th scope="col" colspan="1" class="table-cell whitespace-nowrap px-3 py-3.5 text-left text-xs font-semibold text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                        <div class="">Action</div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="history-body">
                                <?php foreach ($apiDocs as $index => $b): ?>
                                    <tr class="even:bg-muted/50">
                                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                            <div class="whitespace-nowrap"><?= $index +
                                              1 ?></div>
                                        </td>
                                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                            <div class="whitespace-nowrap">
                                                <?= htmlspecialchars(
                                                  $b["domain"],
                                                  ENT_QUOTES,
                                                  "UTF-8"
                                                ) ?>
                                            </div>
                                        </td>
                                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                            <div class="whitespace-nowrap">
                                                <?php
                                                $expiredAt = strtotime(
                                                  $b["expired_at"]
                                                );
                                                $now = time();
                                                $isExpired = $expiredAt < $now;
                                                $bgClass = $isExpired
                                                  ? "inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-rose-300 text-rose-800"
                                                  : "inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 bg-emerald-200 text-emerald-900";
                                                ?>
                                                <span class="mt-2 <?= $bgClass ?>">

                                                    <?= htmlspecialchars(
                                                      $b["expired_at"],
                                                      ENT_QUOTES,
                                                      "UTF-8"
                                                    ) ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&amp;:nth-last-child(2)]:table-cell">
                                            <div class="whitespace-nowrap">
                                                <a class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-yellow-300 text-yellow-800" href="<?= base_url(
                                                  "id-id/admin/dashboard/api-docs/edit/" .
                                                    $b["id"]
                                                ) ?>">Edit</a>
                                                <a class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-rose-300 text-rose-800" href="<?= base_url(
                                                  "id-id/admin/dashboard/api-docs/hapus/" .
                                                    $b["id"]
                                                ) ?>">Hapus</a>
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
        document.addEventListener("DOMContentLoaded", function() {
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

            searchInput.addEventListener("input", function() {
                const query = this.value.toLowerCase();

                filteredRows = rows.filter(row =>
                    row.innerText.toLowerCase().includes(query)
                );
                currentPage = 0;
                updateTable();
            });

            prevBtn.addEventListener("click", function() {
                if (currentPage > 0) {
                    currentPage--;
                    updateTable();
                }
            });

            nextBtn.addEventListener("click", function() {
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
