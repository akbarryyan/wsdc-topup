  <?php foreach (array_slice($berita, 0, 3) as $articles): ?>
    <div>
      <div class="group relative rounded-2xl p-4 ring-primary hover:ring-2 bg-secondary hover:bg-card">
        <div class="flex gap-4 flex-row">
          <div class="basis-auto md:basis-2/5">
            <img alt="<?= esc(
              $articles["judul"]
            ) ?>" loading="lazy" width="480" height="480" decoding="async" data-nimg="1" class="aspect-video w-full rounded-lg object-cover object-center" src="<?=
base_url("public/img/berita/") .
esc($articles["gambar"])
?>" style="color: transparent;">
          </div>
          <div class="basis-auto md:basis-3/5">
            <a href="<?= base_url("id-id/articles") ?>?tag=<?= str_replace(
  " ",
  "",
  $articles["games"]
) ?>">
              <div class="!text-xxs inline-flex items-center border px-2.5 font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-primary-foreground hover:bg-primary/80 mb-2 rounded-md py-0.5 text-xs"><?= esc(
                $articles["games"]
              ) ?></div>
            </a>
            <h4 class="line-clamp-2 font-outfit font-semibold text-card-foreground md:text-lg group-hover:text-primary text-sm"><?= esc(
              $articles["judul"]
            ) ?></h4>
            <p class="mt-2 text-sm font-medium text-card-foreground md:text-base"><span class="opacity-50 text-xs"><?= date(
              "F d, Y",
              strtotime($articles["created_at"])
            ) ?></span></p>
          </div>
        </div>
        <a class="absolute inset-0" href="<?= base_url(
          "id-id/articles"
        ) ?>/<?= url_title($articles["judul"], "-", true) ?>"></a>
      </div>
    </div>
  <?php endforeach; ?>
