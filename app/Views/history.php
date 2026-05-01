<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<main class="relative bg-background">
  <div class="m-4 rounded-3xl bg-primary/5">
    <div class="container flex flex-col items-center justify-center gap-3 pb-4 pt-12 text-center md:py-32">
      <h1 class="text-3xl font-bold lg:text-4xl">Cek Invoice Kamu dengan Mudah dan Cepat</h1>
      <p class="text-sm font-medium md:text-base">Lihat detail pembelian kamu menggunakan nomor Invoice.</p>
      <div class="mt-8 w-full max-w-xl rounded-3xl bg-background p-6 text-left shadow-md">
        <h3 class="text-sm font-semibold">Cari detail pembelian kamu disini</h3>
        <div class="py-4">
          <div class="relative">
            <div class="flex w-full flex-col items-start">
              <input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 h-10" type="text" placeholder="Masukkan nomor Invoice Kamu (Contoh: BGRLXXXXXXXXXXXXXX)" id="orderNumberInput">
            </div>
            <button type="button" class="absolute right-3 top-1/2 z-30 -translate-y-1/2 bg-input" onclick="pasteFromClipboard()">
              <svg width="24" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M14.8233 6.28561H10.1766C9.42742 6.28561 8.82031 5.67849 8.82031 4.92933V4.35627C8.82031 3.60711 9.42742 3 10.1766 3H14.8233C15.5725 3 16.1796 3.60711 16.1796 4.35627V4.92933C16.1796 5.67849 15.5725 6.28561 14.8233 6.28561Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path opacity="0.4" d="M16.1793 4.59375C18.2526 4.59375 19.9338 6.27498 19.9338 8.34831V17.2458C19.9338 19.3191 18.2526 21.0004 16.1793 21.0004H8.81999C6.74666 21.0004 5.06543 19.3191 5.06543 17.2458V8.34831C5.06543 6.27498 6.74666 4.59375 8.81999 4.59375" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M14.7043 13.3918H10.2949M12.5002 15.5968V11.1875" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg></button>
          </div>
        </div>
        <button onclick="cariPesanan()" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 w-full gap-2 pl-2 pr-5" type="button"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path opacity="0.4" d="M11.1384 21L8.96382 20.1117C8.49095 19.919 7.95874 19.9346 7.49852 20.1545L6.72695 20.5232C5.91647 20.9115 4.97852 20.3199 4.97949 19.4209L4.98922 6.98335C4.98922 4.52368 6.35722 3 8.81203 3H16.2202C18.6819 3 20.0197 4.52368 20.0197 6.98335V11.2742" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M19.0011 19.4999L20.3931 20.8899M16.8328 14.9844C18.3195 14.9844 19.5241 16.1899 19.5241 17.6766C19.5241 19.1623 18.3195 20.3678 16.8328 20.3678C15.3461 20.3678 14.1406 19.1623 14.1406 17.6766C14.1406 16.1899 15.3461 14.9844 16.8328 14.9844Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M14.6057 9.00781H9.63672M12.1226 12.8679H9.63862" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg><span>Cari Invoice</span></button>
      </div>
    </div>
  </div>
  <div class="container pb-8 pt-12 sm:flex sm:items-center md:pt-24">
    <div class="text-left sm:flex-auto md:text-center">
      <h1 class="text-xl font-semibold text-foreground">Transaksi Real-Time</h1>
      <p class="mx-auto mt-1 max-w-2xl text-sm text-foreground">Berikut ini Real-Time data pesanan masuk terbaru <?= $web['web_title'] ?>.</p>
    </div>
  </div>
  <div class="container">
    <div class="space-y-4">
      <div class="-mx-4 overflow-x-auto ring-1 ring-muted sm:mx-0 sm:rounded-lg">
        <table class="min-w-full divide-y divide-muted">
          <thead>
<tr>
<th class="table-cell px-3 py-3.5 text-left text-xs font-semibold text-foreground">Tanggal</th>

<th class="table-cell px-3 py-3.5 text-left text-xs font-semibold text-foreground">
<div>Nomor Invoice</div>
</th>

<th class="table-cell px-3 py-3.5 text-left text-xs font-semibold text-foreground">
<div>Produk</div>
</th>

<th class="table-cell px-3 py-3.5 text-left text-xs font-semibold text-foreground">
<div>Harga</div>
</th>

<th class="table-cell px-3 py-3.5 text-left text-xs font-semibold text-foreground">
<div>Status</div>
</th>
</tr>
</thead>
          <tbody>
            <tr>
              <td colspan="5" class="px-4 py-24 text-center sm:px-6"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="mx-auto h-12 w-12 text-foreground">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"></path>
                </svg>
                <h3 class="mt-2 font-semibold text-foreground">Data tidak ditemukan!</h3>
                <p class="mt-1 text-sm text-secondary-foreground">Tidak ada aktifitasi data.</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<script>
  function numberFormat(number, decimals, decimalSeparator, thousandsSeparator) {
    decimals = isNaN(decimals) ? 0 : Math.abs(decimals);
    decimalSeparator = decimalSeparator || '.';
    thousandsSeparator = thousandsSeparator || ',';

    const roundedNumber = Math.pow(10, decimals) * number;
    const roundedInteger = Math.round(roundedNumber);
    const formattedNumber = roundedInteger / Math.pow(10, decimals);

    const parts = formattedNumber.toFixed(decimals).split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousandsSeparator);

    return parts.join(decimalSeparator);
  }

  function pasteFromClipboard() {
    navigator.clipboard.readText().then(function(text) {
      document.getElementById('orderNumberInput').value = text;
    }).catch(function(err) {
      showToastrJquery("error", "Izinkan di browser.");
    });
  }

  function cariPesanan() {
    const orderNumberInput = document.getElementById('orderNumberInput');
    const orderNumber = orderNumberInput.value.trim();

    if (orderNumber === '') {
      showToastrJquery("error", "Masukkan nomor invoice.");
      orderNumberInput.focus();
      return;
    }

    fetch('<?= base_url('id-id/getOrderDetails') ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          order_id: orderNumber,
        }),
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          window.location.href = `<?= base_url('id-id/invoices/') ?>${orderNumber}`;
        } else {
          showToastrJquery("error", "Invoice tidak ditemukan.");
        }
      })
      .catch(error => {
        showToastrJquery("error", "Terjadi kesalahan saat mengambil data pesanan.");
      });
  }

  function formatHargaToXxx(harga) {
    const str = String(harga);
    const firstDigits = str.slice(0, str.length % 3 === 0 ? 1 : str.length % 3);
    const xCount = str.length - firstDigits.length;

    return firstDigits + 'x'.repeat(xCount);
  }


  $(document).ready(function() {
    function loadLatestTransactions() {
      $.ajax({
        url: "<?php echo base_url('id-id/invoices/getLatestTransactions'); ?>",
        type: "GET",
        dataType: "json",
        success: function(data) {
          var rows = '';
          if (data.length === 0) {
            rows += '<tr>';
            rows += '<td colspan="5" class="px-4 py-24 text-center sm:px-6"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="mx-auto h-12 w-12 text-foreground"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"></path></svg><h3 class="mt-2 font-semibold text-foreground">Data tidak ditemukan!</h3><p class="mt-1 text-sm text-secondary-foreground">Tidak ada aktifitasi data.</p></td>';
            rows += '</tr>';
          } else {
            $.each(data, function(index, transaction) {
              var lastOrderId = transaction.order_id.slice(-3);
              var formattedOrderId = transaction.order_id.substring(0, 2) + 'xxxxxxxxxxxx' + lastOrderId;

              rows += '<tr class="even:bg-muted/50">';

rows += '<td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground"><div class="whitespace-nowrap">' + transaction.created_at + '</div></td>';

rows += '<td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground"><div class="whitespace-nowrap">' + formattedOrderId + '</div></td>';

rows += '<td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground"><div class="whitespace-nowrap">' + transaction.produk + '</div></td>';

rows += '<td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground"><div class="whitespace-nowrap">Rp ' + numberFormat(transaction.total_pembayaran,0,',','.') + '</div></td>';

              rows += '<td class="table-cell px-3 py-3.5 text-left text-xs font-medium text-foreground first:table-cell first:pl-4 sm:first:pl-6 first:pr-4 last:relative last:table-cell sm:last:pr-6 [&:nth-last-child(2)]:table-cell">';
              if (transaction.status_pembelian == 'Sukses') {
                rows += '<div class="whitespace-nowrap"><span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-emerald-200 text-emerald-900">' + transaction.status_pembelian + '</span></div>';
              } else if (transaction.status_pembelian == 'Proses') {
                rows += '<div class="whitespace-nowrap"><span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-info text-info-foreground">' + transaction.status_pembelian + '</span></div>';
              } else if (transaction.status_pembelian == 'Pending') {
                rows += '<div class="whitespace-nowrap"><span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-yellow-300 text-yellow-800">' + transaction.status_pembelian + '</span></div>';
              } else {
                rows += '<div class="whitespace-nowrap"><span class="inline-flex rounded-sm px-2 text-xs font-semibold uppercase leading-5 print:p-0 bg-rose-300 text-rose-800">' + transaction.status_pembelian + '</span></div>';
              }
              rows += '</td></tr>';
            });
          }
          $('tbody').html(rows);
        }
      });
    }

    loadLatestTransactions();
    setInterval(loadLatestTransactions, 10000);
  });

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

<?= $this->endSection() ?>