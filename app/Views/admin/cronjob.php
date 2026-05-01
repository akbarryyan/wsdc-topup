<?php $this->extend("admin/template"); ?>
<?= $this->section("content") ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view("partials/aside-admin") ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div class="pb-16 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Cronjob</h3>
                </div>
                <div>
                  <div class="col-span-2"><p class="block text-xs font-medium text-foreground pb-2">VIP Reseller</p>
                    <div class="flex flex-col items-start">
                        <div class="relative flex w-full items-center gap-2">
                            <div class="copy-box relative block w-full rounded-md border border-border bg-input px-3 py-2 text-xs text-foreground">
                                <span class="copy-text font-mono break-all">
                                    curl <?= base_url("sistem/cron/vip") ?>
                                </span>
                        
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor"
                                     class="copy-btn absolute right-2 top-1/2 h-5 w-4 -translate-y-1/2 text-foreground cursor-pointer">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"></path>
                                </svg>
                            </div>
                        </div>
                        
                    <span class="text-xs text-destructive" id="nameErr"></span>
                  </div>
                  <div class="col-span-2 mt-2"><p class="block text-xs font-medium text-foreground pb-2">Digiflazz <span class="text-muted-foreground">(disarankan tiap 6 jam)</span></p>
                    <div class="flex flex-col items-start">
                        <div class="relative flex w-full items-center gap-2">
                            <div class="copy-box relative block w-full rounded-md border border-border bg-input px-3 py-2 text-xs text-foreground">
                                <span class="copy-text font-mono break-all">
                                    0 */6 * * * curl <?= base_url("sistem/cron/digi") ?>
                                </span>
                        
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor"
                                     class="copy-btn absolute right-2 top-1/2 h-5 w-4 -translate-y-1/2 text-foreground cursor-pointer">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="relative flex w-full items-center gap-2">
                            <div class="copy-box relative block w-full rounded-md border border-border bg-input px-3 py-2 text-xs text-foreground">
                                <span class="copy-text font-mono break-all">
                                    curl <?= base_url("sistem/update/status") ?>
                                </span>
                        
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor"
                                     class="copy-btn absolute right-2 top-1/2 h-5 w-4 -translate-y-1/2 text-foreground cursor-pointer">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <span class="text-xs text-destructive" id="nameErr"></span>
                  </div>
                  <div class="col-span-2 mt-2"><p class="block text-xs font-medium text-foreground pb-2">Produk Manual</p>
                    <div class="flex flex-col items-start">
                        <div class="relative flex w-full items-center gap-2">
                            <div class="copy-box relative block w-full rounded-md border border-border bg-input px-3 py-2 text-xs text-foreground">
                                <span class="copy-text font-mono break-all">
                                    curl <?= base_url("sistem/update-produk-manual") ?>
                                </span>
                        
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor"
                                     class="copy-btn absolute right-2 top-1/2 h-5 w-4 -translate-y-1/2 text-foreground cursor-pointer">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <span class="text-xs text-destructive" id="nameErr"></span>
                  </div>
                  <div class="col-span-2 mt-2"><p class="block text-xs font-medium text-foreground pb-2">Produk Joki</p>
                    <div class="flex flex-col items-start">
                        <div class="relative flex w-full items-center gap-2">
                            <div class="copy-box relative block w-full rounded-md border border-border bg-input px-3 py-2 text-xs text-foreground">
                                <span class="copy-text font-mono break-all">
                                    curl <?= base_url("sistem/update-produk-joki") ?>
                                </span>
                        
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor"
                                     class="copy-btn absolute right-2 top-1/2 h-5 w-4 -translate-y-1/2 text-foreground cursor-pointer">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <span class="text-xs text-destructive" id="nameErr"></span>
                  </div>
                  <div class="col-span-2 mt-2"><p class="block text-xs font-medium text-foreground pb-2">Refund Order</p>
                    <div class="flex flex-col items-start">
                        <div class="relative flex w-full items-center gap-2">
                            <div class="copy-box relative block w-full rounded-md border border-border bg-input px-3 py-2 text-xs text-foreground">
                                <span class="copy-text font-mono break-all">
                                    curl <?= base_url("sistem/update/status/refund") ?>
                                </span>
                        
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor"
                                     class="copy-btn absolute right-2 top-1/2 h-5 w-4 -translate-y-1/2 text-foreground cursor-pointer">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <span class="text-xs text-destructive" id="nameErr"></span>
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
document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const box = btn.closest('.copy-box');
        const textElem = box.querySelector('.copy-text');
        const text = textElem.innerText;

        navigator.clipboard.writeText(text).then(() => {
            btn.style.opacity = "0.4";
            setTimeout(() => btn.style.opacity = "1", 300);

            if (typeof showToastrJquery !== 'undefined') {
                showToastrJquery('success', 'Berhasil menyalin!');
            }
        });
    });
});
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
