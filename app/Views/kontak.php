<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div>
    <div class="relative flex min-h-[314px] items-center overflow-hidden bg-secondary/50 py-8 md:py-12">
      <div class="absolute h-full w-full">
        <div class="area">
          <ul class="rectangle">
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
          </ul>
        </div>
      </div>
      <div class="container relative z-20">
        <h2 class="max-w-2xl text-3xl font-bold tracking-tight text-foreground sm:text-4xl">Hubungi Kami!</h2>
        <p class="mt-6 max-w-3xl text-foreground">Mengalami masalah dengan waktu transaksi? Ingin memiliki bisnis permainan kredit? Silakan hubungi kami di bawah ini sesuai dengan kebutuhan Kamu!</p>
        <p class="mt-6 max-w-3xl text-foreground"><?= $web['alamat_jalan'] ?></p>
        <div class="mt-8 flex items-center gap-4"><a href="mailto:<?= $web['email'] ?>" class="flex items-center gap-2 text-sm text-foreground" style="outline:none" target="_blank" rel="noopener noreferrer"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-4 w-4">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path>
            </svg><?= $web['email'] ?></a>
          <a href="tel:<?= $web['whatsapp_cs'] ?>" class="flex items-center gap-2 text-sm text-foreground"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-4 w-4">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"></path>
            </svg><?= $web['whatsapp_cs'] ?></a>
        </div>
      </div>
    </div>
    <div class="container max-w-3xl">
      <div class="mt-14 flex">
        <div class="relative flex items-center justify-center rounded-lg"><img alt="<?= $web['web_title'] ?>" loading="lazy" width="72" height="72" decoding="async" data-nimg="1" class="object-cover object-center" style="color:transparent" src="<?= base_url('/img/web/') . $web['web_icon']; ?>"></div>
      </div>
      <div>
        <h3 class="mt-12 text-xl font-semibold text-foreground">Formulir Laporan / Permintaan</h3>
        <p class="mt-2 text-foreground">Silahkan isi formulir di bawah ini untuk melaporkan masalah yang Kamu alami. Tim kami akan segera menindaklanjuti laporan Kamu.</p>
      </div>
      <form class="mt-8 space-y-6" id="contactForm">
        <div class="space-y-6 rounded-md shadow-sm">
          <div class="flex flex-col gap-y-2"><select id="pelapor" class="h-9 rounded-md border-0 bg-input px-2 text-xs text-foreground accent-background ring-0 placeholder:text-xs focus:border-transparent focus:ring-transparent">
              <option value="Individual">Individu</option>
              <option value="Company">Perusahaan</option>
            </select></div>
          <div class="flex flex-col gap-y-2"><label for="tipe" class="block text-xs font-medium text-foreground">Tipe</label><select id="tipe" class="h-9 rounded-md border-0 bg-input px-2 text-xs text-foreground accent-background ring-0 placeholder:text-xs focus:border-transparent focus:ring-transparent">
              <option value="">Pilih Tipe</option>
              <option value="Pengaduan Pelayanan Chat">Pengaduan Pelayanan Chat</option>
              <option value="Masalah Akun">Masalah Akun</option>
              <option value="Masalah Transaksi">Masalah Transaksi</option>
              <option value="Daftar Reseller">Daftar Reseller</option>
              <option value="Penawaran Kerjasama">Penawaran Kerjasama</option>
            </select><span class="text-xs text-destructive" id="tipeErr"></span></div>
          <div class="flex flex-col gap-y-2"><label for="nama" class="block text-xs font-medium text-foreground">Nama Kamu</label>
            <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="text" id="nama" placeholder="Nama Kamu"></div>
            <span class="text-xs text-destructive" id="nameErr"></span>
          </div>
          <div class="flex flex-col gap-y-2"><label for="whatsapp" class="block text-xs font-medium text-foreground">Nomor WhatsApp</label>
            <div class="flex PhoneInput"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 px-4 py-2 flex gap-1 rounded-e-none rounded-s-lg border-r-0 px-3 focus:z-10" type="button" aria-haspopup="dialog" aria-expanded="false" aria-controls="radix-:Rpbqd2m:" data-state="closed"><span class="flex h-4 w-6 overflow-hidden rounded-sm bg-foreground/20 [&amp;_svg]:size-full"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 513 342">
                    <title>ID</title>
                    <path fill="#FFF" d="M0 0h513v342H0z"></path>
                    <path fill="#E00" d="M0 0h513v171H0z"></path>
                  </svg></span></button><input type="number" id="whatsapp" class="flex h-9 w-full rounded-md border border-input bg-input px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary disabled:cursor-not-allowed disabled:opacity-50 md:text-sm rounded-e-lg rounded-s-none !text-xs PhoneInputInput" placeholder="628XXXXXXXXXX"></div><span class="text-xs text-destructive" id="whatsappErr"></span>
          </div>
          <div class="flex flex-col gap-y-2 hidden" id="containerInvoice"><label for="invoice" class="block text-xs font-medium text-foreground">Invoice Number</label>
            <div class="flex w-full flex-col items-start"><input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="text" id="invoice" placeholder="ALXXXXXXXXXXXXXX"></div><span class="text-xs text-destructive" id="invoiceErr"></span>
          </div>
          <div class="flex flex-col gap-y-2"><label for="deskripsi" class="block text-xs font-medium text-foreground">Deskripsi</label><textarea id="deskripsi" class="rounded-md border-0 bg-input p-2 text-xs text-foreground accent-background ring-0 placeholder:text-xs placeholder:text-muted-foreground focus:border-transparent focus:ring-transparent" rows="5" placeholder="Tulis Pesan Kamu..."></textarea><span class="text-xs text-destructive" id="deskripsiErr"></span></div>
        </div>
        <div class="flex flex-col gap-4">
          <div style="width: 304px; height: 78px;">
            <div class="g-recaptcha" data-sitekey="<?= esc($siteKey) ?>"></div>
          </div>
          <div class="flex items-center gap-4">
            <button type="button" class="rounded-lg border p-2.5" id="resetRecapcha"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-refresh-cw h-5 w-5 text-primary">
                <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"></path>
                <path d="M21 3v5h-5"></path>
                <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"></path>
                <path d="M8 16H3v5"></path>
              </svg></button><span class="flex-none text-xs">Klik reload jika captcha error/failed.</span>
          </div>
        </div>
        <div class="flex items-center gap-x-4"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 group relative flex w-full" type="submit"><span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5 text-primary transition-colors group-hover:text-primary">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"></path>
              </svg></span>Kirim Pesan</button></div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      document.getElementById("tipe").addEventListener("change", function() {
        const invoiceContainer = document.getElementById("containerInvoice");
        if (this.value === "Masalah Transaksi") {
          invoiceContainer.classList.remove("hidden");
        } else {
          invoiceContainer.classList.add("hidden");
          document.getElementById("invoice").value = "";
        }
      });

      const btnReset = document.getElementById("resetRecapcha");
      if (btnReset) {
        btnReset.addEventListener("click", function() {
          grecaptcha.reset();
        });
      }

      document.getElementById("contactForm").addEventListener("submit", async function(event) {
        event.preventDefault();

        const pelapor = document.getElementById("pelapor").value.trim();
        const tipe = document.getElementById("tipe").value.trim();
        const nama = document.getElementById("nama").value.trim();
        const whatsapp = document.getElementById("whatsapp").value.trim();
        const deskripsi = document.getElementById("deskripsi").value.trim();
        const invoice = document.getElementById("invoice")?.value.trim();
        const recaptchaToken = grecaptcha.getResponse();

        document.getElementById('tipeErr').textContent = '';
        document.getElementById('nameErr').textContent = '';
        document.getElementById('whatsappErr').textContent = '';
        document.getElementById('deskripsiErr').textContent = '';
        document.getElementById('invoiceErr').textContent = '';

        let hasError = false;

        if (!tipe) {
          document.getElementById('tipeErr').textContent = 'Type is a required field';
          hasError = true;
        }
        if (!nama) {
          document.getElementById('nameErr').textContent = 'Name is a required field';
          hasError = true;
        }
        if (!whatsapp) {
          document.getElementById('whatsappErr').textContent = 'Whatsapp is a required field';
          hasError = true;
        }
        if (!deskripsi) {
          document.getElementById('deskripsiErr').textContent = 'Deskripsi is a required field';
          hasError = true;
        }
        if (tipe === "Masalah Transaksi") {
          document.getElementById("containerInvoice").classList.remove("hidden");
          if (!invoice) {
            document.getElementById('invoiceErr').textContent = 'Invoice is a required field';
            hasError = true;
          }
        }

        if (!recaptchaToken) {
          showToastrJquery('error', 'Harap centang reCAPTCHA terlebih dahulu.');
          return;
        }

        if (hasError) return;

        const formData = new FormData();
        formData.append("pelapor", pelapor);
        formData.append("tipe", tipe);
        formData.append("nama", nama);
        formData.append("whatsapp", whatsapp);
        formData.append("deskripsi", deskripsi);
        formData.append("invoice", invoice || "");
        formData.append("g-recaptcha-response", recaptchaToken);

        try {
          const response = await fetch("<?= base_url('id-id/contact-us/kirim') ?>", {
            method: "POST",
            body: formData,
          });

          const result = await response.json();
          grecaptcha.reset();

          if (response.ok && result.status) {
            showToastrJquery('success', result.message);
            document.getElementById("contactForm").reset();
            document.getElementById("containerInvoice").classList.add("hidden");
          } else {
            showToastrJquery('error', result.message || 'Gagal mengirim laporan.');
          }
        } catch (error) {
          showToastrJquery('error', 'Kesalahan server: ' + error.message);
          grecaptcha.reset();
        }
      });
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


  <script src="https://www.google.com/recaptcha/api.js" async defer></script>

  <?= $this->endSection() ?>
