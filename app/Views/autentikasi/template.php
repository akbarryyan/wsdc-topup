<!doctype html>
<html lang="en" class="dark">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="rgba(30, 32, 34, 1)">
  <base href="<?= base_url() ?>">
  <title><?= $web['web_title'] ?> - <?= $web['web_description'] ?></title>
  <meta name="description" content="<?= $web['web_description'] ?>">
  <meta name="keywords" content="<?= $web['web_keywords'] ?>">
  <meta name="author" content="<?= $web['web_author'] ?>">
  <link rel="icon" type="image/x-icon" href="<?= base_url('/img/web/') . $web['web_icon']; ?>">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/css/intlTelInput.css">

  <!-- NEW CSS -->
  <link rel="stylesheet" href="<?= base_url('/css/main.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('/css/offcanvas.css') ?>">
  <link rel="stylesheet" href="<?= base_url('/css/swiper.css') ?>">
  <link rel="stylesheet" href="<?= base_url('/css/toastr.css') ?>">

  <!-- NEW JS -->
  <script src="<?= base_url('/js/bootstrap.js') ?>"></script>
  <script src="<?= base_url('/js/jquery.js') ?>"></script>
  <script src="<?= base_url('/js/swiper.js') ?>"></script>
  <script src="<?= base_url('/js/toastr.js') ?>"></script>
  <?php
  $temaModel = new \App\Models\TemaModel();
  $tema = $temaModel->where('status', 1)->first();
  ?>
  <style>
<?= $tema['style'] ?>

.iti {
  width: 100%;
}

.iti input {
  width: 100%;
  font-size: 12px;
}

.iti__selected-dial-code {
  font-size: 12px;
}

.iti__flag-container {
  font-size: 12px;
}

.iti--separate-dial-code .iti__selected-flag {
  padding-left: 10px;
  padding-right: 6px;
}

.iti__country-list {
  background-color: #1e2022; /* warna background seperti website */
  border: 1px solid #2f3236;
  color: #ffffff;
}

.iti__country:hover {
  background-color: #2b2f33;
}

.iti__country.iti__highlight {
  background-color: #2b2f33;
}

.iti__search-input {
  background-color: #2b2f33;
  border: 1px solid #3a3f44;
  color: #ffffff;
}

.iti__dial-code {
  color: #bfbfbf;
}
</style>
</head>

<body class="<?= esc($tema['class']) ?> text-foreground">
  <div class="content">
    <div class="jsx-3478627577 __variable_368570 __variable_7fd41d __variable_bde904 font-sans antialiased">
      <?= $this->renderSection('content') ?>
    </div>
  </div>

  <button type="button" class="fixed bottom-0 right-4 z-50 inline-flex items-center space-x-2.5 rounded-t-lg bg-primary pb-2 pl-3 pr-3 pt-3 uppercase text-primary-foreground duration-300 ease-in-out hover:bg-primary md:pr-5" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-headset h-4 w-4">
      <path d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z"></path>
      <path d="M21 16v2a4 4 0 0 1-4 4h-5"></path>
    </svg><span class="hidden text-xs font-medium md:inline">Customer Service</span></button>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header">
    </div>
    <div class="offcanvas-body">
      <div class="fixed bottom-0 right-0 z-50 inline-flex items-center space-x-2.5 rounded-t-lg pb-2 pl-3 pr-3 pt-3 duration-300 ease-in-out md:pr-5">
        <div class="z-50 overflow-hidden rounded-md border bg-popover p-1 text-popover-foreground shadow-md" style="width:200px">
          <div class="w-full">
            <div class="absolute top-0 z-40 block pr-4 pt-4"><button type="button" class="rounded-md bg-background text-foreground hover:text-foreground/75 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background" data-bs-dismiss="offcanvas" aria-label="Close"><span class="sr-only">Close</span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-6 w-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg></button></div>
            <div class="relative flex cursor-pointer select-none items-center rounded-sm px-2 text-sm outline-none transition-colors focus:bg-accent data-[disabled]:pointer-events-none opacity-50 space-x-2.5 text-sm/6 hover:text-primary/75 justify-between" style="justify-content: flex-end;">Customer Service</div>
          </div>
          <div class="-mx-1 my-1 h-px bg-muted"></div>
          <hr>
          <div>
            <div class="w-full">
              <a href="<?= base_url('id-id/contact-us') ?>" class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none transition-colors focus:bg-accent data-[disabled]:pointer-events-none opacity-50 space-x-2.5 text-sm/6 hover:text-primary/75 justify-between" target="_blank" rel="noopener noreferrer" style="justify-content: flex-end;"><span>Formulir Laporan</span></a>
              <a href="mailto:<?= $web['email'] ?>" class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none transition-colors focus:bg-accent data-[disabled]:pointer-events-none opacity-50 space-x-2.5 text-sm/6 hover:text-primary/75" target="_blank" rel="noopener noreferrer" style="justify-content: flex-end;"><span>Email</span></a>
              <a href="https://wa.me/<?= $web['whatsapp_cs'] ?>" class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none transition-colors focus:bg-accent data-[disabled]:pointer-events-none opacity-50 space-x-2.5 text-sm/6 hover:text-primary/75" target="_blank" rel="noopener noreferrer" style="justify-content: flex-end;"><span>Whatsapp CS</span></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/js/intlTelInput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/js/utils.js"></script>
</body>

</html>
