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
  <link rel="icon" type="image/x-icon" href="<?= base_url(); ?>/img/web/<?= $web['web_icon'] ?>">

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
  </style>
</head>

<body class="bg-background bg-gradient-theme text-foreground">
  <main class="relative">
    <div class="relative flex min-h-dvh flex-col items-center justify-center overflow-hidden bg-primary/80 text-primary-foreground md:flex-row"><svg width="1024" height="244" viewBox="0 0 1024 244" fill="none" xmlns="http://www.w3.org/2000/svg" class="absolute right-0 top-0 text-primary">
        <path d="M61.5 65C33.1 55.4 8.66667 17.6667 0 0H1024V244C970.833 196.667 847.1 97 777.5 77C690.5 52 97 77 61.5 65Z" fill="currentColor"></path>
      </svg><svg width="1024" height="244" viewBox="0 0 1024 244" fill="none" xmlns="http://www.w3.org/2000/svg" class="absolute bottom-0 left-0 text-primary">
        <path d="M962.5 179C990.9 188.6 1015.33 226.333 1024 244H0V0C53.1667 47.3333 176.9 147 246.5 167C333.5 192 927 167 962.5 179Z" fill="currentColor"></path>
      </svg><img alt="" loading="lazy" width="765" height="765" decoding="async" data-nimg="1" class="size-56 md:size-96" style="color:transparent" src="https://www.bangjeff.com/_next/image?url=%2F_next%2Fstatic%2Fmedia%2Fnotfound-image.9054fd48.png&w=1920&q=75">
      <div class="relative z-20 flex flex-col items-center justify-center gap-3 px-4 text-center md:items-start md:text-left ">
        <h1 class="text-2xl/7 font-bold md:text-4xl/8">This page does not exist</h1>
        <p class="order-first text-base/6 font-semibold">404</p>
        <p class="text-base/6 font-semibold">Sorry, we couldn’t find the page you’re looking for.</p>
        <div class="flex gap-2 pt-2"><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80 h-9 px-4 py-2" type="button" style="outline:none" href="<?= base_url(); ?>">Go back home</a></div>
      </div>
    </div>
  </main>
</body>

</html>
