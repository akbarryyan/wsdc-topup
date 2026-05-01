<!doctype html>
<html lang="en" class="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
   
  <!-- Google Search Console Verification -->
  <meta name="google-site-verification" content="6lSqwgUBmTGTBUhYumuJ1Sij418bWNZZp2WhGGiFvTo" />

  <meta name="theme-color" content="rgba(30, 32, 34, 1)">
  <base href="<?= base_url() ?>">

<?php
$gameName = $games['name'] ?? $games['nama'] ?? $games['games'] ?? null;
?>

<title>
<?= $gameName
? 'Top Up '.$gameName.' Murah dan Cepat - '.$web['web_title']
: $web['web_title'].' - '.substr(strip_tags($web['web_description']), 0, 60) ?>
</title>

<meta name="description" content="<?= $gameName
? 'Top up '.$gameName.' murah, cepat dan aman hanya di '.$web['web_title'].'. Proses otomatis dan pembayaran lengkap.'
: $web['web_description'] ?>">

<meta name="keywords" content="<?= $web['web_keywords'] ?>">
<meta name="author" content="<?= $web['web_author'] ?>">
<meta name="robots" content="index, follow">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/css/intlTelInput.css">

<link rel="icon" type="image/x-icon" href="<?= base_url('/img/web/') . $web['web_icon']; ?>">

<!-- Schema Website -->
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@type": "WebSite",
 "name": "<?= $web['web_title'] ?>",
 "url": "<?= base_url() ?>",
 "description": "<?= $web['web_description'] ?>"
}
</script>

<?php if(isset($gameName)): ?>
<!-- Schema Product -->
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@type": "Product",
 "name": "Top Up <?= $gameName ?>",
 "description": "Top up <?= $gameName ?> murah dan cepat di <?= $web['web_title'] ?>",
 "brand": {
   "@type": "Brand",
   "name": "<?= $web['web_title'] ?>"
 }
}
</script>
<?php endif; ?>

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/blueimp-md5/2.19.0/js/md5.min.js"></script>

<style>
#searchResults {
  display: none;
  position: absolute;
  width: 100%;
  margin-top: 65px;
  z-index: 999;
  overflow: auto;
  background: rgba(30, 32, 34, 1);
  box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
}

@media only screen and (min-width: 768px) {
  #searchResults {
    width: 100%;
    margin-top: 27px;
    padding: 0px 20px;
    position: fixed;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
  }
}

#searchInput:not(:placeholder-shown)+#searchResults {
  display: block;
}

.search-result a {
  display: flex;
  align-items: center;
  padding: 10px;
}

#backdrop {
  backdrop-filter: blur(8px);
}

#static-modal {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  align-items: center;
  justify-content: center;
}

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

.page-loading-bar {
  position: fixed;
  inset: 0 0 auto 0;
  z-index: 9999;
  height: 1px;
  overflow: visible;
  pointer-events: none;
  background: rgba(255, 255, 255, 0.16);
  opacity: 0;
  transition: opacity 0.25s ease;
}

.page-loading-bar.is-active {
  opacity: 1;
}

.page-loading-bar__fill {
  display: block;
  width: 0;
  height: 100%;
  border-radius: 999px;
  background: linear-gradient(90deg, #ff7a1a 0%, #ff9d2e 55%, rgba(255, 157, 46, 0) 100%);
  box-shadow: 0 0 6px rgba(255, 122, 26, 0.78), 0 0 14px rgba(255, 122, 26, 0.28);
  transition: width 0.45s cubic-bezier(0.22, 1, 0.36, 1);
}

.floating-chat {
  position: fixed;
  right: 1.25rem;
  bottom: 1.25rem;
  z-index: 60;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 0.75rem;
  pointer-events: none;
}

.floating-chat-panel {
  width: min(22rem, calc(100vw - 2rem));
  overflow: hidden;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 1rem;
  background: rgba(18, 24, 33, 0.96);
  box-shadow: 0 24px 70px rgba(0, 0, 0, 0.38);
  opacity: 0;
  pointer-events: none;
  transform: translateY(18px) scale(0.97);
  transform-origin: bottom right;
  transition: opacity 220ms ease, transform 220ms ease, visibility 220ms ease;
  visibility: hidden;
}

.floating-chat.is-open .floating-chat-panel {
  opacity: 1;
  pointer-events: auto;
  transform: translateY(0) scale(1);
  visibility: visible;
}

.floating-chat-panel__head {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 1.05rem 1.1rem 1rem;
  background: linear-gradient(135deg, rgba(66, 164, 255, 0.24), rgba(31, 41, 55, 0));
}

.floating-chat-panel__icon,
.floating-chat-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.floating-chat-panel__icon {
  height: 2.75rem;
  width: 2.75rem;
  flex: 0 0 auto;
  border-radius: 9999px;
  background: #42a4ff;
  color: #07131f;
}

.floating-chat-panel__body {
  display: grid;
  gap: 0.8rem;
  padding: 0.85rem 1rem 1rem;
}

.floating-chat-link {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  border-radius: 0.75rem;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: rgba(255, 255, 255, 0.045);
  padding: 0.9rem 0.95rem;
  color: inherit;
  transition: border-color 180ms ease, background-color 180ms ease, transform 180ms ease;
}

.floating-chat-link:hover {
  border-color: rgba(66, 164, 255, 0.45);
  background: rgba(66, 164, 255, 0.1);
  transform: translateY(-1px);
}

.floating-chat-button {
  height: 4.75rem;
  width: 4.75rem;
  border: 0;
  border-radius: 9999px;
  background: radial-gradient(circle at 34% 28%, #66b9ff 0, #42a4ff 46%, #258ae8 100%);
  color: #081421;
  box-shadow: 0 16px 40px rgba(66, 164, 255, 0.35);
  cursor: pointer;
  pointer-events: auto;
  transition: transform 180ms ease, box-shadow 180ms ease;
}

.floating-chat-button:hover {
  box-shadow: 0 18px 48px rgba(66, 164, 255, 0.46);
  transform: translateY(-2px);
}

.floating-chat-button:focus-visible {
  outline: 2px solid rgba(255, 255, 255, 0.9);
  outline-offset: 4px;
}

.floating-chat-button__close {
  display: none;
}

.floating-chat.is-open .floating-chat-button__open {
  display: none;
}

.floating-chat.is-open .floating-chat-button__close {
  display: block;
}

@media (max-width: 640px) {
  .floating-chat {
    right: 0.875rem;
    bottom: 0.875rem;
  }

  .floating-chat-button {
    height: 4rem;
    width: 4rem;
  }
}
</style>

<style>
<?php
$temaModel = new \App\Models\TemaModel();
$tema = $temaModel->where('status', 1)->first();
?>
<?= $tema['style'] ?>
</style>

</head>

<body class="<?= esc($tema['class']) ?> text-foreground">
  <div class="page-loading-bar" id="pageLoadingBar" aria-hidden="true">
    <span class="page-loading-bar__fill" id="pageLoadingBarFill"></span>
  </div>
  <header class="sticky z-40 w-full flex-none bg-secondary/80 backdrop-blur duration-500 ease-in-out print:hidden top-0 mt-0">
    <div class="border-b border-border/20 md:order-2">
      <div class="container flex h-16 items-center justify-between gap-4">
        <div class="flex items-center justify-start"><a style="outline:none" href="<?= base_url() ?>"><span class="sr-only"><?= $web['web_title'] ?> </span><img alt="<?= $web['web_title'] ?> - <?= $web['web_description'] ?>" fetchpriority="high" width="1000" height="1000" decoding="async" data-nimg="1" class="h-12 w-auto lg:h-14" style="color:transparent" src="<?= base_url('/img/web/' . $web['web_logo']) ?>"></a></div>
        <div class="flex flex-1 items-center justify-end gap-2">
          <div class="relative w-full hidden md:flex">
            <div class="relative w-full"> <input id="searchInputDesktop" type="text" class="h-9 w-full rounded-lg border border-muted-foreground/10 bg-input/80 pl-9 text-sm placeholder:text-muted-foreground/75 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" placeholder="Cari Game atau Voucher"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search absolute left-3 top-1/2 size-4 -translate-y-1/2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
              </svg></div>
            <div class="absolute top-10 z-40 max-h-[400px] w-full overflow-y-auto rounded-lg border border-border bg-secondary" id="containerSearchDesktop" style="display: none">
              <div id="searchResultsDesktop" class="flex flex-col gap-3 p-4" style="display: none"></div>
            </div>
          </div> <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 w-9 md:hidden" type="button" onclick="toggleSearchContainer()"> <svg id="toggleIcon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search size-5">
              <circle cx="11" cy="11" r="8"></circle>
              <path d="m21 21-4.3-4.3"></path>
            </svg> </button>
          <div class="flex items-center justify-center"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 px-4 py-2 pl-2 pr-3" type="button">
              <div class="size-5"><img data-testid="circle-country-flag" title="id" height="100" src="https://react-circle-flags.pages.dev/id.svg"></div><span class="ml-2">ID<!-- --> / <!-- -->IDR</span>
            </button></div>
          <?php if ($userLogin && $user): ?>
            <div class="flex"> <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 w-9 h-9 w-9" type="button" onclick="toggleProfilContainer()">
                <?php if (!empty($user['google_picture'])): ?>
    <img src="<?= esc($user['google_picture']) ?>" alt="" class="h-9 w-9 rounded-full" width="100" height="100">
<?php else: ?>
    <img src="https://api.dicebear.com/7.x/initials/svg?seed=<?= esc($user['username'] ?? 'Guest') ?>&backgroundColor=f66325&fontColor=ffffff" alt="" class="h-9 w-9 rounded-full" width="100" height="100">
<?php endif; ?>
              </button> </div>
            <div class="hidden absolute right-2 top-14 z-50 min-w-max shadow-lg rounded-lg" id="user-dropdown-mobile">
              <div data-side="bottom" data-align="end" role="menu" aria-orientation="vertical" data-state="open" data-radix-menu-content="" dir="ltr" class="z-50 min-w-[8rem] overflow-hidden rounded-md border bg-popover p-1 text-popover-foreground shadow-md data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2 w-56" tabindex="-1" data-orientation="vertical" style="outline: none; --radix-dropdown-menu-content-transform-origin: var(--radix-popper-transform-origin); --radix-dropdown-menu-content-available-width: var(--radix-popper-available-width); --radix-dropdown-menu-content-available-height: var(--radix-popper-available-height); --radix-dropdown-menu-trigger-width: var(--radix-popper-anchor-width); --radix-dropdown-menu-trigger-height: var(--radix-popper-anchor-height); pointer-events: auto;">
                <div class="px-2 py-1.5 text-sm font-semibold">
                  <p class="text-sm">Telah masuk sebagai</p>
                  <p class="truncate text-sm font-medium text-secondary-foreground"><?= esc($user['username'] ?? '-') ?></p>
                </div>
                <div role="separator" aria-orientation="horizontal" class="-mx-1 my-1 h-px bg-popover-foreground/5"></div>
                <div role="group"><a role="menuitem" class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none transition-colors focus:bg-accent focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50" tabindex="-1" data-orientation="vertical" data-radix-collection-item="" href="<?= base_url('id-id/dashboard/reload/topup') ?>" style="outline: none;"><span><img alt="Coin" loading="lazy" width="18" height="18" decoding="async" data-nimg="1" src="<?= base_url('/img/metode/' . ((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['gambar'] ?? 'default.png')) ?>" style="color: transparent;"></span><span class="ml-2">
                      <span class="font-semibold">
    <?= isset($user['balance']) 
        ? number_format((int)$user['balance'], 0, ',', '.') 
        : '0' ?>
</span> <?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?><sup>IDR</sup>
                    </span></a></div>
                <div role="separator" aria-orientation="horizontal" class="-mx-1 my-1 h-px bg-popover-foreground/5"></div>
                <div role="group">
                  <a role="menuitem" class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none transition-colors focus:bg-accent focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50" tabindex="-1" data-orientation="vertical" data-radix-collection-item="" href="<?= base_url($user['role'] === 'admin' ? 'id-id/admin/dashboard' : 'id-id/dashboard') ?>" style="outline: none;"><svg width="18" height="18" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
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
                  <a role="menuitem" class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none transition-colors focus:bg-accent focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50" tabindex="-1" data-orientation="vertical" data-radix-collection-item="" href="<?= base_url($user['role'] === 'admin' ? 'id-id/admin/dashboard/website' : 'id-id/dashboard/settings') ?>" style="outline: none;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M19.4177 6.84714L20.1717 8.15286C20.7497 9.15405 20.4053 10.4335 19.405 11.0115C18.6452 11.4512 18.6452 12.5488 19.405 12.9876C20.4062 13.5655 20.7497 14.8459 20.1717 15.8462L19.4177 17.1529C18.8398 18.1541 17.5593 18.4965 16.5581 17.9186C15.7982 17.4798 14.8476 18.0285 14.8476 18.9062C14.8476 20.0621 13.9107 21 12.7548 21H11.2467C10.0908 21 9.1538 20.0621 9.1538 18.9062C9.1538 18.0285 8.20321 17.4798 7.44234 17.9186C6.44116 18.4965 5.1617 18.1541 4.58375 17.1529L3.8297 15.8462C3.25175 14.8459 3.59424 13.5655 4.59543 12.9876C5.35629 12.5488 5.35629 11.4512 4.59543 11.0115C3.59424 10.4335 3.25175 9.15405 3.8297 8.15286L4.58375 6.84714C5.1617 5.84595 6.44116 5.50249 7.44234 6.08043C8.20321 6.52022 9.1538 5.97146 9.1538 5.09286C9.1538 3.93697 10.0908 3 11.2467 3H12.7548C13.9107 3 14.8476 3.93697 14.8476 5.09286C14.8476 5.97146 15.7992 6.52022 16.5591 6.08043C17.5593 5.50249 18.8398 5.84595 19.4177 6.84714Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M15.2126 11.9999C15.2126 10.2252 13.7746 8.78711 11.9999 8.78711C10.2252 8.78711 8.78711 10.2252 8.78711 11.9999C8.78711 13.7746 10.2252 15.2126 11.9999 15.2126C13.7746 15.2126 15.2126 13.7746 15.2126 11.9999Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg><span class="ml-2">Pengaturan</span></a>
                </div>
                <div role="separator" aria-orientation="horizontal" class="-mx-1 my-1 h-px bg-popover-foreground/5"></div>
                <a href="<?= base_url('id-id/logout') ?>" role="menuitem" class="relative flex cursor-pointer select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none transition-colors focus:bg-accent focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50" tabindex="-1" data-orientation="vertical" data-radix-collection-item=""><svg width="18" height="18" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path opacity="0.4" d="M15.0775 7.87065V6.98816C15.0775 5.06457 13.5178 3.50391 11.5933 3.50391H6.98328C5.05969 3.50488 3.5 5.06457 3.5 6.98816V17.5119C3.5 19.4365 5.05969 20.9962 6.98328 20.9962H11.603C13.5217 20.9962 15.0765 19.4414 15.0775 17.5226V16.6314" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M21.5001 12.2487H10.1152M21.5001 12.2487L18.7314 9.49219M21.5001 12.2487L18.7314 15.0061" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg><span class="ml-2">Keluar</span></a>
              </div>
            </div>
          <?php endif; ?>
          <div class="block md:hidden"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 w-9" type="button" data-bs-toggle="offcanvas" data-bs-target="#open-menu" aria-controls="open-menu"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu size-5">
                <line x1="4" x2="20" y1="12" y2="12"></line>
                <line x1="4" x2="20" y1="6" y2="6"></line>
                <line x1="4" x2="20" y1="18" y2="18"></line>
              </svg></button></div>
        </div>
      </div>
    </div>
    <div class="container w-full items-center justify-start border-b border-border/20 px-4 py-2 md:hidden hidden md:order-1" id="searchContainer">
      <div class="relative w-full">
        <div class="relative w-full"><input type="text" id="searchInputMobile" class="h-9 w-full rounded-lg border border-muted-foreground/10 bg-input/80 pl-9 text-sm placeholder:text-muted-foreground/75 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" placeholder="Cari Game atau Voucher"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search absolute left-3 top-1/2 size-4 -translate-y-1/2">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.3-4.3"></path>
          </svg></div>
        <div class="absolute top-10 z-40 max-h-[400px] w-full overflow-y-auto rounded-lg border border-border bg-secondary hide-scrollbar" id="containerSearchAndroid" style="display: none;">
          <div id="searchResultsMobile" class="flex flex-col gap-3 p-4"></div>
        </div>

      </div>
    </div>
    <nav class="container hidden h-10 w-full items-center justify-between border-b border-border/20 md:flex">
      <div class="flex h-full items-center gap-5">
        <a class="relative inline-flex h-full items-center gap-2 text-sm font-medium <?= (uri_string() == 'id-id') ? 'text-primary' : '' ?>" style="outline:none" href="<?= base_url() ?>">
          <div style="--size:20px" class="relative size-[--size]">
            <div style="--size:20px;--icon-color:hsl(var(--primary))" class="iconly [&amp;>svg]:!size-[--size]"><svg width="512" height="512" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="size-4">
                <title>Iconly/Two-tone/Category</title>
                <g id="Iconly/Two-tone/Category" stroke="none" stroke-width="1.5" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round">
                  <g id="Category" transform="translate(2.999141, 3.000000)" stroke="currentColor" stroke-width="1.5">
                    <path d="M0.000858865205,3.5 C0.000858865205,0.874787053 0.0289681101,0 3.50085887,0 C6.9727494,0 7.00085887,0.874787053 7.00085887,3.5 C7.00085887,6.12521295 7.01193168,7 3.50085887,7 C-0.010214169,7 0.000858865205,6.12521295 0.000858865205,3.5 Z" id="Stroke-1"></path>
                    <path d="M11.0008589,3.5 C11.0008589,0.874787053 11.0289681,0 14.5008589,0 C17.9727494,0 18.0008589,0.874787053 18.0008589,3.5 C18.0008589,6.12521295 18.0119317,7 14.5008589,7 C10.9897858,7 11.0008589,6.12521295 11.0008589,3.5 Z" id="Stroke-3" opacity="0.400000006"></path>
                    <path d="M0.000858865205,14.5 C0.000858865205,11.8747871 0.0289681101,11 3.50085887,11 C6.9727494,11 7.00085887,11.8747871 7.00085887,14.5 C7.00085887,17.1252129 7.01193168,18 3.50085887,18 C-0.010214169,18 0.000858865205,17.1252129 0.000858865205,14.5 Z" id="Stroke-5"></path>
                    <path d="M11.0008589,14.5 C11.0008589,11.8747871 11.0289681,11 14.5008589,11 C17.9727494,11 18.0008589,11.8747871 18.0008589,14.5 C18.0008589,17.1252129 18.0119317,18 14.5008589,18 C10.9897858,18 11.0008589,17.1252129 11.0008589,14.5 Z" id="Stroke-7"></path>
                  </g>
                </g>
              </svg></div>
          </div><span>Topup</span>
          <?= (uri_string() == 'id-id') ? '<div class="absolute inset-x-0 bottom-0 h-[2px] bg-primary" style="transform-origin: 50% 0px 0px; opacity: 1;"></div>' : '' ?>
        </a>
        <a class="relative inline-flex h-full items-center gap-2 text-sm font-medium <?= (uri_string() == 'id-id/invoices') ? 'text-primary' : '' ?>" style="outline:none" href="<?= base_url('id-id/invoices') ?>">
          <div style="--size:20px" class="relative size-[--size]">
            <div style="--size:20px;--icon-color:hsl(var(<?= (uri_string() == 'id-id/invoices') ? '--primary' : '--foreground' ?>))" class="iconly [&amp;>svg]:!size-[--size]"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" width="512" height="512" preserveAspectRatio="xMidYMid meet" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;">
                <defs>
                  <clipPath id="__lottie_element_13">
                    <rect width="512" height="512" x="0" y="0"></rect>
                  </clipPath>
                  <clipPath id="__lottie_element_24">
                    <path fill="#ffffff" clip-rule="nonzero" d=" M-57.91999816894531,-221 C-57.91999816894531,-221 -274.9200134277344,-221 -274.9200134277344,-221 C-274.9200134277344,-221 -274.9200134277344,227 -274.9200134277344,227 C-274.9200134277344,227 -57.91999816894531,227 -57.91999816894531,227 C-57.91999816894531,227 -57.91999816894531,-221 -57.91999816894531,-221" fill-opacity="1"></path>
                  </clipPath>
                </defs>
                <g clip-path="url(#__lottie_element_13)">
                  <g clip-path="url(#__lottie_element_24)" transform="matrix(1,0,0,1,252.9199981689453,256)" opacity="1" style="display: block;">
                    <g opacity="1" transform="matrix(1,0,0,1,0,0)">
                      <path stroke-linecap="round" stroke-linejoin="round" fill-opacity="0" stroke="rgb(255,255,255)" stroke-opacity="1" stroke-width="29.6" d=" M-86.71099853515625,-183.90199279785156 C-86.71099853515625,-183.90199279785156 85.83599853515625,-184.32000732421875 85.83599853515625,-184.32000732421875 C146.14500427246094,-184.45899963378906 183.78399658203125,-141.98399353027344 183.92300415039062,-81.71499633789062 C183.92300415039062,-81.71499633789062 184.3000030517578,80.83799743652344 184.3000030517578,80.83799743652344 C184.43899536132812,141.10899353027344 147.02000427246094,183.76300048828125 86.69200134277344,183.90199279785156 C86.69200134277344,183.90199279785156 -85.83499908447266,184.32000732421875 -85.83499908447266,184.32000732421875 C-146.16400146484375,184.45899963378906 -183.78199768066406,141.98399353027344 -183.92100524902344,81.71499633789062 C-183.92100524902344,81.71499633789062 -184.3000030517578,-80.86000061035156 -184.3000030517578,-80.86000061035156 C-184.43899536132812,-141.10899353027344 -146.83999633789062,-183.76300048828125 -86.71099853515625,-183.90199279785156z"></path>
                      <g opacity="1" transform="matrix(1,0,0,1,0,0)"></g>
                    </g>
                  </g>
                  <g transform="matrix(1,0,0,1,252.9199981689453,256)" opacity="1" style="display: block;">
                    <g opacity="1" transform="matrix(1,0,0,1,0,0)">
                      <path stroke-linecap="round" stroke-linejoin="round" fill-opacity="0" stroke="rgb(255,255,255)" stroke-opacity="1" stroke-width="30.72" d=" M-7.0329999923706055,184.12899780273438 C-47.53900146484375,184.2270050048828 -85.83499908447266,184.32000732421875 -85.83499908447266,184.32000732421875 C-146.16400146484375,184.45899963378906 -183.78199768066406,141.98399353027344 -183.92100524902344,81.71499633789062 C-183.92100524902344,81.71499633789062 -184.3000030517578,-80.86000061035156 -184.3000030517578,-80.86000061035156 C-184.43899536132812,-141.10899353027344 -146.83999633789062,-183.76300048828125 -86.71099853515625,-183.90199279785156 C-86.71099853515625,-183.90199279785156 -86.71099853515625,-183.90199279785156 -86.71099853515625,-183.90199279785156 C-86.71099853515625,-183.90199279785156 85.83599853515625,-184.32000732421875 85.83599853515625,-184.32000732421875 C146.14500427246094,-184.45899963378906 183.78399658203125,-141.98399353027344 183.92300415039062,-81.71499633789062 C183.92300415039062,-81.71499633789062 183.9720001220703,-60.584999084472656 184.03500366210938,-33.5620002746582"></path>
                      <g opacity="1" transform="matrix(1,0,0,1,0,0)"></g>
                    </g>
                  </g>
                  <g transform="matrix(1,0,0,1,252.8979949951172,150.09100341796875)" opacity="0.4" style="display: block;">
                    <g opacity="1" transform="matrix(1,0,0,1,0,0)">
                      <path stroke-linecap="round" stroke-linejoin="round" fill-opacity="0" stroke="rgb(255,255,255)" stroke-opacity="1" stroke-width="30.72" d=" M57.91999816894531,-78.41100311279297 C57.91999816894531,-78.41100311279297 58.257999420166016,58.073001861572266 58.257999420166016,58.073001861572266 C58.257999420166016,58.073001861572266 0.2590000033378601,39.185001373291016 0.2590000033378601,39.185001373291016 C0.2590000033378601,39.185001373291016 -58.07899856567383,58.4109992980957 -58.07899856567383,58.4109992980957 C-58.07899856567383,58.4109992980957 -58.257999420166016,-77.89299774169922 -58.257999420166016,-77.89299774169922"></path>
                      <g opacity="1" transform="matrix(1,0,0,1,0,0)"></g>
                    </g>
                  </g>
                  <g transform="matrix(0.7071067690849304,-0.7071067690849304,0.7071067690849304,0.7071067690849304,219.64642333984375,360.39306640625)" opacity="1" style="display: block;">
                    <path stroke-linecap="round" stroke-linejoin="round" fill-opacity="0" stroke="rgb(255,255,255)" stroke-opacity="1" stroke-width="30.72" d=" M107.65499877929688,150.28700256347656 C71.5260009765625,150.28700256347656 42.233001708984375,120.99400329589844 42.233001708984375,84.86499786376953 C42.220001220703125,48.722999572753906 71.51300048828125,19.43000030517578 107.65499877929688,19.44300079345703 C143.78399658203125,19.44300079345703 173.07699584960938,48.736000061035156 173.07699584960938,84.86499786376953 C173.07699584960938,120.99400329589844 143.78399658203125,150.28700256347656 107.65499877929688,150.28700256347656z M107.6449966430664,150.27699279785156 C107.6449966430664,150.27699279785156 107.64800262451172,200.41200256347656 107.64800262451172,200.41200256347656"></path>
                    <g opacity="1" transform="matrix(1,0,0,1,0,0)"></g>
                  </g>
                </g>
              </svg></div>
          </div><span>Cek Transaksi</span>
          <?= (uri_string() == 'id-id/invoices') ? '<div class="absolute inset-x-0 bottom-0 h-[2px] bg-primary" style="transform-origin: 50% 0px 0px; opacity: 1;"></div>' : '' ?>
        </a>
        <a class="relative inline-flex h-full items-center gap-2 text-sm font-medium <?= (uri_string() == 'id-id/leaderboard') ? 'text-primary' : '' ?>" style="outline:none" href="<?= base_url('id-id/leaderboard') ?>">
          <div style="--size:20px" class="relative size-[--size]">
            <div style="--size:20px;--icon-color:hsl(var(<?= (uri_string() == 'id-id/leaderboard') ? '--primary' : '--foreground' ?>))" class="iconly [&amp;>svg]:!size-[--size]"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" width="512" height="512" preserveAspectRatio="xMidYMid meet" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;">
                <defs>
                  <clipPath id="__lottie_element_27">
                    <rect width="512" height="512" x="0" y="0"></rect>
                  </clipPath>
                </defs>
                <g clip-path="url(#__lottie_element_27)">
                  <g transform="matrix(1,0,0,1,255.99000549316406,133.4010009765625)" opacity="0.4" style="display: block;">
                    <path stroke-linecap="round" stroke-linejoin="round" fill-opacity="0" stroke="rgb(255,255,255)" stroke-opacity="1" stroke-width="30.72" d=" M-8.01,-56.9 C-8.01,-56.9 -21.21,-30.4 -21.21,-30.4 C-22.51,-27.8 -25.01,-26 -27.91,-25.6 C-27.91,-25.6 -57.61,-21.3 -57.61,-21.3 C-62.41,-20.7 -65.81,-16.3 -65.21,-11.4 C-64.91,-9.4 -64.01,-7.6 -62.61,-6.2 C-62.61,-6.2 -41.11,14.4 -41.11,14.4 C-39.01,16.4 -38.01,19.3 -38.51,22.2 C-38.51,22.2 -43.61,51.3 -43.61,51.3 C-44.41,56.2 -41.11,60.7 -36.21,61.5 C-34.31,61.8 -32.31,61.5 -30.61,60.6 C-30.61,60.6 -4.11,46.8 -4.11,46.8 C-1.51,45.4 1.59,45.4 4.19,46.8 C4.19,46.8 30.69,60.6 30.69,60.6 C34.99,62.9 40.39,61.2 42.69,56.9 C43.59,55.2 43.89,53.2 43.59,51.3 C43.59,51.3 38.49,22.2 38.49,22.2 C37.99,19.3 38.99,16.4 41.09,14.4 C41.09,14.4 62.59,-6.2 62.59,-6.2 C66.09,-9.6 66.19,-15.1 62.79,-18.6 C61.39,-20 59.59,-21 57.59,-21.2 C57.59,-21.2 27.89,-25.5 27.89,-25.5 C24.99,-25.9 22.49,-27.7 21.19,-30.3 C21.19,-30.3 7.89,-56.8 7.89,-56.8 C5.59,-61.2 0.19,-62.9 -4.21,-60.6 C-5.81,-59.9 -7.11,-58.5 -8.01,-56.9z"></path>
                    <g opacity="1" transform="matrix(1,0,0,1,0,0)">
                      <g opacity="1" transform="matrix(1,0,0,1,0,0)">
                        <g opacity="1" transform="matrix(-1,0,0,1,0,0)"></g>
                      </g>
                    </g>
                  </g>
                  <g transform="matrix(1,0,0,1,256,256)" opacity="1" style="display: block;">
                    <path stroke-linecap="round" stroke-linejoin="round" fill-opacity="0" stroke="rgb(255,255,255)" stroke-opacity="1" stroke-width="30.72" d=" M-57.79999923706055,54.20000076293945 C-57.79999923706055,54.20000076293945 -144.5,54.20000076293945 -144.5,54.20000076293945 C-160.5,54.20000076293945 -173.5,67.19999694824219 -173.5,83.19999694824219 C-173.5,83.19999694824219 -173.5,155.39999389648438 -173.5,155.39999389648438 C-173.5,171.3000030517578 -160.5,184.39999389648438 -144.5,184.39999389648438 C-144.5,184.39999389648438 144.5,184.39999389648438 144.5,184.39999389648438 C160.39999389648438,184.39999389648438 173.5,171.39999389648438 173.5,155.39999389648438 C173.5,155.39999389648438 173.5,121.69999694824219 173.5,121.69999694824219 C173.5,105.69999694824219 160.5,92.69999694824219 144.5,92.69999694824219 C144.5,92.69999694824219 57.79999923706055,92.69999694824219 57.79999923706055,92.69999694824219 M57.79999923706055,184.3000030517578 C57.79999923706055,184.3000030517578 57.79999923706055,20.5 57.79999923706055,20.5 C57.79999923706055,4.5 44.79999923706055,-8.5 28.799999237060547,-8.5 C28.799999237060547,-8.5 -28.899999618530273,-8.5 -28.899999618530273,-8.5 C-44.79999923706055,-8.5 -57.900001525878906,4.5 -57.900001525878906,20.5 C-57.900001525878906,20.5 -57.900001525878906,184.3000030517578 -57.900001525878906,184.3000030517578"></path>
                    <g opacity="1" transform="matrix(1,0,0,1,0,0)"></g>
                  </g>
                </g>
              </svg></div>
          </div><span>Leaderboard</span><?= (uri_string() == 'id-id/leaderboard') ? '<div class="absolute inset-x-0 bottom-0 h-[2px] bg-primary" style="transform-origin: 50% 0px 0px; opacity: 1;"></div>' : '' ?>
        </a>
        <a href="<?= base_url('id-id/articles') ?>" class="relative inline-flex h-full items-center gap-2 text-sm font-medium" style="outline:none" target="_blank" rel="noopener noreferrer">
          <div style="--size:20px" class="relative size-[--size]">
            <div style="--size:20px;--icon-color:hsl(var(<?= (uri_string() == 'id-id/articles') ? '--primary' : '--foreground' ?>))" class="iconly [&amp;>svg]:!size-[--size]"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" width="512" height="512" preserveAspectRatio="xMidYMid meet" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;">
                <defs>
                  <clipPath id="__lottie_element_43">
                    <rect width="512" height="512" x="0" y="0"></rect>
                  </clipPath>
                </defs>
                <g clip-path="url(#__lottie_element_43)">
                  <g transform="matrix(1,-0.000012106154827051796,0.000012106154827051796,1,188.16758728027344,366.47418212890625)" opacity="0.4" style="display: block;">
                    <g opacity="1" transform="matrix(1,0,0,1,0,0)">
                      <path stroke-linecap="round" stroke-linejoin="round" fill-opacity="0" stroke="rgb(255,255,255)" stroke-opacity="1" stroke-width="32" d=" M43.37099838256836,-47.025997161865234 C45.76599884033203,-29.53999900817871 49.819000244140625,0.22199977934360504 52.095001220703125,19.195999145507812 C52.895999908447266,25.875 53.47700119018555,31.218000411987305 53.6879997253418,34.21799850463867 C55.097999572753906,50.987998962402344 46.19300079345703,65.1449966430664 31.85099983215332,70.60399627685547 C17.299999237060547,76.2509994506836 -1.2979999780654907,71.20500183105469 -10.597000122070312,58.066001892089844 C-15.038999557495117,52.21200180053711 -18.06999969482422,45.13399887084961 -20.291000366210938,38.05799865722656 C-26.868999481201172,17.14900016784668 -34.89699935913086,-9.578999519348145 -42.430999755859375,-34.7760009765625 C-46.474998474121094,-48.30099868774414 -50.375999450683594,-61.3849983215332 -53.83399963378906,-72.89099884033203"></path>
                    </g>
                  </g>
                  <g transform="matrix(1,-0.000012106154827051796,0.000012106154827051796,1,-0.004848578479140997,0.002461096504703164)" opacity="1" style="display: block;">
                    <g opacity="1" transform="matrix(1,0,0,1,256,256)">
                      <g opacity="1" transform="matrix(1,0,0,1,0,0)">
                        <path stroke-linecap="round" stroke-linejoin="round" fill-opacity="0" stroke="rgb(255,255,255)" stroke-opacity="1" stroke-width="32" d=" M-145.60800170898438,32.972999572753906 C-97.74199676513672,41.50400161743164 -23.763999938964844,59.10599899291992 58.10300064086914,94.37200164794922 C92.47699737548828,109.1729965209961 130.8560028076172,84.6780014038086 130.8990020751953,47.25300216674805 C130.8990020751953,47.25300216674805 131.1060028076172,-111.99500274658203 131.1060028076172,-111.99500274658203 C131.18899536132812,-169.3679962158203 92.85099792480469,-193.92300415039062 58.41499710083008,-179.18499755859375 C-23.597000122070312,-144.12600708007812 -97.67900085449219,-126.69100189208984 -145.5659942626953,-118.30500030517578 C-176.51499938964844,-112.88700103759766 -191.93800354003906,-85.88200378417969 -191.97900390625,-54.45600128173828 C-191.97900390625,-54.45600128173828 -192,-31.020999908447266 -192,-31.020999908447266 C-192.04100036621094,0.46700000762939453 -176.61900329589844,27.45199966430664 -145.60800170898438,32.972999572753906z"></path>
                      </g>
                    </g>
                    <g opacity="0.4" transform="matrix(1,0,0,1,417.4599914550781,213.66600036621094)">
                      <g opacity="1" transform="matrix(1,0,0,1,0,0)">
                        <path stroke-linecap="round" stroke-linejoin="round" fill-opacity="0" stroke="rgb(255,255,255)" stroke-opacity="1" stroke-width="32" d=" M-30.54400062561035,71 C52.790000915527344,54.33399963378906 50.290000915527344,-56.41600036621094 -30.356000900268555,-70.9990005493164"></path>
                      </g>
                    </g>
                  </g>
                </g>
              </svg></div>
          </div><span>Artikel</span>
        </a>
        <a class="relative inline-flex h-full items-center gap-2 text-sm font-medium <?= (uri_string() == 'id-id/cek-region-mlbb') ? 'text-primary' : '' ?>" 
   style="outline:none" 
   href="<?= base_url('id-id/cek-region-mlbb') ?>">

  <div style="--size:20px" class="relative size-[--size]">
    <div style="--size:20px;--icon-color:hsl(var(<?= (uri_string() == 'id-id/cek-region-mlbb') ? '--primary' : '--foreground' ?>))" 
         class="iconly [&>svg]:!size-[--size]">
         
      <!-- Icon Globe -->
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
           fill="none" stroke="currentColor" stroke-width="1.5"
           stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <line x1="2" y1="12" x2="22" y2="12"></line>
        <path d="M12 2a15 15 0 0 1 0 20a15 15 0 0 1 0-20"></path>
      </svg>

    </div>
  </div>

  <span>Cek Region MLBB</span>

  <?= (uri_string() == 'id-id/cek-region-mlbb') ? 
      '<div class="absolute inset-x-0 bottom-0 h-[2px] bg-primary"></div>' 
      : '' ?>

</a>
        <a href="<?= base_url('id-id/docs') ?>" class="relative inline-flex h-full items-center gap-2 text-sm font-medium <?= (uri_string() == 'id-id/docs') ? 'text-primary' : '' ?>" style="outline:none" target="_blank" rel="noopener noreferrer">
          <div style="--size:20px" class="relative size-[--size]">
            <div style="--size:20px;--icon-color:hsl(var(<?= (uri_string() == 'id-id/docs') ? '--primary' : '--foreground' ?>))" class="iconly [&amp;>svg]:!size-[--size]">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="#fff" width="512" height="512">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                  <rect width="24" height="24" fill="none"></rect>
                  <path d="M20,6H4A2,2,0,0,0,2,8v8a2,2,0,0,0,2,2H20a2,2,0,0,0,2-2V8A2,2,0,0,0,20,6ZM9.29,14.8,9,13.73H7.16L6.87,14.8H5.17L7,9.07H9.09L11,14.8Zm6.34-3.14a1.7,1.7,0,0,1-.36.64,1.82,1.82,0,0,1-.67.44,2.75,2.75,0,0,1-1,.17h-.44V14.8H11.6V9.09h2a2.43,2.43,0,0,1,1.62.47,1.67,1.67,0,0,1,.55,1.35A2.36,2.36,0,0,1,15.63,11.66Zm2.58,3.14H16.66V9.09h1.55ZM8.45,11.53l.24.93H7.48l.24-.93c0-.13.08-.28.12-.47s.09-.38.13-.57a4.63,4.63,0,0,0,.1-.48c0,.13.07.29.11.5l.15.58Zm5.59-1a.57.57,0,0,1,.16.43.75.75,0,0,1-.11.42.59.59,0,0,1-.27.22.9.9,0,0,1-.37.07h-.31V10.34h.4A.63.63,0,0,1,14,10.51Z" fill-rule="evenodd"></path>
                </g>
              </svg>
            </div>
          </div><span>Dokumentasi API</span>
          <?= (uri_string() == 'id-id/docs') ? '<div class="absolute inset-x-0 bottom-0 h-[2px] bg-primary" style="transform-origin: 50% 0px 0px; opacity: 1;"></div>' : '' ?>
        </a>
      </div>
      <?php if ($userLogin): ?>
      <?php else: ?>
        <div class="flex h-full items-center gap-5"> <a class="relative inline-flex h-full items-center gap-2 text-sm font-medium" href="<?= base_url('id-id/sign-in') ?>" style="outline: none;"><svg width="18" height="18" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M14.791 12.1207H2.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M11.8643 9.20471L14.7923 12.1207L11.8643 15.0367" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path opacity="0.4" d="M7.25879 7.62988C7.58879 4.04988 8.92879 2.74988 14.2588 2.74988C21.3598 2.74988 21.3598 5.05988 21.3598 11.9999C21.3598 18.9399 21.3598 21.2499 14.2588 21.2499C8.92879 21.2499 7.58879 19.9499 7.25879 16.3699" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg><span>Masuk</span></a> <a class="relative inline-flex h-full items-center gap-2 text-sm font-medium" href="<?= base_url('id-id/sign-up') ?>" style="outline: none;"><svg width="20" height="18" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
              <title>Iconly/Two-tone/Add User</title>
              <g id="Iconly/Two-tone/Add-User" stroke="none" stroke-width="1.5" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round">
                <g id="Add-User" transform="translate(2.000000, 2.000000)" stroke="currentColor" stroke-width="1.5">
                  <path d="M7.8766,13.2062 C4.0326,13.2062 0.7496,13.7872 0.7496,16.1152 C0.7496,18.4432 4.0126,19.0452 7.8766,19.0452 C11.7216,19.0452 15.0036,18.4632 15.0036,16.1362 C15.0036,13.8092 11.7416,13.2062 7.8766,13.2062 Z" id="Stroke-1"></path>
                  <path d="M7.8766,9.8859 C10.3996,9.8859 12.4446,7.8409 12.4446,5.3179 C12.4446,2.7949 10.3996,0.7499 7.8766,0.7499 C5.3546,0.7499 3.30957019,2.7949 3.30957019,5.3179 C3.3006,7.8319 5.3306,9.8769 7.8456,9.8859 L7.8766,9.8859 Z" id="Stroke-3" opacity="0.400000006"></path>
                  <line x1="17.2037" y1="6.6691" x2="17.2037" y2="10.6791" id="Stroke-5"></line>
                  <line x1="19.2496" y1="8.674" x2="15.1596" y2="8.674" id="Stroke-7"></line>
                </g>
              </g>
            </svg><span>Daftar</span> </a> </div>
      <?php endif; ?>
    </nav>
  </header>

  <div class="offcanvas offcanvas-start" tabindex="-1" id="open-menu" aria-labelledby="open-menu">
    <div class="offcanvas-body">
      <div class="relative z-40 lg:hidden">
        <div class="fixed inset-0 z-40 flex">
          <div class="relative flex w-full max-w-xs flex-col overflow-y-auto bg-background pb-12 shadow-xl translate-x-0">
            <div class="flex flex-row-reverse items-center justify-between border-b border-dashed p-4"><button type="button" class="text-murky-400 -m-2 inline-flex items-center justify-center rounded-md p-2" tabindex="0" data-bs-dismiss="offcanvas" aria-label="Close"><span class="sr-only">Close menu</span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-6 w-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg></button>
              <div class="flex items-center">
                <a class="relative h-10 w-24" href="<?= base_url() ?>" style="outline: none;"><span class="sr-only"><?= $web['web_title'] ?> Logo</span><img alt="<?= $web['web_title'] ?> Logo" fetchpriority="high" decoding="async" data-nimg="fill" class="object-contain" sizes="100vw" src="<?= base_url('/img/web/' . $web['web_logo']) ?>" style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></a>
              </div>
            </div>
            <div class="space-y-2 border-y border-background p-4">
              <div><a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url() ?>" style="outline: none;"><span>Topup</span><span><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M16.5209 6.87109H8.47891C5.67599 6.87109 3.91895 8.8558 3.91895 11.6636V16.206C3.91895 19.0148 5.66724 20.9985 8.47891 20.9985H16.5199C19.3316 20.9985 21.0818 19.0148 21.0818 16.206V11.6636C21.0818 8.8558 19.3316 6.87109 16.5209 6.87109Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M9.38477 11.1445C9.45871 11.8684 9.79338 12.5173 10.275 13.0096C10.8509 13.5748 11.639 13.928 12.5019 13.928C14.116 13.928 15.443 12.7119 15.6191 11.1445" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M16.3702 6.87115C16.3702 4.7337 14.6375 3 12.4991 3C10.3616 3 8.62891 4.7337 8.62891 6.87115" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg></span></a></div>
              <div><a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url('/id-id/invoices') ?>" style="outline: none;"><span>Cek Transaksi</span><span><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M21.129 10.3728L21.1106 8.05801C21.1038 5.1517 19.2891 3.10258 16.3799 3.10939L8.05695 3.12982C5.15647 3.13664 3.34282 5.19353 3.34963 8.10082L3.36812 15.9421C3.37493 18.8485 5.18955 20.8976 8.09879 20.8908L12.0121 20.8713" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M19.6179 18.5669C18.3705 19.8143 16.3477 19.8143 15.1003 18.5669C13.852 17.3195 13.852 15.2967 15.1003 14.0493C16.3477 12.8019 18.3705 12.8019 19.6179 14.0493C20.8653 15.2967 20.8653 17.3195 19.6179 18.5669Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M19.6172 18.5669L21.3483 20.2978" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M15.0331 3.11035L15.0497 9.69846L12.2523 8.78677L9.43747 9.715L9.42969 3.13468" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg></span></a></div>
              <div>
                <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url('id-id/leaderboard') ?>" style="outline: none;"><span>Leaderboard</span><span><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M9.67637 14.6445H5.44301C4.66172 14.6445 4.02832 15.2779 4.02832 16.0592V19.5852C4.02832 20.3636 4.66464 20.9999 5.44301 20.9999H19.5578C20.3361 20.9999 20.9725 20.3636 20.9725 19.5852V17.9419C20.9725 17.1606 20.3391 16.5272 19.5578 16.5272H15.3244" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" fill-rule="evenodd" clip-rule="evenodd" d="M12.8887 3.2372L13.5357 4.53124C13.5999 4.6587 13.7225 4.74627 13.8646 4.7667L15.3133 4.97492C15.5478 5.00605 15.7132 5.22108 15.6821 5.45653C15.6694 5.55188 15.6247 5.6414 15.5546 5.70853L14.5067 6.71555C14.4036 6.81284 14.3569 6.95587 14.3812 7.09597L14.6293 8.51747C14.6673 8.75488 14.5057 8.97768 14.2683 9.01563C14.1759 9.0312 14.0796 9.01466 13.9959 8.97087L12.7019 8.3005C12.5744 8.23434 12.4236 8.23434 12.2961 8.3005L11.0011 8.97185C10.789 9.08374 10.5254 9.00298 10.4135 8.79087C10.3687 8.7072 10.3531 8.61088 10.3677 8.51747L10.6158 7.09695C10.6402 6.95684 10.5935 6.81381 10.4903 6.71555L9.44148 5.7095C9.27121 5.54507 9.26635 5.27362 9.43078 5.10237C9.49791 5.03329 9.58742 4.98756 9.68277 4.97492L11.1315 4.7667C11.2736 4.74724 11.3962 4.6587 11.4604 4.53124L12.1093 3.2372C12.2203 3.02218 12.4859 2.93753 12.7009 3.04942C12.7817 3.09126 12.8468 3.15645 12.8887 3.2372Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M15.3238 20.9994V13.0006C15.3238 12.2193 14.6904 11.5859 13.9091 11.5859H11.0905C10.3121 11.5859 9.67578 12.2223 9.67578 13.0006V20.9994" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg></span></a>
              </div>
              <div>
                <a href="<?= base_url('id-id/articles') ?>" class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" target="_blank" rel="noopener noreferrer" style="outline: none;"><span>Artikel</span><span><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.3527 14.964V14.9737M5.67464 13.5456C7.91836 13.9455 11.3861 14.7706 15.2236 16.4237C16.8349 17.1175 18.6339 15.9693 18.6359 14.215L18.6456 6.75025C18.6495 4.0609 16.8524 2.90985 15.2382 3.60068C11.3939 5.24406 7.92128 6.06137 5.67659 6.45446C4.22586 6.70841 3.50292 7.97427 3.50098 9.44738L3.5 10.5459C3.49806 12.0219 4.22099 13.2868 5.67464 13.5456Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M18.6367 13.3437C20.2558 13.1015 21.4983 11.7062 21.5002 10.019C21.5022 8.3338 20.2636 6.93464 18.6455 6.6875" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M11.3534 14.9741C11.5052 16.0823 11.799 18.2423 11.837 18.7824C11.9031 19.5685 11.4857 20.2321 10.8134 20.488C10.1313 20.7527 9.25952 20.5162 8.82362 19.9003C8.6154 19.6259 8.47334 19.2941 8.36923 18.9624C7.89538 17.4562 7.26099 15.3059 6.79688 13.7617" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M7.87791 6.03516L7.87305 9.7588" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg></span></a>
              </div>
              <div>
  <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted <?= (uri_string() == 'id-id/cek-region-mlbb') ? 'text-primary' : '' ?>" 
     href="<?= base_url('id-id/cek-region-mlbb') ?>" 
     style="outline: none;">
     
     <span>Cek Region MLBB</span>

     <span>
       <svg width="20" height="20" viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.5"
            stroke-linecap="round"
            stroke-linejoin="round">
         <circle cx="12" cy="12" r="10"></circle>
         <line x1="2" y1="12" x2="22" y2="12"></line>
         <path d="M12 2a15 15 0 0 1 0 20a15 15 0 0 1 0-20"></path>
       </svg>
     </span>

  </a>
</div>
              <div>
                <a href="<?= base_url('id-id/docs') ?>" class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" target="_blank" rel="noopener noreferrer" style="outline: none;"><span>Dokumentasi API</span><span><svg width="20" height="20" viewBox="0 0 25 24" fill="#fff" xmlns="http://www.w3.org/2000/svg">
                      <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                      <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                      <g id="SVGRepo_iconCarrier">
                        <rect width="24" height="24" fill="none"></rect>
                        <path d="M20,6H4A2,2,0,0,0,2,8v8a2,2,0,0,0,2,2H20a2,2,0,0,0,2-2V8A2,2,0,0,0,20,6ZM9.29,14.8,9,13.73H7.16L6.87,14.8H5.17L7,9.07H9.09L11,14.8Zm6.34-3.14a1.7,1.7,0,0,1-.36.64,1.82,1.82,0,0,1-.67.44,2.75,2.75,0,0,1-1,.17h-.44V14.8H11.6V9.09h2a2.43,2.43,0,0,1,1.62.47,1.67,1.67,0,0,1,.55,1.35A2.36,2.36,0,0,1,15.63,11.66Zm2.58,3.14H16.66V9.09h1.55ZM8.45,11.53l.24.93H7.48l.24-.93c0-.13.08-.28.12-.47s.09-.38.13-.57a4.63,4.63,0,0,0,.1-.48c0,.13.07.29.11.5l.15.58Zm5.59-1a.57.57,0,0,1,.16.43.75.75,0,0,1-.11.42.59.59,0,0,1-.27.22.9.9,0,0,1-.37.07h-.31V10.34h.4A.63.63,0,0,1,14,10.51Z" fill-rule="evenodd"></path>
                      </g>
                    </svg></span></a>
              </div>
            </div>
            <?php if ($userLogin): ?>
              <div class="space-y-2 border-b border-background p-4">
                <div><a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url('id-id/dashboard') ?>" style="outline: none;"><span>Dashboard</span><svg width="24" height="24" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="size-4">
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
                <div><a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="/id-id/dashboard/history" style="outline: none;"><span>Transaksi</span><svg width="24" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="size-4">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M16.5209 6.87109H8.47891C5.67599 6.87109 3.91895 8.8558 3.91895 11.6636V16.206C3.91895 19.0148 5.66724 20.9985 8.47891 20.9985H16.5199C19.3316 20.9985 21.0818 19.0148 21.0818 16.206V11.6636C21.0818 8.8558 19.3316 6.87109 16.5209 6.87109Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M9.38477 11.1445C9.45871 11.8684 9.79338 12.5173 10.275 13.0096C10.8509 13.5748 11.639 13.928 12.5019 13.928C14.116 13.928 15.443 12.7119 15.6191 11.1445" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M16.3702 6.87115C16.3702 4.7337 14.6375 3 12.4991 3C10.3616 3 8.62891 4.7337 8.62891 6.87115" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg></a></div>
                <div>
                  <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url('id-id/dashboard/reload/topup') ?>" style="outline: none;"><span><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?></span><span><img alt="Coin" loading="lazy" width="18" height="18" decoding="async" data-nimg="1" src="<?= base_url('/img/metode/' . ((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['gambar'] ?? 'default.png')) ?>" style="color: transparent;"></span></a>
                </div>
              </div>
              <div class="space-y-2 p-4">
                <a href="<?= base_url('id-id/logout') ?>" type="button" class="group flex w-full items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted">
                  <span>Keluar</span>
                  <svg width="18" height="18" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path opacity="0.4" d="M15.0775 7.87065V6.98816C15.0775 5.06457 13.5178 3.50391 11.5933 3.50391H6.98328C5.05969 3.50488 3.5 5.06457 3.5 6.98816V17.5119C3.5 19.4365 5.05969 20.9962 6.98328 20.9962H11.603C13.5217 20.9962 15.0765 19.4414 15.0775 17.5226V16.6314" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M21.5001 12.2487H10.1152M21.5001 12.2487L18.7314 9.49219M21.5001 12.2487L18.7314 15.0061" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg></a>
              </div>
            <?php else: ?>
              <div class="space-y-2 p-4">
                <div><a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url('id-id/sign-in') ?>" style="outline: none;"><span>Masuk</span><svg width="18" height="18" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M14.791 12.1207H2.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M11.8643 9.20471L14.7923 12.1207L11.8643 15.0367" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M7.25879 7.62988C7.58879 4.04988 8.92879 2.74988 14.2588 2.74988C21.3598 2.74988 21.3598 5.05988 21.3598 11.9999C21.3598 18.9399 21.3598 21.2499 14.2588 21.2499C8.92879 21.2499 7.58879 19.9499 7.25879 16.3699" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg></a></div>
                <div>
                  <a class="group flex items-center justify-between rounded-md px-4 py-2 font-medium text-foreground hover:bg-muted" href="<?= base_url('id-id/sign-up') ?>" style="outline: none;"><span>Daftar</span><svg width="18" height="18" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                      <title>Iconly/Two-tone/Add User</title>
                      <g id="Iconly/Two-tone/Add-User" stroke="none" stroke-width="1.5" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round">
                        <g id="Add-User" transform="translate(2.000000, 2.000000)" stroke="currentColor" stroke-width="1.5">
                          <path d="M7.8766,13.2062 C4.0326,13.2062 0.7496,13.7872 0.7496,16.1152 C0.7496,18.4432 4.0126,19.0452 7.8766,19.0452 C11.7216,19.0452 15.0036,18.4632 15.0036,16.1362 C15.0036,13.8092 11.7416,13.2062 7.8766,13.2062 Z" id="Stroke-1"></path>
                          <path d="M7.8766,9.8859 C10.3996,9.8859 12.4446,7.8409 12.4446,5.3179 C12.4446,2.7949 10.3996,0.7499 7.8766,0.7499 C5.3546,0.7499 3.30957019,2.7949 3.30957019,5.3179 C3.3006,7.8319 5.3306,9.8769 7.8456,9.8859 L7.8766,9.8859 Z" id="Stroke-3" opacity="0.400000006"></path>
                          <line x1="17.2037" y1="6.6691" x2="17.2037" y2="10.6791" id="Stroke-5"></line>
                          <line x1="19.2496" y1="8.674" x2="15.1596" y2="8.674" id="Stroke-7"></line>
                        </g>
                      </g>
                    </svg></a>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="content <?= esc($tema['class']) ?>">
  <div class="jsx-3478627577 __variable_368570 __variable_7fd41d __variable_bde904 font-sans antialiased">
    <?= $this->renderSection('content') ?>
  </div>
</div>

<!-- Wave Bangjeff Style -->
<div class="relative w-full overflow-hidden leading-none">

<!-- Smooth Wave Footer -->
<svg
viewBox="0 0 1440 390"
preserveAspectRatio="none"
class="w-full h-[120px] block -mb-[1px] print:hidden fill-secondary">

<path
d="M 0,400 C 0,400 0,200 0,200
C 40.34909359970402,243.0042668639783
80.69818719940804,286.0085337279566
135,268
C 189.30181280059196,249.9914662720434
257.5563448020718,170.97013195215192
311,159
C 364.4436551979282,147.02986804784808
403.07643359230485,202.11093846343573
452,207
C 500.92356640769515,211.88906153656427
560.137920828709,166.58611419410528
626,169
C 691.862079171291,171.41388580589472
764.3718830928599,221.54460476014305
826,248
C 887.6281169071401,274.45539523985695
938.3745467998519,277.2354667653225
985,246
C 1031.625453200148,214.7645332346775
1074.1299297077323,149.51352817856701
1122,137
C 1169.8700702922677,124.48647182143299
1223.1057343692194,164.71042052040943
1277,184
C 1330.8942656307806,203.28957947959057
1385.4471328153904,201.64478973979527
1440,200
L 1440,400 L 0,400 Z">
</path>

</svg>
</div>

<footer class="bg-secondary print:hidden" aria-labelledby="footer-heading">
  <h2 id="footer-heading" class="sr-only">Footer</h2>

  <div class="container py-12 pb-8">
    <div class="xl:grid xl:grid-cols-3 xl:gap-8">

      <div class="space-y-8">
        <img alt="Logo" width="500" height="500" class="h-16 w-auto"
          src="<?= base_url('/img/web/' . $web['web_icon']) ?>">

        <p class="text-sm leading-6 text-secondary-foreground">
          <?= $web['web_description'] ?>
        </p>

        <div class="space-y-5">
          <div class="text-sm font-semibold leading-6 uppercase tracking-wide text-primary mb-4">Butuh Bantuan?</div>

          <div class="space-y-3">
            <a href="https://wa.me/<?= $web['whatsapp_cs'] ?: $web['whatsapp_admin'] ?>"
              target="_blank"
              class="flex items-center gap-4 rounded-2xl border border-primary/40 bg-background/25 px-5 py-4 text-secondary-foreground transition hover:border-primary/70 hover:bg-background/40">
              <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#25D366]/15 text-[#25D366]">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="currentColor" class="h-7 w-7">
                  <path d="M19.11 17.21c-.27-.14-1.58-.78-1.83-.87-.24-.09-.42-.14-.6.14-.18.27-.69.87-.85 1.05-.16.18-.31.2-.58.07-.27-.14-1.12-.41-2.13-1.31-.79-.7-1.32-1.57-1.47-1.84-.16-.27-.02-.41.12-.54.12-.12.27-.31.4-.47.13-.16.18-.27.27-.45.09-.18.04-.34-.02-.47-.07-.14-.6-1.45-.82-1.98-.22-.53-.44-.46-.6-.47h-.51c-.18 0-.47.07-.72.34-.24.27-.94.92-.94 2.24s.96 2.59 1.09 2.77c.13.18 1.88 2.87 4.55 4.03.64.27 1.14.43 1.53.55.64.2 1.22.17 1.68.1.51-.08 1.58-.64 1.8-1.26.22-.62.22-1.15.16-1.26-.07-.11-.24-.18-.51-.31Z"></path>
                  <path d="M16.01 3.2C8.94 3.2 3.2 8.86 3.2 15.85c0 2.23.58 4.32 1.6 6.14L3 29l7.2-1.88a12.9 12.9 0 0 0 5.81 1.39c7.06 0 12.79-5.66 12.79-12.65C28.8 8.86 23.07 3.2 16.01 3.2Zm0 23.04c-1.86 0-3.68-.49-5.27-1.41l-.38-.22-4.27 1.12 1.14-4.13-.25-.42a10.3 10.3 0 0 1-1.58-5.33c0-5.71 4.78-10.36 10.66-10.36 5.87 0 10.65 4.65 10.65 10.36 0 5.71-4.78 10.39-10.65 10.39Z"></path>
                </svg>
              </span>
              <span class="text-sm font-semibold leading-6">Chat WhatsApp</span>
            </a>

            <a href="https://www.instagram.com/<?= $web['instagram'] ?>"
              target="_blank"
              class="flex items-center gap-4 rounded-2xl border border-primary/40 bg-background/25 px-5 py-4 text-secondary-foreground transition hover:border-primary/70 hover:bg-background/40">
              <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#E1306C]/15 text-[#E1306C]">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6">
                  <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5a4.25 4.25 0 0 0 4.25 4.25h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5Zm8.88 1.12a1.13 1.13 0 1 1 0 2.26 1.13 1.13 0 0 1 0-2.26ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.5A3.5 3.5 0 1 0 12 15.5 3.5 3.5 0 0 0 12 8.5Z"></path>
                </svg>
              </span>
              <span class="text-sm font-semibold leading-6">Chat Instagram</span>
            </a>
          </div>

          <div class="space-y-3 text-sm text-secondary-foreground my-4">
            <div class="flex items-start gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="mt-0.5 h-5 w-5 shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" />
              </svg>
              <span class="leading-6">Jam operasional : 09:00 - 00:00 WIB</span>
            </div>
            <div class="flex items-start gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="mt-0.5 h-5 w-5 shrink-0">
                <path d="M1.5 6.75A2.25 2.25 0 0 1 3.75 4.5h16.5a2.25 2.25 0 0 1 2.25 2.25v.38l-10.5 6.3-10.5-6.3v-.38Z"></path>
                <path d="M1.5 9.63v7.62A2.25 2.25 0 0 0 3.75 19.5h16.5a2.25 2.25 0 0 0 2.25-2.25V9.63l-9.92 5.95a1.13 1.13 0 0 1-1.16 0L1.5 9.63Z"></path>
              </svg>
              <a href="mailto:<?= $web['email'] ?>" target="_blank" class="leading-6 hover:text-primary"><?= $web['email'] ?></a>
            </div>
            <div class="flex items-start gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="mt-0.5 h-5 w-5 shrink-0">
                <path fill-rule="evenodd" d="M11.54 22.35a1.72 1.72 0 0 0 .92 0c4.56-1.54 7.79-5.84 7.79-10.7C20.25 6.04 16.45 2 12 2S3.75 6.04 3.75 11.65c0 4.86 3.23 9.16 7.79 10.7ZM12 8.5a3.15 3.15 0 1 0 0 6.3 3.15 3.15 0 0 0 0-6.3Z" clip-rule="evenodd"></path>
              </svg>
              <span class="leading-6"><?= $web['alamat_jalan'] ?: 'Alamat belum tersedia' ?></span>
            </div>
          </div>

          <div class="space-y-3 pt-2">
            <div class="text-sm font-semibold leading-6 uppercase tracking-wide text-primary">Jaminan Transaksi</div>
            <p class="text-sm leading-6 text-secondary-foreground">
              Garansi uang kembali 100% apabila layanan gagal terkirim karena kesalahan sistem.
            </p>
            <div class="flex items-center gap-3 text-sm font-semibold leading-6 text-[#2cff8f]">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m4.5 12.75 6 6 9-13.5" />
              </svg>
              <span>100% Legal &amp; Aman</span>
            </div>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-8 md:grid-cols-4 xl:col-span-2">

        <div>
          <h3 class="text-sm font-semibold leading-6 text-primary">Peta Situs</h3>
          <ul class="mt-6 space-y-4">

            <li>
              <a class="text-sm text-secondary-foreground hover:text-primary/75"
                href="<?= base_url() ?>">Beranda</a>
            </li>

            <li>
              <a class="text-sm text-secondary-foreground hover:text-primary/75"
                href="<?= base_url('id-id/sign-in') ?>">Masuk</a>
            </li>

            <li>
              <a class="text-sm text-secondary-foreground hover:text-primary/75"
                href="<?= base_url('id-id/invoices') ?>">Cek Transaksi</a>
            </li>

            <li>
              <a class="text-sm text-secondary-foreground hover:text-primary/75"
                href="<?= base_url('id-id/reviews') ?>">Ulasan</a>
            </li>

          </ul>
        </div>

        <div>
          <h3 class="text-sm font-semibold leading-6 text-primary">Kemitraan</h3>

          <ul class="mt-6 space-y-4">

            <li>
              <a class="text-sm text-secondary-foreground hover:text-primary/75"
                href="<?= base_url('id-id/reseller') ?>">Price List</a>
            </li>

            <li>
              <a class="text-sm text-secondary-foreground hover:text-primary/75"
                href="<?= base_url('id-id/docs') ?>">Dokumentasi API</a>
            </li>

          </ul>
        </div>

        <div>
          <h3 class="text-sm font-semibold leading-6 text-primary">Dukungan</h3>

          <ul class="mt-6 space-y-4">

            <li>
              <a href="https://wa.me/<?= $web['whatsapp_admin'] ?>"
                class="text-sm text-secondary-foreground hover:text-primary/75"
                target="_blank">Whatsapp</a>
            </li>

            <li>
              <a href="https://wa.me/<?= $web['whatsapp_cs'] ?>"
                class="text-sm text-secondary-foreground hover:text-primary/75"
                target="_blank">Whatsapp CS</a>
            </li>

            <li>
              <a href="mailto:<?= $web['email'] ?>"
                class="text-sm text-secondary-foreground hover:text-primary/75"
                target="_blank">Email</a>
            </li>

            <li>
              <a class="text-sm text-secondary-foreground hover:text-primary/75"
                href="<?= base_url('id-id/contact-us') ?>">Formulir Laporan</a>
            </li>

          </ul>
        </div>

        <div>
          <h3 class="text-sm font-semibold leading-6 text-primary">Legalitas</h3>

          <ul class="mt-6 space-y-4">

            <li>
              <a class="text-sm text-secondary-foreground hover:text-primary/75"
                href="<?= base_url('id-id/privacy-policy') ?>">
                Kebijakan Privasi
              </a>
            </li>

            <li>
              <a class="text-sm text-secondary-foreground hover:text-primary/75"
                href="<?= base_url('id-id/terms-and-condition') ?>">
                Syarat & Ketentuan
              </a>
            </li>

          </ul>
        </div>

      </div>
    </div>

    <div class="mt-16 flex items-center justify-between border-t border-background/50 pt-8 sm:mt-20 lg:mt-24">

      <p class="text-xs text-secondary-foreground">
        © <?= date('Y') ?> <?= $web['web_title'] ?>. All rights reserved.
      </p>

    </div>
  </div>
</footer>

<div class="floating-chat" id="floatingChat">
  <div class="floating-chat-panel" id="floatingChatPanel" aria-hidden="true">
    <div class="floating-chat-panel__head">
      <span class="floating-chat-panel__icon" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-circle-more h-6 w-6">
          <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
          <path d="M8 12h.01"></path>
          <path d="M12 12h.01"></path>
          <path d="M16 12h.01"></path>
        </svg>
      </span>
      <div class="min-w-0">
        <p class="text-sm font-semibold text-foreground">Butuh bantuan?</p>
        <p class="mt-1 text-xs leading-5 text-secondary-foreground">Pilih kanal chat yang paling nyaman.</p>
      </div>
    </div>

    <div class="floating-chat-panel__body">
      <a class="floating-chat-link" href="https://wa.me/<?= $web['whatsapp_cs'] ?: $web['whatsapp_admin'] ?>" target="_blank" rel="noopener noreferrer">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#25D366]/15 text-[#25D366]">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="currentColor" class="h-5 w-5">
            <path d="M19.11 17.21c-.27-.14-1.58-.78-1.83-.87-.24-.09-.42-.14-.6.14-.18.27-.69.87-.85 1.05-.16.18-.31.2-.58.07-.27-.14-1.12-.41-2.13-1.31-.79-.7-1.32-1.57-1.47-1.84-.16-.27-.02-.41.12-.54.12-.12.27-.31.4-.47.13-.16.18-.27.27-.45.09-.18.04-.34-.02-.47-.07-.14-.6-1.45-.82-1.98-.22-.53-.44-.46-.6-.47h-.51c-.18 0-.47.07-.72.34-.24.27-.94.92-.94 2.24s.96 2.59 1.09 2.77c.13.18 1.88 2.87 4.55 4.03.64.27 1.14.43 1.53.55.64.2 1.22.17 1.68.1.51-.08 1.58-.64 1.8-1.26.22-.62.22-1.15.16-1.26-.07-.11-.24-.18-.51-.31Z"></path>
            <path d="M16.01 3.2C8.94 3.2 3.2 8.86 3.2 15.85c0 2.23.58 4.32 1.6 6.14L3 29l7.2-1.88a12.9 12.9 0 0 0 5.81 1.39c7.06 0 12.79-5.66 12.79-12.65C28.8 8.86 23.07 3.2 16.01 3.2Zm0 23.04c-1.86 0-3.68-.49-5.27-1.41l-.38-.22-4.27 1.12 1.14-4.13-.25-.42a10.3 10.3 0 0 1-1.58-5.33c0-5.71 4.78-10.36 10.66-10.36 5.87 0 10.65 4.65 10.65 10.36 0 5.71-4.78 10.39-10.65 10.39Z"></path>
          </svg>
        </span>
        <span class="min-w-0">
          <span class="block text-sm font-semibold text-foreground">WhatsApp CS</span>
          <span class="block truncate text-xs text-secondary-foreground">Respon cepat untuk transaksi dan kendala.</span>
        </span>
      </a>

      <?php if (!empty($web['telegram'])): ?>
        <a class="floating-chat-link" href="https://t.me/<?= $web['telegram'] ?>" target="_blank" rel="noopener noreferrer">
          <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#229ED9]/15 text-[#229ED9]">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
              <path d="M21.94 4.16a1.25 1.25 0 0 0-1.39-.22L2.75 10.82c-1 .39-.97 1.82.05 2.16l4.52 1.51 1.73 5.38c.29.9 1.43 1.15 2.08.46l2.54-2.68 4.68 3.43c.82.6 1.99.13 2.18-.87l3.39-14.82c.1-.46-.06-.94-.41-1.23ZM8.14 13.33l9.47-5.77-7.73 7.37-.31 3.25-1.43-4.85Z"></path>
            </svg>
          </span>
          <span class="min-w-0">
            <span class="block text-sm font-semibold text-foreground">Telegram</span>
            <span class="block truncate text-xs text-secondary-foreground">Hubungi support lewat Telegram.</span>
          </span>
        </a>
      <?php endif; ?>

      <?php if (!empty($web['instagram'])): ?>
        <a class="floating-chat-link" href="https://www.instagram.com/<?= $web['instagram'] ?>" target="_blank" rel="noopener noreferrer">
          <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#E1306C]/15 text-[#E1306C]">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
              <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5a4.25 4.25 0 0 0 4.25 4.25h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.5A3.5 3.5 0 1 0 12 15.5 3.5 3.5 0 0 0 12 8.5Zm4.63-3.88a1.13 1.13 0 1 1 0 2.26 1.13 1.13 0 0 1 0-2.26Z"></path>
            </svg>
          </span>
          <span class="min-w-0">
            <span class="block text-sm font-semibold text-foreground">Instagram</span>
            <span class="block truncate text-xs text-secondary-foreground">Chat lewat DM Instagram.</span>
          </span>
        </a>
      <?php endif; ?>
    </div>
  </div>

  <button class="floating-chat-button" id="floatingChatButton" type="button" aria-label="Buka chat bantuan" aria-expanded="false" aria-controls="floatingChatPanel">
    <span class="floating-chat-button__open" aria-hidden="true">
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-circle-more h-10 w-10">
        <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>
        <path d="M8 12h.01"></path>
        <path d="M12 12h.01"></path>
        <path d="M16 12h.01"></path>
      </svg>
    </span>
    <span class="floating-chat-button__close" aria-hidden="true">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
        <path d="M6 6l12 12M18 6 6 18"></path>
      </svg>
    </span>
  </button>
</div>

  <script>
    (function() {
      const loadingBar = document.getElementById('pageLoadingBar');
      const loadingFill = document.getElementById('pageLoadingBarFill');
      let hideTimer = null;

      if (!loadingBar || !loadingFill) return;

      function startPageLoading() {
        clearTimeout(hideTimer);
        loadingBar.classList.add('is-active');
        loadingFill.style.transitionDuration = '0.2s';
        loadingFill.style.width = '0%';

        requestAnimationFrame(function() {
          loadingFill.style.transitionDuration = '0.65s';
          loadingFill.style.width = '34%';
        });

        setTimeout(function() {
          if (loadingBar.classList.contains('is-active')) {
            loadingFill.style.width = '68%';
          }
        }, 260);
      }

      function finishPageLoading() {
        loadingFill.style.transitionDuration = '0.28s';
        loadingFill.style.width = '100%';

        hideTimer = setTimeout(function() {
          loadingBar.classList.remove('is-active');
          loadingFill.style.transitionDuration = '0s';
          loadingFill.style.width = '0%';
        }, 340);
      }

      startPageLoading();
      window.addEventListener('load', finishPageLoading);

      document.addEventListener('click', function(event) {
        const link = event.target.closest('a[href]');

        if (!link) return;
        if (link.target === '_blank' || link.hasAttribute('download')) return;
        if (link.hasAttribute('data-bs-toggle') || link.hasAttribute('data-bs-dismiss')) return;

        const href = link.getAttribute('href') || '';
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

        const url = new URL(href, window.location.href);
        if (url.origin !== window.location.origin) return;
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return;

        startPageLoading();
      });

      window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
          finishPageLoading();
        }
      });
    })();
  </script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const lazyImages = document.querySelectorAll('.lazy-image');

      const lazyLoad = target => {
        const io = new IntersectionObserver((entries, observer) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              const img = entry.target;
              const src = img.getAttribute('data-src');

              img.setAttribute('src', src);
              img.classList.add('loaded');
              observer.disconnect();
            }
          });
        });

        io.observe(target);
      };

      lazyImages.forEach(lazyLoad);

      const searchInputDesktop = document.getElementById('searchInputDesktop');
      const searchInputMobile = document.getElementById('searchInputMobile');
      const searchResultsDesktop = document.getElementById('searchResultsDesktop');
      const searchResultsMobile = document.getElementById('searchResultsMobile');
      const containerSearchDesktop = document.getElementById('containerSearchDesktop');
      const containerSearchAndroid = document.getElementById('containerSearchAndroid');

      function handleSearch(keyword, searchResultsElement, containerSearch) {
        if (keyword === '') {
          searchResultsElement.innerHTML = '';
          containerSearch.style.display = 'none';
          return;
        }

        function highlightKeyword(text, keyword) {
          const regex = new RegExp(`(${keyword})`, 'ig');
          return text.replace(regex, '<span class="text-primary">$1</span>');
        }

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '<?= base_url('id-id/search-games') ?>', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function() {
          if (xhr.status === 200) {
            let data;
            try {
              data = JSON.parse(xhr.responseText);
            } catch (e) {
              console.error('Gagal parse JSON:', xhr.responseText);
              return;
            }

            searchResultsElement.innerHTML = '';

            if (data.results.length > 0) {
              data.results.forEach(function(result) {
                const imagePath = '<?= base_url('/img/games/') ?>' + result.gambar;
                const url = '<?= base_url('id-id/') ?>' + result.slug;

                const div = document.createElement('div');
                div.className = 'search-result';

                div.innerHTML = `
                            <a class="flex items-center gap-4 rounded-md" href="${url}" style="outline: none;">
                              <img alt="${result.nama}" loading="lazy" width="300" height="300" decoding="async" data-nimg="1" class="aspect-square w-16 rounded-2xl object-cover" sizes="100vw" src="${imagePath}" style="color: transparent;">
                              <div class="flex flex-col gap-[2px] text-secondary-foreground">
                                <p class="font-bold">${highlightKeyword(result.nama, keyword)}</p>
                                <p class="text-sm">${result.sub_nama}</p>
                              </div>
                            </a>
                        `;

                searchResultsElement.appendChild(div);
              });
              searchResultsElement.style.display = 'block';
              containerSearch.style.display = 'block';
            } else {
              searchResultsElement.innerHTML = '<div class="flex h-32 flex-col items-center justify-center gap-2 p-4 text-sm font-semibold"><p class="text-xl font-bold">Produk yang dicari tidak ditemukan</p><p>Pastikan nama produk yang dicari sudah benar</p></div>';
              searchResultsElement.style.display = 'block';
              containerSearch.style.display = 'block';
            }
          } else {
            console.error('Gagal fetch: status', xhr.status);
          }
        };

        xhr.onerror = function() {
          console.error('Request error!');
        };

        xhr.send('keyword=' + encodeURIComponent(keyword));
      }

      searchInputDesktop.addEventListener('input', function() {
        handleSearch(searchInputDesktop.value.trim(), searchResultsDesktop, containerSearchDesktop);
      });

      searchInputMobile.addEventListener('input', function() {
        handleSearch(searchInputMobile.value.trim(), searchResultsMobile, containerSearchAndroid);
      });

      document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-desktop')) {
          searchResultsDesktop.style.display = "none";
          containerSearchDesktop.style.display = "none";
        }
        if (!e.target.closest('.search-mobile')) {
          searchResultsMobile.style.display = "none";
          containerSearchAndroid.style.display = "none";
        }
      });
    })
  </script>
  <script>
    function toggleSearchContainer() {
      const searchContainer = document.getElementById('searchContainer');
      const toggleIcon = document.getElementById('toggleIcon');
      const searchInput = document.getElementById('searchInputMobile');

      if (!searchContainer || !toggleIcon) return;

      searchContainer.classList.toggle('hidden');

      if (searchContainer.classList.contains('hidden')) {
        toggleIcon.innerHTML = '<circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path>';
      } else {
        toggleIcon.innerHTML = '<path d="M18 6 6 18"></path><path d="m6 6 12 12"></path>';
        if (searchInput) {
          searchInput.focus();
        } else {
          console.warn('searchInputMobile tidak ditemukan di DOM!');
        }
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
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const floatingChat = document.getElementById('floatingChat');
      const floatingChatButton = document.getElementById('floatingChatButton');
      const floatingChatPanel = document.getElementById('floatingChatPanel');

      if (!floatingChat || !floatingChatButton || !floatingChatPanel) return;

      function setFloatingChatOpen(isOpen) {
        floatingChat.classList.toggle('is-open', isOpen);
        floatingChatButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        floatingChatPanel.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
      }

      floatingChatButton.addEventListener('click', function() {
        setFloatingChatOpen(!floatingChat.classList.contains('is-open'));
      });

      document.addEventListener('click', function(event) {
        if (!floatingChat.contains(event.target)) {
          setFloatingChatOpen(false);
        }
      });

      document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
          setFloatingChatOpen(false);
        }
      });
    });
  </script>
  
  <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/js/intlTelInput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/js/utils.js"></script>
</body>

</html>
