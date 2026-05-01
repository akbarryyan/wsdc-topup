    <div class="col-span-1 hidden sm:block md:col-span-2">
      <aside class="sticky top-20 print:hidden">
        <nav class="h-full content-start lg:grid lg:content-between">
          <div class="w-full space-y-4">
            <a class="group flex items-center gap-3 rounded-md px-3 py-2 font-acpay text-sm font-medium ring-1 bg-gradient-to-r ring-muted/50 hover:from-muted/50 <?= (uri_string() == 'id-id/dashboard/reload') ? 'from-primary text-primary-foreground' : '' ?>" href="/id-id/dashboard/reload" style="outline: none;"><img alt="Coin" loading="lazy" width="20" height="20" decoding="async" src="<?= base_url('/img/metode/' . ((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['gambar'] ?? 'default.png')) ?>" style="color: transparent;"><span class="hidden truncate md:block"><?= esc((new \App\Models\MetodePembayaranModel())->where('kode', '123')->first()['nama'] ?? 'Metode Tidak Ditemukan') ?></span></a>
            <a class="group flex items-center gap-3 rounded-md bg-gradient-to-r to-transparent px-3 py-2 text-sm font-medium text-foreground hover:from-muted/50 <?= (uri_string() == 'id-id/dashboard') ? 'from-primary text-primary-foreground' : '' ?>" href="<?= base_url('id-id/dashboard') ?>" style="outline: none;"><svg width="24" height="24" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="h-5 w-5">
                <title>Iconly/Two-tone/Category</title>
                <g id="Iconly/Two-tone/Category" stroke="none" stroke-width="1.5" fill="none" fill-rule="evenodd" stroke-linecap="round" stroke-linejoin="round">
                  <g id="Category" transform="translate(2.999141, 3.000000)" stroke="currentColor" stroke-width="1.5">
                    <path d="M0.000858865205,3.5 C0.000858865205,0.874787053 0.0289681101,0 3.50085887,0 C6.9727494,0 7.00085887,0.874787053 7.00085887,3.5 C7.00085887,6.12521295 7.01193168,7 3.50085887,7 C-0.010214169,7 0.000858865205,6.12521295 0.000858865205,3.5 Z" id="Stroke-1"></path>
                    <path d="M11.0008589,3.5 C11.0008589,0.874787053 11.0289681,0 14.5008589,0 C17.9727494,0 18.0008589,0.874787053 18.0008589,3.5 C18.0008589,6.12521295 18.0119317,7 14.5008589,7 C10.9897858,7 11.0008589,6.12521295 11.0008589,3.5 Z" id="Stroke-3" opacity="0.400000006"></path>
                    <path d="M0.000858865205,14.5 C0.000858865205,11.8747871 0.0289681101,11 3.50085887,11 C6.9727494,11 7.00085887,11.8747871 7.00085887,14.5 C7.00085887,17.1252129 7.01193168,18 3.50085887,18 C-0.010214169,18 0.000858865205,17.1252129 0.000858865205,14.5 Z" id="Stroke-5"></path>
                    <path d="M11.0008589,14.5 C11.0008589,11.8747871 11.0289681,11 14.5008589,11 C17.9727494,11 18.0008589,11.8747871 18.0008589,14.5 C18.0008589,17.1252129 18.0119317,18 14.5008589,18 C10.9897858,18 11.0008589,17.1252129 11.0008589,14.5 Z" id="Stroke-7"></path>
                  </g>
                </g>
              </svg><span class="hidden truncate md:block">Dashboard</span></a>
            <a class="group flex items-center gap-3 rounded-md bg-gradient-to-r to-transparent px-3 py-2 text-sm font-medium text-foreground hover:from-muted/50 <?= (uri_string() == 'id-id/dashboard/history') ? 'from-primary text-primary-foreground' : '' ?>" href="<?= base_url('id-id/dashboard/history') ?>" style="outline: none;"><svg width="24" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M16.5209 6.87109H8.47891C5.67599 6.87109 3.91895 8.8558 3.91895 11.6636V16.206C3.91895 19.0148 5.66724 20.9985 8.47891 20.9985H16.5199C19.3316 20.9985 21.0818 19.0148 21.0818 16.206V11.6636C21.0818 8.8558 19.3316 6.87109 16.5209 6.87109Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path opacity="0.4" d="M9.38477 11.1445C9.45871 11.8684 9.79338 12.5173 10.275 13.0096C10.8509 13.5748 11.639 13.928 12.5019 13.928C14.116 13.928 15.443 12.7119 15.6191 11.1445" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path opacity="0.4" d="M16.3702 6.87115C16.3702 4.7337 14.6375 3 12.4991 3C10.3616 3 8.62891 4.7337 8.62891 6.87115" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg><span class="hidden truncate md:block">Transaksi</span></a>
          </div>
          <div class="w-full pt-4 "><a href="<?= base_url('id-id/logout') ?>" class="flex w-full items-center gap-3 rounded-md bg-gradient-to-r px-3 py-2 text-sm font-medium text-destructive hover:from-muted/50" style="outline: none;"><svg width="24" height="24" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5">
                <path opacity="0.4" d="M15.0775 7.87065V6.98816C15.0775 5.06457 13.5178 3.50391 11.5933 3.50391H6.98328C5.05969 3.50488 3.5 5.06457 3.5 6.98816V17.5119C3.5 19.4365 5.05969 20.9962 6.98328 20.9962H11.603C13.5217 20.9962 15.0765 19.4414 15.0775 17.5226V16.6314" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M21.5001 12.2487H10.1152M21.5001 12.2487L18.7314 9.49219M21.5001 12.2487L18.7314 15.0061" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg><span class="hidden md:block">Keluar</span></a></div>
        </nav>
      </aside>
    </div>
