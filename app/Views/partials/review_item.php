          <div class="pt-8 sm:inline-block sm:w-full sm:px-4">
            <figure class="w-full rounded-2xl bg-secondary p-6 text-sm leading-6 text-secondary-foreground">
              <h3 class="font-bold"><?= esc($review['game']) ?></h3>
              <blockquote class="mt-3 italic text-foreground">
                <p>“<?= esc($review['note']) ?>”</p>
              </blockquote>
              <figcaption class="mt-3 flex w-full flex-col items-center justify-center gap-x-4">
                <div class="flex w-full items-center justify-between">
                  <div class="text-secondary-foreground"><?= esc($review['username'] ? substr($review['username'], 0, 3) : substr(preg_replace('/^08/', '628', $review['whatsapp']), 0, 3)) . str_repeat('*', strlen($review['username'] ?: preg_replace('/^08/', '628', $review['whatsapp'])) - 3) ?></div>
                  <div class="flex items-center">
                    <?php for ($i = 1; $i <= (int)$review['rating']; $i++): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
                      <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z" clip-rule="evenodd"></path>
                    </svg>
                    <?php endfor ?>
                  </div>
                </div>
                <div class="mt-2 flex w-full items-center justify-between">
                  <div class="text-xs text-secondary-foreground"><?= esc($review['produk'] ?? '-') ?></div>
                  <div class="flex items-center text-xs"><?= date('d-m-Y H:i:s', strtotime($review['created_at'])) ?></div>
                </div>
              </figcaption>
            </figure>
          </div>