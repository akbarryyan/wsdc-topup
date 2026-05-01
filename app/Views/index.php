<?= $this->extend("template") ?>
<?= $this->section("content") ?>

  <?php $utm_sourceParam = isset($_GET["utm_source"])
  ? $_GET["utm_source"]
  : null; ?>
<?php $akunGameInfoLink = !empty($web["akun_game_info_link"])
  ? $web["akun_game_info_link"]
  : "https://linktr.ee/SSakunk7"; ?>

<style>
  .skeleton-fs {
    width: 100%;
    min-height: 80px;
    padding-right: 30px;
    border-radius: 14px;
    overflow: hidden;
    background-color: rgba(74, 81, 87, 1);
    animation: pulse 1.5s infinite alternate;
  }

  .skeleton-card {
    min-height: 71.9825px;
    border-radius: 16px;
    overflow: hidden;
    background-color: rgba(74, 81, 87, 1);
    animation: pulse 1.5s infinite alternate;
  }

  .skeleton-card-kategori {
    min-height: 243.185px;
    border-radius: 16px;
    overflow: hidden;
    background-color: rgba(74, 81, 87, 1);
    animation: pulse 1.5s infinite alternate;
  }

  .skeleton-berita {
    min-height: 298.662px;
    width: 191.998px;
    border-radius: 14px;
    overflow: hidden;
    margin-right: 15px;
    background-color: rgba(74, 81, 87, 1);
    animation: pulse 1.5s infinite alternate;
  }

  @keyframes pulse {
    0% {
      opacity: 0.6;
    }

    100% {
      opacity: 1;
    }
  }
  
  .card-animate {
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.5s ease;
}

.card-animate.show {
    opacity: 1;
    transform: translateY(0);
}

#popular-cards-container a {
  background-image: url("https://cdn.bangjeff.com/meta/background.png") !important;
}

svg[width="4062"],
svg[viewBox="0 0 4062 550"] {
  display: none !important;
}

.absolute svg[width="4062"] {
  display: none !important;
}

svg.absolute[class*="-top"] {
  display: none !important;
}

svg[viewBox="0 0 1440 390"] {
  display: none !important;
}

.testimoni-marquee {
  position: relative;
  overflow: hidden;
}

.testimoni-track {
  display: flex;
  width: max-content;
  gap: 1.25rem;
  animation: testimonial-scroll 36s linear infinite;
}

.testimoni-marquee:hover .testimoni-track {
  animation-play-state: paused;
}

.testimoni-card {
  width: min(23rem, calc(100vw - 2.5rem));
  min-height: 15.5rem;
  border: 1px solid rgba(255, 255, 255, 0.05);
  border-radius: 1.5rem;
  background:
    linear-gradient(180deg, rgba(28, 37, 49, 0.96), rgba(19, 24, 33, 0.98)),
    rgba(17, 24, 39, 1);
  box-shadow: 0 18px 40px rgba(0, 0, 0, 0.24);
}

.testimoni-card-inner {
  display: flex;
  min-height: 100%;
  flex-direction: column;
  justify-content: space-between;
  gap: 1.25rem;
  padding: 1.25rem;
}

.testimoni-head {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-start;
  justify-content: space-between;
  gap: 0.9rem;
}

.testimoni-title {
  flex: 1 1 11rem;
  min-width: 0;
}

.testimoni-product {
  display: inline-flex;
  max-width: 100%;
  align-items: center;
  border-radius: 9999px;
  background-color: rgba(255, 255, 255, 0.06);
  padding: 0.35rem 0.7rem;
  font-size: 0.7rem;
  line-height: 1rem;
  color: rgba(255, 255, 255, 0.72);
}

.testimoni-stars {
  display: inline-flex;
  flex: 0 0 auto;
  align-items: center;
  gap: 0.2rem;
  border-radius: 9999px;
  background-color: rgba(250, 204, 21, 0.1);
  padding: 0.45rem 0.6rem;
}

.testimoni-quote {
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 4;
  overflow: hidden;
  min-height: 6.5rem;
  padding-right: 0.2rem;
  font-size: 0.925rem;
  line-height: 1.65;
}

.testimoni-foot {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-end;
  justify-content: space-between;
  gap: 0.9rem;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  padding-top: 1rem;
}

.testimoni-meta {
  min-width: 0;
  flex: 1 1 10rem;
}

.testimoni-name {
  word-break: break-word;
}

.testimoni-link {
  flex: 0 0 auto;
}

@media (max-width: 640px) {
  .testimoni-track {
    gap: 0.9rem;
  }

  .testimoni-card {
    width: min(20.5rem, calc(100vw - 1.75rem));
    min-height: 16.5rem;
  }

  .testimoni-card-inner {
    gap: 1rem;
    padding: 1rem;
  }

  .testimoni-quote {
    min-height: 7.2rem;
    font-size: 0.875rem;
    line-height: 1.6;
  }

  .testimoni-foot {
    align-items: stretch;
  }

  .testimoni-link {
    width: 100%;
  }

  .testimoni-link a {
    width: 100%;
  }
}

@keyframes testimonial-scroll {
  from {
    transform: translateX(0);
  }

  to {
    transform: translateX(calc(-50% - 0.625rem));
  }
}
</style>

<div class="relative">
  <section class="relative flex items-center overflow-hidden bg-secondary/50 px-4 py-4 lg:min-h-[553.96px] lg:py-8">
    <div class="swiper flex container overflow-hidden">
      <div class="swiper-wrapper">
        <?php if (count($slide) == 1): ?>
          <?php for ($i = 0; $i < 2; $i++): ?>
            <div class="swiper-slide">
              <img
                src="<?= base_url("img/banner/" . $slide[0]["gambar"]) ?>"
                class="rounded-3xl w-full object-cover"
              >
            </div>
          <?php endfor; ?>
        <?php else: ?>
          <?php foreach ($slide as $banner): ?>
            <div class="swiper-slide">
              <img
                src="<?= base_url("img/banner/" . $banner["gambar"]) ?>"
                class="rounded-3xl w-full object-cover"
              >
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <div class="swiper-pagination hidden"></div>
      <div class="z-50 hidden items-center justify-end space-x-2 md:flex">
        <button type="button" class="swiper-button swiper-button-prev !ml-8">
          <div class="flex aspect-square h-12 w-12 scale-75 items-center justify-center rounded-full bg-muted/50 shadow-2xl sm:scale-100">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
              viewBox="0 0 24 24" stroke-width="1.5"
              stroke="currentColor" class="h-8 w-8 pr-1">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
          </div>
        </button>
        <button type="button" class="swiper-button swiper-button-next !mr-8">
          <div class="flex aspect-square h-12 w-12 scale-75 items-center justify-center rounded-full bg-muted/50 shadow-2xl sm:scale-100">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
              viewBox="0 0 24 24" stroke-width="1.5"
              stroke="currentColor" class="h-8 w-8 pl-1">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
          </div>
        </button>
      </div>
    </div>
  </section>
  <div class="flex flex-col gap-y-8 pt-8">
    <?php if (!empty($flashsale)): ?>
      <div class="container hidden" id="flashdata">
        <div class="relative rounded-2xl bg-muted/50">
          <div class="px-4 pb-3 pt-4">
            <h3 class="flex items-center space-x-4 text-foreground">
              <div class="text-lg font-semibold uppercase leading-relaxed tracking-wider">⚡️ PROMO</div>
              <div class="flex items-center gap-1 text-sm capitalize fs-countdown">
                <div class="flex h-7 w-7 items-center justify-center rounded-md bg-background" id="days">00</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-md bg-background" id="hours">00</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-md bg-background" id="minutes">00</div>
                <div class="flex h-7 w-7 items-center justify-center rounded-md bg-background" id="seconds">00</div>
              </div>
            </h3>
            <p class="pl-6 text-xs text-foreground">Pesan sekarang! Persediaan terbatas.</p>
          </div>
          <div class="relative flex h-full w-full flex-col items-center justify-center overflow-hidden pb-2 pt-1">
            <div class="group flex overflow-hidden p-2 [--duration:40s] [--gap:1rem] [gap:var(--gap)] flex-row container" style="--duration: 20s;">
              <?php for ($i = 1; $i <= 4; $i++): ?>
                <div data-run-marquee="true" data-run-marquee-vertical="false" class="flex shrink-0 justify-around [gap:var(--gap)] data-[run-marquee-vertical=true]:animate-marquee-vertical data-[run-marquee=true]:animate-marquee data-[run-marquee]:flex-row data-[run-marquee-vertical=true]:flex-col group-hover:[animation-play-state:paused] swiper-wrapper-fs"></div>
              <?php endfor; ?>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
    <div class="container">
      <div class="mb-5 text-foreground">
        <h3 class="flex items-center gap-2 text-lg font-semibold uppercase tracking-wider">
  <img src="https://bangirulstore.com/public/img/gif/trending.gif" alt="trending" class="w-6 h-6">
  <span>TRENDING</span>
</h3>
        <p class="pl-6 text-xs">Produk paling populer saat ini.</p>
      </div>
      <ul class="grid grid-cols-2 gap-4 md:grid-cols-3" style="opacity: 1; transform: none;" id="popular-cards-container">
        <li class="skeleton-card [--card-padding:theme(spacing.2)] [--card-radius:theme(borderRadius.2xl)]" style="opacity: 1; transform: none;"></li>
        <li class="skeleton-card [--card-padding:theme(spacing.2)] [--card-radius:theme(borderRadius.2xl)]" style="opacity: 1; transform: none;"></li>
        <li class="skeleton-card [--card-padding:theme(spacing.2)] [--card-radius:theme(borderRadius.2xl)]" style="opacity: 1; transform: none;"></li>
        <li class="skeleton-card [--card-padding:theme(spacing.2)] [--card-radius:theme(borderRadius.2xl)]" style="opacity: 1; transform: none;"></li>
        <li class="skeleton-card [--card-padding:theme(spacing.2)] [--card-radius:theme(borderRadius.2xl)]" style="opacity: 1; transform: none;"></li>
        <li class="skeleton-card [--card-padding:theme(spacing.2)] [--card-radius:theme(borderRadius.2xl)]" style="opacity: 1; transform: none;"></li>
      </ul>
    </div>
    <div class="container">
  <div class="mb-5 text-foreground">
    
    <h3 class="flex items-center gap-2 text-lg font-semibold uppercase tracking-wider">
      <img src="https://bangirulstore.com/public/img/gif/game.gif" 
           alt="topup" 
           class="w-6 h-6">
      TOPUP WSDCSTORE
    </h3>

    <p class="pl-8 text-xs">
      Berikut adalah beberapa pilihan topup di WSDC STORE.
    </p>

  </div>
      <div role="tablist" aria-orientation="horizontal">
        <div class="flex items-center gap-2">
          <div class="block lg:hidden">
            <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 w-9 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button" onclick="scrollTabs(-100)"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left h-4 w-4 ">
                <path d="m15 18-6-6 6-6"></path>
              </svg>
            </button>
          </div>
          <div class="hide-scrollbar -mb-px flex transform items-center gap-2 overflow-auto duration-300 ease-in-out md:gap-3" id="tabScrollContainer">
            <?php foreach ($kategori as $k): ?>
              <button class="tab whitespace-nowrap bg-muted rounded-lg px-4 py-2 text-sm font-semibold outline-none duration-300 focus:bg-primary focus-visible:bg-primary hover:bg-primary/75" data-category="<?= $k[
                "nama"
              ] ?>"><?= $k["nama"] ?></button>
            <?php endforeach; ?>
          </div>
          <div class="block lg:hidden"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 w-9 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button" onclick="scrollTabs(100)"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right h-4 w-4 ">
                <path d="m9 18 6-6-6-6"></path>
              </svg></button></div>
        </div>
      </div>
      <div>
        <ul class="my-8">
          <div>
            <div id="cards-container" class="cards-incategory mb-4 grid grid-cols-3 gap-4 sm:mb-8 sm:grid-cols-4 sm:gap-x-6 sm:gap-y-8 lg:grid-cols-5 xl:grid-cols-6" style="opacity: 1; transform: none;">
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
              <div class="skeleton-card-kategori"></div>
            </div>
            <div class="text-center" id="buttonContainer2"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 px-4 py-2" type="button" id="showAllButton2" aria-label="Tampilkan Lainnya">Tampilkan Lainnya...</button></div>
          </div>
        </ul>
      </div>
    </div>
    <?php if (!empty($testimoni)): ?>
      <div class="container">
        <div class="mb-5 text-center text-foreground">
          <h3 class="text-lg font-semibold uppercase tracking-[0.18em] text-primary">Ulasan Terbaru Pelanggan Kami</h3>
          <p class="mx-auto mt-2 max-w-3xl text-xs leading-6 text-foreground/80">Testimoni ini bergerak otomatis agar pengunjung bisa melihat banyak ulasan sekaligus. Semua data diambil dari testimoni yang sudah diaktifkan lewat admin dashboard.</p>
        </div>

        <div class="testimoni-marquee">
          <div class="testimoni-track">
            <?php $loopTestimonials = array_merge($testimoni, $testimoni); ?>
            <?php foreach ($loopTestimonials as $item): ?>
              <?php
                $rawName = $item["username"] ?: preg_replace("/^08/", "628", (string) $item["whatsapp"]);
                $rawName = $rawName ?: "Pelanggan";
                $visibleLength = min(3, strlen($rawName));
                $maskedName = substr($rawName, 0, $visibleLength) . str_repeat("*", max(strlen($rawName) - $visibleLength, 0));
              ?>
              <article class="testimoni-card shrink-0 text-foreground">
                <div class="testimoni-card-inner">
                  <div class="space-y-4">
                    <div class="testimoni-head">
                    <div class="testimoni-title space-y-2">
                      <p class="text-sm font-extrabold uppercase tracking-wide leading-5"><?= esc($item["game"] ?: "Testimoni") ?></p>
                      <p class="testimoni-product"><?= esc($item["produk"] ?: "Pembelian pelanggan") ?></p>
                    </div>
                    <div class="testimoni-stars text-yellow-400">
                      <?php for ($i = 1; $i <= 5; $i++): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="<?= $i <= (int) $item["rating"] ? 'currentColor' : 'none' ?>" stroke="currentColor" class="h-4 w-4">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.48 3.499a.563.563 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321 1.01l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.386a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0l-4.725 2.886a.562.562 0 01-.84-.611l1.285-5.386a.562.562 0 00-.182-.557L2.04 10.407a.563.563 0 01.321-1.01l5.518-.442a.563.563 0 00.475-.345l2.125-5.11z" />
                        </svg>
                      <?php endfor; ?>
                    </div>
                    </div>

                  <p class="testimoni-quote text-sm italic leading-6 text-foreground/90">“<?= esc($item["note"]) ?>”</p>
                </div>

                <div class="testimoni-foot">
                  <div class="testimoni-meta">
                    <p class="testimoni-name text-sm font-semibold leading-5"><?= esc($maskedName) ?></p>
                    <p class="mt-1 text-xs text-foreground/60"><?= date("d/m/Y H.i", strtotime($item["created_at"])) ?></p>
                  </div>
                  <div class="testimoni-link">
                    <a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80 h-9 px-4 py-2" href="<?= base_url("id-id/reviews") ?>">Lihat Ulasan</a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>
    <div class="my-8">
      <div class="container text-foreground">
        <h3 class="text-lg font-semibold uppercase leading-relaxed tracking-wider">Artikel Terbaru &amp; Berita Game</h3>
        <p class="max-w-3xl pt-2 text-xs">Dapatkan informasi terbaru seputar dunia game! Temukan panduan lengkap untuk meningkatkan pengalaman bermain, serta berita terkini mengenai promo, update top-up, dan komunitas gamer.</p>
      </div>
      <div class="container">
        <div class="mx-0 flex gap-4 px-[var(--scroll-padding)] py-8 sm:mx-4 sm:gap-8 [scrollbar-width:none] [&amp;::-webkit-scrollbar]:hidden snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [--scroll-padding:max(theme(spacing.6),calc((100vw-theme(maxWidth.3xl))/2))] lg:[--scroll-padding:max(theme(spacing.8),calc((100vw-theme(maxWidth.7xl))/2))]" id="berita-container">
          <div class="flex w-[42rem] shrink-0 sm:w-[54rem]">
            <div class="skeleton-berita"></div>
            <div class="skeleton-berita"></div>
            <div class="skeleton-berita"></div>
          </div>
        </div>
      </div>
      <div class="container"><a href="<?= base_url(
        "id-id/articles"
      ) ?>" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80 h-9 px-4 py-2" type="button" style="outline:none" target="_blank" rel="noopener noreferrer">Lihat Semua Artikel</a></div>
    </div>
  </div>

  <?php if ($apk && !$isApp): ?>
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasApk" aria-labelledby="offcanvasApk">
      <div class="offcanvas-body small">
        <div class="relative z-50">
            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-end justify-center text-center">
                    <div class="bg-background relative transform overflow-hidden rounded-t-3xl px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:w-full sm:max-w-lg opacity-100 translate-y-0 sm:scale-100">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-primary/75 sm:mx-0 sm:h-10 sm:w-10">
                                <img
                                    alt=""
                                    loading="lazy"
                                    decoding="async"
                                    data-nimg="1"
                                    class="h-8 w-8 object-center"
                                    sizes="100vw"
                                    src="<?= base_url(
                                      "/img/web/" . $web["web_icon"]
                                    ) ?>"
                                    style="color: transparent;"
                                />
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-foreground">Top Up di aplikasi mobile lebih cepat dan mudah!</h3>
                                <div class="mt-2"><p class="text-murky-300 text-sm">Buka aplikasi mobile <?= $web[
                                  "web_title"
                                ] ?> untuk top up lebih cepat dan mudah. Dapatkan juga promo menarik lainnya.</p></div>
                            </div>
                        </div>
                        <div class="mt-5 sm:ml-10 sm:mt-4 sm:flex sm:pl-4">
                            <a
                                href="<?= base_url("/download/apk/1") ?>"
                                class="inline-flex w-full justify-center rounded-md bg-primary px-3 py-2 text-sm font-semibold text-foreground shadow-sm hover:bg-primary/75 sm:w-auto"
                                target="_blank"
                                rel="noopener noreferrer"
                                style="outline: none;"
                            >
                                Buka di aplikasi
                            </a>
                            <button
                                type="button"
                                class="bg-murky-600 ring-murky-500 hover:bg-murky-500 mt-3 inline-flex w-full justify-center rounded-md px-3 py-2 text-sm font-semibold text-foreground shadow-sm ring-1 ring-inset sm:ml-3 sm:mt-0 sm:w-auto"
                                data-bs-dismiss="offcanvas" aria-label="Close"
                            >
                                Tetap di sini
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
    
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
          const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasApk'));
          offcanvas.show();
        }, 500);
      });
    </script>
  <?php endif; ?>
  
  <?php if ($popUp): ?>
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasPopup" aria-labelledby="offcanvasPopup">
      <div class="offcanvas-body small">
        <div class="relative z-50 font-sans">
          <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
              <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-3xl !rounded-2xl opacity-100 translate-y-0 sm:scale-100">
                <div class="absolute right-0 top-0 z-40 block pr-4 pt-4"><button type="button" class="rounded-md bg-background text-foreground hover:text-foreground/75 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background" data-bs-dismiss="offcanvas" aria-label="Close"><span class="sr-only">Close</span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-6 w-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                    </svg></button></div>
                <div class="w-full pb-4">

                  <?php if ($popUp && isset($popUp["gambar"])): ?>
                    <div><img alt="" fetchpriority="high" width="0" height="0" decoding="async" data-nimg="1" class="object-center" sizes="100vw" src="<?= base_url(
                      "/img/banner/" . $popUp["gambar"]
                    ) ?>" style="color: transparent; width: 100%; height: auto;"></div>
                  <?php endif; ?>

                  <div class="relative flex flex-col items-center pt-4 text-foreground">
                    <div class="flex w-full items-center justify-center px-4">
                      <div class="col-span-2 -mt-3 flex w-full flex-col items-center justify-center !text-xxs"><span>1/1</span>

                        <?php if ($popUp["tipe"] === "popup"): ?>
                          <h2 class="max-w-xl pt-1 text-center text-sm font-semibold"><?= esc(
                            $popUp["judul"],
                            "raw"
                          ) ?></h2>
                        <?php endif; ?>

                      </div>
                    </div>
                    <div class="prose prose-sm w-full px-4 pb-4 text-xs text-foreground">
                      <?php if ($popUp["tipe"] === "popup"): ?>
                        <?= esc($popUp["pesan"], "raw") ?>
                      <?php endif; ?>
                    </div>
                    <div class="flex w-full items-center justify-start px-4 pb-2">
                      <div class="flex items-center"><input type="checkbox" id="dontShowAgain" class="h-4 w-4 cursor-pointer rounded border bg-background text-primary focus:ring-primary focus:ring-offset-background" data-bs-dismiss="offcanvas" aria-label="Close"><label for="dontShowAgain" class="block text-xs font-medium text-foreground ml-3 block select-none text-sm text-foreground !text-xxs !ml-2">Dont show again</label></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <script>
      if (localStorage.getItem('popupShown') !== 'true') {
        setTimeout(function() {
          const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasPopup'));
          offcanvas.show();
        }, 1000);
      }

      document.getElementById('dontShowAgain').addEventListener('change', function() {
        if (this.checked) {
          localStorage.setItem('popupShown', 'true');
        } else {
          localStorage.removeItem('popupShown');
        }
      });
    </script>
  <?php endif; ?>

  <div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasAkunGameInfo" aria-labelledby="offcanvasAkunGameInfo">
    <div class="offcanvas-body small">
      <div class="relative z-50 font-sans">
        <div class="fixed inset-0 z-10 overflow-y-auto">
          <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-md opacity-100 translate-y-0 sm:scale-100">
              <div class="flex items-center justify-between border-b border-border/25 px-4 py-3">
                <h2 class="text-sm font-semibold text-foreground">Berita &amp; Informasi Produk</h2>
                <button type="button" class="rounded-md bg-background text-foreground hover:text-foreground/75 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background" data-bs-dismiss="offcanvas" aria-label="Close">
                  <span class="sr-only">Close</span>
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                </button>
              </div>
              <div class="space-y-3 px-4 py-4 text-xs text-foreground">
                <p>Informasi sebelum dan sesudah membeli akun FB unik:</p>
                <p>
                  Lihat foto / pack akun silahkan ke :
                  <a href="<?= esc($akunGameInfoLink) ?>" target="_blank" rel="noopener noreferrer" class="text-primary underline"><?= esc($akunGameInfoLink) ?></a>
                </p>
                <ul class="list-disc space-y-2 pl-5">
                  <li>ID / Password fresh sudah pasti bisa untuk login</li>
                  <li>Semua akun dataporek &amp; fulltitle</li>
                </ul>
                <button type="button" class="inline-flex w-full justify-center rounded-md bg-primary px-3 py-2 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90" data-bs-dismiss="offcanvas" aria-label="Tutup informasi akun game">
                  Saya mengerti
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    new Swiper(".swiper", {
      spaceBetween: 30,
      loop: true,
      centeredSlides: true,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
    });

    function scrollTabs(offset) {
      const container = document.getElementById('tabScrollContainer');
      container.scrollBy({
        left: offset,
        behavior: 'smooth'
      });
    }

    document.addEventListener('DOMContentLoaded', function() {
      const tabs = document.querySelectorAll('.tab');
      const cardsContainer = document.querySelector('.cards-incategory');
      const akunGameInfoElement = document.getElementById('offcanvasAkunGameInfo');
      const akunGameInfo = akunGameInfoElement ? new bootstrap.Offcanvas(akunGameInfoElement) : null;

      tabs[0].classList.add('active', 'bg-primary');

      tabs.forEach(tab => {
        tab.addEventListener('click', function(event) {
          event.preventDefault();

          tabs.forEach(t => t.classList.remove('active', 'bg-primary'));

          this.classList.add('active', 'bg-primary');

          const selectedCategory = this.getAttribute('data-category');

          if (selectedCategory === 'Akun Game' && akunGameInfo) {
            akunGameInfo.show();
          }

          cardsContainer.querySelectorAll('.card').forEach(card => {
            const cardCategory = card.getAttribute('data-category');
            card.style.display = cardCategory === selectedCategory || selectedCategory === 'Semua' ? 'flex' : 'none';
          });
        });
      });

      const activeCategory = tabs[0].getAttribute('data-category');
      cardsContainer.querySelectorAll('.card').forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        card.style.display = cardCategory === activeCategory || activeCategory === 'Semua' ? 'flex' : 'none';
      });
    });

    function loadFlashSale() {
      fetch('<?= base_url("id-id/FlashSaleGet") ?>', {
        method: 'POST'
      })
        .then(res => res.json())
        .then(res => {
          const wrappers = document.querySelectorAll('.swiper-wrapper-fs');
          const flashdata = document.getElementById('flashdata');
    
          wrappers.forEach(wrapper => (wrapper.innerHTML = ''));
    
          const produkFs = res.produkFs || [];
          const gamesFs = res.gamesFs || [];
    
          if (produkFs.length > 0) {
            flashdata?.classList.remove('hidden');
    
            produkFs.forEach(p => {
              const game = res.gamesFs.find(
                g => g.brand.toLowerCase() === p.brand.toLowerCase()
              );
              const jumlah = p.harga_jual - p.harga_fs;
              const [year, month, day] = p.waktu_akhir_fs.split('-').map(Number);
              const endDate = new Date(year, month - 1, day, 23, 59, 59);
              const isExpired = endDate < new Date();
    
              if (!game) return;
    
              const slideHTML = `
                <a class="group/flashsale relative flex w-full cursor-pointer flex-col justify-between rounded-xl duration-300 lg:w-[265px] bg-order-variant-background text-order-variant-foreground border-none bg-order-variant-image bg-cover bg-center bg-no-repeat text-flashsale-foreground hover:ring-2 hover:ring-primary hover:ring-offset-2 hover:ring-offset-background ${isExpired ? '!cursor-not-allowed opacity-70 grayscale' : ''}" 
                  href="id-id/${game.slug}?pvc=${p.kode_produk}">
                  <div class="flex flex-col gap-2 p-3 lg:p-4">
                    <div>
                      <figcaption class="text-sm font-medium text-foreground">${p.nama}</figcaption>
                      <figcaption class="text-xs text-foreground">${game.nama}</figcaption>
                    </div>
                    <div class="flex items-center gap-1.5 lg:gap-3">
                      <img alt="${p.nama}" loading="lazy" width="36" height="36"
                           class="h-6 w-6 duration-300 group-hover/flashsale:rotate-12 group-hover/flashsale:scale-110 lg:h-8 lg:w-8"
                           src="/img/produk/${p.logo}">
                      <div class="flex flex-col gap-1 lg:gap-2">
                        <p class="font-medium text-primary">Rp&nbsp;${Number(p.harga_fs).toLocaleString('id-ID')}</p>
                        <p class="text-xs font-medium italic text-destructive line-through">
                          Rp&nbsp;${Number(p.harga_jual).toLocaleString('id-ID')}
                        </p>
                      </div>
                    </div>
                  </div>
                  <div class="flex w-full items-end justify-end gap-1 rounded-b-xl bg-gradient-to-b from-muted to-muted/40 p-2">
                    <div class="flex h-full w-fit items-center rounded bg-gradient-to-b from-primary to-primary/60 px-1.5 text-xxs font-semibold text-primary-foreground">
                      - Rp&nbsp;${jumlah}
                    </div>
                    <div class="h-fit w-fit rounded bg-white p-1"><svg width="52" height="16" viewBox="0 0 52 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-4 w-16">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.57048 14.7439C8.6248 14.8408 8.70983 14.9168 8.81215 14.96C8.87414 14.9852 8.94024 14.9987 9.00714 15C9.08564 14.9969 9.1623 14.9754 9.23093 14.9372C9.29956 14.899 9.35821 14.8451 9.40214 14.78L15.9021 6.28011C15.9546 6.20906 15.9873 6.12536 15.997 6.03753C16.0067 5.94971 15.9929 5.86089 15.9571 5.78012C15.9158 5.69597 15.8518 5.6251 15.7722 5.57559C15.6926 5.52608 15.6008 5.49993 15.5071 5.50012H13.1321L13.9971 1.61017C14.0136 1.53638 14.0132 1.4598 13.9959 1.38618C13.9786 1.31257 13.9448 1.24384 13.8971 1.18518C13.85 1.12717 13.7906 1.08044 13.7231 1.04842C13.6556 1.01641 13.5818 0.999925 13.5071 1.00018H8.50715C8.39226 0.997107 8.27981 1.03371 8.18875 1.10383C8.09768 1.17396 8.03355 1.27331 8.00716 1.38517L7.63451 3H0V4.33333H7.32681L6.86527 6.33333H1.33334V7.66667H6.55758L6.50718 7.88509C6.48953 7.95962 6.48925 8.03721 6.50634 8.11186C6.52344 8.18652 6.55745 8.25625 6.60577 8.31568C6.65408 8.37511 6.7154 8.42264 6.785 8.45461C6.8546 8.48659 6.93061 8.50214 7.00717 8.50008H9.42214L9.24297 9.66667H6V11H9.03819L8.51215 14.425C8.49564 14.5348 8.51616 14.647 8.57048 14.7439ZM3.33334 9.66667H5.33334V11H3.33334V9.66667Z" fill="#285346"></path>
                    <path d="M20.582 5.042C20.482 5.042 20.408 5.01 20.36 4.946C20.316 4.882 20.3 4.794 20.312 4.682L20.888 1.076C20.904 0.972 20.942 0.896 21.002 0.848C21.062 0.796 21.142 0.77 21.242 0.77H22.514C22.962 0.77 23.306 0.868 23.546 1.064C23.786 1.26 23.906 1.548 23.906 1.928C23.906 2.368 23.768 2.716 23.492 2.972C23.216 3.228 22.814 3.356 22.286 3.356H21.14L20.924 4.736C20.908 4.84 20.872 4.918 20.816 4.97C20.76 5.018 20.682 5.042 20.582 5.042ZM21.224 2.858H22.322C22.642 2.858 22.884 2.782 23.048 2.63C23.216 2.478 23.3 2.258 23.3 1.97C23.3 1.73 23.228 1.554 23.084 1.442C22.944 1.326 22.732 1.268 22.448 1.268H21.476L21.224 2.858ZM25.449 5.054C25.161 5.054 24.911 5.002 24.699 4.898C24.491 4.79 24.329 4.638 24.213 4.442C24.101 4.246 24.045 4.014 24.045 3.746C24.045 3.426 24.111 3.136 24.243 2.876C24.375 2.616 24.559 2.408 24.795 2.252C25.035 2.096 25.313 2.018 25.629 2.018C25.865 2.018 26.063 2.06 26.223 2.144C26.383 2.224 26.509 2.334 26.601 2.474C26.693 2.614 26.753 2.772 26.781 2.948C26.813 3.124 26.819 3.304 26.799 3.488C26.791 3.564 26.771 3.614 26.739 3.638C26.707 3.662 26.661 3.674 26.601 3.674H24.525L24.573 3.302H26.415L26.307 3.386C26.335 3.21 26.329 3.052 26.289 2.912C26.253 2.772 26.181 2.66 26.073 2.576C25.965 2.488 25.815 2.444 25.623 2.444C25.427 2.444 25.261 2.49 25.125 2.582C24.993 2.67 24.889 2.784 24.813 2.924C24.741 3.064 24.691 3.212 24.663 3.368L24.639 3.53C24.583 3.85 24.631 4.106 24.783 4.298C24.939 4.49 25.175 4.586 25.491 4.586C25.623 4.586 25.755 4.57 25.887 4.538C26.019 4.506 26.141 4.454 26.253 4.382C26.317 4.346 26.373 4.33 26.421 4.334C26.473 4.334 26.513 4.35 26.541 4.382C26.573 4.414 26.593 4.454 26.601 4.502C26.609 4.546 26.601 4.594 26.577 4.646C26.557 4.694 26.519 4.736 26.463 4.772C26.327 4.868 26.165 4.94 25.977 4.988C25.789 5.032 25.613 5.054 25.449 5.054ZM27.6036 5.042C27.5116 5.042 27.4436 5.01 27.3996 4.946C27.3556 4.882 27.3416 4.794 27.3576 4.682L27.7296 2.33C27.7456 2.23 27.7836 2.156 27.8436 2.108C27.9036 2.056 27.9816 2.03 28.0776 2.03C28.1656 2.03 28.2316 2.058 28.2756 2.114C28.3196 2.17 28.3316 2.254 28.3116 2.366L28.2456 2.81L28.2096 2.708C28.3096 2.484 28.4536 2.314 28.6416 2.198C28.8336 2.078 29.0596 2.018 29.3196 2.018C29.5356 2.018 29.7156 2.062 29.8596 2.15C30.0076 2.238 30.1116 2.372 30.1716 2.552C30.2356 2.732 30.2456 2.96 30.2016 3.236L29.9676 4.742C29.9556 4.842 29.9196 4.918 29.8596 4.97C29.7996 5.018 29.7196 5.042 29.6196 5.042C29.5236 5.042 29.4536 5.01 29.4096 4.946C29.3656 4.882 29.3516 4.796 29.3676 4.688L29.5956 3.248C29.6356 2.996 29.6156 2.81 29.5356 2.69C29.4556 2.566 29.3116 2.504 29.1036 2.504C28.8356 2.504 28.6216 2.586 28.4616 2.75C28.3056 2.914 28.2056 3.138 28.1616 3.422L27.9516 4.742C27.9236 4.942 27.8076 5.042 27.6036 5.042ZM32.1707 6.134C31.9347 6.134 31.7127 6.104 31.5047 6.044C31.2967 5.988 31.1127 5.91 30.9527 5.81C30.8967 5.778 30.8587 5.738 30.8387 5.69C30.8227 5.642 30.8207 5.594 30.8327 5.546C30.8447 5.498 30.8667 5.456 30.8987 5.42C30.9347 5.388 30.9767 5.368 31.0247 5.36C31.0767 5.352 31.1327 5.366 31.1927 5.402C31.3247 5.482 31.4647 5.546 31.6127 5.594C31.7607 5.642 31.9187 5.666 32.0867 5.666C32.3387 5.666 32.5407 5.606 32.6927 5.486C32.8487 5.366 32.9487 5.176 32.9927 4.916L33.0947 4.286L33.1427 4.292C33.0467 4.492 32.9047 4.648 32.7167 4.76C32.5287 4.872 32.3147 4.928 32.0747 4.928C31.8387 4.928 31.6327 4.88 31.4567 4.784C31.2847 4.688 31.1487 4.55 31.0487 4.37C30.9527 4.19 30.9047 3.976 30.9047 3.728C30.9047 3.504 30.9387 3.29 31.0067 3.086C31.0747 2.878 31.1727 2.694 31.3007 2.534C31.4287 2.374 31.5827 2.248 31.7627 2.156C31.9467 2.064 32.1547 2.018 32.3867 2.018C32.6227 2.018 32.8307 2.076 33.0107 2.192C33.1907 2.304 33.3147 2.474 33.3827 2.702L33.3167 2.822L33.3947 2.324C33.4107 2.224 33.4467 2.15 33.5027 2.102C33.5627 2.054 33.6407 2.03 33.7367 2.03C33.8327 2.03 33.9007 2.062 33.9407 2.126C33.9807 2.186 33.9927 2.272 33.9767 2.384L33.5807 4.886C33.5167 5.298 33.3667 5.608 33.1307 5.816C32.8987 6.028 32.5787 6.134 32.1707 6.134ZM32.2487 4.454C32.4567 4.454 32.6327 4.398 32.7767 4.286C32.9207 4.174 33.0287 4.026 33.1007 3.842C33.1767 3.654 33.2147 3.454 33.2147 3.242C33.2147 3.006 33.1507 2.822 33.0227 2.69C32.8947 2.558 32.7127 2.492 32.4767 2.492C32.2727 2.492 32.0987 2.548 31.9547 2.66C31.8107 2.772 31.7007 2.92 31.6247 3.104C31.5527 3.288 31.5167 3.486 31.5167 3.698C31.5167 3.938 31.5807 4.124 31.7087 4.256C31.8367 4.388 32.0167 4.454 32.2487 4.454ZM34.7972 5.042C34.7052 5.042 34.6372 5.012 34.5932 4.952C34.5492 4.888 34.5352 4.8 34.5512 4.688L34.9292 2.33C34.9452 2.23 34.9812 2.156 35.0372 2.108C35.0972 2.056 35.1772 2.03 35.2772 2.03C35.3692 2.03 35.4372 2.062 35.4812 2.126C35.5252 2.186 35.5392 2.272 35.5232 2.384L35.1452 4.742C35.1292 4.842 35.0932 4.918 35.0372 4.97C34.9812 5.018 34.9012 5.042 34.7972 5.042ZM35.3792 1.418C35.2672 1.418 35.1832 1.39 35.1272 1.334C35.0712 1.278 35.0472 1.2 35.0552 1.1C35.0672 0.98 35.1112 0.89 35.1872 0.83C35.2632 0.766 35.3632 0.734 35.4872 0.734C35.6032 0.734 35.6892 0.762 35.7452 0.818C35.8012 0.874 35.8252 0.952 35.8172 1.052C35.8052 1.172 35.7612 1.264 35.6852 1.328C35.6132 1.388 35.5112 1.418 35.3792 1.418ZM36.3522 5.042C36.2562 5.042 36.1862 5.012 36.1422 4.952C36.0982 4.892 36.0842 4.808 36.1002 4.7L36.4782 2.324C36.4942 2.224 36.5302 2.15 36.5862 2.102C36.6462 2.054 36.7242 2.03 36.8202 2.03C36.9122 2.03 36.9802 2.06 37.0242 2.12C37.0682 2.176 37.0822 2.26 37.0662 2.372L37.0002 2.774H36.9402C37.0202 2.538 37.1562 2.356 37.3482 2.228C37.5402 2.096 37.7602 2.024 38.0082 2.012C38.1082 2.008 38.1742 2.022 38.2062 2.054C38.2422 2.086 38.2602 2.142 38.2602 2.222C38.2602 2.326 38.2362 2.402 38.1882 2.45C38.1402 2.498 38.0622 2.528 37.9542 2.54L37.8102 2.558C37.5142 2.586 37.3022 2.674 37.1742 2.822C37.0462 2.97 36.9602 3.172 36.9162 3.428L36.7062 4.754C36.6942 4.85 36.6582 4.922 36.5982 4.97C36.5382 5.018 36.4562 5.042 36.3522 5.042ZM38.6744 5.042C38.5824 5.042 38.5144 5.012 38.4704 4.952C38.4264 4.888 38.4124 4.8 38.4284 4.688L38.8064 2.33C38.8224 2.23 38.8584 2.156 38.9144 2.108C38.9744 2.056 39.0544 2.03 39.1544 2.03C39.2464 2.03 39.3144 2.062 39.3584 2.126C39.4024 2.186 39.4164 2.272 39.4004 2.384L39.0224 4.742C39.0064 4.842 38.9704 4.918 38.9144 4.97C38.8584 5.018 38.7784 5.042 38.6744 5.042ZM39.2564 1.418C39.1444 1.418 39.0604 1.39 39.0044 1.334C38.9484 1.278 38.9244 1.2 38.9324 1.1C38.9444 0.98 38.9884 0.89 39.0644 0.83C39.1404 0.766 39.2404 0.734 39.3644 0.734C39.4804 0.734 39.5664 0.762 39.6224 0.818C39.6784 0.874 39.7024 0.952 39.6944 1.052C39.6824 1.172 39.6384 1.264 39.5624 1.328C39.4904 1.388 39.3884 1.418 39.2564 1.418ZM40.2354 5.042C40.1434 5.042 40.0754 5.012 40.0314 4.952C39.9874 4.892 39.9734 4.808 39.9894 4.7L40.3674 2.324C40.3834 2.224 40.4194 2.15 40.4754 2.102C40.5354 2.054 40.6114 2.03 40.7034 2.03C40.7954 2.03 40.8634 2.06 40.9074 2.12C40.9514 2.18 40.9654 2.264 40.9494 2.372L40.8774 2.828L40.8294 2.72C40.9414 2.484 41.0874 2.308 41.2674 2.192C41.4514 2.076 41.6514 2.018 41.8674 2.018C42.0954 2.018 42.2814 2.08 42.4254 2.204C42.5734 2.324 42.6674 2.502 42.7074 2.738L42.6294 2.714C42.7294 2.49 42.8714 2.318 43.0554 2.198C43.2434 2.078 43.4634 2.018 43.7154 2.018C43.9194 2.018 44.0914 2.062 44.2314 2.15C44.3754 2.238 44.4754 2.372 44.5314 2.552C44.5874 2.732 44.5934 2.962 44.5494 3.242L44.3094 4.754C44.2974 4.846 44.2634 4.918 44.2074 4.97C44.1514 5.018 44.0734 5.042 43.9734 5.042C43.8734 5.042 43.8014 5.012 43.7574 4.952C43.7134 4.892 43.6994 4.808 43.7154 4.7L43.9434 3.224C43.9794 2.984 43.9614 2.804 43.8894 2.684C43.8174 2.564 43.6874 2.504 43.4994 2.504C43.2794 2.504 43.0954 2.586 42.9474 2.75C42.8034 2.91 42.7074 3.134 42.6594 3.422L42.4554 4.754C42.4394 4.846 42.4014 4.918 42.3414 4.97C42.2814 5.018 42.2034 5.042 42.1074 5.042C42.0114 5.042 41.9394 5.012 41.8914 4.952C41.8474 4.892 41.8334 4.808 41.8494 4.7L42.0894 3.224C42.1254 2.984 42.1054 2.804 42.0294 2.684C41.9574 2.564 41.8294 2.504 41.6454 2.504C41.4214 2.504 41.2354 2.586 41.0874 2.75C40.9434 2.91 40.8474 3.134 40.7994 3.422L40.5894 4.754C40.5614 4.946 40.4434 5.042 40.2354 5.042ZM46.2007 5.054C46.0287 5.054 45.8687 5.016 45.7207 4.94C45.5727 4.86 45.4547 4.754 45.3667 4.622C45.2787 4.486 45.2347 4.334 45.2347 4.166C45.2347 3.958 45.2907 3.79 45.4027 3.662C45.5187 3.534 45.6987 3.44 45.9427 3.38C46.1867 3.316 46.5007 3.284 46.8847 3.284H47.3647L47.3107 3.656H46.9387C46.6627 3.656 46.4427 3.67 46.2787 3.698C46.1187 3.726 46.0047 3.776 45.9367 3.848C45.8687 3.916 45.8347 4.01 45.8347 4.13C45.8347 4.29 45.8867 4.412 45.9907 4.496C46.0987 4.58 46.2267 4.622 46.3747 4.622C46.5107 4.622 46.6367 4.592 46.7527 4.532C46.8687 4.472 46.9667 4.386 47.0467 4.274C47.1307 4.158 47.1847 4.02 47.2087 3.86L47.3227 3.14C47.3587 2.928 47.3287 2.766 47.2327 2.654C47.1407 2.542 46.9747 2.486 46.7347 2.486C46.5947 2.486 46.4587 2.5 46.3267 2.528C46.1987 2.556 46.0687 2.604 45.9367 2.672C45.8767 2.704 45.8207 2.716 45.7687 2.708C45.7167 2.696 45.6747 2.674 45.6427 2.642C45.6107 2.606 45.5927 2.564 45.5887 2.516C45.5847 2.468 45.5967 2.42 45.6247 2.372C45.6567 2.324 45.7087 2.282 45.7807 2.246C45.9407 2.166 46.1107 2.108 46.2907 2.072C46.4707 2.036 46.6427 2.018 46.8067 2.018C47.0987 2.018 47.3287 2.072 47.4967 2.18C47.6687 2.288 47.7847 2.438 47.8447 2.63C47.9087 2.822 47.9207 3.044 47.8807 3.296L47.6527 4.742C47.6407 4.842 47.6047 4.918 47.5447 4.97C47.4887 5.018 47.4147 5.042 47.3227 5.042C47.2347 5.042 47.1687 5.014 47.1247 4.958C47.0807 4.898 47.0667 4.814 47.0827 4.706L47.1487 4.268L47.1967 4.358C47.1447 4.514 47.0647 4.646 46.9567 4.754C46.8527 4.858 46.7347 4.934 46.6027 4.982C46.4747 5.03 46.3407 5.054 46.2007 5.054ZM48.8293 5.042C48.7373 5.042 48.6693 5.01 48.6253 4.946C48.5813 4.882 48.5673 4.794 48.5833 4.682L48.9553 2.33C48.9713 2.23 49.0093 2.156 49.0693 2.108C49.1293 2.056 49.2073 2.03 49.3033 2.03C49.3913 2.03 49.4573 2.058 49.5013 2.114C49.5453 2.17 49.5573 2.254 49.5373 2.366L49.4713 2.81L49.4353 2.708C49.5353 2.484 49.6793 2.314 49.8673 2.198C50.0593 2.078 50.2853 2.018 50.5453 2.018C50.7613 2.018 50.9413 2.062 51.0853 2.15C51.2333 2.238 51.3373 2.372 51.3973 2.552C51.4613 2.732 51.4713 2.96 51.4273 3.236L51.1933 4.742C51.1813 4.842 51.1453 4.918 51.0853 4.97C51.0253 5.018 50.9453 5.042 50.8453 5.042C50.7493 5.042 50.6793 5.01 50.6353 4.946C50.5913 4.882 50.5773 4.796 50.5933 4.688L50.8213 3.248C50.8613 2.996 50.8413 2.81 50.7613 2.69C50.6813 2.566 50.5373 2.504 50.3293 2.504C50.0613 2.504 49.8473 2.586 49.6873 2.75C49.5313 2.914 49.4313 3.138 49.3873 3.422L49.1773 4.742C49.1493 4.942 49.0333 5.042 48.8293 5.042Z" fill="#285346"></path>
                    <path d="M20.896 15.072C20.6827 15.072 20.5307 15.008 20.44 14.88C20.3493 14.7467 20.3227 14.5653 20.36 14.336L21.064 9.912C21.096 9.704 21.1707 9.54933 21.288 9.448C21.4053 9.34133 21.5653 9.288 21.768 9.288C21.976 9.288 22.1227 9.352 22.208 9.48C22.2987 9.608 22.3253 9.78933 22.288 10.024L21.584 14.44C21.552 14.648 21.48 14.8053 21.368 14.912C21.256 15.0187 21.0987 15.072 20.896 15.072ZM23.231 15.072C23.0497 15.072 22.911 15.0133 22.815 14.896C22.7243 14.7733 22.695 14.6027 22.727 14.384L23.455 9.816C23.487 9.64 23.551 9.50933 23.647 9.424C23.7483 9.33333 23.8737 9.288 24.023 9.288C24.183 9.288 24.303 9.32 24.383 9.384C24.4683 9.44267 24.5537 9.54133 24.639 9.68L26.839 13.36H26.623L27.175 9.864C27.207 9.66667 27.2763 9.52267 27.383 9.432C27.495 9.336 27.647 9.288 27.839 9.288C28.0203 9.288 28.151 9.34933 28.231 9.472C28.3163 9.58933 28.343 9.75467 28.311 9.968L27.591 14.536C27.5643 14.712 27.5057 14.8453 27.415 14.936C27.3243 15.0267 27.2043 15.072 27.055 15.072C26.895 15.072 26.767 15.04 26.671 14.976C26.575 14.912 26.4843 14.8107 26.399 14.672L24.199 11H24.415L23.863 14.496C23.8363 14.688 23.7723 14.832 23.671 14.928C23.5697 15.024 23.423 15.072 23.231 15.072ZM30.8066 15.088C30.588 15.088 30.3693 15.072 30.1506 15.04C29.932 15.008 29.716 14.96 29.5026 14.896C29.2946 14.8267 29.1 14.744 28.9186 14.648C28.796 14.5787 28.7106 14.4933 28.6626 14.392C28.62 14.2853 28.6066 14.1787 28.6226 14.072C28.6386 13.9653 28.6813 13.872 28.7506 13.792C28.82 13.7067 28.908 13.6533 29.0146 13.632C29.1213 13.6053 29.244 13.6267 29.3826 13.696C29.628 13.824 29.884 13.9173 30.1506 13.976C30.4226 14.0293 30.6786 14.056 30.9186 14.056C31.26 14.056 31.524 13.9947 31.7106 13.872C31.9026 13.7493 31.9986 13.592 31.9986 13.4C31.9986 13.2453 31.9426 13.1173 31.8306 13.016C31.7186 12.9147 31.532 12.8347 31.2706 12.776L30.3666 12.56C29.972 12.4693 29.6573 12.3013 29.4226 12.056C29.1933 11.8107 29.0786 11.4933 29.0786 11.104C29.0786 10.816 29.1373 10.56 29.2546 10.336C29.3773 10.1067 29.5453 9.91467 29.7586 9.76C29.9773 9.6 30.2253 9.48 30.5026 9.4C30.7853 9.31467 31.0813 9.272 31.3906 9.272C31.6573 9.272 31.9453 9.30667 32.2546 9.376C32.5693 9.44533 32.86 9.56 33.1266 9.72C33.2333 9.784 33.308 9.86667 33.3506 9.968C33.3933 10.064 33.4066 10.1653 33.3906 10.272C33.38 10.3733 33.34 10.4613 33.2706 10.536C33.2066 10.6107 33.116 10.6587 32.9986 10.68C32.8866 10.696 32.7506 10.6667 32.5906 10.592C32.4146 10.5013 32.2173 10.432 31.9986 10.384C31.7853 10.3307 31.5773 10.304 31.3746 10.304C31.1613 10.304 30.972 10.3333 30.8066 10.392C30.6466 10.4507 30.5213 10.5307 30.4306 10.632C30.3453 10.7333 30.3026 10.8533 30.3026 10.992C30.3026 11.152 30.3533 11.28 30.4546 11.376C30.5613 11.4667 30.7186 11.5387 30.9266 11.592L31.8226 11.808C32.2813 11.9147 32.628 12.0933 32.8626 12.344C33.1026 12.5947 33.2226 12.896 33.2226 13.248C33.2226 13.5573 33.1586 13.8267 33.0306 14.056C32.9026 14.2853 32.724 14.4773 32.4946 14.632C32.2706 14.7813 32.012 14.896 31.7186 14.976C31.4306 15.0507 31.1266 15.088 30.8066 15.088ZM35.6304 15.072C35.4278 15.072 35.2784 15.008 35.1824 14.88C35.0918 14.7467 35.0651 14.568 35.1024 14.344L35.7264 10.384H34.4144C34.2438 10.384 34.1104 10.3467 34.0144 10.272C33.9184 10.1973 33.8704 10.096 33.8704 9.968C33.8704 9.776 33.9238 9.62667 34.0304 9.52C34.1424 9.41333 34.2944 9.36 34.4864 9.36H38.4464C38.6224 9.36 38.7558 9.39733 38.8464 9.472C38.9424 9.54133 38.9904 9.64 38.9904 9.768C38.9904 9.96 38.9371 10.112 38.8304 10.224C38.7238 10.3307 38.5744 10.384 38.3824 10.384H36.9744L36.3264 14.448C36.2944 14.6507 36.2198 14.8053 36.1024 14.912C35.9904 15.0187 35.8331 15.072 35.6304 15.072ZM38.2923 15.072C38.1483 15.072 38.0256 15.04 37.9243 14.976C37.8283 14.9067 37.7723 14.8187 37.7563 14.712C37.735 14.6 37.7643 14.4773 37.8443 14.344L40.7083 9.712C40.799 9.56267 40.8976 9.456 41.0043 9.392C41.111 9.32267 41.247 9.288 41.4123 9.288C41.5776 9.288 41.7136 9.33067 41.8203 9.416C41.9323 9.50133 42.0123 9.62933 42.0603 9.8L43.4123 14.32C43.4603 14.4853 43.4683 14.624 43.4363 14.736C43.4043 14.8427 43.343 14.9253 43.2523 14.984C43.1616 15.0427 43.0523 15.072 42.9243 15.072C42.743 15.072 42.6043 15.0293 42.5083 14.944C42.4176 14.8533 42.3483 14.7147 42.3003 14.528L42.0363 13.52L42.3963 13.776H39.1483L39.5883 13.544L38.9083 14.712C38.839 14.8293 38.7536 14.92 38.6523 14.984C38.5563 15.0427 38.4363 15.072 38.2923 15.072ZM41.2683 10.68L39.8923 13.032L39.7163 12.808H42.1483L41.9083 13.056L41.2843 10.68H41.2683ZM44.6998 15.072C44.5184 15.072 44.3798 15.0133 44.2838 14.896C44.1931 14.7733 44.1638 14.6027 44.1958 14.384L44.9238 9.816C44.9558 9.64 45.0198 9.50933 45.1158 9.424C45.2171 9.33333 45.3424 9.288 45.4918 9.288C45.6518 9.288 45.7718 9.32 45.8518 9.384C45.9371 9.44267 46.0224 9.54133 46.1078 9.68L48.3078 13.36H48.0918L48.6438 9.864C48.6758 9.66667 48.7451 9.52267 48.8518 9.432C48.9638 9.336 49.1158 9.288 49.3078 9.288C49.4891 9.288 49.6198 9.34933 49.6998 9.472C49.7851 9.58933 49.8118 9.75467 49.7798 9.968L49.0598 14.536C49.0331 14.712 48.9744 14.8453 48.8838 14.936C48.7931 15.0267 48.6731 15.072 48.5238 15.072C48.3638 15.072 48.2358 15.04 48.1398 14.976C48.0438 14.912 47.9531 14.8107 47.8678 14.672L45.6678 11H45.8838L45.3318 14.496C45.3051 14.688 45.2411 14.832 45.1398 14.928C45.0384 15.024 44.8918 15.072 44.6998 15.072Z" fill="#285346"></path>
                  </svg></div>
                  </div>
                </a>`;
    
              wrappers.forEach(w => w.insertAdjacentHTML('beforeend', slideHTML));
            });
          } else {
            flashdata?.classList.add('hidden');
          }
        })
        .catch(err => console.error('Terjadi kesalahan:', err));
    }
    
    document.addEventListener('DOMContentLoaded', loadFlashSale);
    
        
    
    function animatePopular() {
        const cards = document.querySelectorAll('.relative.card-animate');
    
        let delayIndex = 0;
    
        cards.forEach(card => {
            if (card.style.display !== 'none') {
                card.classList.remove('show');
    
                setTimeout(() => {
                    card.classList.add('show');
                }, delayIndex * 100);
    
                delayIndex++;
            }
        });
    }

    function loadPopularGames() {
      const gameDetailBaseUrl = '<?= base_url("id-id/") ?>';
      const gameImageBaseUrl = '<?= base_url("img/games/") ?>';
      const popularBadgeSvg = '<svg width="4062" height="550" viewBox="0 0 4062 550" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-6 w-auto"><path d="M150.875 35.2392C159.905 31.8379 169.379 29.7613 179.003 29.0741L582.631 0.254668C588.889 -0.192139 595.174 -0.0490795 601.405 0.681951L927.048 38.8876C934.028 39.7065 941.075 39.7874 948.071 39.1289L1341.58 2.09315C1359.05 0.44869 1376.65 3.43145 1392.6 10.7418L1472.23 47.2234C1487.84 54.3775 1505.03 57.3896 1522.15 55.9696L1999.28 16.3859C2005.6 15.8614 2011.96 15.9397 2018.27 16.6199L2486.82 67.1436L3006.12 77.5007C3011.2 77.6021 3016.29 77.3155 3021.33 76.6434L3479.17 15.5973H3697.05C3708.42 15.5973 3719.72 17.5396 3730.45 21.3403L3870.06 70.8146C3882.8 75.3268 3894.48 82.3722 3904.42 91.5256L4058.59 233.565C4064.13 238.668 4062.26 247.829 4055.16 250.345L3992.29 272.635C3991 273.093 3989.81 273.81 3988.81 274.744L3891.61 365.321C3890.55 366.306 3888.83 365.879 3888.35 364.514L3848.28 249.159C3847.32 246.395 3845.19 244.19 3842.47 243.126L3722.12 196.141C3709.71 191.294 3696.27 189.669 3683.06 191.415C3659.83 194.485 3639.16 207.711 3626.65 227.517L3512.2 408.643C3508.06 415.19 3498.37 414.752 3494.84 407.859L3441.93 304.511C3421.91 265.413 3365.59 266.722 3347.41 306.707C3346.15 309.489 3342.78 310.607 3340.1 309.134L3146.7 202.794C3124.09 190.364 3095.96 194.585 3078 213.104C3069.08 222.294 3063.51 234.206 3062.16 246.937L3047.35 386.528C3047.17 388.24 3045.06 388.938 3043.89 387.669L2931.54 265.188C2917.3 249.66 2898.51 239.029 2877.87 234.81L2748.34 208.339C2746.52 207.967 2744.63 208.11 2742.88 208.751L2714.72 219.107C2690 228.195 2669.86 246.668 2658.68 270.514L2585.63 426.341C2585.01 427.665 2583.75 428.58 2582.3 428.764C2561.06 431.458 2541.11 418 2535.66 397.297L2499.13 258.654C2498.33 255.606 2496.14 253.115 2493.22 251.932L2250.51 153.663C2210.71 137.55 2165.07 148.64 2137.1 181.219L2095.82 229.302C2093.7 231.782 2090.43 232.981 2087.2 232.469C2051.75 226.846 2016.19 241.867 1995.5 271.201L1801.84 545.772C1798.02 551.194 1790.07 551.456 1785.9 546.298L1680.38 415.87C1665.27 397.203 1643.96 384.593 1620.33 380.345L1423.48 344.962C1421.42 344.592 1419.53 343.584 1418.07 342.082L1318.59 239.525C1292.01 212.126 1252.16 202.247 1215.86 214.061L1114.39 247.09C1101.39 251.318 1087.17 249.149 1076.03 241.24C1066.2 234.26 1053.9 231.709 1042.1 234.203L1030.35 236.689C1016.16 239.69 1001.38 238.246 988.041 232.554L837.043 168.14C831.144 165.624 824.435 169.231 823.282 175.539L782.203 400.221C780.248 410.911 765.047 411.25 762.619 400.657L725.369 238.19C713.437 186.146 662.723 152.657 610.174 162.12L548.549 173.219C498 182.322 462.568 228.239 466.578 279.444L467.879 296.053C468.747 307.129 453.609 311.149 448.866 301.102L406.21 210.735C392.214 181.084 364.237 160.467 331.771 155.88L301.049 151.539C254.64 144.981 214.228 183.369 218.393 230.053C218.93 236.071 212.321 240.084 207.229 236.831L4.61844 107.418C-2.32095 102.985 -1.22927 92.5346 6.47634 89.632L150.875 35.2392Z" fill="#98C4E7"></path><path d="M150.87 35.2565C159.903 31.8526 169.381 29.7744 179.009 29.0866L582.627 0.255376C588.887 -0.191815 595.176 -0.0486358 601.409 0.683022L927.044 38.9042C934.027 39.7238 941.076 39.8047 948.076 39.1457L1341.57 2.09539C1359.05 0.449569 1376.65 3.43463 1392.61 10.7504L1472.22 47.2406C1487.84 54.4 1505.04 57.4144 1522.16 55.9933L1999.27 16.3937C2005.6 15.8687 2011.96 15.9471 2018.27 16.6279L2486.82 67.173L3006.11 77.5345C3011.2 77.636 3016.29 77.3491 3021.33 76.6764L3479.17 15.6044H3697.04C3708.42 15.6044 3719.72 17.5482 3730.45 21.3519L3870.06 70.8445C3882.79 75.3593 3894.48 82.4082 3904.42 91.5655L4058.6 233.673C4064.14 238.776 4062.26 247.935 4055.17 250.451L3992.92 272.527C3991.23 273.129 3989.4 273.262 3987.63 272.911L3882.38 251.989C3859.37 247.415 3835.49 251.076 3814.9 262.33L3753.55 295.877C3748.49 298.645 3742.15 296.569 3739.7 291.345L3726.3 262.741C3706.36 220.177 3659.48 197.243 3613.64 207.633L3576.55 216.04C3565.35 218.579 3553.8 219.169 3542.4 217.787L3311.93 189.836H3048.61C3026.04 189.836 3004.13 197.47 2986.45 211.496L2853.24 317.183C2849.38 320.249 2843.85 320.038 2840.23 316.686L2806.53 285.477C2773.35 254.749 2723.67 250.116 2685.38 274.177L2675.13 280.615C2672.76 282.109 2669.86 282.534 2667.15 281.787L2576.58 256.776C2559.13 251.959 2540.71 251.966 2523.27 256.797L2466.01 272.654C2464.14 273.172 2462.17 273.135 2460.32 272.549L2415.16 258.218C2388.44 249.738 2359.38 252.865 2335.08 266.836L2294.8 289.991C2291.6 291.827 2287.65 291.758 2284.53 289.81L2082 163.7C2081.57 163.435 2081.19 163.11 2080.86 162.734C2060.84 139.977 2025.56 139.458 2004.89 161.616L1813.74 366.5C1809.38 371.167 1801.83 370.615 1798.2 365.364L1746.85 291.073C1705.5 231.24 1616.13 234.168 1578.78 296.58L1563.03 322.9C1560.07 327.846 1553.55 329.272 1548.8 326.013L1372.84 205.433C1351.66 190.921 1325.72 185.109 1300.37 189.201L1162.44 211.471C1160.84 211.73 1159.19 211.593 1157.65 211.073L967.643 146.926C948.061 140.315 926.912 139.934 907.105 145.835L805.731 176.036C790.743 180.501 774.917 181.388 759.524 178.627L704.022 168.672C684.56 165.181 664.493 167.947 646.701 176.573L632.546 183.436C622.662 188.228 611.446 189.526 600.729 187.117L565.288 179.15C553.119 176.415 541.553 185.67 541.553 198.143C541.553 210.258 530.605 219.43 518.677 217.308L164.491 154.289L14.8691 105.535C5.88452 102.608 5.5984 90.002 14.4409 86.6697L150.87 35.2565Z" fill="#D1E6F7"></path><path d="M150.884 35.2036C159.908 31.8077 169.375 29.7346 178.992 29.0485L582.639 0.253482C588.891 -0.192527 595.172 -0.049723 601.397 0.680008L927.058 38.8534C934.031 39.6709 941.071 39.7516 948.062 39.0943L1341.6 2.08881C1359.06 0.447158 1376.64 3.42514 1392.59 10.724L1472.24 47.1882C1487.84 54.3311 1505.02 57.3384 1522.13 55.9209L1999.29 16.3702C2005.6 15.8466 2011.95 15.9248 2018.26 16.6037L2486.82 67.083L3006.12 77.4309C3011.2 77.5322 3016.28 77.246 3021.32 76.5751L3479.17 15.583H3697.06C3708.43 15.583 3719.72 17.522 3730.43 21.3165L3870.07 70.7528C3882.8 75.2596 3894.48 82.2977 3904.42 91.4429L4038.82 215.155C4046.63 222.342 4039.34 235.141 4029.17 232.09L3703.98 134.474C3689.95 130.265 3675.18 129.186 3660.69 131.314L3456.39 161.33C3448.47 162.494 3440.43 162.702 3432.45 161.948L2860.04 107.86C2851.07 107.013 2842.03 107.381 2833.16 108.955L2258.88 210.876C2256.33 211.33 2253.7 210.772 2251.54 209.322L2087.5 98.7436C2067.28 85.1087 2042.76 79.3374 2018.58 82.5159L1338.5 171.895C1329.97 173.016 1321.33 173.032 1312.8 171.943L872.519 115.747C866.45 114.973 860.323 114.757 854.215 115.102L183.23 153.024C170.845 153.724 158.438 152.114 146.643 148.275L14.9086 105.407C5.91892 102.482 5.6329 89.8686 14.4808 86.5388L150.884 35.2036Z" fill="white"></path></svg>';

      $.ajax({
        url: '<?= base_url("id-id/PopularGamesGet") ?>',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
          $('#popular-cards-container').empty();

          response.forEach(function(game) {
            $('#popular-cards-container').append(`
              <li class="relative [--card-padding:theme(spacing.2)] [--card-radius:theme(borderRadius.2xl)] card-animate">
                <a class="flex items-center gap-x-2 rounded-[--card-radius] bg-muted text-foreground duration-300 ease-in-out hover:shadow-2xl hover:ring-2 hover:ring-primary hover:ring-offset-2 hover:ring-offset-background md:gap-x-3 bg-title-product bg-popular-background text-popular-foreground bg-popular-image bg-cover bg-center bg-no-repeat" href="${gameDetailBaseUrl}${game.slug}" style="outline: none;">
                  <div class="flex items-center gap-3 p-[--card-padding]">
                    <img alt="${game.nama}" fetchpriority="high" width="56" height="56" decoding="async" data-nimg="1" class="aspect-square h-14 w-14 rounded-[calc(var(--card-radius)-var(--card-padding))] object-cover object-center duration-300 group-hover/recommendation:scale-110 group-hover/recommendation:shadow-2xl md:h-20 md:w-20" sizes="100vw" src="${gameImageBaseUrl}${game.gambar}" style="color: transparent;">
                    <div class="relative flex w-full flex-col">
                      <h2 class="w-[80px] truncate text-xxs font-semibold text-foreground sm:w-[125px] md:w-[150px] md:text-base lg:w-[175px]">${game.nama}</h2>
                      <p class="text-xxs text-foreground md:text-sm">${game.sub_nama}</p>
                    </div>
                  </div>
                </a>
                <div class="absolute -right-[5px] -top-[5px]">${popularBadgeSvg}</div>
              </li>
            `);
          });
          animatePopular()
        },
        error: function(xhr, status, error) {
          console.error(xhr.responseText);
        }
      });
    }

    $(document).ready(function() {
      loadPopularGames();
    });

    // Load Games

    function animateCards() {
        const cards = document.querySelectorAll('.card-tabs.card-animate');
    
        let delayIndex = 0;
    
        cards.forEach(card => {
            if (card.style.display !== 'none') {
                card.classList.remove('show');
    
                setTimeout(() => {
                    card.classList.add('show');
                }, delayIndex * 100);
    
                delayIndex++;
            }
        });
    }
    
    function loadGames() {
      $.ajax({
        url: '<?= base_url("id-id/GamesGet") ?>',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
          const container = $('#cards-container');
          container.empty();
    
          response.forEach(function(game) {
            container.append(`
              <a class="group relative card-tabs card-animate" tabindex="0" href="<?= base_url("id-id/") ?>${game.slug}" data-category="${game.kategori}" style="display: none;">
                <div class="relative transform overflow-hidden rounded-xl bg-muted duration-300 ease-in-out hover:rotate-3 hover:shadow-2xl hover:ring-2 hover:ring-primary hover:ring-offset-2 hover:ring-offset-background">
                  <img alt="${game.nama}" fetchpriority="high" width="192" height="288" decoding="async" class="aspect-square rounded-t-xl object-cover object-center" sizes="100vw" src="<?= base_url("/img/games/") ?>${game.gambar}" style="color: transparent;">
                  <div class="rounded-b-xl bg-muted py-2">
                    <div class="flex flex-col px-3 py-1">
                      <h2 class="truncate text-sm font-semibold text-foreground sm:text-base">${game.nama}</h2>
                      <p class="truncate text-xxs text-foreground sm:text-xs">${game.sub_nama}</p>
                    </div>
                  </div>
                  <svg width="2622" height="647" viewBox="0 0 2622 647" fill="none" xmlns="http://www.w3.org/2000/svg" class="absolute -left-[9.5px] -top-[11px] h-8 w-auto"><path d="M2533.94 161.735C2520.9 152.77 2505.91 147.03 2490.22 144.985L2254.91 114.329C2243.63 112.859 2232.18 113.325 2221.05 115.706L2033.48 155.859C2021.03 158.525 2008.18 158.787 1995.63 156.632L1781.94 119.936C1753.02 114.97 1723.38 122.954 1700.87 141.772L1688.35 152.238C1666.38 170.612 1637.57 178.678 1609.25 174.391L1339.71 133.591C1328.33 131.868 1316.74 132.123 1305.44 134.345L1021.42 190.226C1016.25 191.242 1011.01 191.849 1005.75 192.04L682.448 203.806C676.299 204.029 670.143 203.685 664.058 202.777L383.919 160.989C379.035 160.261 374.104 159.895 369.166 159.895H260.773C250.382 159.895 240.054 161.514 230.162 164.695L144.092 192.37C120.527 199.948 100.61 215.995 88.1933 237.409L16.7967 360.542C12.6278 367.732 18.5396 376.574 26.7768 375.47L86.051 367.521C88.6784 367.168 91.3382 367.874 93.4458 369.482L132.466 399.252C134.117 400.511 135.335 402.254 135.951 404.237L177.576 538.313C179.657 545.015 187.813 547.545 193.322 543.197L364.511 408.088C400.384 379.775 452.163 384.595 482.194 419.042C483.749 420.825 485.972 421.886 488.337 421.974L589.927 425.737C604.497 426.277 618.772 429.996 631.753 436.633L699.961 471.511C711.242 477.28 721.323 485.139 729.67 494.672L793.485 567.556L829.578 601.703C840.704 612.229 854.099 620.059 868.73 624.588L928.969 643.237C932.201 644.237 935.721 643.535 938.322 641.371L966.769 617.703L1088.59 488.821C1090.23 487.093 1092.43 486.008 1094.79 485.763C1128.12 482.318 1160.95 495.909 1182.09 521.908L1186.13 526.878C1187.94 529.11 1190.63 530.452 1193.5 530.562L1236.49 532.207C1281.32 533.922 1319.52 565.286 1329.93 608.925L1336.82 637.808C1338.81 646.125 1349.64 648.277 1354.65 641.349L1439.49 524.1C1469.26 482.962 1525.13 470.664 1569.42 495.503L1617.53 522.485C1620.98 524.421 1625.25 524.138 1628.42 521.765L1665.11 494.27C1688.17 476.987 1719 474.172 1744.81 486.993L1759.64 494.36C1796.51 512.674 1840.78 491.51 1849.67 451.318C1857.39 416.445 1892.4 394.846 1927.03 403.588L1959.59 411.807L2038.57 426.481C2040.88 426.911 2042.97 428.142 2044.47 429.959L2172.04 585.018C2173.1 586.308 2175.19 585.805 2175.54 584.172L2223.97 361.308C2231.13 328.344 2266.8 310.317 2297.59 324.105C2313.77 331.352 2332.5 330.049 2347.52 320.63L2361.4 311.928C2368.7 307.353 2376.66 303.931 2385 301.781L2484.54 276.117L2609.52 233.024C2617.28 230.348 2618.68 219.978 2611.92 215.329L2533.94 161.735Z" fill="#98C4E7"></path><path d="M2533.94 161.735C2520.9 152.77 2505.91 147.03 2490.22 144.985L2254.91 114.329C2243.63 112.859 2232.18 113.325 2221.05 115.706L2033.48 155.859C2021.03 158.525 2008.18 158.787 1995.63 156.632L1781.94 119.936C1753.02 114.97 1723.38 122.954 1700.87 141.772L1688.35 152.238C1666.38 170.612 1637.57 178.678 1609.25 174.391L1339.71 133.591C1328.33 131.868 1316.74 132.123 1305.44 134.345L1021.42 190.226C1016.25 191.242 1011.01 191.849 1005.75 192.04L683.138 203.78C676.533 204.021 669.92 203.606 663.396 202.541L410.066 161.2C404.742 160.332 399.356 159.895 393.961 159.895H275.489C266.143 159.895 256.843 161.205 247.86 163.787L145.548 193.199C121.095 200.229 100.242 216.314 87.2337 238.18L1.43157 382.411C-2.94533 389.768 3.34423 398.866 11.7734 397.37L65.8432 387.773C66.4201 387.671 67.0049 387.619 67.5908 387.619H91.7493C127.364 387.619 160.29 406.56 178.194 437.347L211.258 494.202C215.047 500.717 224.406 500.859 228.391 494.462L267.441 431.775C271.554 425.172 276.424 419.071 281.952 413.597L323.445 372.504C349.312 346.887 387.057 337.351 421.987 347.608L460.058 358.787C487.958 366.98 510.911 386.912 522.934 413.388L626.223 640.836C629.626 648.331 640.121 648.734 644.089 641.522L726.134 492.428C728.04 488.964 731.807 486.949 735.746 487.285L850.677 497.1C852.578 497.262 854.358 498.104 855.689 499.472C886.913 531.565 938.491 531.48 969.609 499.285L1023.74 443.276C1026.32 440.612 1030.15 439.59 1033.71 440.62L1076.81 453.091C1087.64 456.224 1098.91 457.504 1110.17 456.878L1196.41 452.078C1198.17 451.981 1199.8 451.128 1200.88 449.741C1214.32 432.488 1235.98 423.77 1257.63 426.902L1266.01 428.115C1269.3 428.591 1272.51 426.862 1273.92 423.855L1323.81 317.687C1327.68 309.431 1339.69 310.254 1342.4 318.962L1381.69 444.93C1383.69 451.344 1391.32 454 1396.87 450.214L1448.61 414.932C1473.9 397.683 1505.7 392.971 1534.91 402.145L1614.27 427.067C1617.87 428.2 1621.82 427.2 1624.45 424.481L1660.3 387.439C1692.38 354.304 1742.95 347.399 1782.73 370.723L1788.65 374.195C1791.63 375.94 1795.29 376.027 1798.35 374.427L1890.05 326.407C1910.45 315.724 1934.22 313.436 1956.29 320.031L1990.39 330.227C2004.98 334.589 2020.75 329.478 2030.01 317.386C2043.11 300.284 2068.05 298.097 2083.92 312.66L2110.89 337.404C2125.74 351.027 2148.89 349.749 2162.15 334.574L2167.67 328.25C2176.81 317.787 2192.44 316.071 2203.64 324.3C2214.02 331.933 2228.37 331.072 2237.76 322.251L2252.63 308.291C2262.13 299.371 2274.68 294.406 2287.71 294.406H2486.63C2504.61 294.406 2522.26 289.557 2537.71 280.371L2614.82 234.545C2621.1 230.817 2621.39 221.841 2615.38 217.707L2533.94 161.735Z" fill="#D1E6F7"></path><path d="M2558.31 178.481C2529.62 158.768 2490.58 145.032 2447.14 139.372L2296.74 119.779C2262.32 115.295 2226.55 116.066 2192.92 121.958C2185.14 123.32 2177.27 124.124 2169.37 123.921L2020.11 120.085C2012.22 119.882 2004.38 120.761 1996.5 121.117C1943.79 123.502 1812.97 94.5996 1774.07 87.92L1451.97 1.78603C1409.77 -5.46081 1304.76 10.337 1279.7 31.2839C1255.34 51.6499 1002.06 94.1876 960.653 87.92C922.019 82.0717 998.463 80.4811 960.653 87.92L649.761 96.7694L453.157 156.355C421.772 157.497 482.146 163.408 453.157 156.355C428.147 150.271 480.287 156.355 453.157 156.355L323.578 139.372C265.595 139.372 198.525 145.277 159.852 170.282L134.942 186.388C116.819 198.106 102.926 211.802 94.0796 226.672L17.327 355.691C10.3856 367.359 35.1414 376.585 50.6217 368.099L161.954 307.068C209.685 280.902 280.162 274.232 339.807 290.235C375.326 299.765 415.639 301.451 453.157 294.977L698.625 252.618C751.446 243.503 808.392 247.156 856.483 262.742L1144.4 356.061C1154.72 359.406 1167.78 356.982 1172.81 350.787L1209.13 306.08C1255.47 249.032 1371.1 223.143 1471.71 247.29L1686.91 298.942C1736.24 310.781 1791.63 310.946 1841.16 299.399L2008.23 260.458C2043.72 252.186 2082.51 249.86 2120.18 253.748L2407.68 283.422C2474.24 290.291 2542.35 277.617 2589.52 249.586L2615.38 234.217C2622.69 229.872 2623.12 223.025 2616.37 218.385L2558.31 178.481Z" fill="white"></path></svg>
                </div>
              </a>
            `);
          });
    
          updateCardDisplay();
          initShowMore();
          animateCards();
        },
        error: function(xhr, status, error) {
          console.error(xhr.responseText);
        }
      });
    }

    function updateCardDisplay() {
      const activeTab = document.querySelector('.tab.active');
      if (!activeTab) return;
    
      const activeCategory = activeTab.getAttribute('data-category');
    
      document.querySelectorAll('.card-tabs').forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        card.style.display = (cardCategory === activeCategory || activeCategory === 'Semua') ? 'flex' : 'none';
      });
    }
    
    function initShowMore() {
      const showAllButton = document.getElementById("showAllButton2");
      const buttonContainer = document.getElementById("buttonContainer2");
    
      let visibleItems = 12;
    
      function updateVisibility() {
        const activeTab = document.querySelector('.tab.active');
        const activeCategory = activeTab ? activeTab.getAttribute('data-category') : 'Semua';
    
        const cards = Array.from(document.querySelectorAll('.card-tabs')).filter(card =>
          activeCategory === 'Semua' || card.getAttribute('data-category') === activeCategory
        );
    
        cards.forEach((card, index) => {
          const wasHidden = card.style.display === 'none' || card.style.display === '';
    
          if (index < visibleItems) {
            card.style.display = 'flex';
    
            if (wasHidden) {
              card.classList.remove("show");
              card.classList.add("card-animate");
    
              requestAnimationFrame(() => {
                card.classList.add("show");
              });
            }
    
          } else {
            card.style.display = 'none';
          }
        });
    
        buttonContainer.style.display = visibleItems >= cards.length ? 'none' : 'block';
      }
    
      updateVisibility();
    
      showAllButton.addEventListener('click', () => {
        visibleItems += 12;
        updateVisibility();
      });
    
      const tabs = document.querySelectorAll('.tab');
      tabs.forEach(tab => {
        tab.addEventListener('click', () => {
          visibleItems = 12;
          updateVisibility();
        });
      });
    }

    document.addEventListener('DOMContentLoaded', function() {
      const tabs = document.querySelectorAll('.tab');
    
      tabs[0].classList.add('active');
    
      tabs.forEach(tab => {
        tab.addEventListener('click', function(event) {
          event.preventDefault();
    
          tabs.forEach(t => t.classList.remove('active'));
          this.classList.add('active');
    
          updateCardDisplay();
          animateCards();
        });
      });
    
      loadGames();
    });

    function loadNews() {
      const baseUrl = "<?= base_url() ?>";

      $.ajax({
        url: baseUrl + '/id-id/NewsGet',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
          $('#berita-container').empty();

          const dataBerita = response.berita;
          const usernameArticles = response.webSettings;

          dataBerita.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));

          dataBerita.forEach(function(berita) {
            const beritaHTML = `
            <a href="${baseUrl}id-id/articles/${berita.slug}" class="group duration-500 ease-out [--bg-size:300%]" target="_blank" rel="noopener noreferrer" style="outline: none;">
              <div class="relative flex aspect-[9/14] w-48 shrink-0 snap-start scroll-ml-[var(--scroll-padding)] flex-col justify-end rounded-xl shadow-lg duration-200 ease-in-out group-hover:scale-105 group-hover:ring-2 group-hover:ring-primary group-hover:ring-offset-2 group-hover:ring-offset-background sm:aspect-[3/4] sm:w-72 md:w-[24.6rem] md:rounded-3xl" style="opacity: 1;">
                <img alt="${berita.judul}" loading="lazy" width="1000" height="1000" decoding="async" data-nimg="1" class="absolute inset-x-0 top-0 aspect-square w-full rounded-t-xl object-cover md:rounded-t-3xl" src="${baseUrl}/img/berita/${berita.gambar}" style="color: transparent;">
                <div aria-hidden="true" class="absolute inset-0 rounded-xl bg-gradient-to-t from-black from-[calc(7/16*100%)] ring-1 ring-inset ring-black/10 sm:from-25% md:rounded-3xl"></div>
                <figure class="relative p-4 md:p-10">
                  <blockquote>
                    <p class="relative line-clamp-3 text-sm/5 text-white sm:text-lg/6 md:text-xl/7">${berita.judul}</p>
                  </blockquote>
                  <figcaption class="mt-4 border-t border-t-white/10 pt-4 md:mt-6 md:pt-6">
                    <p class="text-xs/4 font-medium text-white sm:text-sm/6">${usernameArticles}</p>
                    <p class="text-xs/4 font-medium sm:text-sm/6">
                      <span class="line-clamp-3 bg-gradient-to-r from-[#fff1be] from-[28%] via-[#ee87cb] via-[70%] to-[#fff1be] bg-[length:var(--bg-size)_100%] bg-clip-text text-transparent group-hover:animate-gradient">${berita.judul}</span>
                    </p>
                  </figcaption>
                </figure>
                <svg width="2622" height="647" viewBox="0 0 2622 647" fill="none" xmlns="http://www.w3.org/2000/svg" class="absolute -left-[9.5px] -top-[11px] h-8 w-auto"><path d="M2533.94 161.735C2520.9 152.77 2505.91 147.03 2490.22 144.985L2254.91 114.329C2243.63 112.859 2232.18 113.325 2221.05 115.706L2033.48 155.859C2021.03 158.525 2008.18 158.787 1995.63 156.632L1781.94 119.936C1753.02 114.97 1723.38 122.954 1700.87 141.772L1688.35 152.238C1666.38 170.612 1637.57 178.678 1609.25 174.391L1339.71 133.591C1328.33 131.868 1316.74 132.123 1305.44 134.345L1021.42 190.226C1016.25 191.242 1011.01 191.849 1005.75 192.04L682.448 203.806C676.299 204.029 670.143 203.685 664.058 202.777L383.919 160.989C379.035 160.261 374.104 159.895 369.166 159.895H260.773C250.382 159.895 240.054 161.514 230.162 164.695L144.092 192.37C120.527 199.948 100.61 215.995 88.1933 237.409L16.7967 360.542C12.6278 367.732 18.5396 376.574 26.7768 375.47L86.051 367.521C88.6784 367.168 91.3382 367.874 93.4458 369.482L132.466 399.252C134.117 400.511 135.335 402.254 135.951 404.237L177.576 538.313C179.657 545.015 187.813 547.545 193.322 543.197L364.511 408.088C400.384 379.775 452.163 384.595 482.194 419.042C483.749 420.825 485.972 421.886 488.337 421.974L589.927 425.737C604.497 426.277 618.772 429.996 631.753 436.633L699.961 471.511C711.242 477.28 721.323 485.139 729.67 494.672L793.485 567.556L829.578 601.703C840.704 612.229 854.099 620.059 868.73 624.588L928.969 643.237C932.201 644.237 935.721 643.535 938.322 641.371L966.769 617.703L1088.59 488.821C1090.23 487.093 1092.43 486.008 1094.79 485.763C1128.12 482.318 1160.95 495.909 1182.09 521.908L1186.13 526.878C1187.94 529.11 1190.63 530.452 1193.5 530.562L1236.49 532.207C1281.32 533.922 1319.52 565.286 1329.93 608.925L1336.82 637.808C1338.81 646.125 1349.64 648.277 1354.65 641.349L1439.49 524.1C1469.26 482.962 1525.13 470.664 1569.42 495.503L1617.53 522.485C1620.98 524.421 1625.25 524.138 1628.42 521.765L1665.11 494.27C1688.17 476.987 1719 474.172 1744.81 486.993L1759.64 494.36C1796.51 512.674 1840.78 491.51 1849.67 451.318C1857.39 416.445 1892.4 394.846 1927.03 403.588L1959.59 411.807L2038.57 426.481C2040.88 426.911 2042.97 428.142 2044.47 429.959L2172.04 585.018C2173.1 586.308 2175.19 585.805 2175.54 584.172L2223.97 361.308C2231.13 328.344 2266.8 310.317 2297.59 324.105C2313.77 331.352 2332.5 330.049 2347.52 320.63L2361.4 311.928C2368.7 307.353 2376.66 303.931 2385 301.781L2484.54 276.117L2609.52 233.024C2617.28 230.348 2618.68 219.978 2611.92 215.329L2533.94 161.735Z" fill="#98C4E7"></path><path d="M2533.94 161.735C2520.9 152.77 2505.91 147.03 2490.22 144.985L2254.91 114.329C2243.63 112.859 2232.18 113.325 2221.05 115.706L2033.48 155.859C2021.03 158.525 2008.18 158.787 1995.63 156.632L1781.94 119.936C1753.02 114.97 1723.38 122.954 1700.87 141.772L1688.35 152.238C1666.38 170.612 1637.57 178.678 1609.25 174.391L1339.71 133.591C1328.33 131.868 1316.74 132.123 1305.44 134.345L1021.42 190.226C1016.25 191.242 1011.01 191.849 1005.75 192.04L683.138 203.78C676.533 204.021 669.92 203.606 663.396 202.541L410.066 161.2C404.742 160.332 399.356 159.895 393.961 159.895H275.489C266.143 159.895 256.843 161.205 247.86 163.787L145.548 193.199C121.095 200.229 100.242 216.314 87.2337 238.18L1.43157 382.411C-2.94533 389.768 3.34423 398.866 11.7734 397.37L65.8432 387.773C66.4201 387.671 67.0049 387.619 67.5908 387.619H91.7493C127.364 387.619 160.29 406.56 178.194 437.347L211.258 494.202C215.047 500.717 224.406 500.859 228.391 494.462L267.441 431.775C271.554 425.172 276.424 419.071 281.952 413.597L323.445 372.504C349.312 346.887 387.057 337.351 421.987 347.608L460.058 358.787C487.958 366.98 510.911 386.912 522.934 413.388L626.223 640.836C629.626 648.331 640.121 648.734 644.089 641.522L726.134 492.428C728.04 488.964 731.807 486.949 735.746 487.285L850.677 497.1C852.578 497.262 854.358 498.104 855.689 499.472C886.913 531.565 938.491 531.48 969.609 499.285L1023.74 443.276C1026.32 440.612 1030.15 439.59 1033.71 440.62L1076.81 453.091C1087.64 456.224 1098.91 457.504 1110.17 456.878L1196.41 452.078C1198.17 451.981 1199.8 451.128 1200.88 449.741C1214.32 432.488 1235.98 423.77 1257.63 426.902L1266.01 428.115C1269.3 428.591 1272.51 426.862 1273.92 423.855L1323.81 317.687C1327.68 309.431 1339.69 310.254 1342.4 318.962L1381.69 444.93C1383.69 451.344 1391.32 454 1396.87 450.214L1448.61 414.932C1473.9 397.683 1505.7 392.971 1534.91 402.145L1614.27 427.067C1617.87 428.2 1621.82 427.2 1624.45 424.481L1660.3 387.439C1692.38 354.304 1742.95 347.399 1782.73 370.723L1788.65 374.195C1791.63 375.94 1795.29 376.027 1798.35 374.427L1890.05 326.407C1910.45 315.724 1934.22 313.436 1956.29 320.031L1990.39 330.227C2004.98 334.589 2020.75 329.478 2030.01 317.386C2043.11 300.284 2068.05 298.097 2083.92 312.66L2110.89 337.404C2125.74 351.027 2148.89 349.749 2162.15 334.574L2167.67 328.25C2176.81 317.787 2192.44 316.071 2203.64 324.3C2214.02 331.933 2228.37 331.072 2237.76 322.251L2252.63 308.291C2262.13 299.371 2274.68 294.406 2287.71 294.406H2486.63C2504.61 294.406 2522.26 289.557 2537.71 280.371L2614.82 234.545C2621.1 230.817 2621.39 221.841 2615.38 217.707L2533.94 161.735Z" fill="#D1E6F7"></path><path d="M2558.31 178.481C2529.62 158.768 2490.58 145.032 2447.14 139.372L2296.74 119.779C2262.32 115.295 2226.55 116.066 2192.92 121.958C2185.14 123.32 2177.27 124.124 2169.37 123.921L2020.11 120.085C2012.22 119.882 2004.38 120.761 1996.5 121.117C1943.79 123.502 1812.97 94.5996 1774.07 87.92L1451.97 1.78603C1409.77 -5.46081 1304.76 10.337 1279.7 31.2839C1255.34 51.6499 1002.06 94.1876 960.653 87.92C922.019 82.0717 998.463 80.4811 960.653 87.92L649.761 96.7694L453.157 156.355C421.772 157.497 482.146 163.408 453.157 156.355C428.147 150.271 480.287 156.355 453.157 156.355L323.578 139.372C265.595 139.372 198.525 145.277 159.852 170.282L134.942 186.388C116.819 198.106 102.926 211.802 94.0796 226.672L17.327 355.691C10.3856 367.359 35.1414 376.585 50.6217 368.099L161.954 307.068C209.685 280.902 280.162 274.232 339.807 290.235C375.326 299.765 415.639 301.451 453.157 294.977L698.625 252.618C751.446 243.503 808.392 247.156 856.483 262.742L1144.4 356.061C1154.72 359.406 1167.78 356.982 1172.81 350.787L1209.13 306.08C1255.47 249.032 1371.1 223.143 1471.71 247.29L1686.91 298.942C1736.24 310.781 1791.63 310.946 1841.16 299.399L2008.23 260.458C2043.72 252.186 2082.51 249.86 2120.18 253.748L2407.68 283.422C2474.24 290.291 2542.35 277.617 2589.52 249.586L2615.38 234.217C2622.69 229.872 2623.12 223.025 2616.37 218.385L2558.31 178.481Z" fill="white"></path></svg>
              </div>
            </a>
          `;

            $('#berita-container').append(beritaHTML);
          });
        },
        error: function(xhr, status, error) {
          console.error('Terjadi kesalahan dalam memuat berita:', error);
        }
      });
    }

    $(document).ready(function() {
      loadNews();
    });

    class Countdown {
      constructor(element) {
        this.element = element;
        this.updateTargetDate();
        this.updateCountdown();
        this.interval = setInterval(() => this.updateCountdown(), 1000);
      }

      updateTargetDate() {
        this.targetDate = new Date();
        this.targetDate.setHours(24, 0, 0, 0);
        if (this.targetDate.getTime() <= Date.now()) {
          this.targetDate.setDate(this.targetDate.getDate() + 1);
        }
      }

      updateCountdown() {
        const now = new Date().getTime();
        const remainingTime = this.targetDate - now;

        if (remainingTime < 0) {
          this.element.querySelector("#days").innerHTML = "00";
          this.element.querySelector("#hours").innerHTML = "00";
          this.element.querySelector("#minutes").innerHTML = "00";
          this.element.querySelector("#seconds").innerHTML = "00";
          this.updateTargetDate();
          return;
        }

        const days = Math.floor(remainingTime / (1000 * 60 * 60 * 24));
        const hours = Math.floor((remainingTime % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((remainingTime % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((remainingTime % (1000 * 60)) / 1000);

        this.element.querySelector("#days").innerHTML = this.formatTime(days);
        this.element.querySelector("#hours").innerHTML = this.formatTime(hours);
        this.element.querySelector("#minutes").innerHTML = this.formatTime(minutes);
        this.element.querySelector("#seconds").innerHTML = this.formatTime(seconds);
      }

      formatTime(time) {
        return time < 10 ? "0" + time : time;
      }
    }

    // Inisialisasi setelah DOM siap
    document.addEventListener("DOMContentLoaded", () => {
      const countdownElement = document.querySelector(".fs-countdown");
      if (countdownElement) {
        new Countdown(countdownElement);
      }
    });
  </script>

  <?= $this->endSection() ?>
