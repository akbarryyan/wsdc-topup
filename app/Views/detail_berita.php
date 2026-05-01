<?= $this->extend('templateBerita') ?>
<?= $this->section('content') ?>

<style>
  .mdxeditor-root-contenteditable h1,
  .mdxeditor-root-contenteditable h2,
  .mdxeditor-root-contenteditable h3,
  .mdxeditor-root-contenteditable h4,
  .mdxeditor-root-contenteditable h5,
  .mdxeditor-root-contenteditable h6,
  .mdxeditor-root-contenteditable blockquote,
  .mdxeditor-root-contenteditable a {
    color: hsl(var(--foreground));
  }
</style>

<main class="min-h-[calc(100vh-480px)] bg-background pt-[72px]">
  <div class="max-w-8xl container mx-auto px-4 py-8 md:px-8 md:py-16">
    <div class="grid grid-cols-12 gap-4 md:gap-6">
      <div class="col-span-12 2xl:col-span-8">
        <section class="w-full">
          <div class="space-y-8">
            <div>
              <nav aria-label="breadcrumb" class="mb-4">
                <ol class="flex flex-wrap items-center gap-1.5 break-words text-sm text-muted-foreground sm:gap-2.5">
                  <li class="inline-flex items-center gap-1.5"><a class="transition-colors hover:text-foreground" href="<?= base_url(); ?>">Home</a></li>
                  <li role="presentation" aria-hidden="true" class="[&amp;&gt;svg]:size-3.5"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right">
                      <path d="m9 18 6-6-6-6"></path>
                    </svg></li>
                  <li class="inline-flex items-center gap-1.5"><a class="transition-colors hover:text-foreground" href="<?= base_url('id-id/articles'); ?>">Articles</a></li>
                  <li role="presentation" aria-hidden="true" class="[&amp;&gt;svg]:size-3.5"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right">
                      <path d="m9 18 6-6-6-6"></path>
                    </svg></li>
                  <li class="inline-flex items-center gap-1.5"><span role="link" aria-disabled="true" aria-current="page" class="font-normal text-foreground"><?= $berita['judul'] ?></span></li>
                </ol>
              </nav>
            </div>
            <div><a class="cursor-pointer" href="<?= base_url('id-id/articles'); ?>?tag=<?= strtolower(str_replace(' ', '', $berita['games'])) ?>">
                <div class="!text-xxs inline-flex items-center border px-2.5 font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-primary-foreground hover:bg-primary/80 rounded-md py-0.5"><?= $berita['games'] ?></div>
              </a>
              <h2 class="mb-4 mt-4 font-outfit text-lg font-bold text-foreground md:text-4xl"><?= $berita['judul'] ?></h2>
              <p class="text-sm text-foreground md:text-base"><span class="opacity-50">Ditulis Oleh </span><a class="text-primary" href="<?= base_url('id-id/author/'); ?><?= $username ?>"><?= $username ?></a> <span class="opacity-50">Pada</span> <span><?= date('F d, Y h:i A', strtotime($berita['created_at'])) ?></span></p>
            </div>
            <div>
              <div class="flex flex-wrap items-center gap-2"><a href="https://www.instagram.com/<?= $web['instagram'] ?>" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-sky-500/20 hover:bg-sky-400/20">
                  <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="lucide lucide-facebook h-4 w-4" fill="#ffffff" viewBox="0 0 2476 2476">
                      <path d="M825.4 1238c0-227.9 184.7-412.7 412.6-412.7 227.9 0 412.7 184.8 412.7 412.7 0 227.9-184.8 412.7-412.7 412.7-227.9 0-412.6-184.8-412.6-412.7m-223.1 0c0 351.1 284.6 635.7 635.7 635.7s635.7-284.6 635.7-635.7-284.6-635.7-635.7-635.7S602.3 886.9 602.3 1238m1148-660.9c0 82 66.5 148.6 148.6 148.6 82 0 148.6-66.6 148.6-148.6s-66.5-148.5-148.6-148.5-148.6 66.5-148.6 148.5M737.8 2245.7c-120.7-5.5-186.3-25.6-229.9-42.6-57.8-22.5-99-49.3-142.4-92.6-43.3-43.3-70.2-84.5-92.6-142.3-17-43.6-37.1-109.2-42.6-229.9-6-130.5-7.2-169.7-7.2-500.3s1.3-369.7 7.2-500.3c5.5-120.7 25.7-186.2 42.6-229.9 22.5-57.8 49.3-99 92.6-142.4 43.3-43.3 84.5-70.2 142.4-92.6 43.6-17 109.2-37.1 229.9-42.6 130.5-6 169.7-7.2 500.2-7.2 330.6 0 369.7 1.3 500.3 7.2 120.7 5.5 186.2 25.7 229.9 42.6 57.8 22.4 99 49.3 142.4 92.6 43.3 43.3 70.1 84.6 92.6 142.4 17 43.6 37.1 109.2 42.6 229.9 6 130.6 7.2 169.7 7.2 500.3 0 330.5-1.2 369.7-7.2 500.3-5.5 120.7-25.7 186.3-42.6 229.9-22.5 57.8-49.3 99-92.6 142.3-43.3 43.3-84.6 70.1-142.4 92.6-43.6 17-109.2 37.1-229.9 42.6-130.5 6-169.7 7.2-500.3 7.2-330.5 0-369.7-1.2-500.2-7.2M727.6 7.5c-131.8 6-221.8 26.9-300.5 57.5-81.4 31.6-150.4 74-219.3 142.8C139 276.6 96.6 345.6 65 427.1 34.4 505.8 13.5 595.8 7.5 727.6 1.4 859.6 0 901.8 0 1238s1.4 378.4 7.5 510.4c6 131.8 26.9 221.8 57.5 300.5 31.6 81.4 73.9 150.5 142.8 219.3 68.8 68.8 137.8 111.1 219.3 142.8 78.8 30.6 168.7 51.5 300.5 57.5 132.1 6 174.2 7.5 510.4 7.5 336.3 0 378.4-1.4 510.4-7.5 131.8-6 221.8-26.9 300.5-57.5 81.4-31.7 150.4-74 219.3-142.8 68.8-68.8 111.1-137.9 142.8-219.3 30.6-78.7 51.6-168.7 57.5-300.5 6-132.1 7.4-174.2 7.4-510.4s-1.4-378.4-7.4-510.4c-6-131.8-26.9-221.8-57.5-300.5-31.7-81.4-74-150.4-142.8-219.3C2199.4 139 2130.3 96.6 2049 65c-78.8-30.6-168.8-51.6-300.5-57.5-132-6-174.2-7.5-510.4-7.5-336.3 0-378.4 1.4-510.5 7.5"></path>
                    </svg> Instagram
                  </div>
                </a><a href="https://www.tiktok.com/@<?= $web['tiktok'] ?>" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-secondary hover:bg-secondary">
                  <div class="flex items-center gap-2">
                    <svg fill="#ffffff" viewBox="0 0 512 512" id="icons" xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="lucide lucide-twitter h-4 w-4">
                      <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                      <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                      <g id="SVGRepo_iconCarrier">
                        <path d="M412.19,118.66a109.27,109.27,0,0,1-9.45-5.5,132.87,132.87,0,0,1-24.27-20.62c-18.1-20.71-24.86-41.72-27.35-56.43h.1C349.14,23.9,350,16,350.13,16H267.69V334.78c0,4.28,0,8.51-.18,12.69,0,.52-.05,1-.08,1.56,0,.23,0,.47-.05.71,0,.06,0,.12,0,.18a70,70,0,0,1-35.22,55.56,68.8,68.8,0,0,1-34.11,9c-38.41,0-69.54-31.32-69.54-70s31.13-70,69.54-70a68.9,68.9,0,0,1,21.41,3.39l.1-83.94a153.14,153.14,0,0,0-118,34.52,161.79,161.79,0,0,0-35.3,43.53c-3.48,6-16.61,30.11-18.2,69.24-1,22.21,5.67,45.22,8.85,54.73v.2c2,5.6,9.75,24.71,22.38,40.82A167.53,167.53,0,0,0,115,470.66v-.2l.2.2C155.11,497.78,199.36,496,199.36,496c7.66-.31,33.32,0,62.46-13.81,32.32-15.31,50.72-38.12,50.72-38.12a158.46,158.46,0,0,0,27.64-45.93c7.46-19.61,9.95-43.13,9.95-52.53V176.49c1,.6,14.32,9.41,14.32,9.41s19.19,12.3,49.13,20.31c21.48,5.7,50.42,6.9,50.42,6.9V131.27C453.86,132.37,433.27,129.17,412.19,118.66Z"></path>
                      </g>
                    </svg> Tiktok
                  </div>
                </a>
                <a href="mailto:<?= $web['email'] ?>" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-red-500 hover:bg-red-500/80">
                  <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail h-4 w-4">
                      <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                      <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg> Email</div>
                </a><button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-gray-500 hover:bg-gray-500/80" type="button" onclick="salinLink()">
                  <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-copy h-4 w-4">
                      <rect width="14" height="14" x="8" y="8" rx="2" ry="2"></rect>
                      <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"></path>
                    </svg>Copy Link</div>
                </button>
              </div>
            </div>
            <div>
              <div class="aspect-video max-w-full overflow-hidden rounded-lg"><img alt="banner" loading="lazy" width="1080" height="1080" decoding="async" data-nimg="1" class="h-full w-full object-cover" src="<?= base_url(); ?>/img/berita/<?= $berita['gambar'] ?>" style="color: transparent;"></div>
              <div data-orientation="horizontal" role="none" class="shrink-0 bg-border h-[1px] w-full mt-4"></div>
            </div>
            <div class="relative">
              <div class="absolute -left-16">
                <div class="sticky top-24 hidden flex-col gap-4 2xl:flex"><button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-blue-500 hover:bg-blue-500/80">
                    <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-facebook h-4 w-4">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                      </svg></div>
                  </button><button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-blue-400 hover:bg-blue-400/80">
                    <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-twitter h-4 w-4">
                        <path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path>
                      </svg></div>
                  </button><button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-blue-600 hover:bg-blue-600/80">
                    <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-linkedin h-4 w-4">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                        <rect width="4" height="12" x="2" y="9"></rect>
                        <circle cx="4" cy="4" r="2"></circle>
                      </svg></div>
                  </button><button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-red-500 hover:bg-red-500/80">
                    <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail h-4 w-4">
                        <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                      </svg></div>
                  </button><button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-gray-500 hover:bg-gray-500/80">
                    <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-copy h-4 w-4">
                        <rect width="14" height="14" x="8" y="8" rx="2" ry="2"></rect>
                        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"></path>
                      </svg></div>
                  </button></div>
              </div>
              <div class="flex gap-4">
                <div class="max-w-full text-sm !text-foreground md:text-base">
                  <div class="mdxeditor-root-contenteditable">
                    <div class="max-w-full !text-foreground !p-0 prose">
                      <?= esc($berita['deskripsi'], 'raw'); ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div class="flex flex-wrap items-center gap-2"><a href="<?= base_url('id-id/articles'); ?>?tag=<?= strtolower(str_replace(' ', '', $berita['games'])) ?>">
                  <div class="!text-xxs inline-flex items-center rounded-full border px-2.5 py-0 font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-primary-foreground hover:bg-primary/80">#<?= strtolower(str_replace(' ', '', $berita['games'])) ?></div>
                </a></div>
            </div>
            <div>
              <div class="flex flex-wrap items-center gap-2"><a href="https://www.instagram.com/<?= $web['instagram'] ?>" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-sky-500/20 hover:bg-sky-400/20">
                  <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="lucide lucide-facebook h-4 w-4" fill="#ffffff" viewBox="0 0 2476 2476">
                      <path d="M825.4 1238c0-227.9 184.7-412.7 412.6-412.7 227.9 0 412.7 184.8 412.7 412.7 0 227.9-184.8 412.7-412.7 412.7-227.9 0-412.6-184.8-412.6-412.7m-223.1 0c0 351.1 284.6 635.7 635.7 635.7s635.7-284.6 635.7-635.7-284.6-635.7-635.7-635.7S602.3 886.9 602.3 1238m1148-660.9c0 82 66.5 148.6 148.6 148.6 82 0 148.6-66.6 148.6-148.6s-66.5-148.5-148.6-148.5-148.6 66.5-148.6 148.5M737.8 2245.7c-120.7-5.5-186.3-25.6-229.9-42.6-57.8-22.5-99-49.3-142.4-92.6-43.3-43.3-70.2-84.5-92.6-142.3-17-43.6-37.1-109.2-42.6-229.9-6-130.5-7.2-169.7-7.2-500.3s1.3-369.7 7.2-500.3c5.5-120.7 25.7-186.2 42.6-229.9 22.5-57.8 49.3-99 92.6-142.4 43.3-43.3 84.5-70.2 142.4-92.6 43.6-17 109.2-37.1 229.9-42.6 130.5-6 169.7-7.2 500.2-7.2 330.6 0 369.7 1.3 500.3 7.2 120.7 5.5 186.2 25.7 229.9 42.6 57.8 22.4 99 49.3 142.4 92.6 43.3 43.3 70.1 84.6 92.6 142.4 17 43.6 37.1 109.2 42.6 229.9 6 130.6 7.2 169.7 7.2 500.3 0 330.5-1.2 369.7-7.2 500.3-5.5 120.7-25.7 186.3-42.6 229.9-22.5 57.8-49.3 99-92.6 142.3-43.3 43.3-84.6 70.1-142.4 92.6-43.6 17-109.2 37.1-229.9 42.6-130.5 6-169.7 7.2-500.3 7.2-330.5 0-369.7-1.2-500.2-7.2M727.6 7.5c-131.8 6-221.8 26.9-300.5 57.5-81.4 31.6-150.4 74-219.3 142.8C139 276.6 96.6 345.6 65 427.1 34.4 505.8 13.5 595.8 7.5 727.6 1.4 859.6 0 901.8 0 1238s1.4 378.4 7.5 510.4c6 131.8 26.9 221.8 57.5 300.5 31.6 81.4 73.9 150.5 142.8 219.3 68.8 68.8 137.8 111.1 219.3 142.8 78.8 30.6 168.7 51.5 300.5 57.5 132.1 6 174.2 7.5 510.4 7.5 336.3 0 378.4-1.4 510.4-7.5 131.8-6 221.8-26.9 300.5-57.5 81.4-31.7 150.4-74 219.3-142.8 68.8-68.8 111.1-137.9 142.8-219.3 30.6-78.7 51.6-168.7 57.5-300.5 6-132.1 7.4-174.2 7.4-510.4s-1.4-378.4-7.4-510.4c-6-131.8-26.9-221.8-57.5-300.5-31.7-81.4-74-150.4-142.8-219.3C2199.4 139 2130.3 96.6 2049 65c-78.8-30.6-168.8-51.6-300.5-57.5-132-6-174.2-7.5-510.4-7.5-336.3 0-378.4 1.4-510.5 7.5"></path>
                    </svg> Instagram
                  </div>
                </a><a href="https://www.tiktok.com/@<?= $web['tiktok'] ?>" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-secondary hover:bg-secondary">
                  <div class="flex items-center gap-2">
                    <svg fill="#ffffff" viewBox="0 0 512 512" id="icons" xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="lucide lucide-twitter h-4 w-4">
                      <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                      <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                      <g id="SVGRepo_iconCarrier">
                        <path d="M412.19,118.66a109.27,109.27,0,0,1-9.45-5.5,132.87,132.87,0,0,1-24.27-20.62c-18.1-20.71-24.86-41.72-27.35-56.43h.1C349.14,23.9,350,16,350.13,16H267.69V334.78c0,4.28,0,8.51-.18,12.69,0,.52-.05,1-.08,1.56,0,.23,0,.47-.05.71,0,.06,0,.12,0,.18a70,70,0,0,1-35.22,55.56,68.8,68.8,0,0,1-34.11,9c-38.41,0-69.54-31.32-69.54-70s31.13-70,69.54-70a68.9,68.9,0,0,1,21.41,3.39l.1-83.94a153.14,153.14,0,0,0-118,34.52,161.79,161.79,0,0,0-35.3,43.53c-3.48,6-16.61,30.11-18.2,69.24-1,22.21,5.67,45.22,8.85,54.73v.2c2,5.6,9.75,24.71,22.38,40.82A167.53,167.53,0,0,0,115,470.66v-.2l.2.2C155.11,497.78,199.36,496,199.36,496c7.66-.31,33.32,0,62.46-13.81,32.32-15.31,50.72-38.12,50.72-38.12a158.46,158.46,0,0,0,27.64-45.93c7.46-19.61,9.95-43.13,9.95-52.53V176.49c1,.6,14.32,9.41,14.32,9.41s19.19,12.3,49.13,20.31c21.48,5.7,50.42,6.9,50.42,6.9V131.27C453.86,132.37,433.27,129.17,412.19,118.66Z"></path>
                      </g>
                    </svg> Tiktok
                  </div>
                </a><a href="mailto:<?= $web['email'] ?>" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-red-500 hover:bg-red-500/80">
                  <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail h-4 w-4">
                      <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                      <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg> Email</div>
                </a><button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 text-secondary-foreground h-10 px-4 py-2 bg-gray-500 hover:bg-gray-500/80" type="button" onclick="salinLink1()">
                  <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-copy h-4 w-4">
                      <rect width="14" height="14" x="8" y="8" rx="2" ry="2"></rect>
                      <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"></path>
                    </svg>Copy Link</div>
                </button></div>
            </div>
          </div>
        </section>
      </div>
      <div class="col-span-12 2xl:col-span-4">
        <section class="sticky top-24 w-full">
          <div class="flex flex-col gap-8">
            <div>
              <div class="">
                <div class="mb-4">
                  <h2 class="font-outfit text-lg font-bold text-foreground md:text-2xl">Artikel Populer</h2>
                </div>
                <div class="grid grid-cols-12 gap-4 md:gap-6">
                  <div class="col-span-12">
                    <div class="flex flex-col gap-4">
                      <?php foreach ($artikelPopuler as $populer): ?>
                        <div>
                          <div class="group relative rounded-2xl bg-card p-4 ring-primary hover:ring-2">
                            <div class="flex gap-4 flex-col md:flex-row">
                              <div class="basis-auto md:basis-2/5"><img alt="<?= esc($populer['judul']) ?>" loading="lazy" width="480" height="480" decoding="async" data-nimg="1" class="rounded-lg object-cover object-center w-full aspect-[14/9]" src="<?= base_url('/img/berita/' . $populer['gambar']) ?>" style="color: transparent;"></div>
                              <div class="basis-auto md:basis-3/5"><a href="<?= base_url('id-id/articles'); ?>?tag=<?= strtolower(str_replace(' ', '', $berita['games'])) ?>">
                                  <div class="!text-xxs inline-flex items-center border px-2.5 font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-primary-foreground hover:bg-primary/80 mb-2 rounded-md py-0.5 text-sm"><?= esc($populer['games']) ?></div>
                                </a>
                                <h4 class="line-clamp-2 font-outfit text-base font-semibold text-card-foreground md:text-lg group-hover:text-primary"><?= esc($populer['judul']) ?></h4>
                                <p class="mt-2 text-sm font-medium text-card-foreground md:text-base"><span class="opacity-50"><?= date('F d, Y', strtotime($populer['created_at'])) ?> </span></p>
                              </div>
                            </div><a class="absolute inset-0" href="<?= base_url('id-id/articles'); ?>/<?= url_title($populer['judul'], '-', true) ?>"></a>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <div>
                <div class="mb-4">
                  <h2 class="font-outfit text-lg font-bold text-foreground md:text-2xl">Top Up Game</h2>
                </div>
                <div class="flex flex-col gap-4">
                  <?php foreach (array_slice($games, 0, 8) as $game): ?>
                    <a target="_blank" href="<?= base_url('id-id/' . url_title($game['slug'], '', true)); ?>?utm_source=articles"><button class="inline-flex items-center justify-center whitespace-nowrap text-sm ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border-input bg-background hover:bg-accent hover:text-accent-foreground h-11 px-8 w-full rounded-2xl border-2 py-6 font-semibold text-foreground"><?= esc($game['nama']) ?></button></a>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
      <div class="col-span-12">
        <div class="mt-8">
          <div class="flex flex-col gap-16">
            <div>
              <div class="mb-8">
                <h2 class="font-outfit text-lg font-bold text-foreground md:text-2xl">Artikel Terkait</h2>
              </div>
              <div class="grid grid-cols-12 gap-4 md:gap-6">
                <?php if (!empty($artikelTerkait) && is_array($artikelTerkait)): ?>
                  <?php foreach ($artikelTerkait as $terkait): ?>
                    <div class="col-span-12 md:col-span-4">
                      <div class="group relative min-h-full rounded-2xl bg-card p-4 ring-primary hover:ring-2">
                        <img alt="5 Karakter Yang Wajib Di Pull Tahun 2025 Genshin Impact: Biar Tidak Cepat Terkena Power Creep!" loading="lazy" width="480" height="480" decoding="async" data-nimg="1" class="aspect-video w-full rounded-lg object-cover object-center" src="<?= base_url('/img/berita/' . $terkait['gambar']) ?>" style="color: transparent;">
                        <div class="mt-4"><a href="<?= base_url('id-id/articles'); ?>?tag=<?= strtolower(str_replace(' ', '', $berita['games'])) ?>">
                            <div class="!text-xxs inline-flex items-center border px-2.5 font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-primary-foreground hover:bg-primary/80 mb-2 rounded-md py-0.5 text-sm"><?= esc($terkait['games']) ?></div>
                          </a>
                          <h4 class="line-clamp-2 font-outfit text-base font-semibold text-card-foreground md:text-lg group-hover:text-primary"><?= esc($terkait['judul']) ?></h4>
                          <div class="line-clamp-2 text-sm !text-card-foreground opacity-50 md:text-base">
                            <div class="mdxeditor-root-contenteditable">
                              <div class="prose max-w-full !text-foreground !p-0">
                                <p dir="ltr"><span><?= esc($terkait['judul']) ?></span></p>
                              </div>
                            </div>
                          </div>
                          <p class="mt-2 text-sm font-medium text-card-foreground md:text-base"><span class="font-semibold text-primary"> Redaksi</span> • <span class=""><?= date('F d, Y', strtotime($terkait['created_at'])) ?> </span></p>
                        </div><a class="absolute inset-0" href="<?= base_url('id-id/articles') ?>/<?= url_title($terkait['judul'], '-', true) ?>"></a>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  function salinLink() {
    const teks = window.location.href;
    navigator.clipboard.writeText(teks)
      .then(() => {
        showToastrJquery('success', 'Berhasil di copy ke clipboard!');
      })
      .catch(err => {
        showToastrJquery('error', 'Gagal di copy ke clipboard!');
      });
  }

  function salinLink1() {
    const teks = window.location.href;
    navigator.clipboard.writeText(teks)
      .then(() => {
        showToastrJquery('success', 'Berhasil di copy ke clipboard!');
      })
      .catch(err => {
        showToastrJquery('error', 'Gagal di copy ke clipboard!');
      });
  }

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
