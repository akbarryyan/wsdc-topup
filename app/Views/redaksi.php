<?= $this->extend('templateBerita') ?>
<?= $this->section('content') ?>

<?php $atas = array_slice($berita, 0, 2); ?>
<?php $bawah = array_slice($berita, 2); ?>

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
  <section class="w-full bg-background">
    <div class="max-w-8xl container mx-auto px-4 py-8 md:px-8 md:py-16">
      <div class="flex flex-col gap-4 md:gap-6">
        <?php if ($user): ?>
          <div class="col-span-12">
            <div class="mb-8">
              <div class="-ml-8 flex flex-col items-center md:-ml-0 md:flex-row">
                <div class="mb-8 mr-0 md:mb-0 md:mr-8">
                  <img alt="Redaksi" width="480" height="480" decoding="async" data-nimg="1" class="h-32 w-32 rounded-full object-cover md:h-48 md:w-48" src="<?= base_url('/img/articles/' . $user['gambar']) ?>" style="" loading="lazy">
                </div>
                <div>
                  <h2 class="mb-2 font-outfit text-lg font-bold text-foreground md:text-4xl">Redaksi</h2>
                  <table>
                    <tbody>
                      <tr>
                        <td><span class="text-foreground/50">Username</span></td>
                        <td class="pl-2 pr-4">:</td>
                        <td><span class="text-foreground"><?= $user['username'] ?></span></td>
                      </tr>
                      <tr>
                        <td><span class="text-foreground/50">Phone</span></td>
                        <td class="pl-2 pr-4">:</td>
                        <td><span class="text-foreground"><?= $user['phone'] ?></span></td>
                      </tr>
                      <tr>
                        <td><span class="text-foreground/50">Email</span></td>
                        <td class="pl-2 pr-4">:</td>
                        <td><span class="text-foreground"><?= $user['email'] ?></span></td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="mt-4 flex flex-wrap items-center gap-4 md:mt-8"></div>
                </div>
              </div>
            </div>
          </div>
        <?php else: ?>
        <?php endif; ?>
        <div>
          <div class="mb-8">
            <h2 class="font-outfit text-lg font-bold text-foreground md:text-2xl">Artikel Terbaru
            </h2>
          </div>
          <div class="-ml-4 hidden w-[calc(100%+32px)] grid-cols-12 gap-4 overflow-hidden p-4 md:grid md:gap-6">
            <?php foreach ($atas as $articles): ?>
              <?php if (!empty($articles['games'])): ?>
                <div class="col-span-12 md:col-span-6">
                  <div class="group relative min-h-full rounded-2xl bg-card p-4 ring-primary hover:ring-2">
                    <img alt="<?= esc($articles['judul']) ?>" loading="lazy" width="480" height="480" decoding="async" data-nimg="1" class="aspect-video w-full rounded-lg object-cover object-center" src="<?= base_url(); ?>/img/berita/<?= esc($articles['gambar']) ?>" style="color: transparent;">
                    <div class="mt-4"><a href="<?= base_url('id-id/articles'); ?>?tag=<?= str_replace(' ', '', $articles['games']) ?>">
                        <div class="!text-xxs inline-flex items-center border px-2.5 font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-primary-foreground hover:bg-primary/80 mb-2 rounded-md py-0.5 text-sm"><?= esc($articles['games']) ?></div>
                      </a>
                      <h4 class="line-clamp-2 font-outfit text-base font-semibold text-card-foreground md:text-lg group-hover:text-primary"><?= esc($articles['judul']) ?></h4>
                      <div class="line-clamp-2 text-sm !text-card-foreground opacity-50 md:text-base">
                        <div class="mdxeditor-root-contenteditable">
                          <div class="prose max-w-full !text-foreground !p-0">
                            <p dir="ltr"><span><?= esc($articles['judul']) ?></span></p>
                          </div>
                        </div>
                      </div>
                      <p class="mt-2 text-sm font-medium text-card-foreground md:text-base"><span class="font-semibold text-primary"> Redaksi</span> • <span class=""><?= date('F d, Y', strtotime($articles['created_at'])) ?> </span></p>
                    </div><a class="absolute inset-0" href="<?= base_url('id-id/articles'); ?>/<?= url_title($articles['judul'], '-', true) ?>"></a>
                  </div>
                </div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
          <div class="grid grid-cols-12 gap-4 md:hidden md:gap-6">
            <?php foreach ($atas as $articles): ?>
              <?php if (!empty($articles['games'])): ?>
                <div class="col-span-12">
                  <div class="group relative min-h-full rounded-2xl bg-card p-4 ring-primary hover:ring-2">
                    <img alt="<?= esc($articles['judul']) ?>" loading="lazy" width="480" height="480" decoding="async" data-nimg="1" class="aspect-video w-full rounded-lg object-cover object-center" src="<?= base_url(); ?>/img/berita/<?= esc($articles['gambar']) ?>" style="color: transparent;">
                    <div class="mt-4"><a href="<?= base_url('id-id/articles'); ?>?tag=<?= str_replace(' ', '', $articles['games']) ?>">
                        <div class="!text-xxs inline-flex items-center border px-2.5 font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-primary-foreground hover:bg-primary/80 mb-2 rounded-md py-0.5 text-sm"><?= esc($articles['games']) ?></div>
                      </a>
                      <h4 class="line-clamp-2 font-outfit text-base font-semibold text-card-foreground md:text-lg group-hover:text-primary"><?= esc($articles['judul']) ?></h4>
                      <div class="line-clamp-2 text-sm !text-card-foreground opacity-50 md:text-base">
                        <div class="mdxeditor-root-contenteditable">
                          <div class="prose max-w-full !text-foreground !p-0">
                            <p dir="ltr"><span><?= esc($articles['judul']) ?></span></p>
                          </div>
                        </div>
                      </div>
                      <p class="mt-2 text-sm font-medium text-card-foreground md:text-base"><span class="font-semibold text-primary"> Redaksi</span> • <span class=""><?= date('F d, Y', strtotime($articles['created_at'])) ?> </span></p>
                    </div><a class="absolute inset-0" href="<?= base_url('id-id/articles'); ?>/<?= url_title($articles['judul'], '-', true) ?>"></a>
                  </div>
                </div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
        <div>
          <div class="grid grid-cols-12 gap-4 md:gap-6">
            <?php foreach ($bawah as $articles): ?>
              <?php if (!empty($articles['games'])): ?>
                <div class="col-span-12 md:col-span-4">
                  <div class="group relative min-h-full rounded-2xl bg-card p-4 ring-primary hover:ring-2">
                    <img alt="<?= esc($articles['judul']) ?>" loading="lazy" width="480" height="480" decoding="async" data-nimg="1" class="aspect-video w-full rounded-lg object-cover object-center" src="<?= base_url(); ?>/img/berita/<?= esc($articles['gambar']) ?>" style="color: transparent;">
                    <div class="mt-4"><a href="<?= base_url('id-id/articles'); ?>?tag=<?= str_replace(' ', '', $articles['games']) ?>">
                        <div class="!text-xxs inline-flex items-center border px-2.5 font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-primary-foreground hover:bg-primary/80 mb-2 rounded-md py-0.5 text-sm"><?= esc($articles['games']) ?></div>
                      </a>
                      <h4 class="line-clamp-2 font-outfit text-base font-semibold text-card-foreground md:text-lg group-hover:text-primary"><?= esc($articles['judul']) ?></h4>
                      <div class="line-clamp-2 text-sm !text-card-foreground opacity-50 md:text-base">
                        <div class="mdxeditor-root-contenteditable">
                          <div class="prose max-w-full !text-foreground !p-0">
                            <p dir="ltr"><span><?= esc($articles['judul']) ?></span></p>
                          </div>
                        </div>
                      </div>
                      <p class="mt-2 text-sm font-medium text-card-foreground md:text-base"><span class="font-semibold text-primary"> Redaksi</span> • <span class=""><?= date('F d, Y', strtotime($articles['created_at'])) ?> </span></p>
                    </div><a class="absolute inset-0" href="<?= base_url('id-id/articles'); ?>/<?= url_title($articles['judul'], '-', true) ?>"></a>
                  </div>
                </div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="mt-8">
          <div>
            <?php
            $tag = $tag ?? null;
            $totalPages = ceil($total / $perPage);
            $baseUrl = base_url('id-id/author/Redaksi');

            $query = [];
            if ($tag) {
              $query['tag'] = $tag;
            }
            $query['page'] = '';

            $baseUrlWithPage = $baseUrl . '?' . http_build_query($query);
            $range = 1;
            ?>
            <nav role="navigation" aria-label="pagination" class="mx-auto flex w-full justify-center">
              <ul class="flex flex-row items-center gap-1">
                <li>
                  <a class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 gap-1 pl-2.5 text-secondary-foreground <?= $page <= 1 ? 'opacity-50 pointer-events-none' : '' ?>" aria-label="Go to previous page" href="<?= $page > 1 ? str_replace('page=', 'page=' . ($page - 1), $baseUrlWithPage) : '#' ?>"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-left h-4 w-4">
                      <path d="m15 18-6-6 6-6"></path>
                    </svg><span>Previous</span></a>
                </li>

                <?php
                $start = max(1, $page - $range);
                $end   = min($totalPages, $page + $range);

                for ($i = $start; $i <= $end; $i++): ?>
                  <li>
                    <a aria-current="page"
                      class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input h-10 w-10 <?= $page == $i ? 'bg-card text-primary' : 'hover:bg-accent hover:text-accent-foreground text-foreground' ?>"
                      href="<?= str_replace('page=', 'page=' . $i, $baseUrlWithPage) ?>">
                      <?= $i ?>
                    </a>
                  </li>
                <?php endfor; ?>

                <li>
                  <a class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 gap-1 pr-2.5 text-secondary-foreground <?= $page >= $totalPages ? 'opacity-50 pointer-events-none' : '' ?>" aria-label="Go to next page" href="<?= $page < $totalPages ? str_replace('page=', 'page=' . ($page + 1), $baseUrlWithPage) : '#' ?>"><span>Next</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-right h-4 w-4">
                      <path d="m9 18 6-6-6-6"></path>
                    </svg></a>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>


<?= $this->endSection() ?>
