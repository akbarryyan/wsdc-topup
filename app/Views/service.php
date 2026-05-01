<html lang="id">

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

  <!-- NEW CSS -->
  <link rel="stylesheet" href="<?= base_url('/css/reseler.css') ?>">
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
  </style>
</head>

<body class="<?= esc($tema['class']) ?> text-foreground">
  <main class="relative">
    <header>
      <nav class="py-4 lg:py-8">
        <div class="container flex items-center justify-between">
          <div><a href="<?= base_url('id-id/reseller') ?>">
              <div class="relative aspect-square h-10 w-auto md:h-12"><img alt="<?= $web['web_title'] ?>" fetchpriority="high" decoding="async" data-nimg="fill" class="object-contain" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent" sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw" src="<?= base_url('/img/web/' . $web['web_icon']) ?>"></div>
            </a></div>
          <div class="flex items-center gap-x-2 sm:gap-x-4">
            <?php if ($userLogin): ?>
              <a class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-transparent bg-primary-500 text-white hover:bg-primary-400 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2 gap-x-2 pl-3 pr-4" href="<?= base_url('id-id/dashboard') ?>"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-5 stroke-2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"></path>
                </svg><span class="block sm:hidden">Dashboard</span><span class="hidden sm:block">Dashboard</span></a>
            <?php else: ?>
              <a class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-hitam-500 bg-hitam-800 text-white hover:border-hitam-400 hover:bg-hitam-500 focus:ring-2 focus:ring-hitam-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2" href="<?= base_url('id-id/sign-in') ?>">Masuk</a>
              <a class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-transparent bg-primary-500 text-white hover:bg-primary-400 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2 gap-x-2 pl-3 pr-4" href="<?= base_url('id-id/sign-up') ?>"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-5 stroke-2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"></path>
                </svg><span class="block sm:hidden">Daftar</span><span class="hidden sm:block">Daftar</span></a>
            <?php endif; ?>
          </div>
        </div>
      </nav>
    </header>
    <div class="container py-20 text-center lg:pb-48 lg:pt-32">
      <div class="mb-8 flex justify-center"></div>
      <h1 class="mx-auto max-w-4xl text-3xl font-bold leading-tight text-white md:text-5xl">Jadi Bagian dari
        <!-- --> <span class="bg-gradient-to-r from-primary-500 to-rose-500 bg-clip-text text-transparent">Reseller <?= $web['web_title'] ?></span>, Nikmati Harga Terbaik, dan Raih Keberhasilan Bersama!
      </h1>
      <p class="mx-auto mt-6 max-w-4xl text-base tracking-tight text-hitam-300 md:text-lg">Jalinlah kesuksesan dengan menjadi Reseller <?= $web['web_title'] ?>! Dapatkan harga terbaik dan raih keuntungan lebih tinggi. Ayo bergabung sekarang untuk pengalaman berbisnis yang menguntungkan!</p>
      <div class="mt-10 flex flex-col items-center justify-center gap-4 md:flex-row">
        <?php if ($userLogin): ?>
          <a class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-transparent bg-primary-500 text-white hover:bg-primary-400 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2 w-full gap-x-2 pl-3 pr-4 md:w-auto" href="<?= base_url('id-id/dashboard') ?>"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-5 stroke-2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"></path>
            </svg><span>Dashboard</span></a>
        <?php else: ?>
          <a class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-transparent bg-primary-500 text-white hover:bg-primary-400 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2 w-full gap-x-2 pl-3 pr-4 md:w-auto" href="<?= base_url('id-id/sign-up') ?>"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-5 stroke-2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"></path>
            </svg><span>Bergabung Sekarang!</span></a>
        <?php endif; ?>

        <a class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-hitam-500 bg-hitam-800 text-white hover:border-hitam-400 hover:bg-hitam-500 focus:ring-2 focus:ring-hitam-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2 w-full gap-x-2 pl-3 pr-4 md:w-auto" href="<?= base_url('id-id/contact-us') ?>" target="_blank" rel="noopener noreferrer"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-5 stroke-2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"></path>
          </svg><span>Hubungi Kami</span></a><button class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-hitam-500 bg-hitam-800 text-white hover:border-hitam-400 hover:bg-hitam-500 focus:ring-2 focus:ring-hitam-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2 w-full gap-x-2 pl-3 pr-4 md:w-auto" id="scrollPrice"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-5 stroke-2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
          </svg><span>Daftar Harga</span></button>
      </div>
    </div>
    <div></div>
    <main class="relative mt-24 space-y-24">
      <div class="bg-secondary py-24 sm:py-32">
        <div class="container">
          <div class="mx-auto max-w-4xl lg:text-center">
            <h2 class="text-base/7 font-semibold text-primary-500">Proses Pendaftaran</h2>
            <p class="mt-2 text-3xl font-bold tracking-tight text-white sm:text-4xl">Cukup Mendaftar dan Lakukan Top-up <?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?>!</p>
            <p class="mt-6 text-lg/8 text-hitam-300">Proses pendaftaran menjadi reseller <?= strtoupper($web['web_title']) ?> sangat mudah. Cukup mendaftar dan lakukan top-up <?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?> untuk mendapatkan level sesuai dengan total <?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?> kamu.</p>
          </div>
          <div class="mx-auto mt-12 grid max-w-2xl grid-cols-1 gap-8 overflow-hidden lg:mx-0 lg:max-w-none lg:grid-cols-4">
            <div>
              <div class="flex items-center text-sm/6 font-semibold text-primary-500"><svg viewBox="0 0 4 4" class="mr-4 size-1 flex-none" aria-hidden="true">
                  <circle cx="2" cy="2" r="2" fill="currentColor"></circle>
                </svg>Daftar<div class="absolute -ml-2 h-px w-screen -translate-x-full bg-primary-500 sm:-ml-4 lg:static lg:-mr-6 lg:ml-8 lg:w-auto lg:flex-auto lg:translate-x-0" aria-hidden="true"></div>
              </div>
              <p class="mt-6 text-lg/8 font-semibold tracking-tight text-white">Daftar Akun <?= strtoupper($web['web_title']) ?></p>
              <p class="mt-1 text-base/7 text-hitam-300">Daftar dengan mengisi form yang telah disediakan. Pastikan data yang kamu masukkan benar dan valid.</p>
            </div>
            <div>
              <div class="flex items-center text-sm/6 font-semibold text-primary-500"><svg viewBox="0 0 4 4" class="mr-4 size-1 flex-none" aria-hidden="true">
                  <circle cx="2" cy="2" r="2" fill="currentColor"></circle>
                </svg><?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?><div class="absolute -ml-2 h-px w-screen -translate-x-full bg-primary-500 sm:-ml-4 lg:static lg:-mr-6 lg:ml-8 lg:w-auto lg:flex-auto lg:translate-x-0" aria-hidden="true"></div>
              </div>
              <p class="mt-6 text-lg/8 font-semibold tracking-tight text-white">Top-up <?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?></p>
              <p class="mt-1 text-base/7 text-hitam-300">Top-up <?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?> untuk mendapatkan level sesuai dengan peraturan yang berlaku. Pastikan nominal transfer sesuai dengan yang tertera di form.</p>
            </div>
            <div>
              <div class="flex items-center text-sm/6 font-semibold text-primary-500"><svg viewBox="0 0 4 4" class="mr-4 size-1 flex-none" aria-hidden="true">
                  <circle cx="2" cy="2" r="2" fill="currentColor"></circle>
                </svg>Level (Otomatis)<div class="absolute -ml-2 h-px w-screen -translate-x-full bg-primary-500 sm:-ml-4 lg:static lg:-mr-6 lg:ml-8 lg:w-auto lg:flex-auto lg:translate-x-0" aria-hidden="true"></div>
              </div>
              <p class="mt-6 text-lg/8 font-semibold tracking-tight text-white">Otomatis Set Level</p>
              <p class="mt-1 text-base/7 text-hitam-300">Setelah top-up <?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?>, level kamu akan otomatis naik sesuai dengan nominal <?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?> mu.</p>
            </div>
            <div>
              <div class="flex items-center text-sm/6 font-semibold text-primary-500"><svg viewBox="0 0 4 4" class="mr-4 size-1 flex-none" aria-hidden="true">
                  <circle cx="2" cy="2" r="2" fill="currentColor"></circle>
                </svg>Selesai<div class="absolute -ml-2 h-px w-screen -translate-x-full bg-primary-500 sm:-ml-4 lg:static lg:-mr-6 lg:ml-8 lg:w-auto lg:flex-auto lg:translate-x-0" aria-hidden="true"></div>
              </div>
              <p class="mt-6 text-lg/8 font-semibold tracking-tight text-white">Mulai Berjualan</p>
              <p class="mt-1 text-base/7 text-hitam-300">Setelah top-up <?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?>, dan mendapatkan level, kamu dapat mulai berjualan produk <?= strtoupper($web['web_title']) ?>.</p>
            </div>
          </div>
        </div>
      </div>
      <section id="price-list">
        <div class="container">
          <div class="mx-auto mb-12 max-w-4xl lg:text-center">
            <h2 class="text-base/7 font-semibold text-primary-500">Daftar Produk <?= strtoupper($web['web_title']) ?></h2>
            <p class="mt-2 text-3xl font-bold tracking-tight text-white sm:text-4xl">Daftar Produk dan Harga Setiap Item</p>
            <p class="mt-6 text-lg/8 text-hitam-300">Berikut adalah daftar produk yang tersedia di <?= strtoupper($web['web_title']) ?>. Dapatkan harga terbaik dan raih keuntungan lebih tinggi dengan menjadi reseller <?= strtoupper($web['web_title']) ?>.</p>
          </div>
          <div class="pb-4">
            <h3 class="text-base/6 font-semibold text-white">Produk <span class="text-primary-500" id="hasil1"></span></h3>
            <p class="mt-2 max-w-4xl text-sm text-hitam-400">Berikut adalah daftar harga produk <strong id="hasil2"></strong> yang tersedia. Terdapat beberapa pilihan item yang dapat kamu pilih sesuai dengan kebutuhan kamu.</p>
          </div>
          <div class="grid grid-cols-1 gap-4 lg:grid-cols-4">
            <div>
              <div class="relative mt-1">
                <div class="relative w-full cursor-default overflow-hidden rounded-lg border border-hitam-500 bg-hitam-800 text-left shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-white/75 focus-visible:ring-offset-2 focus-visible:ring-offset-teal-300 sm:text-sm">

                  <input class="w-full border-none bg-hitam-800 py-2 pl-3 pr-10 text-sm leading-5 text-white focus:ring-0" value="" id="inputGame">

                  <button class="absolute inset-y-0 right-0 flex items-center pr-2" type="button" id="dropdownButton"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-5 text-gray-400">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15 12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
                    </svg></button>
                </div>
                <ul class="absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-md bg-hitam-800 py-1 text-base shadow-lg ring-1 ring-hitam-500 focus:outline-none sm:text-sm hidden" id="dropdownMenu">
                  <?php foreach ($games as $g) : ?>
<li 
  data-nama="<?= $g['nama'] ?>" 
  class="relative cursor-default select-none py-2 pl-10 pr-4 text-white hover:bg-primary-500">

  <span class="block truncate font-normal">
    <?= $g['nama'] ?>
  </span>

</li>
<?php endforeach; ?>
                </ul>
              </div>
            </div>
            <div class="flex items-center justify-end lg:col-start-4"><a href="<?= base_url('id-id/dashboard/reseller/download-produk') ?>" class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-hitam-500 bg-hitam-800 text-white hover:border-hitam-400 hover:bg-hitam-500 focus:ring-2 focus:ring-hitam-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2 gap-2 pl-3 pr-4"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-5 stroke-2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"></path>
                </svg><span>Download</span></a></div>
          </div>
        </div>
        <div class="my-5 overflow-hidden whitespace-nowrap border-t border-hitam-700">
          <div class="container">
            <table class="w-full text-left">
              <thead>
                <tr class="relative isolate text-sm/6 text-white">
                  <th class="hidden py-2 font-semibold md:table-cell">Kode</th>
                  <th class="min-w-36 py-2 font-semibold"><span>Item Produk</span>
                    <div class="absolute inset-y-0 right-full -z-10 w-screen border-b border-hitam-700 bg-hitam-800"></div>
                    <div class="absolute inset-y-0 left-0 -z-10 w-screen border-b border-hitam-700 bg-hitam-800"></div>
                  </th>
                  <th class="hidden py-2 font-semibold md:table-cell"><span>Wilayah</span></th>
                  <th class="hidden py-2 text-right font-semibold md:table-cell">Harga Normal</th>
                  <th class="hidden py-2 text-right font-semibold md:table-cell">Harga Basic</th>
                  <th class="hidden py-2 text-right font-semibold md:table-cell">Harga Gold</th>
                  <th class="hidden py-2 text-right font-semibold md:table-cell">Harga Platinum</th>
                  <th class="py-2 pr-4 text-right font-semibold md:hidden">Harga</th>
                  <th class="py-2 text-right font-semibold">Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="h-32 py-5 text-center" colspan="8">
                    <div class="text-sm/6 text-hitam-200">Tidak ada data, silahkan pilih produk terlebih dahulu.</div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="container flex flex-col gap-4 md:flex-row md:items-center md:justify-between hidden" id="containerNavigasi">
          <div class="text-center text-sm md:text-left text-white" id="paginationInfo"></div>
          <div class="flex justify-between lg:col-start-4 lg:justify-end gap-x-4">
            <div>
              <button class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-hitam-800 text-white hover:border-hitam-700 hover:bg-hitam-800 focus:ring-2 focus:ring-hitam-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2" id="prevPage">Sebelumnya</button>
            </div>
            <div>
              <button class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-hitam-800 text-white hover:border-hitam-700 hover:bg-hitam-800 focus:ring-2 focus:ring-hitam-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2" id="nextPage">Berikutnya</button>
            </div>
          </div>
        </div>
      </section>
      <div class="relative isolate overflow-hidden bg-secondary pb-16 pt-8 sm:pb-24 lg:pb-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
          <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 lg:max-w-none lg:grid-cols-2">
            <div class="max-w-xl lg:max-w-lg">
              <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Daftar Sekarang dan Nikmati Harga Terbaik!</h2>
              <p class="mt-4 text-lg leading-8 text-hitam-400"><?= $web['web_description'] ?></p>
              <?php if ($userLogin): ?>
                <div class="mt-6 flex max-w-md gap-x-4"><a class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-transparent bg-primary-500 text-white hover:bg-primary-400 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2 w-full gap-x-2 pl-3 pr-4 md:w-auto" href="<?= base_url('id-id/dashboard') ?>"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-5 stroke-2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"></path>
                    </svg><span>Dashboard</span></a></div>
              <?php else: ?>
                <div class="mt-6 flex max-w-md gap-x-4"><a class="inline-flex items-center justify-center rounded-lg border text-sm font-medium outline-none duration-200 ease-in-out disabled:pointer-events-none disabled:opacity-50 border-transparent bg-primary-500 text-white hover:bg-primary-400 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-hitam-700 px-4 py-2 w-full gap-x-2 pl-3 pr-4 md:w-auto" href="<?= base_url('id-id/sign-up') ?>"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-5 stroke-2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"></path>
                    </svg><span>Daftar Sekarang</span></a></div>
              <?php endif; ?>
            </div>
            <dl class="grid grid-cols-1 gap-x-8 gap-y-10 sm:grid-cols-2 lg:pt-2">
              <div class="flex flex-col items-start">
                <div class="rounded-md bg-white/5 p-2 ring-1 ring-white/10"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-6 text-white">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z"></path>
                  </svg></div>
                <dt class="mt-4 font-semibold text-white">Harga Terbaik</dt>
                <dd class="mt-2 leading-7 text-hitam-400">Semakin tinggi level akun mu, semakin murah harga produk yang kamu dapatkan.</dd>
              </div>
              <div class="flex flex-col items-start">
                <div class="rounded-md bg-white/5 p-2 ring-1 ring-white/10"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon" class="size-6 text-white">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"></path>
                  </svg></div>
                <dt class="mt-4 font-semibold text-white">Legal &amp; Terpercaya</dt>
                <dd class="mt-2 leading-7 text-hitam-400">100% legal dan terpercaya, kami telah melayani lebih dari ribuan transaksi perhari.</dd>
              </div>
            </dl>
          </div>
        </div>
      </div>
    </main>
    <footer class="bg-hitam-800">
      <div class="container flex items-center justify-between py-6">
        <div class="flex justify-center space-x-4 md:order-2"><a href="https://instagram.com/<?= $web['instagram'] ?>" target="_blank" rel="noreferrer" class="text-hitam-200 hover:text-hitam-300"><span class="sr-only">Instagram</span><svg fill="currentColor" viewBox="0 0 24 24" class="size-6" aria-hidden="true">
              <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd"></path>
            </svg></a></div>
        <div class="md:order-1">
          <p class="text-center text-xs leading-5 text-hitam-200">©
            <!-- -->2025
            <!-- --> CV. <?= strtoupper($web['web_title']) ?>. All rights reserved.
          </p>
        </div>
      </div>
    </footer>
  </main>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const inputGame = document.getElementById('inputGame');
      const dropdownMenu = document.getElementById('dropdownMenu');
      const dropdownItems = Array.from(dropdownMenu.querySelectorAll('li'));
      const prevBtn = document.getElementById('prevPage');
      const nextBtn = document.getElementById('nextPage');
      const paginationInfo = document.getElementById('paginationInfo');
      let currentPage = 1;
      let totalPages = 1;

      const originalOrder = dropdownItems.map(item => item);

      let currentIndex = -1;

      function updateActiveItem(index) {
        const visibleItems = dropdownMenu.querySelectorAll('li:not(.hidden)');
        visibleItems.forEach((item, i) => {
          item.classList.remove('bg-primary-500');
          if (i === index) {
            item.classList.add('bg-primary-500');
            item.scrollIntoView({
              block: "nearest"
            });
          }
        });
      }

      inputGame.addEventListener('keydown', function(e) {
        const visibleItems = dropdownMenu.querySelectorAll('li:not(.hidden)');
        if (visibleItems.length === 0) return;

        if (e.key === "ArrowDown") {
          e.preventDefault();
          currentIndex = (currentIndex + 1) % visibleItems.length;
          updateActiveItem(currentIndex);
        }

        if (e.key === "ArrowUp") {
          e.preventDefault();
          currentIndex = (currentIndex - 1 + visibleItems.length) % visibleItems.length;
          updateActiveItem(currentIndex);
        }

        if (e.key === "Enter") {
          e.preventDefault();
          if (currentIndex >= 0 && visibleItems[currentIndex]) {
            visibleItems[currentIndex].click();
          }
        }
      });

      document.getElementById('dropdownButton').addEventListener('click', function() {
  dropdownMenu.classList.toggle('hidden');

  if (!dropdownMenu.classList.contains('hidden')) {
    currentIndex = -1;
    inputGame.focus();

    dropdownMenu.innerHTML = '';
    originalOrder.forEach(item => dropdownMenu.appendChild(item));

    dropdownMenu.querySelectorAll('li').forEach(li => li.classList.remove('bg-primary-500'));

    const keyword = inputGame.value.toLowerCase();
    let matchedItem = null;

    dropdownItems.forEach(item => {
      const nama = item.getAttribute('data-nama').toLowerCase();
      if (nama === keyword) {
        matchedItem = item;
      }
    });

    if (matchedItem) {
      dropdownMenu.prepend(matchedItem);
      matchedItem.classList.add('bg-primary-500');
      currentIndex = 0;
    } else {
      const visibleItems = dropdownMenu.querySelectorAll('li:not(.hidden)');
      if (visibleItems.length > 0) {
        visibleItems[0].classList.add('bg-primary-500');
        currentIndex = 0;
      }
    }
  }
});

      dropdownItems.forEach((item, idx) => {
  item.addEventListener('click', () => {
    const nama = item.getAttribute('data-nama');
    const hasil1 = document.getElementById('hasil1');
    const hasil2 = document.getElementById('hasil2');

    inputGame.value = nama;
    dropdownMenu.classList.add('hidden');
    hasil1.textContent = nama;
    hasil2.textContent = nama;

    const visibleItems = dropdownMenu.querySelectorAll('li:not(.hidden)');
    visibleItems.forEach((el, i) => {
      if (el.getAttribute('data-nama') === nama) {
        currentIndex = i;
      }
    });

    loadMyService(nama);
  });
});

      document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('dropdownMenu');
        const input = document.getElementById('inputGame');
        const button = document.getElementById('dropdownButton');

        if (
          !dropdown.contains(event.target) &&
          event.target !== input &&
          event.target !== button &&
          !button.contains(event.target)
        ) {
          dropdown.classList.add('hidden');
        }
      });

      inputGame.addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        dropdownMenu.innerHTML = '';
        dropdownItems.forEach(item => dropdownMenu.appendChild(item));

        let found = false;
        let firstVisibleItem = null;
        let exactMatchItem = null;

        dropdownItems.forEach(item => {
  const nama = item.getAttribute('data-nama').toLowerCase();
  item.classList.remove('bg-primary-500', 'hidden');

  if (nama.includes(keyword)) {
    if (!firstVisibleItem) firstVisibleItem = item;
    found = true;

    if (nama === keyword) {
      exactMatchItem = item;
    }
  } else {
    item.classList.add('hidden');
  }
});

dropdownMenu.classList.remove('hidden');

if (!found) {
  dropdownMenu.innerHTML = `<li class="py-2 px-4 text-white text-center select-none">Tidak ditemukan</li>`;
} else {
  if (exactMatchItem) {
    dropdownMenu.prepend(exactMatchItem);
    exactMatchItem.classList.add('bg-primary-500');
  } else if (firstVisibleItem) {
    firstVisibleItem.classList.add('bg-primary-500');
  }
}
});

dropdownItems.forEach(item => {
  item.addEventListener('click', () => {
    const nama = item.getAttribute('data-nama');
    const hasil1 = document.getElementById('hasil1');
    const hasil2 = document.getElementById('hasil2');

    inputGame.value = nama;
    dropdownMenu.classList.add('hidden');
    hasil1.textContent = nama;
    hasil2.textContent = nama;

    loadMyService(nama);
  });
});

      function formatRupiah(angka) {
        let number_string = angka.toString(),
          split = number_string.split(','),
          sisa = split[0].length % 3,
          rupiah = split[0].substr(0, sisa),
          ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
          let separator = sisa ? '.' : '';
          rupiah += separator + ribuan.join('.');
        }

        return 'Rp ' + (split[1] !== undefined ? rupiah + ',' + split[1] : rupiah);
      }

      function loadMyService(nama, page = 1) {
  fetch("<?= base_url('id-id/getMyService'); ?>?nama=" + encodeURIComponent(nama) + "&page=" + page)
    .then(res => res.json())
    .then(response => {
      const data = response.produk;
      const tbody = document.querySelector('tbody');
      const containerNav = document.getElementById('containerNavigasi');

      if (!data || data.length === 0) {
        tbody.innerHTML = `<tr><td class="h-32 py-5 text-center" colspan="8">
            <div class="text-sm/6 text-hitam-200">Tidak ada data, silahkan pilih produk terlebih dahulu.</div></td></tr>`;
        containerNav.classList.add('hidden');
        return;
      }

            let rows = '';
            data.forEach(service => {
              rows += `
              <tr class="relative">
                <td class="relative hidden py-5 pr-6 md:table-cell">
                  <div class="text-sm/6 font-medium text-white">${service.kode_produk}</div>
                </td>
                <td class="flex flex-col items-start justify-end py-5">
                  <div class="text-sm/6 text-white">${service.nama}</div>
                  <div class="text-xs/6 text-white md:hidden">${service.kode_produk}</div>
                  <div class="flex items-center gap-2 text-xs/6 text-white md:hidden">
                    <div class="size-4"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <g fill-rule="evenodd" clip-path="url(#a)" clip-rule="evenodd">
                          <path fill="#2394E0" d="M12 0c6.627 0 12 5.373 12 12s-5.373 12-12 12S0 18.627 0 12 5.373 0 12 0"></path>
                          <path fill="#A1E367" d="M2.297 18.2A11.3 11.3 0 0 1 .75 14.638l2.113 1.02.012.63c0 .232-.394.725-.521.912zM15.295 1.27c4.027 1.337 7.049 4.882 7.63 9.199l-.38-.041c-.068.293-.13.299-.13.65 0 .31.39.518.39 1.172 0 .176-.412.525-.43.588l-.611-.717v.912l-.092-.004-.164-1.683-.342.107-.406-1.252-1.338 1.399-.016 1.023-.437.293-.465-2.625-.277.203-.63-.85-.939.028-.359-.412-.37.101-.724-.83-.14.096.449 1.148h.521v-.26h.26c.188.52.39.212.39.522 0 1.084-1.337 1.881-2.214 2.084.047.195.03.39.26.39.49 0 .246-.085.78-.13-.024 1.107-1.269 2.43-1.8 3.252l.238 1.697c.063.37-.765.758-1.046 1.174l.134.65-.38.155c-.067.668-.716 1.408-1.444 1.408h-.781c0-.914-.653-2.22-.653-2.867 0-.55.26-.623.26-1.303 0-.629-.65-1.53-.65-1.693V13.81h-.522c-.078-.291-.029-.391-.39-.391h-.131c-.569 0-.473.26-1.043.26H6.78c-.47 0-1.302-1.508-1.302-1.694v-1.562c0-.674.617-1.408 1.043-1.693v-.65l.586-.597.326-.054c.699 0 .615-.39 1.043-.39h1.172v.911l1.289.551.12-.557c.585.137.737.397 1.456.397h.26c.494 0 .521-.656.521-1.172l-1.043.104-.455-.989-.451.12c.082.353.125.206.125.505 0 .176-.145.196-.262.26l-.451-1.145-.97-.693-.13.127.827.87c-.11.312-.123 1.212-.579.581l.426-.205L9.27 5.592l-.637.248-.629.601c-.066.485-.197.729-.705.729-.338 0-.135-.088-.652-.13V5.735h1.171l-.38-.867-.141.086v-.262l1.904-.877c-.035-.273-.08-.126-.08-.425 0-.018.127-.258.131-.262l.492.307-.117-.56-.76.155-.14-.681c.601-.317 1.927-1.434 2.35-1.434h.39c.412 0 1.514.406 1.693.65l-1.045-.105.776.639.074-.274.578-.158.008-.361h.262v.39z"></path>
                        </g>
                        <defs>
                          <clipPath id="a">
                            <path fill="#fff" d="M0 0h24v24H0z"></path>
                          </clipPath>
                        </defs>
                      </svg></div>
                    <div>Global</div>
                  </div>
                  <div class="absolute bottom-0 right-full h-px w-screen bg-hitam-800"></div>
                  <div class="absolute bottom-0 left-0 h-px w-screen bg-hitam-800"></div>
                </td>
                <td class="hidden py-5 md:table-cell">
                  <div class="flex items-center gap-4 text-sm/6 text-white">
                    <div class="size-8"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <g fill-rule="evenodd" clip-path="url(#a)" clip-rule="evenodd">
                          <path fill="#2394E0" d="M12 0c6.627 0 12 5.373 12 12s-5.373 12-12 12S0 18.627 0 12 5.373 0 12 0"></path>
                          <path fill="#A1E367" d="M2.297 18.2A11.3 11.3 0 0 1 .75 14.638l2.113 1.02.012.63c0 .232-.394.725-.521.912zM15.295 1.27c4.027 1.337 7.049 4.882 7.63 9.199l-.38-.041c-.068.293-.13.299-.13.65 0 .31.39.518.39 1.172 0 .176-.412.525-.43.588l-.611-.717v.912l-.092-.004-.164-1.683-.342.107-.406-1.252-1.338 1.399-.016 1.023-.437.293-.465-2.625-.277.203-.63-.85-.939.028-.359-.412-.37.101-.724-.83-.14.096.449 1.148h.521v-.26h.26c.188.52.39.212.39.522 0 1.084-1.337 1.881-2.214 2.084.047.195.03.39.26.39.49 0 .246-.085.78-.13-.024 1.107-1.269 2.43-1.8 3.252l.238 1.697c.063.37-.765.758-1.046 1.174l.134.65-.38.155c-.067.668-.716 1.408-1.444 1.408h-.781c0-.914-.653-2.22-.653-2.867 0-.55.26-.623.26-1.303 0-.629-.65-1.53-.65-1.693V13.81h-.522c-.078-.291-.029-.391-.39-.391h-.131c-.569 0-.473.26-1.043.26H6.78c-.47 0-1.302-1.508-1.302-1.694v-1.562c0-.674.617-1.408 1.043-1.693v-.65l.586-.597.326-.054c.699 0 .615-.39 1.043-.39h1.172v.911l1.289.551.12-.557c.585.137.737.397 1.456.397h.26c.494 0 .521-.656.521-1.172l-1.043.104-.455-.989-.451.12c.082.353.125.206.125.505 0 .176-.145.196-.262.26l-.451-1.145-.97-.693-.13.127.827.87c-.11.312-.123 1.212-.579.581l.426-.205L9.27 5.592l-.637.248-.629.601c-.066.485-.197.729-.705.729-.338 0-.135-.088-.652-.13V5.735h1.171l-.38-.867-.141.086v-.262l1.904-.877c-.035-.273-.08-.126-.08-.425 0-.018.127-.258.131-.262l.492.307-.117-.56-.76.155-.14-.681c.601-.317 1.927-1.434 2.35-1.434h.39c.412 0 1.514.406 1.693.65l-1.045-.105.776.639.074-.274.578-.158.008-.361h.262v.39z"></path>
                        </g>
                        <defs>
                          <clipPath id="a">
                            <path fill="#fff" d="M0 0h24v24H0z"></path>
                          </clipPath>
                        </defs>
                      </svg></div>
                    <div>Global</div>
                  </div>
                </td>
                <td class="hidden py-5 md:table-cell">
                  <div class="text-right text-sm/6 text-white">${formatRupiah(service.harga_jual)}</div>
                </td>
                <td class="hidden py-5 md:table-cell">
                  <div class="text-right text-sm/6 text-white">${formatRupiah(service.harga_basic)}</div>
                </td>
                <td class="hidden py-5 md:table-cell">
                  <div class="text-right text-sm/6 text-white">${formatRupiah(service.harga_gold)}</div>
                </td>
                <td class="hidden py-5 md:table-cell">
                  <div class="text-right text-sm/6 text-white">${formatRupiah(service.harga_platinum)}</div>
                </td>
                <td class="py-5 pr-4 md:hidden">
                  <div class="space-x-1 text-right text-xs/5 text-white"><span>${formatRupiah(service.harga_jual)}</span><span class="text-white/30">|</span><span class="text-white">Normal</span></div>
                  <div class="space-x-1 text-right text-xs/5 text-white"><span>${formatRupiah(service.harga_basic)}</span><span class="text-white/30">|</span><span class="text-green-400">Basic</span></div>
                  <div class="space-x-1 text-right text-xs/5 text-white"><span>${formatRupiah(service.harga_gold)}</span><span class="text-white/30">|</span><span class="text-primary-500">Gold</span></div>
                  <div class="space-x-1 text-right text-xs/5 text-white"><span>${formatRupiah(service.harga_platinum)}</span><span class="text-white/30">|</span><span class="text-gray-400">Platinum</span></div>
                </td>
                <td class="flex items-start justify-end py-5"><span class="inline-flex items-center rounded-md bg-green-500/10 px-2 py-1 text-xs font-medium text-green-400 ring-1 ring-inset ring-green-500/20">${typeof service.status === 'object' ? (service.status.name || 'Unavailable') : (service.status === 'aktif' ? 'Tersedia' : service.status)}</span></td>
              </tr>`;
            });

            tbody.innerHTML = rows;

            currentPage = parseInt(response.current_page);
            totalPages = parseInt(response.total_pages);

            const limit = 10;
            const start = (currentPage - 1) * limit + 1;
            const end = Math.min(currentPage * limit, response.total_produk);

            paginationInfo.textContent = `Menampilkan ${start} sampai ${end} dari ${response.total_produk} hasil`;
            prevBtn.classList.toggle('hidden', currentPage <= 1);
            nextBtn.classList.toggle('hidden', currentPage >= totalPages);
            containerNav.classList.remove('hidden');
          })
          .catch(err => {
            console.error('Error:', err);
          });
      }

      prevBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (currentPage > 1) {
          loadMyService(inputGame.value, currentPage - 1);
        }
      });

      nextBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (currentPage < totalPages) {
          loadMyService(inputGame.value, currentPage + 1);
        }
      });

      if (inputGame.value) {
        loadMyService(inputGame.value);
      }
    });

    document.getElementById('scrollPrice').addEventListener('click', function() {
      const target = document.getElementById('price-list');
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth'
        });
      }
    });
  </script>
</body>

</html>
