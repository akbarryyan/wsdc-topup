<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<main class="relative bg-background">
  <div class="py-12 sm:py-24">
    <div class="container">
      <div class="mx-auto max-w-xl text-center">
        <h2 class="text-lg font-semibold leading-8 tracking-tight text-primary">Ulasan</h2>
        <p class="mt-2 text-3xl font-bold tracking-tight text-foreground">Terima kasih kepada semua pelanggan yang memberikan ulasan dan penilaian kepada kami.</p>
      </div>
      <div class="mx-auto mt-16 flow-root max-w-2xl sm:mt-20 lg:mx-0 lg:max-w-none">
        <div class="-mt-8 sm:-mx-4 sm:columns-2 sm:text-[0] lg:columns-3" id="review-container">
          <?php foreach ($reviews as $review): ?>
          <?= view('partials/review_item', ['review' => $review]) ?>
          <?php endforeach ?>
        </div>
      </div>
      <?php if (count($reviews) >= 10): ?>
      <div class="flex items-center justify-center pt-12"><button class="inline-flex items-center gap-x-2 rounded-sm bg-muted px-4 py-2 text-sm font-semibold text-foreground duration-200 ease-in-out hover:bg-muted/75 disabled:cursor-not-allowed disabled:opacity-75" id="load-more-btn">Muat Lebih Banyak</button></div>
      <?php endif; ?>
    </div>
  </div>
</main>

<script>
let offset = 10;
document.getElementById('load-more-btn').addEventListener('click', function() {
  fetch(`<?= base_url('id-id/reviews/load?offset=') ?>` + offset)
    .then(res => res.json())
    .then(data => {
      if (data.length === 0) {
        this.disabled = true;
        this.innerText = "Tidak ada lagi review";
        return;
      }

      data.forEach(review => {
        const el = document.createElement('div');
        el.innerHTML = `
          <div class="pt-8 sm:inline-block sm:w-full sm:px-4 review-item">
            <figure class="w-full rounded-2xl bg-secondary p-6 text-sm leading-6 text-secondary-foreground">
              <h3 class="font-bold">${review.game}</h3>
              <blockquote class="mt-3 italic text-foreground">
                <p>“${review.note}”</p>
              </blockquote>
              <figcaption class="mt-3 flex w-full flex-col items-center justify-center gap-x-4">
                <div class="flex w-full items-center justify-between">
                  <div class="text-secondary-foreground">${review.username ? review.username.substring(0,3) + '*'.repeat(review.username.length - 3) : review.whatsapp.replace(/^08/, '628').substring(0,3) + '****'}</div>
                  <div class="flex items-center">
                    ${'<svg class="text-yellow-400 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="currentColor"><path d="..."/></svg>'.repeat(review.rating)}
                  </div>
                </div>
                <div class="mt-2 flex w-full items-center justify-between">
                  <div class="text-xs text-secondary-foreground">${review.produk ?? '-'}</div>
                  <div class="flex items-center text-xs">${new Date(review.created_at).toLocaleString('id-ID')}</div>
                </div>
              </figcaption>
            </figure>
          </div>
        `;
        document.getElementById('review-container').appendChild(el.firstChild);
      });

      offset += 10;
    });
});
</script>

<?= $this->endSection() ?>