<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
</head>
<body>
<script>
    document.querySelectorAll('.produk-btn').forEach(function(btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.produk-btn').forEach(b => b.classList.remove('selected'));
        this.classList.add('selected');
      });
    });
  
    function openPaymentDrawer(elem) {
      var $this = $(elem);
      
      if ($('.produk-btn.selected').length === 0) {
        showToastrJquery('error', "Silahkan pilih nominal terlebih dahulu.");
        $('html, body').animate({
          scrollTop: $('#dataNominal').offset().top - 300
        }, 400);
        return;
      }
  
      $('.payment-drawwer').not(this).each(function () {
        var $parents = $(this);
  
        $parents.find('.button-action-payment').slideUp(function () {
          $parents.removeClass('active');
        });
  
        $parents.find('.short-payment-support-info').slideDown();
        $parents.find('.short-payment-support-info svg')
          .removeClass('rotate-180')
          .addClass('bi-chevron-down');
      });
  
      var $parents = $this.parents('.child-box');
  
      if (!$parents.find('.button-action-payment').is(":hidden")) {
        $parents.find('.button-action-payment').slideUp(function () {
          $parents.removeClass('active');
        });
  
        $parents.find('.short-payment-support-info').slideDown();
        $parents.find('.short-payment-support-info-head .rotate-180')
          .removeClass('rotate-180')
          .addClass('bi-chevron-down');
      } else {
        $parents.find('.button-action-payment').slideDown(function () {
          $parents.addClass('active');
        });
  
        $parents.find('.short-payment-support-info').slideUp();
        $parents.find('.short-payment-support-info-head .bi-chevron-down')
          .addClass('rotate-180')
          .removeClass('bi-chevron-down');
  
        $('html, body').animate({
          scrollTop: $('#openPaymentDrawer').offset().top - 500
        }, 400);
      }
    }

    function openTab(evt, tabId) {
      var tabContent = document.querySelectorAll('.tab-content');
      tabContent.forEach(el => el.classList.remove('active'));
    
      var tabButtons = document.querySelectorAll('.tab');
      tabButtons.forEach(btn => {
        btn.classList.remove('active');
        btn.classList.remove('bg-primary');
      });
    
      document.getElementById(tabId).classList.add('active');
    
      evt.currentTarget.classList.add('active');
      evt.currentTarget.classList.add('bg-primary');
    }

    var selectedProductCode = "";
    var selectedMetodeCode = "";
    var selectedMetodeName = "";
    var ketentuan = "https://demo.marustore.biz.id/id-id/terms-and-condition";
    
    function selectProduct(element) {
        const kodeProduk = element.dataset.kode;
        const hargaJual = element.dataset.harga;
        const namaProduk = element.dataset.nama;
    
        document.querySelectorAll('[id^="productBtn"]').forEach(btn => {
            btn.classList.remove('bj-shadow', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-card');
            document.getElementById('yesProduct1').classList.remove('hidden');
            document.getElementById('noProduct1').classList.add('hidden');
            document.getElementById('yesProduct2').classList.remove('hidden');
            document.getElementById('noProduct2').classList.add('hidden');
        });
    
        document.querySelectorAll('[id^="selectedIndicator"]').forEach(indicator => {
            indicator.classList.add('hidden');
        });
    
        element.classList.add('bj-shadow', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-card');
        document.getElementById('selectedIndicator' + kodeProduk).classList.remove('hidden');
    
        selectedProductCode = kodeProduk;
        document.getElementById('harga-01').textContent = 'Rp ' + Number(hargaJual).toLocaleString();
        document.getElementById('harga-02').textContent = 'Rp ' + Number(hargaJual).toLocaleString();
        document.getElementById('selectedProductHarga1').textContent = 'Rp ' + Number(hargaJual).toLocaleString();
        document.getElementById('selectedProductNama1').textContent = namaProduk;
        document.getElementById('selectedProductHarga2').textContent = 'Rp ' + Number(hargaJual).toLocaleString();
        document.getElementById('selectedProductNama1').textContent = namaProduk;
        document.getElementById('selectedProductNama2').textContent = namaProduk;
    
                    document.querySelectorAll('.selectedMetodeHargaQRISREALTIME').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaBRIVA').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaINDOMARET').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaLINKAJA').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaALFAMART').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaCIMBVA').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaBNIVA').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaMANDIRIVA').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaPERMATAVA').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaDANAMONVA').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaBSIVA').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHarga123').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaDANA').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaSHOPEEPAY').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaOVO').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                    document.querySelectorAll('.selectedMetodeHargaqris2').forEach(function(el) {
                el.textContent = 'Rp ' + Number(hargaJual).toLocaleString();
            });
                
                              document.getElementById('textQris').classList.remove('text-destructive');
            document.getElementById('textQris').classList.add('text-payment-card-foreground');
            document.getElementById('metodeBtnQRISREALTIME').classList.remove('opacity-50');
            document.getElementById('metodeBtnQRISREALTIME').disabled = false;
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
        
        document.getElementById('pembayaran-01').textContent = namaMetode;
        document.getElementById('pembayaran-02').textContent = namaMetode;
        
        document.getElementById('MPayment1').classList.remove('hidden');
        document.getElementById('MPayment2').classList.remove('hidden');
        selectedMetodeCode = kodeMetode;
        selectedMetodeName = namaMetode;
    }
    
    function pilihVoucher(button) {
      const kode = button.getAttribute('data-kode');
    
      const uid = document.getElementById("uid").value;
      const server = document.getElementById("server")?.value;
      const target = document.getElementById("target").value;
      const selectedProductCode = window.selectedProductCode;
      const selectedMetodeCode = window.selectedMetodeCode;
      const whatsappNumber = document.getElementById("whatsapp").value;
      const tipeTarget = "Id_number-server";
      const offcanvas = document.getElementById('promoCode');
      const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvas);
    
      // Fungsi bantu untuk close dan scroll setelah tertutup
      const closeAndScroll = (targetId, message) => {
        const handler = () => {
          showToastrJquery('error', message);
          document.getElementById(targetId).scrollIntoView({ behavior: 'smooth' });
          offcanvas.removeEventListener('hidden.bs.offcanvas', handler); // Clean up
        };
    
        offcanvas.addEventListener('hidden.bs.offcanvas', handler);
        offcanvasInstance.hide();
      };
    
      if (!uid) {
        closeAndScroll('dataAkun', 'Silahkan masukkan data akun terlebih dahulu.');
        return;
      }
    
      if ((tipeTarget === 'Id-Server' || tipeTarget === 'joki') && !server) {
        closeAndScroll('dataAkun', 'Silahkan masukkan data akun terlebih dahulu.');
        return;
      }
    
      if (!selectedProductCode) {
        closeAndScroll('dataNominal', 'Silahkan pilih nominal terlebih dahulu.');
        return;
      }
    
      if (!selectedMetodeCode) {
        closeAndScroll('dataMetode', 'Silahkan pilih metode pembayaran terlebih dahulu.');
        return;
      }
    
      if (!whatsappNumber) {
        closeAndScroll('dataKontak', 'Silahkan masukkan nomor WhatsApp terlebih dahulu.');
        return;
      }
    
      // Jika valid, lanjut proses voucher
      document.getElementById('promo').value = kode;
      highlightVoucher(kode);
      validasiVoucher();
    
      offcanvasInstance.hide();
    }
  
    function cekInputVoucher(inputKode) {
      highlightVoucher(inputKode);
    }
    
    function removePromo() {
      const promoInput = document.getElementById('promo');
      const harga01 = document.getElementById('harga-01').innerText.replace('Rp ', '').replace(/,/g, '').replace(/\./g, '');
      const resultEl1 = document.getElementById('selectedProductHarga1');
      const resultEl2 = document.getElementById('selectedProductHarga2');
      const potongan = document.getElementById('potongan');
      const potongan1 = document.getElementById('potongan1');
      const potongan2 = document.getElementById('potongan2');
      const dataPotongan = document.getElementById('dataPotongan');
      const dataPotongan2 = document.getElementById('dataPotongan2');
      const kodePromo = document.getElementById('kodePromo');
    
      promoInput.value = '';
      potongan.innerText = '';
      potongan1.innerText = '';
      potongan2.innerText = '';
      kodePromo.innerText = '';
      dataPotongan.classList.add('hidden');
      dataPotongan1.classList.add('hidden');
      dataPotongan2.classList.add('hidden');
    
      const formData = new FormData();
      formData.append('harga01', harga01);
    
      fetch("https://demo.marustore.biz.id/id-id/promo/remove", {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(res => {
        if (res.status) {
          showToastrJquery('success', res.msg);
          if (res.harga01) {
            resultEl1.innerText = `Rp ${parseInt(res.harga01).toLocaleString('id-ID')}`;
            resultEl2.innerText = `Rp ${parseInt(res.harga01).toLocaleString('id-ID')}`;
          }
        }
      });
    
      unhighlightAllVoucher();
    }
    
    function unhighlightAllVoucher() {
      const buttons = document.querySelectorAll('.voucher-btn');
    
      buttons.forEach(btn => {
        const svg = btn.querySelector('.voucher-icon');
        btn.classList.remove('border-success');
        btn.classList.add('border-transparent');
        if (svg) svg.classList.add('invisible');
      });
    }

    function highlightVoucher(kode) {
      const buttons = document.querySelectorAll('.voucher-btn');
  
      buttons.forEach(btn => {
        const kodeBtn = btn.getAttribute('data-kode');
        const svg = btn.querySelector('.voucher-icon');
        const borderSpan = btn.querySelector('span.voucher-border');
  
        if (kodeBtn.toLowerCase() === kode.toLowerCase()) {
          btn.classList.remove('border-transparent');
          btn.classList.add('border-success');
          svg.classList.remove('invisible');
        } else {
          btn.classList.remove('border-success');
          btn.classList.add('border-transparent');
          svg.classList.add('invisible');
        }
      });
    }
    
    var hargaReal = "";
    
    function validasiVoucher() {
      const promo = document.getElementById('promo').value;
      const userId = document.getElementById('uid').value;
      const hargaText = document.getElementById('harga-01').innerText;
      
      var uid = document.getElementById("uid").value;
      var server = document.getElementById("server").value;
      var target = document.getElementById("target").value;
      var selectedProductPrice = document.getElementById('selectedProductHarga1').innerText.replace('Rp ', '').replace(/,/g, '').replace(/\./g, '');
      var selectedProductName = document.getElementById('selectedProductNama1').innerText;
      var whatsappNumber = document.getElementById("whatsapp").value;
    
      const tipeTarget = "Id_number-server";
      
      if (!uid) {
        showToastrJquery('error', 'Silahkan masukan data akun terlebih dahulu.');
        document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
        return;
      }
    
      if ((tipeTarget === 'Id-Server' || tipeTarget === 'joki') && !server) {
        showToastrJquery('error', 'Silahkan masukan data akun terlebih dahulu.');
        document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
        return;
      }
    
      if (!selectedProductCode) {
        showToastrJquery('error', 'Silahkan pilih nominal terlebih dahulu.');
        document.getElementById('dataNominal').scrollIntoView({ behavior: 'smooth' });
        return;
      }
    
      if (!selectedMetodeCode) {
        showToastrJquery('error', 'Silahkan pilih pembayaran terlebih dahulu.');
        document.getElementById('dataMetode').scrollIntoView({ behavior: 'smooth' });
        return;
      }
    
      if (!whatsappNumber) {
        showToastrJquery('error', 'Silahkan masukan no. whatsapp terlebih dahulu.');
        document.getElementById('dataKontak').scrollIntoView({ behavior: 'smooth' });
        return;
      }
    
      if (tipeTarget === 'joki') {
        const emailJoki = document.getElementById("email_joki").value;
        const passwordJoki = document.getElementById("password_joki").value;
        const loginJoki = document.getElementById("login_joki").value;
        const requestJoki = document.getElementById("request_joki").value;
    
        if (!emailJoki || !passwordJoki || !loginJoki || !requestJoki) {
          showToastrJquery('error', 'Silahkan masukan data akun terlebih dahulu.');
          document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
          return;
        }
      }
    
      // Clean up harga value
      const harga = hargaText.replace('Rp', '').replace(/\./g, '').replace(/,/g, '').trim();
    
      const formData = new FormData();
      formData.append("kode", promo);
      formData.append("id_game", userId);
      formData.append("nominal", harga);
      formData.append("kode_produk", selectedProductCode);
    
      const promoButton = document.getElementById('buttonPromo');
      promoButton.innerHTML = '<div class="spinner-border" role="status"></div>';
      promoButton.classList.add('loadingDiskon');
    
      fetch('https://demo.marustore.biz.id/id-id/promo/validasi', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(res => {
        const resultEl1 = document.getElementById('selectedProductHarga1');
        const resultEl2 = document.getElementById('selectedProductHarga2');
        const potongan = document.getElementById('potongan');
        const potongan1 = document.getElementById('potongan1');
        const potongan2 = document.getElementById('potongan2');
        const dataPotongan = document.getElementById('dataPotongan');
        const dataPotongan1 = document.getElementById('dataPotongan1');
        const dataPotongan2 = document.getElementById('dataPotongan2');
        const kodePromo1 = document.getElementById('kodePromo1');
        const kodePromo2 = document.getElementById('kodePromo2');
    
        promoButton.innerHTML = 'Gunakan';
        promoButton.classList.remove('loadingDiskon');
    
        if (res.status) {
          const hargaAkhir = Math.round(res.harga_akhir);
          const nilaiPotongan = Math.round(res.potongan);
    
          resultEl1.innerText = `Rp ${hargaAkhir.toLocaleString('id-ID')}`;
          resultEl2.innerText = `Rp ${hargaAkhir.toLocaleString('id-ID')}`;
          potongan.innerText = `Diskon: Rp ${nilaiPotongan.toLocaleString('id-ID')}`;
          potongan1.innerText = `-Rp ${nilaiPotongan.toLocaleString('id-ID')}`;
          potongan2.innerText = `-Rp ${nilaiPotongan.toLocaleString('id-ID')}`;
          kodePromo1.innerText = `(${res.kode})`;
          kodePromo2.innerText = `(${res.kode})`;
    
          dataPotongan.classList.remove('hidden');
          dataPotongan1.classList.remove('hidden');
          dataPotongan2.classList.remove('hidden');
    
          hargaReal = hargaAkhir;
    
          handleDiskonResult(res.status, res.msg, res.animateGif, 0);
        } else {
          potongan.innerText = '';
          potongan2.innerText = '';
          kodePromo1.innerText = '';
          kodePromo2.innerText = '';
    
          dataPotongan.classList.add('hidden');
          dataPotongan2.classList.add('hidden');
    
          handleDiskonResult(res.status, res.msg, res.animateGif, 0);
        }
      })
      .catch(err => {
        console.error('Error:', err);
        promoButton.innerHTML = 'Gunakan';
        promoButton.classList.remove('loadingDiskon');
    
        showToastrJquery('error', 'Kesalahan jaringan saat memvalidasi voucher.');
      });
    }
    
    function detailsOrder() {
      const details01 = document.getElementById('details01');
      const chevron = document.getElementById('chevron');
    
      if (details01.classList.contains('show')) {
        details01.classList.remove('show');
        chevron.classList.remove('rotate-180');
      } else {
        details01.style.display = 'block';
        details01.classList.add('show');
        chevron.classList.add('rotate-180');
        
        details01.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    }
    
    const formattedInput = document.getElementById("whatsappFormatted");
    const rawInput = document.getElementById("whatsapp");
  
    if (formattedInput && rawInput) {
      formattedInput.addEventListener("input", function () {
        let digitsOnly = this.value.replace(/\D/g, "").slice(0, 14);
        const chunks = digitsOnly.match(/.{1,4}/g) || [];
        this.value = chunks.join(" ");
        rawInput.value = digitsOnly;
      });
    }
      
            document.addEventListener('DOMContentLoaded', () => {
            const uidInput    = document.getElementById('uid');
            const serverInput = document.getElementById('server');
            const targetInput = document.getElementById('target');

            // Pastikan container hasil ada
            let resultBox = document.getElementById('nicknameSearch');
            if (!resultBox) {
                resultBox = document.createElement('div');
                resultBox.id = 'nicknameSearch';
                resultBox.className = 'mt-3';
                resultBox.setAttribute('aria-live', 'polite');
                document.body.appendChild(resultBox);
            }

            if (!uidInput || !serverInput) {
                console.warn('Elemen #uid atau #server tidak ditemukan.');
                return;
            }
        
            let debounceTimer;
            let currentController = null;

            const MIN_LOADING_MS = 300; // anti-flicker minimum tampil loading

            function esc(s) {
                return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
            }

            function renderAlert({ type, html }) {
                const base  = 'w-full rounded-lg px-2 py-1.5 text-xxs italic md:text-[11px] shadow-sm';
                const style = type === 'error'
                ? 'border border-destructive/40 bg-destructive/10'
                : 'border border-success/40 bg-success/10';

                resultBox.innerHTML = `<div class="${base} ${style}">${html}</div>`;
                resultBox.removeAttribute('aria-busy');
            }
    
            // Loading modern (glass + progress + skeleton)
            function renderLoading() {
                resultBox.setAttribute('aria-busy', 'true');
                resultBox.innerHTML = `
                    <div class="w-full rounded-lg border border-gray-200 bg-gray-50 px-2 py-1.5 text-xxs italic md:text-[11px] shadow-sm">
                        <!-- baris status + SPINNER -->
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-600" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-opacity="0.2" stroke-width="3"></circle>
                                <path d="M22 12a10 10 0 0 1-10 10" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                    <animateTransform attributeName="transform" type="rotate" from="0 12 12" to="360 12 12" dur="0.8s" repeatCount="indefinite"/>
                                </path>
                            </svg>
                            <span>Sedang Validasi Akun…</span>
                        </div>
                    </div>
                `;
            }
    
            function clearResult() {
                resultBox.innerHTML = '';
                resultBox.removeAttribute('aria-busy');
            }

            function validateID() {
                clearTimeout(debounceTimer);
    
                debounceTimer = setTimeout(() => {
                    const uid    = uidInput.value.trim();
                    const server = serverInput.value.trim();
                    const target = (targetInput?.value || '').trim();

                    if (!uid || !server) {
                        // kosongkan & batalkan request berjalan
                        clearResult();
                        if (currentController) currentController.abort();
                        return;
                    }

                    // tampilkan loading
                    const startedAt = Date.now();
                    renderLoading();
            
                    // batalkan request sebelumnya jika masih jalan
                    if (currentController) currentController.abort();
                    currentController = new AbortController();

                    fetch('https://demo.marustore.biz.id/id-id/cekid', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ uid, server, target }),
                        signal: currentController.signal,
                    })
                    .then(r => r.json())
                    .then(res => {
                        const elapsed = Date.now() - startedAt;
                        const wait    = Math.max(0, MIN_LOADING_MS - elapsed); // anti-flicker
                        setTimeout(() => {
                            if (res.error) {
                                renderAlert({
                                    type: 'error',
                                    html: `
                                        <div class="flex flex-wrap items-center gap-x-1">
                                            <span class="font-semibold text-destructive">${esc(res.error)}</span>
                                        </div>
                                    `
                                });
                            } else {
                                const badgeIcon = `
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-badge-check size-4 text-success">
                                        <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"></path>
                                        <path d="m9 12 2 2 4-4"></path>
                                    </svg>`;
    
                                // dukung dua skema: nickname/region atau username/zone
                                const nickname = res.nickname ?? res.username ?? '';
                                const region   = res.region   ?? res.zone     ?? '';
    
                                renderAlert({
                                    type: 'success',
                                    html: `
                                        <div class="flex flex-wrap items-center gap-x-1">
                                            <span>Your account is</span>
                                            <span class="font-semibold text-success">${esc(nickname)}</span>
                                            ${badgeIcon}
                                        </div>
                                    `
                                });
                            }
                        }, wait);
                    })
                    .catch(err => {
                        if (err?.name === 'AbortError') return; // diabaikan, input berubah
                        renderAlert({
                            type: 'error',
                            html: `<span class="font-semibold text-destructive">Terjadi kesalahan koneksi.</span>`
                        });
                        console.error(err);
                    })
                    .finally(() => {
                        currentController = null;
                    });
                }, 400); // debounce
            }
        
            uidInput.addEventListener('input', validateID);
            serverInput.addEventListener('input', validateID);
            targetInput?.addEventListener('input', validateID);
        });
    
    function placeOrder1() {
      var uid = document.getElementById("uid").value;
      var server = document.getElementById("server").value;
      var target = document.getElementById("target").value;
      var selectedProductPrice = document.getElementById('selectedProductHarga1').innerText.replace('Rp ', '').replace(/,/g, '').replace(/\./g, '');
      var selectedProductName = document.getElementById('selectedProductNama1').innerText;
      var whatsappNumber = document.getElementById("whatsapp").value;
    
      const tipeTarget = "Id_number-server";
      
      const checkoutData01 = document.getElementById('checkoutData01');
      const checkoutData02 = document.getElementById('checkoutData02');
      
      const loadingIcon = '<div class="spinner-border" role="status"></div>';
      const errorIcon = `
          <svg width="24" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M16.5209 6.87109H8.47891C5.67599 6.87109 3.91895 8.8558 3.91895 11.6636V16.206C3.91895 19.0148 5.66724 20.9985 8.47891 20.9985H16.5199C19.3316 20.9985 21.0818 19.0148 21.0818 16.206V11.6636C21.0818 8.8558 19.3316 6.87109 16.5209 6.87109Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path opacity="0.4" d="M9.38477 11.1445C9.45871 11.8684 9.79338 12.5173 10.275 13.0096C10.8509 13.5748 11.639 13.928 12.5019 13.928C14.116 13.928 15.443 12.7119 15.6191 11.1445" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path opacity="0.4" d="M16.3702 6.87115C16.3702 4.7337 14.6375 3 12.4991 3C10.3616 3 8.62891 4.7337 8.62891 6.87115" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg><span>Pesan Sekarang!</span>
      `;
  
      function setLoadingState() {
          checkoutData01.innerHTML = loadingIcon;
          checkoutData02.innerHTML = loadingIcon;
          checkoutData01.classList.add('loadingSubmit');
          checkoutData02.classList.add('loadingSubmit');
      }
  
      function resetToOriginalState() {
          checkoutData01.innerHTML = errorIcon;
          checkoutData02.innerHTML = errorIcon;
          checkoutData01.classList.remove('loadingSubmit');
          checkoutData02.classList.remove('loadingSubmit');
      }
    
      if (!uid) {
        resetToOriginalState();
        showToastrJquery('error', 'Silahkan masukan data akun terlebih dahulu.');
        document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
        return;
      }
    
      if ((tipeTarget === 'Id-Server' || tipeTarget === 'joki') && !server) {
        resetToOriginalState();
        showToastrJquery('error', 'Silahkan masukan data akun terlebih dahulu.');
        document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
        return;
      }
    
      if (!selectedProductCode) {
        resetToOriginalState();
        showToastrJquery('error', 'Silahkan pilih nominal terlebih dahulu.');
        document.getElementById('dataNominal').scrollIntoView({ behavior: 'smooth' });
        return;
      }
    
      if (!selectedMetodeCode) {
        resetToOriginalState();
        showToastrJquery('error', 'Silahkan pilih pembayaran terlebih dahulu.');
        document.getElementById('dataMetode').scrollIntoView({ behavior: 'smooth' });
        return;
      }
    
      if (!whatsappNumber) {
        resetToOriginalState();
        showToastrJquery('error', 'Silahkan masukan no. whatsapp terlebih dahulu.');
        document.getElementById('dataKontak').scrollIntoView({ behavior: 'smooth' });
        return;
      }
    
      if (tipeTarget === 'joki') {
        const emailJoki = document.getElementById("email_joki").value;
        const passwordJoki = document.getElementById("password_joki").value;
        const loginJoki = document.getElementById("login_joki").value;
        const requestJoki = document.getElementById("request_joki").value;
    
        if (!emailJoki || !passwordJoki || !loginJoki || !requestJoki) {
          resetToOriginalState();
          showToastrJquery('error', 'Silahkan masukan data akun terlebih dahulu.');
          document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
          return;
        }
      }
    
              fetch('https://demo.marustore.biz.id/id-id/cekid', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            uid: uid,
            server: server,
            target: target,
          }),
        })
        .then(response => response.json())
        .then(data => {
          if (data.error) {
            resetToOriginalState();
            showToastrJquery('error', data.error);
          } else {
            resetToOriginalState();
            
            const promo = document.getElementById('promo').value.trim();
            
            // Jika tidak ada promo, langsung tampilkan konfirmasi
            if (promo === '') {
              tampilkanKonfirmasi(data.nickname);
              return;
            }
        
            const userId = document.getElementById('uid').value;
            const hargaText = document.getElementById('harga-01').innerText;
            const harga = hargaText.replace('Rp', '').replace(/\./g, '').replace(/,/g, '').trim();
            const formData = new FormData();
            formData.append("kode", promo);
            formData.append("id_game", userId);
            formData.append("nominal", harga);
            formData.append("kode_produk", selectedProductCode);
        
            fetch('https://demo.marustore.biz.id/id-id/promo/validasi', {
              method: 'POST',
              body: formData
            })
            .then(response => response.json())
            .then(res => {
              if (res.status) {
                tampilkanKonfirmasi(data.nickname);
              } else {
                handleDiskonResult(res.status, res.msg, res.animateGif, 0);
              }
            })
            .catch(err => {
              console.error('Error:', err);
              showToastrJquery('error', 'Kesalahan jaringan saat memvalidasi voucher.');
            });
          }
        })
        .catch(error => {
          resetToOriginalState();
          showToastrJquery('error', 'Terjadi kesalahan koneksi.');
          console.error(error);
        });
          
      function tampilkanKonfirmasi(username) {
        const isiHTML = `
          <div class="relative z-50 font-sans">
            <div class="fixed inset-0 z-10 overflow-y-auto">
              <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-lg border border-border/25 bg-background px-4 pb-4 pt-5 text-left text-foreground shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6 opacity-100 translate-y-0 sm:scale-100">
                  <div>
                    <div class="-my-8 flex justify-center">
                      <div style="width: 240px; height: 240px; cursor: default;">
                        <dotlottie-player src="https://lottie.host/9cdc3db8-c6e4-42e7-b773-cb0d52866331/mHmGBms3w9.lottie" background="transparent" speed="1" width="153" height="151" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;" autoplay></dotlottie-player></div>
                    </div>
                    <div class="text-center text-sm">
                      <h3 class="text-lg font-semibold leading-6 text-foreground">Buat Pesanan</h3>
                      <p class="pt-1">Pastikan data akun Kamu dan produk yang Kamu pilih valid dan sesuai.</p>
                      <div class="mt-2">
                        <div class="my-4 grid grid-cols-3 gap-3 rounded-md bg-secondary/50 p-4 text-left text-sm text-secondary-foreground">
                          ${username !== 'Off' ? `
                          <div class="line-clamp-1">Username</div>
                          <div class="col-span-2 truncate">${username}</div>` : ''}
                          <div class="line-clamp-1">ID</div>
                          <div class="col-span-2 truncate">${uid}</div>
                          ${server !== 'NoServer' ? `
                          <div class="line-clamp-1">Server</div>
                          <div class="col-span-2 truncate">${server}</div>` : ''}
                          <div class="line-clamp-1">Item</div>
                          <div class="col-span-2 truncate">${selectedProductName}</div>
                          <div class="line-clamp-1">Harga</div>
                          <div class="col-span-2 truncate">${Number(selectedProductPrice).toLocaleString()}</div>
                          <div class="line-clamp-1">Payment</div>
                          <div class="col-span-2 truncate">${selectedMetodeName}</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="flex items-start">
                    <div class="pt-1">
                      <div class="flex items-center"><input type="checkbox" class="h-4 w-4 cursor-pointer rounded border bg-background text-primary focus:ring-primary focus:ring-offset-background !h-3.5 !w-3.5" checked=""><label class="block text-xs font-medium text-foreground ml-3 block select-none text-sm text-foreground"></label></div>
                    </div>
                    <div class="text-xxs/[22px]"><span>Dengan mengklik <span class="font-semibold text-primary">Pesan Sekarang</span>, kamu sudah menyetujui <a href="${ketentuan}" class="text-primary font-semibold" target="_blank">Syarat &amp; Ketentuan</a> yang berlaku</span></div>
                  </div>
                  <div class="mt-3 flex flex-col gap-2 sm:mt-5 sm:grid sm:grid-flow-row-dense sm:grid-cols-2 sm:gap-3"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 w-full" type="button" id="handlePayment" onclick="handlePaymentProcess('${username}')">Pesan Sekarang!</button><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80 h-8 rounded-lg px-4 w-full" type="button" data-bs-dismiss="offcanvas" aria-label="Close">Batalkan</button></div>
                </div>
              </div>
            </div>
          </div>
        `;
        
        document.getElementById("offcanvasBodyOrder").innerHTML = isiHTML;
        
        const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasOrder'));
        offcanvas.show();
      }
      setLoadingState();
    }

    function handlePaymentProcess(username) {
        var uid = document.getElementById("uid").value;
        var server = document.getElementById("server").value;
        var selectedProductName = document.getElementById('selectedProductNama1').innerText;
        var selectedProductPrice = document.getElementById('selectedProductHarga1').innerText.replace('Rp ', '').replace(/,/g, '').replace(/\./g, '');
        var whatsappNumber = document.getElementById("whatsapp").value;
        const promo = document.getElementById('promo').value;
        
        const rawDiskon = document.getElementById('potongan1').innerText;
        const diskon = rawDiskon ? rawDiskon.replace(/[^0-9]/g, '') || '0' : '0';
        
        var hargaReal = hargaReal || selectedProductPrice;
        
        const handlePayment = document.getElementById('handlePayment');
        
        const loadingIcon = '<div class="spinner-border" role="status"></div>';
        const errorIcon = `Pesan Sekarang!`;
        
        function setLoadingState() {
            handlePayment.innerHTML = loadingIcon;
            handlePayment.classList.add('loadingSubmit');
            handlePayment.disabled = true;
        }
    
        function resetToOriginalState() {
            handlePayment.innerHTML = errorIcon;
            handlePayment.classList.remove('loadingSubmit');
            handlePayment.disabled = false;
        }
        
        setLoadingState();
      
        fetch('https://demo.marustore.biz.id/id-id/prosesPayment', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                uid: uid,
                server: server,
                username: username,
                productCode: selectedProductCode,
                productPrice: hargaReal,
                productName: selectedProductName,
                metodeName: selectedMetodeName,
                metodeCode: selectedMetodeCode,
                whatsapp: whatsappNumber,
                promo: diskon
            }),
        })
        .then(paymentResponse => paymentResponse.json())
        .then(responseData => {
            resetToOriginalState()
            if (responseData.success && responseData.orderID) {
                showToastrJquery('success', 'Pembelian berhasil, silakan lakukan pembayaran.');
                window.location.href = `https://demo.marustore.biz.id/id-id/invoices/${responseData.orderID}`;
    
                if (promo) {
                    const formData = new FormData();
                    formData.append("kode", promo);
                    formData.append("id_game", uid);
                    formData.append("nominal", hargaReal);
    
                    fetch('https://demo.marustore.biz.id/id-id/promo/simpan', {
                        method: 'POST',
                        body: formData
                    })
                    .then(voucherResponse => voucherResponse.json())
                    .then(voucherData => {
                        if (voucherData.success) {
                        } else {
                            handleDiskonResult(false, voucherData.msg, voucherData.animateGif, 0);
                        }
                    })
                    .catch(error => {
                        showToastrJquery('error', 'Kesalahan jaringan saat menerapkan voucher');
                        console.error(error);
                    });
                }
            } else {
                const message = (responseData.message || 'Gagal memproses pembayaran');
                showToastrJquery('error', message);
            }
        })
        .catch(error => {
            resetToOriginalState();
            showToastrJquery('error', 'Kesalahan jaringan saat memproses pembayaran');
            console.error(error);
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
    
    const handleDiskonResult = (success, message, iconPath = 0) => {
      const offcanvasElement = document.getElementById('error-of-success');
      const offcanvas = new bootstrap.Offcanvas(offcanvasElement);
      offcanvas.show();
      document.getElementById('diskonTitle').textContent = success ? "Transaksi Berhasil" : "Transaksi Dibatalkan";
      document.getElementById('diskonMessage').textContent = message;
      document.getElementById('svgDiskon').innerHTML = `<dotlottie-player src="${iconPath}" background="transparent" speed="1" width="153" height="151" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;" autoplay></dotlottie-player>`;
    };
</script>
</body>
</html>