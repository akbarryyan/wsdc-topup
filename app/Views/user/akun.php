<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url('id-id/dashboard'); ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
              <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
            </svg><span>Dashboard</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Profil</h3>
                  <p class="text-murky-200 mt-1 max-w-2xl text-sm">Informasi ini bersifat rahasia, jadi berhati-hatilah dengan apa yang kamu bagikan.</p>
                </div>
                <form id="formProfil" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/dashboard/settings/updateProfil'); ?>" method="post">
                  <div class="col-span-2"></div>
                  <div><label for="nama" class="block text-xs font-medium text-foreground pb-2">Nama kamu</label>
                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="text" name="nama" value="<?= $user['nama'] ?>"></div>
                    <?php if (session()->getFlashdata('nama_error')): ?>
                      <span class="text-xs text-destructive"><?= session()->getFlashdata('nama_error') ?></span>
                    <?php else: ?>
                      <span class="text-xs text-destructive" id="namaErr"></span>
                    <?php endif; ?>
                  </div>
                  <div><label for="username" class="block text-xs font-medium text-foreground pb-2">Username</label>
                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="text" disabled name="username" value="<?= $user['username'] ?>"></div>
                  </div>
                  <div><label for="email" class="block text-xs font-medium text-foreground pb-2">Alamat Email</label>
                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="email" name="email" value="<?= $user['email'] ?>"></div>
                    <?php if (session()->getFlashdata('email_error')): ?>
                      <span class="text-xs text-destructive"><?= session()->getFlashdata('email_error') ?></span>
                    <?php else: ?>
                      <span class="text-xs text-destructive" id="emailErr"></span>
                    <?php endif; ?>
                  </div>
                  <div>
<label class="block text-xs font-medium text-foreground pb-2">No. Handphone</label>

<input
type="hidden"
name="whatsapp"
id="whatsapp"
value="<?= esc($user['whatsapp']) ?>">

<input
type="tel"
id="whatsappFormatted"
class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md"
placeholder="857XXXXXXXX">

<span class="text-xs text-destructive" id="whatsappErr"></span>

</div>
                  <div class=""><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="submit">Ubah Profil</button></div>
                </form>
              </div>
              <div class="space-y-6">
                <div class="pt-8">
                  <h3 class="text-base font-semibold leading-6 text-foreground">Api</h3>
                  <p class="text-murky-200 mt-1 max-w-2xl text-sm">Informasi ini bersifat rahasia, jadi berhati-hatilah dengan apa yang kamu bagikan.</p>
                </div>
                <form id="formApi" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/dashboard/settings/updateApi'); ?>" method="post">
                  <div class="col-span-2"></div>
                  <div><label for="api_id" class="block text-xs font-medium text-foreground pb-2">Api ID</label>
                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="text" name="api_id" value="<?= $user['api_id'] ?>" id="api_id" disabled></div>
                  </div>
                  <div><label for="api_key" class="block text-xs font-medium text-foreground pb-2">Api Key</label>
                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="text" name="api_key" value="<?= $user['api_key'] ?>" id="api_key" disabled></div>
                  </div>
                  <div class="col-span-2"><label for="whitelist_ip" class="block text-xs font-medium text-foreground pb-2">Whitelist IP</label>
                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="text" name="whitelist_ip" value="<?= $user['whitelist_ip'] ?>"></div>
                    <?php if (session()->getFlashdata('whitelist_ip_error')): ?>
                      <span class="text-xs text-destructive"><?= session()->getFlashdata('whitelist_ip_error') ?></span>
                    <?php else: ?>
                      <span class="text-xs text-destructive" id="whiteErr">Pisahkan dengan tanda ( , ) jika memasukan lebih dari 1 ip</span>
                    <?php endif; ?>
                  </div>
                  <div class=""><button id="btnGantiApi" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button">Ganti api id & api key</button>
                    <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="submit">Ubah Api</button>
                  </div>
                </form>
              </div>
              <div class="space-y-6">
                <div class="pt-8">
                  <h3 class="text-base font-semibold leading-6 text-foreground">Ubah Kata Sandi</h3>
                  <p class="text-murky-200 mt-1 max-w-2xl text-sm">Pastikan kamu mengingat kata sandi baru kamu sebelum mengubahnya.</p>
                </div>
                <form id="formPassword" class="grid grid-cols-2 gap-4" method="post" action="<?= base_url('id-id/dashboard/settings/updatePassword'); ?>">
                  <div class="col-span-2"><label for="current_password" class="block text-xs font-medium text-foreground pb-2">Kata Sandi Saat Ini</label>
                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="password" placeholder="Kata Sandi Saat Ini" name="current_password"></div>
                    <?php if (session()->getFlashdata('current_password_error')): ?>
                      <span class="text-xs text-destructive"><?= session()->getFlashdata('current_password_error') ?></span>
                    <?php else: ?>
                      <span class="text-xs text-destructive" id="passwordErr"></span>
                    <?php endif; ?>
                  </div>
                  <div><label for="new_password" class="block text-xs font-medium text-foreground pb-2">Kata Sandi Baru</label>
                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="password" placeholder="Kata Sandi Baru" name="new_password"></div>
                    <?php if (session()->getFlashdata('new_password_error')): ?>
                      <span class="text-xs text-destructive"><?= session()->getFlashdata('new_password_error') ?></span>
                    <?php else: ?>
                      <span class="text-xs text-destructive" id="newErr"></span>
                    <?php endif; ?>
                  </div>
                  <div><label for="confirm_password" class="block text-xs font-medium text-foreground pb-2">Konfirmasi Kata Sandi Baru</label>
                    <div class="flex flex-col items-start"><input class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" type="password" placeholder="Konfirmasi Kata Sandi Baru" name="confirm_password"></div>
                    <?php if (session()->getFlashdata('confirm_password_error')): ?>
                      <span class="text-xs text-destructive"><?= session()->getFlashdata('confirm_password_error') ?></span>
                    <?php else: ?>
                      <span class="text-xs text-destructive" id="confirmErr"></span>
                    <?php endif; ?>
                  </div>
                  <div><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="submit">Ubah Kata Sandi</button></div>
                </form>
              </div>
              <div class="space-y-6">
                <div class="pt-8">
                  <h3 class="text-base font-semibold leading-6 text-foreground">Two Factor Authentication</h3>
                  <p class="text-murky-200 mt-1 max-w-2xl text-sm">Informasi ini bersifat rahasia, jadi berhati-hatilah dengan apa yang kamu bagikan.</p>
                </div>
                <?php if ($user['is_2fa_enabled'] ?? false): ?>
                  <div>
                    <div class="flex flex-col space-y-2 pb-6">
                      <h3 class="text-emerald-500 font-semibold">Kamu sudah mengaktifkan Two Factor Authentication</h3>
                      <p class="text-sm">Ketika Two Factor Authentication, kamu akan diminta untuk token acak yang aman selama autentikasi. Kamu dapat mendapatkan token ini dari aplikasi Google Authenticator atau aplikasi yang serupa di HP kamu.</p>
                    </div><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button" data-bs-toggle="offcanvas" data-bs-target="#verificode" aria-controls="verificode">Nonaktifkan</button>
                  </div>
                <?php else: ?>
                  <div>
                    <div class="flex flex-col space-y-2 pb-6">
                      <h3 class="text-destructive font-semibold">Kamu belum mengaktifkan Two Factor Authentication</h3>
                      <p class="text-sm">Ketika Two Factor Authentication, kamu akan diminta untuk token acak yang aman selama autentikasi. Kamu dapat mendapatkan token ini dari aplikasi Google Authenticator atau aplikasi yang serupa di HP kamu.</p>
                    </div><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button" data-bs-toggle="offcanvas" data-bs-target="#verificode" aria-controls="verificode">Aktifkan</button>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php if ($user['is_2fa_enabled'] ?? false): ?>
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="verificode" aria-labelledby="verificode">
      <div class="offcanvas-body">
        <div class="relative z-50 font-sans">
          <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
              <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-lg opacity-100 translate-y-0 sm:scale-100">
                <h2 class="pb-2 pt-4 text-center text-sm font-semibold leading-6 text-foreground">Konfirmasi Akses</h2>
                <form action="<?= base_url('id-id/dashboard/disable-f2a'); ?>" method="post">
                  <?= csrf_field() ?>
                  <div class="border-murky-700 m-4 rounded-md border p-4">
                    <div><label class="block text-xs font-medium text-foreground"><span class="text-foreground">Kode Verifikasi</span></label>
                      <div class="flex w-full flex-col items-start"><input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 my-2" type="text" placeholder="XXXXXX" maxlength="6" name="verify-code"></div>
                      <p class="text-murky-200 mt-4 text-xs">Masukkan kode yang muncul di aplikasi Google Authenticator atau Authy untuk memverifikasi bahwa kamu adalah pemilik akun.</p>
                    </div>
                  </div>
                  <div class="flex items-center justify-end space-x-2 px-4 pb-4"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 !bg-transparent hover:!bg-destructive disabled:cursor-not-allowed disabled:opacity-70" type="button" data-bs-dismiss="offcanvas" aria-label="Close"><span>Batalkan</span></button><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 disabled:cursor-not-allowed disabled:opacity-70" type="submit"><span>Kirim</span></button></div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="verificode" aria-labelledby="verificode">
      <div class="offcanvas-body">
        <div class="relative z-50 font-sans">
          <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
              <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-3xl opacity-100 translate-y-0 sm:scale-100">
                <h2 class="pb-2 pt-4 text-center text-sm font-semibold leading-6 text-foreground" id="headlessui-dialog-title-:rc:" data-headlessui-state="open">Aktifkan Two Factor Authentication</h2>
                <form action="<?= base_url('id-id/dashboard/setup-f2a'); ?>" method="post">
                  <?= csrf_field() ?>
                  <div class="border-murky-700 m-4 rounded-xl border p-4">
                    <div>
                      <h2 class="font-semibold text-foreground">Setup Two Factor Authentication</h2>
                      <p class="text-murky-200 pt-1 text-xs">Download aplikasi Google Authenticator atau Authy di Google Play Store atau App Store.</p>
                    </div>
                    <div>
                      <div class="mt-4">
                        <h3 class="font-semibold text-foreground">Scan QR Code</h3>
                        <p class="text-murky-200 pt-1 text-xs">Scan QR Code di bawah ini menggunakan aplikasi Google Authenticator atau Authy.</p>
                      </div>
                      <div class="mt-4">
                        <div class="relative flex h-48 w-48 items-center justify-center overflow-hidden rounded-md bg-white"><img alt="QR Code 2FA" decoding="async" data-nimg="fill" src="<?= $qr ?>" style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                      </div>
                      <div class="mt-4">
                        <h3 class="font-semibold text-foreground">Verifikasi Kode Dari Aplikasi</h3>
                        <p class="text-murky-200 pt-1 text-xs">Masukkan kode yang muncul di aplikasi Google Authenticator atau Authy.</p>
                      </div>
                      <div class="mt-4 flex w-full">
                        <div class="w-1/2">
                          <div class="flex w-full flex-col items-start"><input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="text" placeholder="XXXXXX" name="verify-code"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="flex items-center justify-end space-x-2 px-4 pb-4"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 !bg-transparent hover:!bg-destructive disabled:cursor-not-allowed disabled:opacity-70" type="button" data-bs-dismiss="offcanvas" aria-label="Close"><span>Batalkan</span></button><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 disabled:cursor-not-allowed disabled:opacity-70" type="submit"><span>Lanjutkan</span></button></div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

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

  <?php if (session()->getFlashdata('error')): ?>
    <script>
      showToastrJquery("error", "<?= session()->getFlashdata('error') ?>");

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
    document.addEventListener("DOMContentLoaded", function() {
      const profilForm = document.getElementById("formProfil");
      if (profilForm) {
        profilForm.addEventListener("submit", function(e) {
          let hasError = false;
          const nama = profilForm.querySelector('[name="nama"]');
          const email = profilForm.querySelector('[name="email"]');
          const whatsapp = profilForm.querySelector('[name="whatsapp"]');

          if (!nama.value.trim()) {
            document.getElementById('namaErr').textContent = 'Nama adalah field yang wajib di isi';
            hasError = true;
          }
          if (!email.value.trim()) {
            document.getElementById('emailErr').textContent = 'Email adalah field yang wajib di isi';
            hasError = true;
          }
          if (!whatsapp.value.trim()) {
            document.getElementById('whatsappErr').textContent = 'No. Whatsapp adalah field yang wajib di isi';
            hasError = true;
          }

          if (hasError) e.preventDefault();
        });
      }

      const apiForm = document.getElementById("formApi");
      if (apiForm) {
        profilForm.addEventListener("submit", function(e) {
          let hasError = false;
          const ApiWlite = profilForm.querySelector('[name="whitelist_ip"]');

          if (!ApiWlite.value.trim()) {
            document.getElementById('whiteErr').textContent = 'White list adalah field yang wajib di isi';
            hasError = true;
          }

          if (hasError) e.preventDefault();
        });
      }

      const passwordForm = document.getElementById("formPassword");
      if (passwordForm) {
        passwordForm.addEventListener("submit", function(e) {
          let hasError = false;
          const current_password = passwordForm.querySelector('[name="current_password"]');
          const new_password = passwordForm.querySelector('[name="new_password"]');
          const confirm_password = passwordForm.querySelector('[name="confirm_password"]');

          if (!current_password.value.trim()) {
            document.getElementById('passwordErr').textContent = 'Password lama adalah field yang wajib di isi';
            hasError = true;
          }

          if (!new_password.value.trim()) {
            document.getElementById('newErr').textContent = 'Password baru adalah field yang wajib di isi';
            hasError = true;
          }
          if (!confirm_password.value.trim()) {
            document.getElementById('confirmErr').textContent = 'Confirm password adalah field yang wajib di isi';
            hasError = true;
          }

          if (hasError) e.preventDefault();
        });
      }
    });
    document.getElementById("btnGantiApi").addEventListener("click", async function() {
      try {
        let res = await fetch("<?= base_url('id-id/settings/generateApi'); ?>", {
          method: "POST",
          headers: {
            "X-Requested-With": "XMLHttpRequest",
            "Content-Type": "application/json"
          },
        });

        let data = await res.json();

        if (data.status === "success") {
          showToastrJquery("success", "Api berhasil di ubah");
          document.getElementById("api_id").value = data.api_id;
          document.getElementById("api_key").value = data.api_key;
        } else {
          showToastrJquery("error", "Gagal generate API!");
        }
      } catch (err) {
        console.error(err);
        showToastrJquery("error", "Terjadi kesalahan.");
      }
    });
    
    
let iti;

document.addEventListener("DOMContentLoaded", function(){

const form = document.getElementById("formProfil");
const input = document.getElementById("whatsappFormatted");
const hidden = document.getElementById("whatsapp");

if(!input || !hidden) return;

iti = window.intlTelInput(input,{
initialCountry:"id",
separateDialCode:true,
preferredCountries:["id","my","sg","ph"],
loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/js/utils.js")
});

function updateHidden(){

let number = input.value.replace(/\D/g,"");

const country = iti.getSelectedCountryData();

if(country && country.dialCode){
hidden.value = country.dialCode + number;
}else{
hidden.value = number;
}

}

const dbNumber = hidden.value;

if(dbNumber){

iti.setNumber("+" + dbNumber);

const country = iti.getSelectedCountryData();
let dial = country.dialCode;

if(dbNumber.startsWith(dial)){
input.value = dbNumber.substring(dial.length);
}else{
input.value = dbNumber;
}

}

input.addEventListener("input",updateHidden);
input.addEventListener("countrychange",updateHidden);
input.addEventListener("blur",updateHidden);

if(form){
form.addEventListener("submit",function(){
updateHidden();
});
}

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
