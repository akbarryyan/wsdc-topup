<?= $this->extend("autentikasi/template") ?>
<?= $this->section("content") ?>

  <div class="relative flex bg-background">
    <div class="absolute left-4 top-4 z-50"><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80 h-9 w-9" type="button" href="<?= base_url() ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x h-5 w-5">
          <path d="M18 6 6 18"></path>
          <path d="m6 6 12 12"></path>
        </svg></a></div>
    <div class="flex min-h-dvh w-full flex-col items-center justify-center gap-8 px-4 py-20 md:w-[550px] md:px-20">
      <div class="w-full max-w-md space-y-8">
        <div>
          <h2 class="mt-2 text-3xl font-bold tracking-tight text-foreground">Lupa kata sandi mu?</h2>
          <p class="mt-2 text-sm text-foreground">Lupa kata sandi Kamu? Tidak apa-apa. Beri tahu kami nomor whatsapp Kamu dan kami akan mengirimkan kode yang digunakan sebagai kata sandi baru ke email/wa Kamu untuk login.</p>
        </div>
        <form id="sign-upForm" class="mt-8 space-y-6" action="<?= base_url(
          "id-id/validasi-forgot-password"
        ) ?>" method="post">
          <div class="space-y-3 rounded-md shadow-sm">
            <div><label for="no" class="block text-xs font-medium text-foreground pb-2">Nomor whatsapp</label>
              <div class="flex PhoneInput"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 px-4 py-2 flex gap-1 rounded-e-none rounded-s-lg border-r-0 px-3 focus:z-10" type="button"><span class="flex h-4 w-6 overflow-hidden rounded-sm bg-foreground/20 [&amp;_svg]:size-full"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 513 342">
                      <title>ID</title>
                      <path fill="#FFF" d="M0 0h513v342H0z"></path>
                      <path fill="#E00" d="M0 0h513v171H0z"></path>
                    </svg></span></button><input type="hidden" name="nomor_telepon" id="whatsappRaw" /><input type="tel" class="flex h-9 w-full rounded-md border border-input bg-input px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary disabled:cursor-not-allowed disabled:opacity-50 md:text-sm rounded-e-lg rounded-s-none !text-xs PhoneInputInput" placeholder="08XXXXXXXXXX" id="whatsappFormatted"></div>
              <span class="text-xs text-destructive" id="whatsappErr"></span>
            </div>
          </div>
          <div><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 group relative flex w-full hover:bg-primary/75" type="submit"><span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5 text-primary-foreground transition-colors group-hover:text-primary-foreground/75">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path>
                </svg></span>Kirim tautan setel ulang kata sandi</button></div>
          <div class="relative mt-6">
            <div class="relative flex justify-center text-sm"><span class="px-2 text-foreground">Belum memiliki akun? <a class="font-semibold text-primary" href="<?= base_url(
              "id-id/sign-up"
            ) ?>" style="outline: none;">Daftar</a></span></div>
          </div>
        </form>
      </div>
    <div class="mx-auto flex w-full max-w-md flex-col gap-8 lg:mx-0"><span class="flex w-auto">
        <div data-orientation="horizontal" role="none" class="bg-border h-[1px] w-full my-2 shrink"></div><span class="whitespace-nowrap px-4 text-sm">Atau lanjutkan dengan</span>
        <div data-orientation="horizontal" role="none" class="bg-border h-[1px] w-full my-2 shrink"></div>
      </span><a href="<?= base_url(
        "id-id/auth/google"
      ) ?>" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 px-4 py-2 group relative flex w-full rounded-lg text-sm" type="button"><span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 48 48" class="h-5 w-5">
            <path fill="#fbc02d" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12 s5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24s8.955,20,20,20 s20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
            <path fill="#e53935" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039 l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
            <path fill="#4caf50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36 c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
            <path fill="#1565c0" d="M43.611,20.083L43.595,20L42,20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571 c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
          </svg></span>Google</a></div>
    </div>
    <div class="hidden flex-1 md:flex">
      <div class="size-full bg-primary"></div>
    </div>
  </div>
  <?php if (session()->getFlashdata("success")): ?>
    <script>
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
      showToastrJquery("success", "<?php echo session()->getFlashdata(
        "success"
      ); ?>.");
    </script>
  <?php elseif (session()->getFlashdata("error")): ?>
    <script>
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
      showToastrJquery("error", "<?php echo session()->getFlashdata(
        "error"
      ); ?>.");
    </script>
  <?php endif; ?>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const formattedInput = document.getElementById("whatsappFormatted");
      const rawInput = document.getElementById("whatsappRaw");

      formattedInput.addEventListener("input", function() {
        let digitsOnly = this.value.replace(/\D/g, "").slice(0, 14);
        const chunks = digitsOnly.match(/.{1,4}/g) || [];
        this.value = chunks.join(" ");
        rawInput.value = digitsOnly;
      });

      document.getElementById("sign-upForm").addEventListener("submit", function(e) {
        let hasError = false;
        rawInput.value = formattedInput.value.replace(/\D/g, "");

        if (!formattedInput.value.trim()) {
          document.getElementById('whatsappErr').textContent = "No whatsapp is required";
          hasError = true;
        } else {
          document.getElementById('nameErr').textContent = "";
        }

        if (hasError) {
          e.preventDefault();
        }
      });
    });
  </script>

<?= $this->endSection() ?>
