<!DOCTYPE html>
<html lang="en" class="dark">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="rgba(30, 32, 34, 1)">
  <link rel="icon" type="image/x-icon" href="<?= base_url("/img/web/") .
    $web["web_icon"] ?>">

  <!-- PAGE TITLE HERE -->
  <title>Admin</title>

  <link rel="stylesheet" href="<?= base_url("/css/main.min.css") ?>">
  <link rel="stylesheet" href="<?= base_url("/css/offcanvas.css") ?>">
  <link rel="stylesheet" href="<?= base_url("/css/swiper.css") ?>">
  <link rel="stylesheet" href="<?= base_url("/css/toastr.css") ?>">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/css/intlTelInput.css">

  <!-- NEW JS -->
  <script src="<?= base_url("/js/bootstrap.js") ?>"></script>
  <script src="<?= base_url("/js/jquery.js") ?>"></script>
  <script src="<?= base_url("/js/swiper.js") ?>"></script>
  <script src="<?= base_url("/js/toastr.js") ?>"></script>
  <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

  <?php
  $temaModel = new \App\Models\TemaModel();
  $tema = $temaModel->where("status", 1)->first();
  ?>
  <style>
    <?= $tema["style"] ?>
    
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

<body class="bg-background text-foreground">
  <header class="sticky z-40 w-full flex-none bg-secondary/80 backdrop-blur duration-500 ease-in-out print:hidden top-0 mt-0">
    <div class="border-b border-border/20 md:order-2">
      <div class="container flex h-16 items-center justify-between gap-4">
        <div class="flex items-center justify-start"><a style="outline:none" href="<?= base_url("id-id/admin/dashboard") ?>"><span class="sr-only"><?= $web["web_title"] ?>
            </span><img alt="<?= $web["web_title"] ?> - <?= $web["web_description"] ?>" fetchpriority="high" width="1000" height="1000" decoding="async" data-nimg="1" class="h-9 w-auto lg:h-10" style="color:transparent" src="<?= base_url("/img/web/" . $web["web_logo"]) ?>"></a></div>
        <div class="flex flex-1 items-center justify-end gap-2">
          <div class="flex">
            <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 w-9 h-9 w-9" type="button" onclick="toggleProfilContainer()">
              <a href="<?= base_url() ?>" target="_blank" rel="noopener noreferrer">
                  <svg fill="#ffffff" viewBox="0 0 30 30" id="_09_-_Browser" data-name="09 - Browser" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff" class="h-9 w-9 rounded-full"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path id="Path_233" data-name="Path 233" d="M16,1A15,15,0,1,0,31,16,15.007,15.007,0,0,0,16,1Zm0,2A13,13,0,1,1,3,16,13.006,13.006,0,0,1,16,3Z" transform="translate(-1 -1)" fill-rule="evenodd"></path> <path id="Path_234" data-name="Path 234" d="M16,1a3.454,3.454,0,0,0-2.8,2.063C11.8,5.489,10.8,10.37,10.8,16s1,10.511,2.4,12.937A3.454,3.454,0,0,0,16,31a3.454,3.454,0,0,0,2.8-2.063C20.2,26.511,21.2,21.63,21.2,16S20.2,5.489,18.8,3.063A3.454,3.454,0,0,0,16,1Zm0,2c.215,0,.39.169.584.383a5.933,5.933,0,0,1,.97,1.7A31.087,31.087,0,0,1,19.2,16a31.087,31.087,0,0,1-1.646,10.919,5.933,5.933,0,0,1-.97,1.7c-.194.214-.369.383-.584.383s-.39-.169-.584-.383a5.933,5.933,0,0,1-.97-1.7A31.087,31.087,0,0,1,12.8,16,31.087,31.087,0,0,1,14.446,5.081a5.933,5.933,0,0,1,.97-1.7C15.61,3.169,15.785,3,16,3Z" transform="translate(-1 -1)" fill-rule="evenodd"></path> <path id="Path_235" data-name="Path 235" d="M2,17H30a1,1,0,0,0,0-2H2a1,1,0,0,0,0,2Z" transform="translate(-1 -1)" fill-rule="evenodd"></path> </g></svg>
              </a>
            </button>
          </div>
          <div class="flex">
            <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 w-9 h-9 w-9" type="button" onclick="toggleProfilContainer()">
              <?php if ($user["google_picture"]): ?>
                <img src="<?= $user[
                  "google_picture"
                ] ?>" alt="" class="h-9 w-9 rounded-full" width="100" height="100">
              <?php else: ?>
                <img src="https://api.dicebear.com/7.x/initials/svg?seed=<?= $user[
                  "username"
                ] ?>&backgroundColor=f66325&fontColor=ffffff" alt="" class="h-9 w-9 rounded-full" width="100" height="100">
              <?php endif; ?>
            </button>
          </div>
          <div class="hidden absolute right-2 top-14 z-50 min-w-max shadow-lg rounded-lg" id="user-dropdown-mobile">
            <div data-side="bottom" data-align="end" role="menu" aria-orientation="vertical" data-state="open" data-radix-menu-content="" dir="ltr" class="z-50 min-w-[8rem] overflow-hidden rounded-md border bg-popover p-1 text-popover-foreground shadow-md data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2 w-56" tabindex="-1" data-orientation="vertical" style="outline: none; --radix-dropdown-menu-content-transform-origin: var(--radix-popper-transform-origin); --radix-dropdown-menu-content-available-width: var(--radix-popper-available-width); --radix-dropdown-menu-content-available-height: var(--radix-popper-available-height); --radix-dropdown-menu-trigger-width: var(--radix-popper-anchor-width); --radix-dropdown-menu-trigger-height: var(--radix-popper-anchor-height); pointer-events: auto;">
              <div role="group">
                <a role="menuitem" class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none transition-colors focus:bg-accent focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50" tabindex="-1" data-orientation="vertical" data-radix-collection-item="" href="<?= base_url(
                  "id-id/admin/dashboard"
                ) ?>" style="outline: none;">
                  <svg width="18" height="18" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <title>Iconly/Two-tone/Category</title>
                    <g id="Iconly/Two-tone/Category" stroke="none" stroke-width="1.5" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round">
                      <g id="Category" transform="translate(2.999141, 3.000000)" stroke="currentColor" stroke-width="1.5">
                        <path d="M0.000858865205,3.5 C0.000858865205,0.874787053 0.0289681101,0 3.50085887,0 C6.9727494,0 7.00085887,0.874787053 7.00085887,3.5 C7.00085887,6.12521295 7.01193168,7 3.50085887,7 C-0.010214169,7 0.000858865205,6.12521295 0.000858865205,3.5 Z" id="Stroke-1"></path>
                        <path d="M11.0008589,3.5 C11.0008589,0.874787053 11.0289681,0 14.5008589,0 C17.9727494,0 18.0008589,0.874787053 18.0008589,3.5 C18.0008589,6.12521295 18.0119317,7 14.5008589,7 C10.9897858,7 11.0008589,6.12521295 11.0008589,3.5 Z" id="Stroke-3" opacity="0.400000006"></path>
                        <path d="M0.000858865205,14.5 C0.000858865205,11.8747871 0.0289681101,11 3.50085887,11 C6.9727494,11 7.00085887,11.8747871 7.00085887,14.5 C7.00085887,17.1252129 7.01193168,18 3.50085887,18 C-0.010214169,18 0.000858865205,17.1252129 0.000858865205,14.5 Z" id="Stroke-5"></path>
                        <path d="M11.0008589,14.5 C11.0008589,11.8747871 11.0289681,11 14.5008589,11 C17.9727494,11 18.0008589,11.8747871 18.0008589,14.5 C18.0008589,17.1252129 18.0119317,18 14.5008589,18 C10.9897858,18 11.0008589,17.1252129 11.0008589,14.5 Z" id="Stroke-7"></path>
                      </g>
                    </g>
                  </svg><span class="ml-2">Dashboard</span></a>
                <a role="menuitem" class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none transition-colors focus:bg-accent focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50" tabindex="-1" data-orientation="vertical" data-radix-collection-item="" href="<?= base_url(
                  "id-id/admin/dashboard/website"
                ) ?>" style="outline: none;">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19.4177 6.84714L20.1717 8.15286C20.7497 9.15405 20.4053 10.4335 19.405 11.0115C18.6452 11.4512 18.6452 12.5488 19.405 12.9876C20.4062 13.5655 20.7497 14.8459 20.1717 15.8462L19.4177 17.1529C18.8398 18.1541 17.5593 18.4965 16.5581 17.9186C15.7982 17.4798 14.8476 18.0285 14.8476 18.9062C14.8476 20.0621 13.9107 21 12.7548 21H11.2467C10.0908 21 9.1538 20.0621 9.1538 18.9062C9.1538 18.0285 8.20321 17.4798 7.44234 17.9186C6.44116 18.4965 5.1617 18.1541 4.58375 17.1529L3.8297 15.8462C3.25175 14.8459 3.59424 13.5655 4.59543 12.9876C5.35629 12.5488 5.35629 11.4512 4.59543 11.0115C3.59424 10.4335 3.25175 9.15405 3.8297 8.15286L4.58375 6.84714C5.1617 5.84595 6.44116 5.50249 7.44234 6.08043C8.20321 6.52022 9.1538 5.97146 9.1538 5.09286C9.1538 3.93697 10.0908 3 11.2467 3H12.7548C13.9107 3 14.8476 3.93697 14.8476 5.09286C14.8476 5.97146 15.7992 6.52022 16.5591 6.08043C17.5593 5.50249 18.8398 5.84595 19.4177 6.84714Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path opacity="0.4" d="M15.2126 11.9999C15.2126 10.2252 13.7746 8.78711 11.9999 8.78711C10.2252 8.78711 8.78711 10.2252 8.78711 11.9999C8.78711 13.7746 10.2252 15.2126 11.9999 15.2126C13.7746 15.2126 15.2126 13.7746 15.2126 11.9999Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg><span class="ml-2">Pengaturan</span></a>
              </div>
              <div role="separator" aria-orientation="horizontal" class="-mx-1 my-1 h-px bg-popover-foreground/5"></div>
              <a href="<?= base_url(
                "id-id/logout"
              ) ?>" role="menuitem" class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none transition-colors focus:bg-accent focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50" tabindex="-1" data-orientation="vertical" data-radix-collection-item=""><svg width="18" height="18" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path opacity="0.4" d="M15.0775 7.87065V6.98816C15.0775 5.06457 13.5178 3.50391 11.5933 3.50391H6.98328C5.05969 3.50488 3.5 5.06457 3.5 6.98816V17.5119C3.5 19.4365 5.05969 20.9962 6.98328 20.9962H11.603C13.5217 20.9962 15.0765 19.4414 15.0775 17.5226V16.6314" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M21.5001 12.2487H10.1152M21.5001 12.2487L18.7314 9.49219M21.5001 12.2487L18.7314 15.0061" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg><span class="ml-2">Keluar</span></a>
            </div>
          </div>
          <div class="block md:hidden"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 w-9" type="button" data-bs-toggle="offcanvas" data-bs-target="#open-menu" aria-controls="open-menu"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu size-5">
                <line x1="4" x2="20" y1="12" y2="12"></line>
                <line x1="4" x2="20" y1="6" y2="6"></line>
                <line x1="4" x2="20" y1="18" y2="18"></line>
              </svg></button></div>
        </div>
      </div>
    </div>
  </header>

  <div class="offcanvas offcanvas-start" tabindex="-1" id="open-menu" aria-labelledby="open-menu">
    <div class="offcanvas-body">
      <div class="fixed inset-0 z-40 flex">
        <div class="relative flex w-full max-w-xs flex-col overflow-y-auto bg-background pb-12 shadow-xl translate-x-0">
          <div class="flex flex-row-reverse items-center justify-between border-b border-dashed p-4">
            <button type="button" class="text-murky-400 -m-2 inline-flex items-center justify-center rounded-md p-2" data-bs-dismiss="offcanvas" aria-label="Close"><span class="sr-only">Close menu</span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-6 w-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
              </svg></button>
            <div class="flex items-center">
              <a class="relative h-10 w-24" href="<?= base_url(
                "id-id/admin/dashboard"
              ) ?>" style="outline: none;"><span class="sr-only"><?= $web[
  "web_title"
] ?> - <?= $web["web_description"] ?></span><img alt="<?= $web[
  "web_title"
] ?> - <?= $web[
   "web_description"
 ] ?>" fetchpriority="high" decoding="async" data-nimg="fill" class="object-contain" sizes="100vw" src="<?= base_url(
  "/img/web/" . $web["web_logo"]
) ?>" style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></a>
            </div>
          </div>
          <div class="space-y-2 border-y border-background p-4">
            <div><a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
              "id-id/admin/dashboard"
            ) ?>" style="outline: none;"><span>Dashboard</span><svg width="24" height="24" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="h-5 w-5">
            <title>Iconly/Two-tone/Category</title>
            <g id="Iconly/Two-tone/Category" stroke="none" stroke-width="1.5" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round">
              <g id="Category" transform="translate(2.999141, 3.000000)" stroke="currentColor" stroke-width="1.5">
                <path d="M0.000858865205,3.5 C0.000858865205,0.874787053 0.0289681101,0 3.50085887,0 C6.9727494,0 7.00085887,0.874787053 7.00085887,3.5 C7.00085887,6.12521295 7.01193168,7 3.50085887,7 C-0.010214169,7 0.000858865205,6.12521295 0.000858865205,3.5 Z" id="Stroke-1"></path>
                <path d="M11.0008589,3.5 C11.0008589,0.874787053 11.0289681,0 14.5008589,0 C17.9727494,0 18.0008589,0.874787053 18.0008589,3.5 C18.0008589,6.12521295 18.0119317,7 14.5008589,7 C10.9897858,7 11.0008589,6.12521295 11.0008589,3.5 Z" id="Stroke-3" opacity="0.400000006"></path>
                <path d="M0.000858865205,14.5 C0.000858865205,11.8747871 0.0289681101,11 3.50085887,11 C6.9727494,11 7.00085887,11.8747871 7.00085887,14.5 C7.00085887,17.1252129 7.01193168,18 3.50085887,18 C-0.010214169,18 0.000858865205,17.1252129 0.000858865205,14.5 Z" id="Stroke-5"></path>
                <path d="M11.0008589,14.5 C11.0008589,11.8747871 11.0289681,11 14.5008589,11 C17.9727494,11 18.0008589,11.8747871 18.0008589,14.5 C18.0008589,17.1252129 18.0119317,18 14.5008589,18 C10.9897858,18 11.0008589,17.1252129 11.0008589,14.5 Z" id="Stroke-7"></path>
              </g>
            </g>
          </svg></a></div>
            <div class="space-y-2">
              <button class="hover:bg-secondary-700 group flex w-full items-center justify-between rounded-md px-4 py-2 font-medium text-foreground" type="button" onclick="toggleElementTransaksi()"><span>Data Transaksi</span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="block h-5 w-5" id="toggleIconTransaksi">
                  <path fill-rule="evenodd" d="M5 10a.75.75 0 01.75-.75h6.638L10.23 7.29a.75.75 0 111.04-1.08l3.5 3.25a.75.75 0 010 1.08l-3.5 3.25a.75.75 0 11-1.04-1.08l2.158-1.96H5.75A.75.75 0 015 10z" clip-rule="evenodd"></path>
                </svg></button>
              <div class="ml-5 space-y-1 hidden" id="dropdown-transaksi">
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/pembelian"
                ) ?>" style="outline: none;">Pembelian</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/pembelian-joki"
                ) ?>" style="outline: none;">Pembelian Joki</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/topup"
                ) ?>" style="outline: none;">Topup Saldo</a>
              </div>
            </div>
            <div class="space-y-2">
              <button class="hover:bg-secondary-700 group flex w-full items-center justify-between rounded-md px-4 py-2 font-medium text-foreground" type="button" onclick="toggleElementLayanan()"><span>Data Layanan</span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="block h-5 w-5" id="toggleIconLayanan">
                  <path fill-rule="evenodd" d="M5 10a.75.75 0 01.75-.75h6.638L10.23 7.29a.75.75 0 111.04-1.08l3.5 3.25a.75.75 0 010 1.08l-3.5 3.25a.75.75 0 11-1.04-1.08l2.158-1.96H5.75A.75.75 0 015 10z" clip-rule="evenodd"></path>
                </svg></button>
              <div class="ml-5 space-y-1 hidden" id="dropdown-layanan">
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/games"
                ) ?>" style="outline: none;">Games</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/produk"
                ) ?>" style="outline: none;">Produk</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/kategori"
                ) ?>" style="outline: none;">Kategori</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/kategori-akun"
                ) ?>" style="outline: none;">Kategori Akun</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/layanan-akun"
                ) ?>" style="outline: none;">Layanan Akun</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/layanan"
                ) ?>" style="outline: none;">Layanan</a>
              </div>
            </div>
            <div class="space-y-2">
              <button class="hover:bg-secondary-700 group flex w-full items-center justify-between rounded-md px-4 py-2 font-medium text-foreground" type="button" onclick="toggleElementVoucher()"><span>Data Voucher</span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="block h-5 w-5" id="toggleIconVoucher">
                  <path fill-rule="evenodd" d="M5 10a.75.75 0 01.75-.75h6.638L10.23 7.29a.75.75 0 111.04-1.08l3.5 3.25a.75.75 0 010 1.08l-3.5 3.25a.75.75 0 11-1.04-1.08l2.158-1.96H5.75A.75.75 0 015 10z" clip-rule="evenodd"></path>
                </svg></button>
              <div class="ml-5 space-y-1 hidden" id="dropdown-voucher">
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/voucher"
                ) ?>" style="outline: none;">Voucher</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/pengguna-voucher"
                ) ?>" style="outline: none;">Pengguna</a>
              </div>
            </div>
            <div class="space-y-2">
              <button class="hover:bg-secondary-700 group flex w-full items-center justify-between rounded-md px-4 py-2 font-medium text-foreground" type="button" onclick="toggleElementBerita()"><span>Data Berita</span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="block h-5 w-5" id="toggleIconBerita">
                  <path fill-rule="evenodd" d="M5 10a.75.75 0 01.75-.75h6.638L10.23 7.29a.75.75 0 111.04-1.08l3.5 3.25a.75.75 0 010 1.08l-3.5 3.25a.75.75 0 11-1.04-1.08l2.158-1.96H5.75A.75.75 0 015 10z" clip-rule="evenodd"></path>
                </svg></button>
              <div class="ml-5 space-y-1 hidden" id="dropdown-berita">
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/berita"
                ) ?>" style="outline: none;">Berita</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/berita-setting"
                ) ?>" style="outline: none;">Pengaturan</a>
              </div>
            </div>
            <div><a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
              "id-id/admin/dashboard/metode-pembayaran"
            ) ?>" style="outline: none;"><span>Metode Pembayaran</span><svg viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000" stroke="#000000" width="24" height="24" class="h-5 w-5">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier"> <!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools -->
              <title>ic_fluent_payment_24_regular</title>
              <desc>Created with Sketch.</desc>
              <g id="🔍-Product-Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                <g id="ic_fluent_payment_24_regular" fill="#ffffff" fill-rule="nonzero">
                  <path d="M19.2388849,5.0207074 C20.7014167,5.0207074 21.8972891,6.162412 21.9838661,7.60318507 L21.9888849,7.7707074 L21.9888849,16.275793 C21.9888849,17.7383249 20.8471803,18.9341973 19.4064072,19.0207742 L19.2388849,19.025793 L4.76104885,19.025793 C3.29851702,19.025793 2.10264457,17.8840884 2.01606765,16.4433154 L2.01104885,16.275793 L2.01104885,7.7707074 C2.01104885,6.30817556 3.15275345,5.11230312 4.59352652,5.02572619 L4.76104885,5.0207074 L19.2388849,5.0207074 Z M20.4880489,10.9947074 L3.51004885,10.9947074 L3.51104885,16.275793 C3.51104885,16.9230017 4.00292352,17.4553269 4.63324361,17.5193394 L4.76104885,17.525793 L19.2388849,17.525793 C19.8860935,17.525793 20.4184188,17.0339184 20.4824312,16.4035983 L20.4888849,16.275793 L20.4880489,10.9947074 Z M18.2529045,14.5 C18.6671181,14.5 19.0029045,14.8357864 19.0029045,15.25 C19.0029045,15.6296958 18.7207506,15.943491 18.3546751,15.9931534 L18.2529045,16 L15.7529045,16 C15.3386909,16 15.0029045,15.6642136 15.0029045,15.25 C15.0029045,14.8703042 15.2850584,14.556509 15.6511339,14.5068466 L15.7529045,14.5 L18.2529045,14.5 Z M19.2388849,6.5207074 L4.76104885,6.5207074 C4.11384016,6.5207074 3.58151495,7.01258206 3.51750246,7.64290216 L3.51104885,7.7707074 L3.51004885,9.4947074 L20.4880489,9.4947074 L20.4888849,7.7707074 C20.4888849,7.12349871 19.9970102,6.5911735 19.3666901,6.52716101 L19.2388849,6.5207074 Z" id="🎨-Color"> </path>
                </g>
              </g>
            </g>
          </svg></a></div>
            <div><a href="<?= base_url(
              "id-id/admin/dashboard/banner"
            ) ?>" class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" target="_blank" rel="noopener noreferrer" style="outline: none;"><span>Banner / Popup</span><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="#ffffff" width="24" height="24" class="h-5 w-5">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
              <path d="M5 8v7h14V8zm13 6H6V9h12zm-7-8H5V5h6zm7-1h1v1h-1zm-6 17.207L15.207 18H20.5a1.502 1.502 0 0 0 1.5-1.5v-13A1.502 1.502 0 0 0 20.5 2h-17A1.502 1.502 0 0 0 2 3.5v13A1.502 1.502 0 0 0 3.5 18h5.293zm9-5.707a.5.5 0 0 1-.5.5h-5.788L12 20.558 9.288 17H3.5a.5.5 0 0 1-.5-.5v-13a.5.5 0 0 1 .5-.5h17a.5.5 0 0 1 .5.5z"></path>
              <path fill="none" d="M0 0h24v24H0z"></path>
            </g>
          </svg></a>
            </div>
            <div><a href="<?= base_url(
              "id-id/admin/dashboard/api-provider"
            ) ?>" class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" target="_blank" rel="noopener noreferrer" style="outline: none;"><span>Api Provider</span><svg fill="#ffffff" width="24" height="24" class="h-5 w-5" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 511 511" xml:space="preserve">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
              <g>
                <path d="M492.168,309.579l-17.626-10.177c2.96-14.723,4.458-29.466,4.458-43.902c0-14.646-1.474-29.403-4.384-43.946l17.552-10.134 c5.436-3.138,9.325-8.206,10.949-14.269s0.791-12.396-2.348-17.832l-48-83.139c-3.139-5.436-8.206-9.325-14.269-10.949 c-6.064-1.624-12.396-0.791-17.833,2.348l-17.566,10.142C380.912,68.2,354.798,53.092,327,43.692V23.5 C327,10.542,316.458,0,303.5,0h-96C194.542,0,184,10.542,184,23.5v20.193c-27.65,9.362-53.728,24.49-75.999,44.088L90.332,77.579 c-5.437-3.139-11.77-3.973-17.833-2.348c-6.063,1.625-11.13,5.513-14.269,10.949l-48,83.139 c-3.139,5.436-3.972,11.769-2.348,17.832s5.513,11.131,10.949,14.269l17.626,10.177C33.499,226.32,32,241.063,32,255.5 c0,14.644,1.474,29.401,4.384,43.945l-17.552,10.134c-11.222,6.479-15.08,20.879-8.602,32.102l48,83.139 c6.479,11.221,20.879,15.08,32.102,8.601l17.565-10.142c22.19,19.521,48.303,34.629,76.103,44.03V487.5 c0,12.958,10.542,23.5,23.5,23.5h96c12.958,0,23.5-10.542,23.5-23.5v-20.193c27.651-9.362,53.729-24.49,76-44.087l17.668,10.201 c11.221,6.479,25.623,2.62,32.102-8.601l48-83.139C507.248,330.458,503.39,316.058,492.168,309.579z M487.779,334.181l-48,83.138 c-2.343,4.06-7.552,5.455-11.611,3.111l-22.392-12.928c-2.845-1.643-6.43-1.242-8.842,0.989 c-22.893,21.173-50.437,37.148-79.653,46.199c-3.14,0.973-5.281,3.877-5.281,7.164V487.5c0,4.687-3.813,8.5-8.5,8.5h-96 c-4.687,0-8.5-3.813-8.5-8.5v-25.645c0-3.287-2.141-6.191-5.28-7.164c-29.396-9.107-56.974-25.062-79.755-46.139 c-1.421-1.315-3.25-1.995-5.095-1.995c-1.286,0-2.579,0.33-3.748,1.005L82.832,420.43c-4.06,2.343-9.268,0.948-11.611-3.111 l-48-83.138c-2.343-4.059-0.947-9.268,3.111-11.612l22.272-12.859c2.844-1.642,4.289-4.942,3.566-8.146 C48.739,286.357,47,270.858,47,255.5c0-15.1,1.765-30.584,5.247-46.022c0.722-3.203-0.723-6.504-3.566-8.145L26.332,188.43 c-1.966-1.135-3.372-2.968-3.96-5.161c-0.587-2.193-0.286-4.484,0.849-6.45l48-83.139c1.135-1.966,2.968-3.373,5.162-3.96 c2.192-0.588,4.484-0.286,6.45,0.849l22.392,12.928c2.846,1.644,6.43,1.242,8.842-0.989c22.894-21.173,50.437-37.148,79.653-46.199 c3.14-0.973,5.281-3.877,5.281-7.164V23.5c0-4.687,3.813-8.5,8.5-8.5h96c4.687,0,8.5,3.813,8.5,8.5v25.645 c0,3.287,2.141,6.191,5.28,7.164c29.395,9.106,56.973,25.061,79.755,46.139c2.412,2.232,5.997,2.633,8.843,0.99l22.29-12.869 c1.967-1.135,4.258-1.437,6.45-0.849c2.193,0.588,4.026,1.994,5.162,3.96l48,83.139c1.135,1.966,1.437,4.257,0.849,6.45 c-0.588,2.193-1.994,4.026-3.96,5.161l-22.272,12.859c-2.844,1.642-4.289,4.943-3.566,8.146c3.431,15.206,5.17,30.704,5.17,46.065 c0,15.1-1.765,30.584-5.247,46.021c-0.722,3.203,0.723,6.503,3.566,8.145l22.349,12.903 C488.727,324.913,490.123,330.122,487.779,334.181z"></path>
                <path d="M255.5,104C171.962,104,104,171.963,104,255.5S171.962,407,255.5,407S407,339.037,407,255.5S339.038,104,255.5,104z M255.5,392C180.234,392,119,330.766,119,255.5S180.234,119,255.5,119S392,180.234,392,255.5S330.766,392,255.5,392z"></path>
                <path d="M283.5,216h-28c-4.142,0-7.5,3.358-7.5,7.5v64c0,4.142,3.358,7.5,7.5,7.5s7.5-3.358,7.5-7.5V271h20.5 c15.164,0,27.5-12.336,27.5-27.5S298.664,216,283.5,216z M283.5,256H263v-25h20.5c6.893,0,12.5,5.607,12.5,12.5 S290.393,256,283.5,256z"></path>
                <path d="M214.522,220.867c-1.098-2.927-3.896-4.867-7.022-4.867h-8c-3.126,0-5.925,1.939-7.022,4.867l-24,64 c-1.455,3.878,0.511,8.201,4.389,9.656c3.878,1.455,8.201-0.511,9.656-4.389L186.697,279h33.605l4.175,11.133 c1.129,3.011,3.987,4.869,7.023,4.869c0.875,0,1.765-0.154,2.632-0.479c3.878-1.454,5.844-5.778,4.389-9.656L214.522,220.867z M192.322,264l11.178-29.807L214.678,264H192.322z"></path>
                <path d="M327.5,216c-4.142,0-7.5,3.358-7.5,7.5v64c0,4.142,3.358,7.5,7.5,7.5s7.5-3.358,7.5-7.5v-64 C335,219.358,331.642,216,327.5,216z"></path>
                <path d="M309.152,87.3c5.205,1.659,10.394,3.586,15.421,5.726c0.958,0.408,1.954,0.601,2.934,0.601c2.916,0,5.69-1.712,6.904-4.564 c1.622-3.811-0.152-8.216-3.963-9.838c-5.458-2.323-11.09-4.415-16.742-6.216c-3.945-1.258-8.165,0.922-9.423,4.868 C303.026,81.823,305.206,86.042,309.152,87.3z"></path>
                <path d="M100.45,339.904c-1.984-3.636-6.541-4.976-10.176-2.992c-3.636,1.984-4.976,6.54-2.992,10.176 c3.112,5.704,6.557,11.315,10.239,16.677c1.454,2.117,3.801,3.255,6.189,3.255c1.463,0,2.941-0.427,4.239-1.318 c3.415-2.345,4.282-7.014,1.937-10.428C106.493,350.332,103.318,345.161,100.45,339.904z"></path>
                <path d="M240.14,431.341c-40.189-3.463-78.337-20.879-107.416-49.041c-2.976-2.882-7.724-2.805-10.605,0.17 c-2.881,2.976-2.806,7.724,0.17,10.605c31.55,30.555,72.947,49.452,116.563,53.21c0.219,0.019,0.436,0.028,0.652,0.028 c3.851,0,7.127-2.949,7.464-6.856C247.323,435.331,244.266,431.697,240.14,431.341z"></path>
                <path d="M363.425,97.287c-3.42-2.337-8.087-1.459-10.424,1.96c-2.337,3.42-1.459,8.087,1.96,10.424 c34.844,23.813,60.049,59.248,70.972,99.776c0.902,3.346,3.93,5.55,7.237,5.55c0.646,0,1.303-0.084,1.956-0.26 c4-1.078,6.368-5.194,5.29-9.193C428.564,161.564,401.221,123.118,363.425,97.287z"></path>
              </g>
            </g>
          </svg></a></div>
            <div><a href="<?= base_url(
              "id-id/admin/dashboard/user"
            ) ?>" class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" target="_blank" rel="noopener noreferrer" style="outline: none;"><span>Data User</span><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="h-5 w-5">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
              <circle cx="12" cy="6" r="4" stroke="#ffffff" stroke-width="1.5"></circle>
              <path d="M15 20.6151C14.0907 20.8619 13.0736 21 12 21C8.13401 21 5 19.2091 5 17C5 14.7909 8.13401 13 12 13C15.866 13 19 14.7909 19 17C19 17.3453 18.9234 17.6804 18.7795 18" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"></path>
            </g>
          </svg></a></div>
            <div class="space-y-2">
              <button class="hover:bg-secondary-700 group flex w-full items-center justify-between rounded-md px-4 py-2 font-medium text-foreground" type="button" onclick="toggleElementPengaturan()"><span>Pengaturan</span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="block h-5 w-5" id="toggleIconPengaturan">
                  <path fill-rule="evenodd" d="M5 10a.75.75 0 01.75-.75h6.638L10.23 7.29a.75.75 0 111.04-1.08l3.5 3.25a.75.75 0 010 1.08l-3.5 3.25a.75.75 0 11-1.04-1.08l2.158-1.96H5.75A.75.75 0 015 10z" clip-rule="evenodd"></path>
                </svg></button>
              <div class="ml-5 space-y-1 hidden" id="dropdown-pengaturan">
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/website"
                ) ?>" style="outline: none;">Website</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/smtp"
                ) ?>" style="outline: none;">SMTP</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/cronjob"
                ) ?>" style="outline: none;">Cronjob</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/tema"
                ) ?>" style="outline: none;">Tema</a>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url(
                  "id-id/admin/dashboard/apk"
                ) ?>" style="outline: none;">Aplikasi</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="content">
    <?= $this->renderSection("content") ?>
  </div>

  <div class="bg-background" style="margin-top:4rem;"><img src="<?= base_url(
    "/img/web/" . $web["web_footer"]
  ) ?>" alt="" width="700" height="475" style="width:100%;height:auto" class="object-cover object-bottom"></div>
  </div>

  <footer class="bg-secondary print:hidden" aria-labelledby="footer-heading">
    <div class="container pb-8">
      <div class="flex items-center justify-between border-t border-background/50 pt-8">
        <p class="text-xs leading-5 text-secondary-foreground">©
          <!-- -->
          <script>
            document.write(new Date().getFullYear());
          </script>
          <!-- -->
          <!-- -->Dashboard <?= strtoupper($web["web_title"]) ?>
          <!-- -->.
        </p>
      </div>
    </div>
  </footer>

  <script>
    function toggleElementTransaksi() {
      const containProfil = document.getElementById("dropdown-transaksi");
      const icon = document.getElementById("toggleIconTransaksi");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-90");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-90");
      }
    }

    function toggleElementLayanan() {
      const containProfil = document.getElementById("dropdown-layanan");
      const icon = document.getElementById("toggleIconLayanan");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-90");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-90");
      }
    }

    function toggleElementVoucher() {
      const containProfil = document.getElementById("dropdown-voucher");
      const icon = document.getElementById("toggleIconVoucher");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-90");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-90");
      }
    }

    function toggleElementBerita() {
      const containProfil = document.getElementById("dropdown-berita");
      const icon = document.getElementById("toggleIconBerita");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-90");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-90");
      }
    }

    function toggleElementPengaturan() {
      const containProfil = document.getElementById("dropdown-pengaturan");
      const icon = document.getElementById("toggleIconPengaturan");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-90");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-90");
      }
    }

    function toggleProfilContainer() {
      const searchContainer = document.getElementById('user-dropdown-mobile');

      searchContainer.classList.toggle('hidden');

      if (searchContainer.classList.contains('hidden')) {
        toggleIcon.innerHTML = '';
      } else {
        toggleIcon.innerHTML = '';
      }
    }

    function toggleElementDataTransaksi() {
      const containProfil = document.getElementById("dropdown-data-transaksi");
      const icon = document.getElementById("toggleIconDataTransaksi");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-90");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-90");
      }
    }

    function toggleElementDataLayanan() {
      const containProfil = document.getElementById("dropdown-data-layanan");
      const icon = document.getElementById("toggleIconDataLayanan");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-90");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-90");
      }
    }

    function toggleElementDataVoucher() {
      const containProfil = document.getElementById("dropdown-data-voucher");
      const icon = document.getElementById("toggleIconDataVoucher");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-90");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-90");
      }
    }

    function toggleElementDataBerita() {
      const containProfil = document.getElementById("dropdown-data-berita");
      const icon = document.getElementById("toggleIconDataBerita");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-90");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-90");
      }
    }

    function toggleElementDataPengaturan() {
      const containProfil = document.getElementById("dropdown-data-pengaturan");
      const icon = document.getElementById("toggleIconDataPengaturan");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-90");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-90");
      }
    }
  </script>

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/js/intlTelInput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/js/utils.js"></script>

</body>

</html>
