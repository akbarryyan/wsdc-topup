<html lang="en">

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
  <link rel="stylesheet" href="<?= base_url('/css/berita.css') ?>">
  <link rel="stylesheet" href="<?= base_url('/css/berita-2.css') ?>">
  <link rel="stylesheet" href="<?= base_url('/css/offcanvas.css') ?>">
  <link rel="stylesheet" href="<?= base_url('/css/swiper.css') ?>">
  <link rel="stylesheet" href="<?= base_url('/css/toastr.css') ?>">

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

<body class="__variable_6b8127 __variable_ad50fd bg-white font-plusJakartaSans text-black antialiased" style="overflow: auto;">

  <div class="fixed top-0 z-40 -ml-8 bg-background pl-8" style="width:calc(100% + 32px)">
    <div class="max-w-8xl container relative mx-auto px-4 py-4 md:px-8">
      <div class="flex items-center justify-between">
        <div class="items-center gap-4 md:flex md:gap-8 flex" id="containerImg">
          <div class="flex h-full items-center"><a href="<?= base_url('id-id/articles') ?>"><img alt="<?= $web['web_title'] ?> News" loading="lazy" width="480" height="480" decoding="async" data-nimg="1" class="h-10 w-auto object-contain" style="color:transparent" src="<?= base_url('/img/web/' . $web['web_logo']) ?>"></a></div>
          <div>
            <div class="hidden xl:block">
              <div class="flex w-full items-center"><a class="group px-4 py-2" href="<?= base_url('id-id/articles') ?>">
                  <div class="relative">
                    <div class="flex items-center gap-2"><span class="text-secondary-foreground font-outfit text-base tracking-wide group-hover:text-primary">Beranda</span></div>
                  </div>
                </a><button id="gamesButton" class="relative px-4 py-2">
                  <div class="relative">
                    <div class="flex items-center gap-2">
                      <span class="font-outfit text-base tracking-wide text-secondary-foreground">Games</span>
                      <div class="flex h-5 w-5 items-center justify-center rounded-full bg-card/50">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down h-3 w-3 text-card-foreground">
                          <path d="m6 9 6 6 6-6"></path>
                        </svg>
                      </div>
                    </div>
                  </div>
                  <div id="gamesMenu" class="hidden absolute left-0 pt-4 z-50">
                    <div class="w-[240px] overflow-hidden rounded-lg bg-card">
                      <div class="flex flex-col">
                        <?php
                        $gamesList = ['free fire', 'mobile legends', 'pubg mobile', 'genshin impact', 'valorant'];
                        $totalGames = count($gamesList);
                        foreach ($gamesList as $index => $game) :
                          $tag = str_replace(' ', '', $game);
                        ?>
                          <a class="group px-4 py-2 text-start hover:bg-primary bg-card" href="<?= base_url('id-id/articles') ?>?tag=<?= urlencode($tag) ?>">
                            <span class="text-start transition-none text-card-foreground group-hover:text-primary-foreground"><?= esc($game) ?></span>
                          </a>
                          <?php if ($index < $totalGames - 1) : ?>
                            <div data-orientation="horizontal" role="none" class="shrink-0 h-[1px] w-full bg-card-foreground/25"></div>
                          <?php endif; ?>
                        <?php endforeach; ?>
                      </div>
                    </div>
                  </div>
                </button>

                <script>
                  const button = document.getElementById('gamesButton');
                  const menu = document.getElementById('gamesMenu');

                  button.addEventListener('click', () => {
                    menu.classList.toggle('hidden');
                  });

                  document.addEventListener('click', (e) => {
                    if (!button.contains(e.target) && !menu.contains(e.target)) {
                      menu.classList.add('hidden');
                    }
                  });
                </script>

              </div>
            </div>
          </div>
        </div>
        <div class="md:w-auto w-auto" id="containerSearch1">
          <div class="flex items-center gap-2 xl:gap-4 w-auto" id="containerSearch2">
            <div class="relative md:w-auto w-auto" id="containerSearch3">
              <div class="relative md:w-auto w-auto" id="containerSearch4">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search absolute top-1/2 h-4 w-4 -translate-y-1/2 text-secondary-foreground md:left-3 left-[18px]" id="containerSearchSvg">
                  <circle cx="11" cy="11" r="8"></circle>
                  <path d="m21 21-4.3-4.3"></path>
                </svg><input class="flex h-10 rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-primary file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus:border-input focus:outline-none focus:ring-2 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-50 pl-10 text-foreground w-8 md:w-48" placeholder="Cari Artikel" id="searchInput" onkeyup="searchArticles()">
              </div>
              <div class="fixed top-[72px] min-h-screen w-full bg-background/72 transition-none hidden" id="contentSearch" style="left: 100vh;">
                <div class="flex justify-end p-4 md:px-8">
                  <div class="w-full overflow-y-auto rounded-2xl bg-secondary p-4 shadow md:w-[560px]">
                    <div class="flex flex-col gap-1" id="articlesContainer">
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <a target="_blank" class="items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2 gap-2 md:flex flex" type="button" href="<?= base_url('id-id?utm_source=articles') ?>" id="topupSekarang"><img alt="https://www.bangjeff.com" loading="lazy" width="480" height="480" decoding="async" data-nimg="1" class="h-5 w-5 object-contain" style="color:transparent" src="https://news.bangjeff.com/_next/image?url=%2F_next%2Fstatic%2Fmedia%2Ffire.3dc720a7.gif&w=1080&q=75">Top Up <span class="hidden md:inline">Sekarang</span></a><button class="items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 flex w-12 xl:hidden" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu" id="offcanvasMenuButton">
              <svg id="svgClose" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu h-4 w-4 text-secondary-foreground">
                <line x1="4" x2="20" y1="12" y2="12"></line>
                <line x1="4" x2="20" y1="6" y2="6"></line>
                <line x1="4" x2="20" y1="18" y2="18"></line>
              </svg></button>
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenu">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasBottomLabel">Offcanvas bottom</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body small">
        <div class="fixed inset-0 z-40 min-h-dvh w-full bg-primary" style="will-change: auto; transform: none;">
          <div class="container px-4 pb-16 pt-4">
            <div class="grid grid-cols-12">
              <div class="col-span-6">
                <div class="flex h-full items-center"><a href="/"><img alt="<?= $web['web_title'] ?> News" loading="lazy" width="480" height="480" decoding="async" data-nimg="1" class="h-10 w-auto object-contain" src="<?= base_url('/img/web/' . $web['web_logo']) ?>" style="color: transparent;"></a></div>
              </div>
              <div class="col-span-6">
                <div class="flex justify-end"><button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:text-accent-foreground h-10 px-4 py-2 hover:bg-transparent" type="button" data-bs-dismiss="offcanvas" aria-label="Close"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x h-6 w-6 text-primary-foreground">
                      <path d="M18 6 6 18"></path>
                      <path d="m6 6 12 12"></path>
                    </svg></button></div>
              </div>
              <div class="col-span-12">
                <div class="py-16">
                  <ul class="flex flex-col gap-4 px-8 py-8">
                    <li style="will-change: auto; transform: none;">
                      <div class="flex justify-center"><a class="py-2" href="<?= base_url('id-id/articles') ?>">
                          <div class="relative">
                            <div class="flex items-center gap-2"><span class="text-primary-foreground/50 font-outfit text-lg tracking-wide hover:text-primary-foreground">Beranda</span></div>
                          </div>
                        </a></div>
                    </li>
                    <li style="will-change: auto; transform: none;">
                      <div class="flex justify-center">
                        <div class="flex cursor-pointer flex-col items-center py-2">
                          <div class="relative">
                            <button class="-mr-6 flex items-center gap-2" type="button" onclick="toggleElementGame()"><span class="text-primary-foreground/50 font-outfit text-lg tracking-wide hover:text-primary-foreground">Games</span>
                              <div class="flex h-5 w-5 items-center justify-center rounded-full bg-primary-foreground/25"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transform h-3 w-3 text-muted-foreground" id="toggleIconGame">
                                  <path d="m6 9 6 6 6-6"></path>
                                </svg></div>
                            </button>
                          </div>
                          <div class="mt-6 transition-opacity duration-200 hidden" style="opacity: 1; will-change: opacity;" id="menuGame">
                            <div class="flex flex-col items-center gap-2">
                              <?php
                              function generateMeteorSpans(array $games = [])
                              {
                                foreach ($games as $game) {
                                  $tag = str_replace(' ', '', $game);
                                  echo '<a href="' . base_url('id-id/articles') . '?tag=' . urlencode($tag) . '">';
                                  echo '<span class="text-primary-foreground/50 font-outfit text-lg tracking-wide hover:text-primary-foreground">';
                                  echo esc($game);
                                  echo '</span></a> ';
                                }
                              }

                              // Contoh penggunaan:
                              $gamesList = ['free fire', 'mobile legends', 'pubg mobile', 'genshin impact', 'valorant'];
                              generateMeteorSpans($gamesList);
                              ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    const buttonContainer = document.getElementById('containerSearch4');
    const containerImg = document.getElementById('containerImg');
    const containerSearch1 = document.getElementById('containerSearch1');
    const containerSearch2 = document.getElementById('containerSearch2');
    const containerSearch3 = document.getElementById('containerSearch3');
    const containerSearchSvg = document.getElementById('containerSearchSvg');
    const searchInput = document.getElementById('searchInput');
    const contentSearch = document.getElementById('contentSearch');
    const topupSekarang = document.getElementById('topupSekarang');
    const svgClose = document.getElementById('svgClose');
    const offcanvasMenuButton = document.getElementById('offcanvasMenuButton');

    const searchContainer = document.getElementById('searchWrapper') || buttonContainer.parentElement;

    buttonContainer.addEventListener('click', () => {
      containerImg.classList.remove('flex');
      containerSearch1.classList.remove('w-auto');
      containerSearch2.classList.remove('w-auto');
      containerSearch3.classList.remove('w-auto');
      buttonContainer.classList.remove('w-auto');
      containerSearchSvg.classList.remove('left-[18px]');
      searchInput.classList.remove('w-8', 'md:w-48');
      contentSearch.classList.remove('hidden');
      contentSearch.classList.remove('transition-none');
      contentSearch.style.left = '0';

      containerImg.classList.add('hidden');
      containerSearch1.classList.add('w-full');
      containerSearch2.classList.add('w-full');
      containerSearch3.classList.add('w-full');
      buttonContainer.classList.add('w-full');
      containerSearchSvg.classList.add('left-[12px]');
      searchInput.classList.add('w-full', 'md:w-64');
      contentSearch.classList.add('transition-all');
      topupSekarang.classList.add('hidden');

      searchInput.focus();
      svgClose.innerHTML = '<path d="M18 6 6 18"></path><path d="m6 6 12 12"></path>';

      offcanvasMenuButton.removeAttribute('data-bs-toggle');
      offcanvasMenuButton.removeAttribute('data-bs-target');
    });

    document.addEventListener('click', function(event) {
      if (!searchContainer.contains(event.target)) {
        containerImg.classList.remove('hidden');
        containerSearch1.classList.remove('w-full');
        containerSearch2.classList.remove('w-full');
        containerSearch3.classList.remove('w-full');
        buttonContainer.classList.remove('w-full');
        containerSearchSvg.classList.remove('left-[12px]');
        searchInput.classList.remove('w-full', 'md:w-64');
        contentSearch.classList.remove('transition-all');
        contentSearch.style.left = '-100%';

        containerImg.classList.add('flex');
        containerSearch1.classList.add('w-auto');
        containerSearch2.classList.add('w-auto');
        containerSearch3.classList.add('w-auto');
        buttonContainer.classList.add('w-auto');
        containerSearchSvg.classList.add('left-[18px]');
        searchInput.classList.add('w-8', 'md:w-48');
        contentSearch.classList.add('transition-none');
        contentSearch.classList.add('hidden');
        topupSekarang.classList.remove('hidden');
        svgClose.innerHTML = '<line x1="4" x2="20" y1="12" y2="12"></line><line x1="4" x2="20" y1="6" y2="6"></line><line x1="4" x2="20" y1="18" y2="18"></line>';

        offcanvasMenuButton.setAttribute('data-bs-toggle', 'offcanvas');
        offcanvasMenuButton.setAttribute('data-bs-target', '#offcanvasMenu');
      }
    });

    function loadInitialArticles() {
      $.ajax({
        url: '<?= base_url('id-id/articles/search') ?>',
        method: 'GET',
        success: function(response) {
          $('#articlesContainer').html(response);
        },
        error: function() {
          alert("Terjadi kesalahan dalam memuat artikel.");
        }
      });
    }

    function searchArticles() {
      var query = $('#searchInput').val();

      $.ajax({
        url: '<?= base_url('id-id/articles/search') ?>',
        method: 'GET',
        data: {
          query: query
        },
        success: function(response) {
          $('#articlesContainer').html(response);
        },
        error: function() {
          alert("Terjadi kesalahan dalam pencarian.");
        }
      });
    }

    $(document).ready(function() {
      loadInitialArticles();

      $('#searchInput').on('input', function() {
        searchArticles();
      });
    });
  </script>



  <div class="content">
    <?= $this->renderSection('content') ?>
  </div>

  <footer class="w-full bg-secondary">
    <div class="max-w-8xl container mx-auto px-4 py-8 md:px-8 md:pb-16 md:pt-8">
      <div class="mb-8 flex flex-wrap items-center justify-between md:mb-16">
        <div class="mb-8 md:mb-16">
          <div class="mb-4"><img alt="<?= $web['web_title'] ?>" loading="lazy" width="480" height="480" decoding="async" data-nimg="1" class="h-16 w-auto object-contain" style="color:transparent" src="<?= base_url('/img/web/' . $web['web_icon']) ?>"></div>
          <p class="max-w-[320px] font-outfit text-sm text-secondary-foreground md:text-base"><?= $web['web_description'] ?></p>
        </div>
        <div class="flex flex-wrap gap-8 md:gap-16">
          <div>
            <p class="mb-4 font-outfit text-sm font-semibold tracking-wider text-primary md:text-base">Peta Situs</p>
            <div class="flex flex-col gap-2"><a class="group" href="<?= base_url('id-id/articles') ?>"><span class="font-outfit text-sm tracking-wider text-secondary-foreground md:text-base group-hover:opacity-50">Beranda</span></a></div>
          </div>
          <div>
            <p class="mb-4 font-outfit text-sm font-semibold tracking-wider text-primary md:text-base">Dukungan</p>
            <div class="flex flex-col gap-2"><a class="group" href="https://wa.me/<?= $web['whatsapp_cs'] ?>"><span class="font-outfit text-sm tracking-wider text-secondary-foreground md:text-base group-hover:opacity-50">WhatsApp CS</span></a></div>
          </div>
          <div>
            <p class="mb-4 font-outfit text-sm font-semibold tracking-wider text-primary md:text-base">Legalitas</p>
            <div class="flex flex-col gap-2"><a class="group" href="<?= base_url('id-id/privacy-policy') ?>"><span class="font-outfit text-sm tracking-wider text-secondary-foreground md:text-base group-hover:opacity-50">Kebijakan Pribadi</span></a><a class="group" href="<?= base_url('id-id/terms-and-condition') ?>"><span class="font-outfit text-sm tracking-wider text-secondary-foreground md:text-base group-hover:opacity-50">Syarat &amp; Ketentuan</span></a></div>
          </div>
        </div>
      </div>
      <div>
        <div class="pb-6 pt-2">
          <div class="flex flex-wrap items-center justify-center gap-8"><a href="mailto:<?= $web['email'] ?>">
              <div class="flex items-center gap-2 hover:translate-y-2"><span class="font-outfit text-sm text-secondary-foreground md:text-base">Email</span></div>
            </a><a href="https://www.instagram.com/<?= $web['instagram'] ?>">
              <div class="flex items-center gap-2 hover:translate-y-2"><span class="font-outfit text-sm text-secondary-foreground md:text-base">Instagram</span></div>
            </a></div>
        </div>
        <div class="border-t border-foreground/50"></div>
        <div class="pb-2 pt-4">
          <div class="flex items-center justify-center">
            <p class="font-outfit text-sm text-secondary-foreground md:text-base">©
              <!-- -->2025
              <!-- -->
              <!-- --><?= $web['web_title'] ?>
              <!-- -->. All rights reserved.
            </p>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script>
    function toggleElementGame() {
      const containProfil = document.getElementById("menuGame");
      const icon = document.getElementById("toggleIconGame");

      const isHidden = containProfil.classList.contains("hidden");

      if (isHidden) {
        containProfil.classList.remove("hidden");
        icon.classList.add("rotate-180");
      } else {
        containProfil.classList.add("hidden");
        icon.classList.remove("rotate-180");
      }
    }
  </script>

</body>

</html>
