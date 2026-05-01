<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<?php
$invoiceQuantity = 1;
if (!empty($invoice['produk']) && preg_match('/\((\d+)x\)\s*$/', $invoice['produk'], $matches)) {
  $invoiceQuantity = max(1, (int) $matches[1]);
}
?>

<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>

<style>

.animated{
  overflow:hidden;
  width:100%;
  position:relative;
  min-height:320px;
  max-height:100vh;
  animation:shrink-box 1s forwards ease-in-out;
}

@keyframes shrink-box{
  0%{
    max-height:100vh;
  }
  100%{
    max-height:520px;
  }
}


@media screen and (max-width:1024px){
  @keyframes shrink-box{
    0%{
      max-height:100vh;
    }
    100%{
      max-height:480px;
    }
  }
}

@media screen and (max-width:768px){
  @keyframes shrink-box{
    0%{
      max-height:100vh;
    }
    100%{
      max-height:420px;
    }
  }
}

@media screen and (max-width:480px){
  @keyframes shrink-box{
    0%{
      max-height:100vh;
    }
    100%{
      max-height:400px;
    }
  }
}

number-flow-react{
  display:inline-block;
  position:relative;
  width:8px;
  text-align:center;
  overflow:hidden;
}

.old-digit,
.new-digit{
  position:absolute;
  left:0;
  width:100%;
  text-align:center;
  transition:transform .3s ease-in-out,opacity .3s;
}

.old-digit{
  transform:translateY(0);
  opacity:1;
}

.old-digit.animate-up{
  transform:translateY(100%);
  opacity:0;
}

.new-digit{
  transform:translateY(-100%);
  opacity:0;
}

.new-digit.animate-in{
  transform:translateY(0);
  opacity:1;
}

</style>

<div class="relative bg-background">
  <div>
    <?php if ($invoice['status_pembelian'] == 'success' || $invoice['status_pembelian'] == 'Sukses'): ?>
      <div class="animated flex flex-col items-center justify-center bg-success text-success-foreground" id="animatedBox">
        <div class="flex flex-col items-center justify-center gap-2 px-4 py-16 text-center">
          <div class="-mb-10 -mt-12">
            <div style="width: 240px; height: 240px;">
              <dotlottie-player src="https://lottie.host/9cdc3db8-c6e4-42e7-b773-cb0d52866331/mHmGBms3w9.lottie" background="transparent" speed="1" width="153" height="151" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;" autoplay></dotlottie-player>
            </div>
          </div>
          <h2 class="text-3xl font-semibold">Pesanan Selesai!</h2>
          <p class="text-base font-bold">Pesanan kamu sudah berhasil diproses!</p>
        </div>
      </div>
    <?php elseif (strtolower($invoice['status_pembelian']) == 'pending'): ?>
      <div class="animated flex flex-col items-center justify-center bg-warning text-warning-foreground" id="animatedBox">
        <div class="flex flex-col items-center justify-center gap-2 px-4 py-16 text-center">
          <div class="-mt-8 mb-4">
            <div style="width: 240px; height: 240px;">
              <dotlottie-player src="https://lottie.host/7b726b54-818a-4f06-9389-dd8e11f0f1cc/QfFRELA8Fe.lottie" background="transparent" speed="1" width="1024" height="1280" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;" loop autoplay></dotlottie-player>
            </div>
          </div>
          <h2 class="text-3xl font-semibold">Menunggu Pembayaran</h2>
          <p class="text-base font-bold">Silahkan untuk melakukan pembayaran dengan metode yang kamu pilih.</p>
        </div>
      </div>
    <?php elseif (in_array(strtolower($invoice['status_pembelian']), ['proses','processing'])): ?>
      <div class="animated flex flex-col items-center justify-center bg-info text-info-foreground" id="animatedBox">
        <div class="flex flex-col items-center justify-center gap-2 px-4 py-16 text-center">
          <div class="-mt-8 mb-4">
            <div style="width: 240px; height: 240px;"><dotlottie-player src="https://lottie.host/b656df7f-bec9-42e7-9800-5299c1f5d6d4/5K4zwWftLB.lottie" width="1024" height="1280" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;" speed="1" autoplay loop></dotlottie-player></div>
          </div>
          <h2 class="text-3xl font-semibold">Sedang Dalam Proses</h2>
          <p class="text-base font-bold">Pesanan kamu sedang dalam proses.</p>
        </div>
      </div>
    <?php else: ?>
      <div class="animated flex flex-col items-center justify-center bg-destructive text-destructive-foreground" id="animatedBox">
        <div class="flex flex-col items-center justify-center gap-2 px-4 py-16 text-center">
          <div class="-mb-10 -mt-12">
            <div style="width: 240px; height: 240px;">
              <dotlottie-player src="https://lottie.host/0db1f12e-9079-4499-b47c-5060c86c5a17/xXInh7r7Hh.lottie" background="transparent" speed="0.5" width="320" height="320" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;" autoplay></dotlottie-player>
            </div>
          </div>
          <h2 class="text-3xl font-semibold">Pembayaran Kadaluarsa</h2>
          <p class="text-base font-bold">Batas waktu pembayaran telah berakhir. Silahkan lakukan pembelian ulang.</p>
        </div>
      </div>
    <?php endif; ?>

    <div class="mt-8 hidden space-y-4 lg:mt-20 lg:space-y-12" style="opacity: 1; height: 100%; padding-top: 0em; display: block;">
      <div class="container flex flex-col items-start gap-4">
        <h3 class="font-semibold">Progress Transaksi</h3>
        <nav aria-label="Progress" class="w-full">
          <ol role="list" class="flex w-full justify-between overflow-hidden">
            <li class="pb-5 relative w-full">
              <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-success bg-muted" aria-hidden="true"></div>
              <div class="group relative flex flex-col items-start"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full bg-success group-hover:bg-success"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M16.5209 6.87109H8.47891C5.67599 6.87109 3.91895 8.8558 3.91895 11.6636V16.206C3.91895 19.0148 5.66724 20.9985 8.47891 20.9985H16.5199C19.3316 20.9985 21.0818 19.0148 21.0818 16.206V11.6636C21.0818 8.8558 19.3316 6.87109 16.5209 6.87109Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M9.38477 11.1445C9.45871 11.8684 9.79338 12.5173 10.275 13.0096C10.8509 13.5748 11.639 13.928 12.5019 13.928C14.116 13.928 15.443 12.7119 15.6191 11.1445" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path opacity="0.4" d="M16.3702 6.87115C16.3702 4.7337 14.6375 3 12.4991 3C10.3616 3 8.62891 4.7337 8.62891 6.87115" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-left"><span class="text-base font-semibold text-success">Transaksi Dibuat</span><span class="text-xs text-foreground">Transaksi telah berhasil dibuat</span></span></div>
            </li>
            
            <?php if ($invoice['status_pembayaran'] == 'Paid' && $invoice['status_pembelian'] == 'Sukses'): ?>
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-success bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center" aria-current="step"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full bg-success group-hover:bg-success"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.5 20.4826H20.8841" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3002 4.09329L5.13195 10.2616C3.64047 11.7531 3.76111 13.7456 5.25649 15.241L9.2902 19.2757C10.7856 20.771 12.7732 20.8956 14.2706 19.3992L20.4379 13.2319C21.9352 11.7346 21.8097 9.74691 20.3143 8.25154L16.2796 4.21685C14.7843 2.72148 12.7966 2.59695 11.3002 4.09329Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M5.94727 15.9343L16.9714 4.91016" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M11.7734 16.6426L13.5918 14.8242" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-success">Pembayaran</span><span class="text-xs text-foreground">Pembayaran Berhasil</span></span></div>
              </li>
            <?php elseif ($invoice['status_pembayaran'] == 'Unpaid' && in_array($invoice['status_pembelian'], ['Pending','Proses'])): ?>
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-muted bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center" aria-current="step"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-primary bg-background"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.5 20.4826H20.8841" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3002 4.09329L5.13195 10.2616C3.64047 11.7531 3.76111 13.7456 5.25649 15.241L9.2902 19.2757C10.7856 20.771 12.7732 20.8956 14.2706 19.3992L20.4379 13.2319C21.9352 11.7346 21.8097 9.74691 20.3143 8.25154L16.2796 4.21685C14.7843 2.72148 12.7966 2.59695 11.3002 4.09329Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M5.94727 15.9343L16.9714 4.91016" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M11.7734 16.6426L13.5918 14.8242" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-foreground">Pembayaran</span><span class="text-xs text-foreground">Menunggu Pembayaran</span></span></div>
              </li>
            <?php elseif ($invoice['status_pembayaran'] == 'Paid' && $invoice['status_pembelian'] == 'Pending'): ?>
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-muted bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center" aria-current="step"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-primary bg-background"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.5 20.4826H20.8841" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3002 4.09329L5.13195 10.2616C3.64047 11.7531 3.76111 13.7456 5.25649 15.241L9.2902 19.2757C10.7856 20.771 12.7732 20.8956 14.2706 19.3992L20.4379 13.2319C21.9352 11.7346 21.8097 9.74691 20.3143 8.25154L16.2796 4.21685C14.7843 2.72148 12.7966 2.59695 11.3002 4.09329Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M5.94727 15.9343L16.9714 4.91016" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M11.7734 16.6426L13.5918 14.8242" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-foreground">Pembayaran</span><span class="text-xs text-foreground">Pembayaran Berhasil</span></span></div>
              </li>
            <?php elseif ($invoice['status_pembayaran'] == 'Paid' && strtolower($invoice['status_pembelian']) == 'proses'): ?>
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-success bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center" aria-current="step"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full bg-success group-hover:bg-success"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.5 20.4826H20.8841" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3002 4.09329L5.13195 10.2616C3.64047 11.7531 3.76111 13.7456 5.25649 15.241L9.2902 19.2757C10.7856 20.771 12.7732 20.8956 14.2706 19.3992L20.4379 13.2319C21.9352 11.7346 21.8097 9.74691 20.3143 8.25154L16.2796 4.21685C14.7843 2.72148 12.7966 2.59695 11.3002 4.09329Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M5.94727 15.9343L16.9714 4.91016" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M11.7734 16.6426L13.5918 14.8242" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-success">Pembayaran</span><span class="text-xs text-foreground">Pembayaran Berhasil</span></span></div>
              </li>
            <?php elseif ($invoice['status_pembayaran'] == 'Paid' && $invoice['status_pembelian'] == 'Gagal'): ?>
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-success bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center" aria-current="step"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full bg-success group-hover:bg-success"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.5 20.4826H20.8841" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3002 4.09329L5.13195 10.2616C3.64047 11.7531 3.76111 13.7456 5.25649 15.241L9.2902 19.2757C10.7856 20.771 12.7732 20.8956 14.2706 19.3992L20.4379 13.2319C21.9352 11.7346 21.8097 9.74691 20.3143 8.25154L16.2796 4.21685C14.7843 2.72148 12.7966 2.59695 11.3002 4.09329Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M5.94727 15.9343L16.9714 4.91016" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M11.7734 16.6426L13.5918 14.8242" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-success">Pembayaran</span><span class="text-xs text-foreground">Pembayaran Berhasil</span></span></div>
              </li>
            <?php else: ?>
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-destructive" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center" aria-current="step"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full bg-destructive group-hover:bg-destructive"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.5 20.4826H20.8841" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.3002 4.09329L5.13195 10.2616C3.64047 11.7531 3.76111 13.7456 5.25649 15.241L9.2902 19.2757C10.7856 20.771 12.7732 20.8956 14.2706 19.3992L20.4379 13.2319C21.9352 11.7346 21.8097 9.74691 20.3143 8.25154L16.2796 4.21685C14.7843 2.72148 12.7966 2.59695 11.3002 4.09329Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M5.94727 15.9343L16.9714 4.91016" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M11.7734 16.6426L13.5918 14.8242" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-destructive">Pembayaran</span><span class="text-xs text-foreground">Pembayaran sudah kadaluwarsa</span></span></div>
              </li>
            <?php endif; ?>
            
            <?php if ($invoice['status_pembayaran'] == 'Paid' && $invoice['status_pembelian'] == 'Sukses'): ?>
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-success bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full bg-success group-hover:bg-success"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.31372 14.2912C7.31372 15.9831 8.37255 17.1823 10.0704 17.1823H14.9275C16.626 17.1823 17.6789 15.9831 17.6789 14.2912V9.71345C17.6789 8.01564 16.626 6.81641 14.9275 6.81641H10.0704C8.37775 6.81641 7.31372 8.01564 7.31372 9.71345V14.2912Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M11.5698 9.9043C10.8855 9.9043 10.4005 10.3325 10.4005 11.0191L10.4005 12.9835C10.4005 13.6704 10.8855 14.0962 11.5698 14.0962L13.4211 14.0962C14.1078 14.0962 14.5928 13.6704 14.5928 12.9835L14.5928 11.0191C14.5928 10.3346 14.1078 9.9043 13.4211 9.9043L11.5698 9.9043Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 6.81745L10.8799 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 6.81744V3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 20.4991L10.8799 17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 20.4991V17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6825 10.3809L21 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6826 13.6191L21 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99993 10.3809L7.31738 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99994 13.6191L7.31738 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-success">Proses</span><span class="text-xs text-foreground">Pembelian berhasil diproses.</span></span></div>
              </li>
            <?php elseif ($invoice['status_pembayaran'] == 'Unpaid' && in_array($invoice['status_pembelian'], ['Pending','Proses'])): ?>  
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-border/75 bg-background group-hover:border-gray-400"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.31372 14.2912C7.31372 15.9831 8.37255 17.1823 10.0704 17.1823H14.9275C16.626 17.1823 17.6789 15.9831 17.6789 14.2912V9.71345C17.6789 8.01564 16.626 6.81641 14.9275 6.81641H10.0704C8.37775 6.81641 7.31372 8.01564 7.31372 9.71345V14.2912Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M11.5698 9.9043C10.8855 9.9043 10.4005 10.3325 10.4005 11.0191L10.4005 12.9835C10.4005 13.6704 10.8855 14.0962 11.5698 14.0962L13.4211 14.0962C14.1078 14.0962 14.5928 13.6704 14.5928 12.9835L14.5928 11.0191C14.5928 10.3346 14.1078 9.9043 13.4211 9.9043L11.5698 9.9043Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 6.81745L10.8799 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 6.81744V3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 20.4991L10.8799 17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 20.4991V17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6825 10.3809L21 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6826 13.6191L21 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99993 10.3809L7.31738 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99994 13.6191L7.31738 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-foreground">Proses</span><span class="text-xs text-foreground">Pembelian sedang dalam proses.</span></span></div>
              </li>
            <?php elseif ($invoice['status_pembayaran'] == 'Paid' && $invoice['status_pembelian'] == 'Pending'): ?>  
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-border/75 bg-background group-hover:border-gray-400"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.31372 14.2912C7.31372 15.9831 8.37255 17.1823 10.0704 17.1823H14.9275C16.626 17.1823 17.6789 15.9831 17.6789 14.2912V9.71345C17.6789 8.01564 16.626 6.81641 14.9275 6.81641H10.0704C8.37775 6.81641 7.31372 8.01564 7.31372 9.71345V14.2912Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M11.5698 9.9043C10.8855 9.9043 10.4005 10.3325 10.4005 11.0191L10.4005 12.9835C10.4005 13.6704 10.8855 14.0962 11.5698 14.0962L13.4211 14.0962C14.1078 14.0962 14.5928 13.6704 14.5928 12.9835L14.5928 11.0191C14.5928 10.3346 14.1078 9.9043 13.4211 9.9043L11.5698 9.9043Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 6.81745L10.8799 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 6.81744V3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 20.4991L10.8799 17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 20.4991V17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6825 10.3809L21 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6826 13.6191L21 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99993 10.3809L7.31738 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99994 13.6191L7.31738 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-foreground">Proses</span><span class="text-xs text-foreground">Pembelian sedang dalam proses.</span></span></div>
              </li>
            <?php elseif ($invoice['status_pembayaran'] == 'Paid' && strtolower($invoice['status_pembelian']) == 'proses'): ?>
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-primary bg-background"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.31372 14.2912C7.31372 15.9831 8.37255 17.1823 10.0704 17.1823H14.9275C16.626 17.1823 17.6789 15.9831 17.6789 14.2912V9.71345C17.6789 8.01564 16.626 6.81641 14.9275 6.81641H10.0704C8.37775 6.81641 7.31372 8.01564 7.31372 9.71345V14.2912Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M11.5698 9.9043C10.8855 9.9043 10.4005 10.3325 10.4005 11.0191L10.4005 12.9835C10.4005 13.6704 10.8855 14.0962 11.5698 14.0962L13.4211 14.0962C14.1078 14.0962 14.5928 13.6704 14.5928 12.9835L14.5928 11.0191C14.5928 10.3346 14.1078 9.9043 13.4211 9.9043L11.5698 9.9043Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 6.81745L10.8799 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 6.81744V3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 20.4991L10.8799 17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 20.4991V17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6825 10.3809L21 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6826 13.6191L21 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99993 10.3809L7.31738 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99994 13.6191L7.31738 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-foreground">Proses</span><span class="text-xs text-foreground">Pembelian sedang dalam proses.</span></span></div>
              </li>
            <?php elseif ($invoice['status_pembayaran'] == 'Paid' && $invoice['status_pembelian'] == 'Gagal'): ?>
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-destructive" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full bg-destructive group-hover:bg-destructive"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.31372 14.2912C7.31372 15.9831 8.37255 17.1823 10.0704 17.1823H14.9275C16.626 17.1823 17.6789 15.9831 17.6789 14.2912V9.71345C17.6789 8.01564 16.626 6.81641 14.9275 6.81641H10.0704C8.37775 6.81641 7.31372 8.01564 7.31372 9.71345V14.2912Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M11.5698 9.9043C10.8855 9.9043 10.4005 10.3325 10.4005 11.0191L10.4005 12.9835C10.4005 13.6704 10.8855 14.0962 11.5698 14.0962L13.4211 14.0962C14.1078 14.0962 14.5928 13.6704 14.5928 12.9835L14.5928 11.0191C14.5928 10.3346 14.1078 9.9043 13.4211 9.9043L11.5698 9.9043Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 6.81745L10.8799 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 6.81744V3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 20.4991L10.8799 17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 20.4991V17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6825 10.3809L21 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6826 13.6191L21 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99993 10.3809L7.31738 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99994 13.6191L7.31738 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-foreground">Proses</span><span class="text-xs text-foreground">Pembelian tidak dapat diproses.</span></span></div>
              </li>
            <?php else: ?>
              <li class="pb-5 relative w-full w-[180%]">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-center"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-primary bg-background"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.31372 14.2912C7.31372 15.9831 8.37255 17.1823 10.0704 17.1823H14.9275C16.626 17.1823 17.6789 15.9831 17.6789 14.2912V9.71345C17.6789 8.01564 16.626 6.81641 14.9275 6.81641H10.0704C8.37775 6.81641 7.31372 8.01564 7.31372 9.71345V14.2912Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M11.5698 9.9043C10.8855 9.9043 10.4005 10.3325 10.4005 11.0191L10.4005 12.9835C10.4005 13.6704 10.8855 14.0962 11.5698 14.0962L13.4211 14.0962C14.1078 14.0962 14.5928 13.6704 14.5928 12.9835L14.5928 11.0191C14.5928 10.3346 14.1078 9.9043 13.4211 9.9043L11.5698 9.9043Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 6.81745L10.8799 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 6.81744V3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M10.8799 20.4991L10.8799 17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M14.1191 20.4991V17.1816" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6825 10.3809L21 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M17.6826 13.6191L21 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99993 10.3809L7.31738 10.3809" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path opacity="0.4" d="M3.99994 13.6191L7.31738 13.6191" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-center"><span class="text-base font-semibold text-foreground">Proses</span><span class="text-xs text-foreground">Pembelian tidak dapat diproses.</span></span></div>
              </li>
            <?php endif; ?>

            <?php if ($invoice['status_pembelian'] == 'Sukses'): ?>
              <li class="relative w-full">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-success bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-end"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full bg-success group-hover:bg-success"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.4" d="M21.2603 11.9986C21.2603 6.88402 17.1145 2.73828 12 2.73828C6.88543 2.73828 2.73969 6.88402 2.73969 11.9986C2.73969 17.1131 6.88543 21.2589 12 21.2589C17.1145 21.2589 21.2603 17.1131 21.2603 11.9986Z" fill="currentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M21.9149 5.04003C22.1172 5.40146 21.9883 5.85849 21.6268 6.06082C17.0185 8.64059 14.1371 12.8288 12.7623 15.4113C12.6351 15.6503 12.389 15.8021 12.1183 15.8086C11.8477 15.8152 11.5945 15.6753 11.456 15.4427C10.5334 13.8939 9.36312 12.5155 7.93577 11.3101C7.61932 11.0428 7.57944 10.5696 7.8467 10.2532C8.11396 9.93672 8.58716 9.89684 8.90361 10.1641C10.1225 11.1935 11.1735 12.3432 12.0577 13.6106C13.6781 10.8999 16.5577 7.1795 20.8941 4.75195C21.2556 4.54962 21.7126 4.6786 21.9149 5.04003Z" fill="currentColor"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-right"><span class="text-base font-semibold text-success">Transaksi Selesai</span><span class="text-xs text-foreground">Transaksi telah berhasil dilakukan.</span></span></div>
              </li>
            <?php elseif (strtolower($invoice['status_pembelian']) == 'proses'): ?>
              <li class="relative w-full">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-end">
                  <span class="flex h-9 items-center">
                    <span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-border/75 bg-background group-hover:border-gray-400">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.4" d="M21.2603 11.9986C21.2603 6.88402 17.1145 2.73828 12 2.73828C6.88543 2.73828 2.73969 6.88402 2.73969 11.9986C2.73969 17.1131 6.88543 21.2589 12 21.2589C17.1145 21.2589 21.2603 17.1131 21.2603 11.9986Z" fill="currentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M21.9149 5.04003C22.1172 5.40146 21.9883 5.85849 21.6268 6.06082C17.0185 8.64059 14.1371 12.8288 12.7623 15.4113C12.6351 15.6503 12.389 15.8021 12.1183 15.8086C11.8477 15.8152 11.5945 15.6753 11.456 15.4427C10.5334 13.8939 9.36312 12.5155 7.93577 11.3101C7.61932 11.0428 7.57944 10.5696 7.8467 10.2532C8.11396 9.93672 8.58716 9.89684 8.90361 10.1641C10.1225 11.1935 11.1735 12.3432 12.0577 13.6106C13.6781 10.8999 16.5577 7.1795 20.8941 4.75195C21.2556 4.54962 21.7126 4.6786 21.9149 5.04003Z" fill="currentColor"></path>
                      </svg>
                    </span>
                  </span>
                  <span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-right">
                    <span class="text-base font-semibold text-foreground">Transaksi Selesai</span>
                    <span class="text-xs text-foreground">Transaksi telah berhasil dilakukan.</span>
                  </span>
                </div>
              </li>
            <?php elseif (strtolower($invoice['status_pembelian']) == 'pending'): ?>
              <li class="relative w-full">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-end">
                  <span class="flex h-9 items-center">
                    <span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-border/75 bg-background group-hover:border-gray-400">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.4" d="M21.2603 11.9986C21.2603 6.88402 17.1145 2.73828 12 2.73828C6.88543 2.73828 2.73969 6.88402 2.73969 11.9986C2.73969 17.1131 6.88543 21.2589 12 21.2589C17.1145 21.2589 21.2603 17.1131 21.2603 11.9986Z" fill="currentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M21.9149 5.04003C22.1172 5.40146 21.9883 5.85849 21.6268 6.06082C17.0185 8.64059 14.1371 12.8288 12.7623 15.4113C12.6351 15.6503 12.389 15.8021 12.1183 15.8086C11.8477 15.8152 11.5945 15.6753 11.456 15.4427C10.5334 13.8939 9.36312 12.5155 7.93577 11.3101C7.61932 11.0428 7.57944 10.5696 7.8467 10.2532C8.11396 9.93672 8.58716 9.89684 8.90361 10.1641C10.1225 11.1935 11.1735 12.3432 12.0577 13.6106C13.6781 10.8999 16.5577 7.1795 20.8941 4.75195C21.2556 4.54962 21.7126 4.6786 21.9149 5.04003Z" fill="currentColor"></path>
                      </svg>
                    </span>
                  </span>
                  <span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-right">
                    <span class="text-base font-semibold text-foreground">Transaksi Selesai</span>
                    <span class="text-xs text-foreground">Transaksi telah berhasil dilakukan.</span>
                  </span>
                </div>
              </li>
            <?php else: ?>
              <li class="relative w-full">
                <div class="absolute left-0 top-4 -ml-px mt-0.5 h-0.5 w-full bg-muted bg-muted" aria-hidden="true"></div>
                <div class="group relative flex flex-col items-end"><span class="flex h-9 items-center"><span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-border/75 bg-background group-hover:border-gray-400"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.4" d="M21.2603 11.9986C21.2603 6.88402 17.1145 2.73828 12 2.73828C6.88543 2.73828 2.73969 6.88402 2.73969 11.9986C2.73969 17.1131 6.88543 21.2589 12 21.2589C17.1145 21.2589 21.2603 17.1131 21.2603 11.9986Z" fill="currentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M21.9149 5.04003C22.1172 5.40146 21.9883 5.85849 21.6268 6.06082C17.0185 8.64059 14.1371 12.8288 12.7623 15.4113C12.6351 15.6503 12.389 15.8021 12.1183 15.8086C11.8477 15.8152 11.5945 15.6753 11.456 15.4427C10.5334 13.8939 9.36312 12.5155 7.93577 11.3101C7.61932 11.0428 7.57944 10.5696 7.8467 10.2532C8.11396 9.93672 8.58716 9.89684 8.90361 10.1641C10.1225 11.1935 11.1735 12.3432 12.0577 13.6106C13.6781 10.8999 16.5577 7.1795 20.8941 4.75195C21.2556 4.54962 21.7126 4.6786 21.9149 5.04003Z" fill="currentColor"></path>
                      </svg></span></span><span class="ml-4 hidden w-full min-w-0 flex-col text-left lg:ml-0 lg:mt-2 lg:flex lg:text-right"><span class="text-base font-semibold text-foreground">Transaksi Selesai</span><span class="text-xs text-foreground">Transaksi telah berhasil dilakukan</span></span></div>
              </li>
            <?php endif; ?>
          </ol>
        </nav>
      </div>
      <div class="flex w-full flex-col gap-4">
        <?php if (!in_array($invoice['status_pembelian'], ['Sukses', 'Gagal', 'Proses'])): ?>
          <div class="container flex items-center justify-between gap-4" id="waktu-exp">
            <div class="flex gap-2 rounded-lg md:gap-4">
              <div class="flex items-center gap-2 rounded-lg border border-destructive bg-destructive/50 px-4 py-1.5">
                <div class="flex gap-1 text-sm font-semibold text-destructive-foreground md:text-base digit">
                  <number-flow-react aria-label="0" role="img" id="jamExp1"></number-flow-react>
                  <number-flow-react aria-label="0" role="img" id="jamExp2"></number-flow-react><span>Jam</span>
                </div>
                <div class="flex gap-1 text-sm font-semibold text-destructive-foreground md:text-base digit">
                  <number-flow-react aria-label="0" role="img" id="menitExp1"></number-flow-react>
                  <number-flow-react aria-label="0" role="img" id="menitExp2"></number-flow-react><span>Menit</span>
                </div>
                <div class="flex gap-1 text-sm font-semibold text-destructive-foreground md:text-base digit">
                  <number-flow-react aria-label="0" role="img" id="detikExp1"></number-flow-react>
                  <number-flow-react aria-label="0" role="img" id="detikExp2"></number-flow-react><span>Detik</span>
                </div>
              </div>
            </div>
            <div></div>
          </div>
        <?php endif; ?>
        <div class="container grid grid-cols-12 gap-y-8 md:gap-8">
  <div class="col-span-12 sm:col-span-8 md:col-span-6">
    <div class="grid grid-cols-5 gap-4 rounded-3xl border border-border/25 bg-muted/50 p-4 md:grid-cols-4">
      <a href="<?= base_url('id-id/') . $games['slug']; ?>"
         class="col-span-2 rounded-2xl duration-200 ease-in-out hover:ring-2 hover:ring-primary hover:ring-offset-2 hover:ring-offset-muted md:col-span-1">
        <div class="relative aspect-square overflow-hidden rounded-t-2xl">
          <img
            alt="<?= $games['nama'] ?>"
            fetchpriority="high"
            decoding="async"
            data-nimg="fill"
            class="object-cover object-center"
            sizes="100vw"
            src="<?= base_url('img/games/') . $games['gambar']; ?>"
            style="position:absolute;height:100%;width:100%;inset:0;color:transparent;">
        </div>
        <div class="rounded-b-2xl bg-muted px-3 pb-2.5 pt-1.5 text-center">
          <h3 class="truncate text-xs font-semibold text-foreground">
            <?= $invoice['games'] ?>
          </h3>
        </div>
      </a>
      <div class="col-span-3 text-sm font-medium">
        <div class="pb-2 font-semibold">Informasi Akun</div>
        <?php if (isset($invoice['nama_target']) && $invoice['nama_target'] !== 'Off'): ?>
        <div class="grid grid-cols-4 gap-2 pb-2">
          <div class="truncate text-foreground">Nickname</div>
          <div class="col-span-3">
            <p class="break-words">: <?= $invoice['nama_target'] ?></p>
          </div>
        </div>
        <?php endif; ?>
        <?php if (isset($invoice['uid'])): ?>
        <div class="grid grid-cols-4 gap-2 pb-2">
          <div class="truncate text-foreground">ID</div>
          <div class="col-span-3">
            <p class="break-words">: <?= $invoice['uid'] ?></p>
          </div>
        </div>
        <?php endif; ?>
        <?php if (isset($invoice['server']) && $invoice['server'] !== 'NoServer'): ?>
        <div class="grid grid-cols-4 gap-2 pb-2">
          <div class="truncate text-foreground">Server</div>
          <div class="col-span-3">
            <p class="break-words">: <?= $invoice['server'] ?></p>
          </div>
        </div>
        <?php endif; ?>
        <?php if (isset($invoice['produk'])): ?>
        <div class="grid grid-cols-4 gap-2 pb-2">
          <div class="text-foreground">Produk</div>
          <div class="col-span-3">
            <p class="break-words">: <?= $invoice['produk'] ?></p>
          </div>
        </div>
        <?php endif; ?>
        <?php if (isset($invoice['email_joki'])): ?>
        <div class="grid grid-cols-4 gap-2 pb-2">
          <div class="truncate text-foreground">Email Joki</div>
          <div class="col-span-3">
            <p class="break-words">: <?= $invoice['email_joki'] ?></p>
          </div>
        </div>
        <?php endif; ?>
        <?php if (isset($invoice['password_joki'])): ?>
        <div class="grid grid-cols-4 gap-2 pb-2">
          <div class="truncate text-foreground">Password Joki</div>
          <div class="col-span-3">
            <p class="break-words">: <?= $invoice['password_joki'] ?></p>
          </div>
        </div>
        <?php endif; ?>
        <?php if (isset($invoice['login_joki'])): ?>
        <div class="grid grid-cols-4 gap-2 pb-2">
          <div class="truncate text-foreground">Login Joki</div>
          <div class="col-span-3">
            <p class="break-words">: <?= $invoice['login_joki'] ?></p>
          </div>
        </div>
        <?php endif; ?>
        <?php if (isset($invoice['request_joki'])): ?>
        <div class="grid grid-cols-4 gap-2 pb-2">
          <div class="truncate text-foreground">Request Joki</div>
          <div class="col-span-3">
            <p class="break-words">: <?= $invoice['request_joki'] ?></p>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
            <div class="pt-4"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80 h-9 px-4 py-2 w-full justify-between !border !border-border/25" onclick="toggleIntruksiTotal()"><span>Rincian Pembayaran</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-up rotate-180 transform h-5 w-5 text-secondary-foreground print:text-black" id="toggleIconTotal">
                  <path d="m18 15-6-6-6 6"></path>
                </svg></button>
              <div class="mt-2 rounded-lg border border-border/25 bg-secondary/50 p-4 text-sm" id="contain-total">
                <dl class="space-y-4 text-sm">
                  <div class="flex justify-between">
                    <div class="font-medium text-foreground">Harga</div>
                    <div class="flex flex-col text-muted-foreground"><span>Rp <?= number_format($invoice['harga_jual'], 0, ',', '.') ?></span></div>
                  </div>
                  <div class="flex justify-between">
                    <div class="font-medium text-foreground">Jumlah</div>
                    <div class="flex flex-col text-muted-foreground"><span><?= $invoiceQuantity ?>x</span></div>
                  </div>
                  <div class="h-px w-full bg-background"></div>
                  <div class="flex justify-between">
                    <div class="font-medium text-foreground">Subtotal</div>
                    <div class="text-muted-foreground">Rp <?= number_format($invoice['harga_jual'], 0, ',', '.') ?></div>
                  </div>
                  <div class="flex justify-between">
                    <div class="font-medium text-foreground">Biaya</div>
                    <div class="text-muted-foreground">Rp <?= number_format($invoice['fee'], 0, ',', '.') ?></div>
                  </div>
                  <?php if (!empty($invoice['promo'])): ?>
                    <div class="flex justify-between">
                      <div class="font-medium text-foreground">Diskon</div>
                      <div class="text-muted-foreground">- Rp <?= number_format($invoice['promo'], 0, ',', '.') ?></div>
                    </div>
                  <?php endif; ?>
                </dl>
              </div>
            </div>
            <div class="mt-4 flex justify-between rounded-lg border-2 border-primary/50 bg-secondary/50 p-4">
              <div class="font-bold text-foreground">Total Pembayaran</div>
              <div class="flex items-center gap-2">
                <div id="total-payment" class="font-bold text-primary">Rp <?= number_format($invoice['total_pembayaran'], 0, ',', '.') ?></div><button onclick="salinTotal()" class="text-muted-foreground"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.8233 6.28561H10.1766C9.42742 6.28561 8.82031 5.67849 8.82031 4.92933V4.35627C8.82031 3.60711 9.42742 3 10.1766 3H14.8233C15.5725 3 16.1796 3.60711 16.1796 4.35627V4.92933C16.1796 5.67849 15.5725 6.28561 14.8233 6.28561Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path opacity="0.4" d="M16.1793 4.59375C18.2526 4.59375 19.9338 6.27498 19.9338 8.34831V17.2458C19.9338 19.3191 18.2526 21.0004 16.1793 21.0004H8.81999C6.74666 21.0004 5.06543 19.3191 5.06543 17.2458V8.34831C5.06543 6.27498 6.74666 4.59375 8.81999 4.59375" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg></button>
              </div>
            </div>
            <?php if (!$hasReviewed && ($invoice['status_pembelian'] == 'success' || $invoice['status_pembelian'] == 'Sukses')): ?>
              <div class="mt-4"><a href="<?= base_url(); ?>id-id/<?= $games['slug'] ?>" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 w-full gap-x-2"><svg width="20" height="20" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M16.5209 6.87109H8.47891C5.67599 6.87109 3.91895 8.8558 3.91895 11.6636V16.206C3.91895 19.0148 5.66724 20.9985 8.47891 20.9985H16.5199C19.3316 20.9985 21.0818 19.0148 21.0818 16.206V11.6636C21.0818 8.8558 19.3316 6.87109 16.5209 6.87109Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path opacity="0.4" d="M9.38477 11.1445C9.45871 11.8684 9.79338 12.5173 10.275 13.0096C10.8509 13.5748 11.639 13.928 12.5019 13.928C14.116 13.928 15.443 12.7119 15.6191 11.1445" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path opacity="0.4" d="M16.3702 6.87115C16.3702 4.7337 14.6375 3 12.4991 3C10.3616 3 8.62891 4.7337 8.62891 6.87115" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg><span>Beli Lagi</span></a></div>
            <?php endif; ?>
            
          </div>
          <div class="col-span-12 sm:col-span-4 md:col-span-6">

<div class="mt-2 rounded-lg border border-border/25 bg-secondary/50 p-4 text-sm">

<div class="space-y-4">

<div>
<div class="text-muted-foreground text-xs">Metode Pembayaran</div>
<div class="font-semibold text-foreground"><?= $invoice['metode_pembayaran'] ?></div>
</div>

<div class="h-px bg-background"></div>

<div>
<div class="text-muted-foreground text-xs">Nomor Invoice</div>

<button class="flex items-center gap-2 font-semibold" onclick="salinInvoice()">
<span id="invoice-number"><?= $invoice['order_id'] ?></span>

<svg width="18" height="18" viewBox="0 0 25 24" fill="none">
<path fill-rule="evenodd" clip-rule="evenodd"
d="M14.8233 6.28561H10.1766C9.42742 6.28561 8.82031 5.67849 8.82031 4.92933V4.35627C8.82031 3.60711 9.42742 3 10.1766 3H14.8233C15.5725 3 16.1796 3.60711 16.1796 4.35627V4.92933C16.1796 5.67849 15.5725 6.28561 14.8233 6.28561Z"
stroke="currentColor" stroke-width="1.5"/>

<path opacity="0.4"
d="M16.1793 4.59375C18.2526 4.59375 19.9338 6.27498 19.9338 8.34831V17.2458C19.9338 19.3191 18.2526 21.0004 16.1793 21.0004H8.81999C6.74666 21.0004 5.06543 19.3191 5.06543 17.2458V8.34831C5.06543 6.27498 6.74666 4.59375 8.81999 4.59375"
stroke="currentColor" stroke-width="1.5"/>
</svg>

</button>
</div>

<div class="h-px bg-background"></div>

<div>
<div class="text-muted-foreground text-xs">Status Pembayaran</div>

<?php if ($invoice['status_pembayaran'] == 'Paid'): ?>
<div class="inline-flex mt-1 rounded-md px-2 py-1 text-xs font-semibold bg-emerald-200 text-emerald-900">
<?= $invoice['status_pembayaran'] ?>
</div>
<?php else: ?>
<div class="inline-flex mt-1 rounded-md px-2 py-1 text-xs font-semibold bg-rose-300 text-rose-800">
<?= $invoice['status_pembayaran'] ?>
</div>
<?php endif; ?>

</div>

<div class="h-px bg-background"></div>

<div>
<div class="text-muted-foreground text-xs">Status Transaksi</div>

<?php if ($invoice['status_pembelian'] == 'success' || $invoice['status_pembelian'] == 'Sukses'): ?>

<div class="inline-flex mt-1 rounded-md px-2 py-1 text-xs font-semibold bg-emerald-200 text-emerald-900">
<?= $invoice['status_pembelian'] ?>
</div>

<?php elseif (strtolower($invoice['status_pembelian']) == 'proses'): ?>

<div class="inline-flex mt-1 rounded-md px-2 py-1 text-xs font-semibold bg-info text-info-foreground">
<?= $invoice['status_pembelian'] ?>
</div>

<?php else: ?>

<div class="inline-flex mt-1 rounded-md px-2 py-1 text-xs font-semibold bg-rose-300 text-rose-800">
<?= $invoice['status_pembelian'] ?>
</div>

<?php endif; ?>

</div>

<div class="h-px bg-background"></div>

<div>
<div class="text-muted-foreground text-xs">Pesan</div>
<div class="font-semibold text-foreground"><?= nl2br(esc($invoice['note'])) ?></div>
</div>

</div>
</div>
</div>
                <?php if (!empty($reviews)): ?>
                  <?php foreach ($reviews as $review): ?>
                    <div class="flex flex-col gap-2 rounded-lg border border-border/25 bg-secondary/50 p-4">
                      <div class="flex items-center justify-between">
                        <div class="font-semibold text-foreground">Ulasan Kamu</div>
                        <div class="font-semibold text-foreground">
                          <div class="flex items-center">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-star <?= $i <= $review['rating'] ? 'fill-yellow-400 text-yellow-400' : 'text-muted' ?> h-5 w-5 flex-shrink-0"
                                aria-hidden="true">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                              </svg>
                            <?php endfor; ?>
                          </div>
                        </div>
                      </div>
                      <div class="text-sm text-muted-foreground/75">“<?= esc($review['note']) ?>”</div>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
                <?php if (!in_array($invoice['status_pembelian'], ['success', 'Sukses', 'Gagal'])): ?>
<div id="gambar-qris" class="mt-4">

<?php if ($invoice['status_pembayaran'] == 'Unpaid'): ?>
<img src="<?= $invoice['kode_pembayaran'] ?>" height="200" width="200" id="imageToDownload" class="hidden">

<?php if (
$invoice['metode_kode'] == 'QRIS_CUSTOM' ||
$invoice['metode_kode'] == 'QRIS' ||
$invoice['metode_kode'] == 'QRISREALTIME' ||
$invoice['metode_kode'] == 'SP' ||
$invoice['metode_kode'] == 'SQ' ||
strtolower((string) $invoice['metode_kode']) == 'qris'
): ?>

<div class="bg-card rounded-2xl shadow-lg p-6 w-full flex flex-col items-center">
<div class="bg-white rounded-xl p-4 flex items-center justify-center">
<div id="parent-canvas">
<canvas id="canvasTarget" height="200" width="200"></canvas>
</div>
</div>

<button class="mt-4 w-full inline-flex items-center justify-center rounded-lg text-sm font-medium bg-primary text-primary-foreground h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 hover:bg-pos-100" type="button" onclick="downloadImage()">
Unduh Kode QR
</button>

<p class="text-xs text-center mt-2">
Screenshot jika QR Code tidak bisa di download.
</p>
</div>
</div>
                      <?php elseif (
                        $invoice['metode_kode'] == 'SHOPEEPAY' ||
                        $invoice['metode_kode'] == 'GOPAY' ||
                        $invoice['metode_kode'] == 'DANA' ||
                        $invoice['metode_kode'] == 'LINKAJA' ||
                        $invoice['metode_kode'] == 'VIRGO' ||
                        $invoice['metode_kode'] == 'ASTRAPAY' ||
                        $invoice['metode_kode'] == 'OVOPUSH' ||
                        $invoice['metode_kode'] == 'DANA_REALTIME' ||
                        $invoice['metode_kode'] == 'SHOPEEPAY_REALTIME' ||
                        $invoice['metode_kode'] == 'TELKOMSEL' ||
                        $invoice['metode_kode'] == 'AXIS' ||
                        $invoice['metode_kode'] == 'XL' ||
                        $invoice['metode_kode'] == 'TRI' ||
                        $invoice['metode_kode'] == 'SMARTFREN'
                      ):
                      ?>
                        <a href="<?= $invoice['kode_pembayaran'] ?>" target="_blank" type="button" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 w-full gap-x-2 pr-3 sm:w-auto"><span>Klik di sini untuk melakukan pembayaran</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-arrow-out-up-right h-4 w-4">
                            <path d="M21 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6"></path>
                            <path d="m21 3-9 9"></path>
                            <path d="M15 3h6v6"></path>
                          </svg></a>
                      <?php else: ?>
                        <input type="hidden" id="kodePembayaran" value="<?= $invoice['kode_pembayaran'] ?>">
                        <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 w-full gap-x-2 pr-3 sm:w-auto" onclick="salinKodePayment()"><span>Klik di sini untuk menyalin kode</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-arrow-out-up-right h-4 w-4">
                            <path d="M21 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6"></path>
                            <path d="m21 3-9 9"></path>
                            <path d="M15 3h6v6"></path>
                          </svg></button>
                      <?php endif; ?>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php if ($invoice['status_pembelian'] != 'Sukses' && $invoice['status_pembelian'] != 'Proses'): ?>

<div class="col-span-12" id="Instruksi">
  <div class="mt-4 flex flex-col gap-2">
    <div>
      <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80 h-9 px-4 py-2 w-full justify-between !border !border-border/25" onclick="toggleElementIntruksi()">

        <span>Cara Melakukan Pembayaran</span>

        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
          viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          class="lucide lucide-chevron-up rotate-180 transform h-5 w-5 text-secondary-foreground"
          id="toggleIconStatus">
          <path d="m18 15-6-6-6 6"></path>
        </svg>

      </button>

      <div class="mt-2 rounded-lg border border-border/25 bg-secondary/50 p-4 text-sm" id="contain-intruksi">
        <div>

<?php
$caraBayar = strip_tags($invoice['cara_bayar'], '<ol><li>');

$caraBayar = preg_replace_callback('/(\d+\.)/', function ($matches) {
  static $first = true;

  if ($first) {
    $first = false;
    return $matches[0];
  }

  return '<br>' . $matches[0];
}, $caraBayar);

echo $caraBayar;
?>

        </div>
      </div>
    </div>

  </div>
</div>

<?php endif; ?>

  <?php if (!$hasReviewed && ($invoice['status_pembelian'] == 'success' || $invoice['status_pembelian'] == 'Sukses')): ?>
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasRating" aria-labelledby="offcanvasRating">
      <div class="offcanvas-body small">
        <div class="relative z-50 font-sans">
          <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
              <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-xl opacity-100 translate-y-0 sm:scale-100" id="headlessui-dialog-panel-:rb:" data-headlessui-state="open">
                <div class="px-4 pt-4 text-sm/6 font-medium md:px-6 md:pt-6">Tinggalkan ulasan untuk transaksi ini.</div>
                <form class="flex flex-col gap-y-6 rounded-lg p-4 px-4 md:px-6 md:pb-6" action="<?= base_url('id-id/review/' . $invoice['order_id']) ?>" method="post">
                  <?php if ($invoice['user_id']): ?>
                    <input type="hidden" name="username" value="<?= esc($username) ?>">
                  <?php else: ?>
                    <input type="hidden" name="whatsapp" value="<?= $invoice['nomor_whatsapp'] ?>">
                  <?php endif; ?>
                  <input type="hidden" name="game" value="<?= $invoice['games'] ?>">
                  <input type="hidden" name="produk" value="<?= $invoice['produk'] ?>">
                  <input type="hidden" name="rating" id="rating-value">
                  <input type="hidden" name="note" id="note-value">
                  <input type="hidden" name="status" value="YA">
                  <input type="hidden" name="order_id" value="<?= $invoice['order_id'] ?>">
                  <div>
                    <div class="flex items-center justify-center py-2">
                      <?php for ($i = 1; $i <= 5; $i++): ?>
                        <button type="button" class="outline-none" data-name="<?= $i ?>"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-14 w-14 flex-shrink-0">
                            <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z" clip-rule="evenodd"></path>
                          </svg></button>
                      <?php endfor; ?>
                    </div>
                  </div>
                  <div><label for="review" class="flex items-center justify-between text-sm font-medium leading-6 text-foreground">Tambahkan ulasan Kamu</label>
                    <div class="mt-1 flex flex-wrap gap-1">
                      <button type="button" data-note="Pelayanan ramah" class="inline-flex items-center gap-x-1.5 rounded-full px-3 py-2 text-xs font-medium text-foreground ring-1 ring-inset ring-border bg-secondary-600 hover:bg-secondary-700">Pelayanan ramah</button>
                      <button type="button" data-note="Prosesnya cepat banget" class="inline-flex items-center gap-x-1.5 rounded-full px-3 py-2 text-xs font-medium text-foreground ring-1 ring-inset ring-border bg-secondary-600 hover:bg-secondary-700">Prosesnya cepat banget</button>
                      <button type="button" data-note="Harganya murah" class="inline-flex items-center gap-x-1.5 rounded-full px-3 py-2 text-xs font-medium text-foreground ring-1 ring-inset ring-border bg-secondary-600 hover:bg-secondary-700">Harganya murah</button>
                      <button type="button" data-note="Puas banget topup disini" class="inline-flex items-center gap-x-1.5 rounded-full px-3 py-2 text-xs font-medium text-foreground ring-1 ring-inset ring-border bg-secondary-600 hover:bg-secondary-700">Puas banget topup disini</button>
                      <button type="button" data-note="Penyelesaian masalah cepat" class="inline-flex items-center gap-x-1.5 rounded-full px-3 py-2 text-xs font-medium text-foreground ring-1 ring-inset ring-border bg-secondary-600 hover:bg-secondary-700">Penyelesaian masalah cepat</button>
                      <button type="button" class="inline-flex items-center gap-x-1.5 rounded-full px-3 py-2 text-xs font-medium text-foreground ring-1 ring-inset ring-border bg-secondary-600 hover:bg-secondary-700" id="btnCustom">Custom</button>
                    </div>
                  </div>
                  <div class="mt-2 hidden" id="containTextarea"><textarea rows="5" id="note" placeholder="Tulis review kamu disini ..." class="block w-full rounded-md border border-accent-foreground/10 bg-input py-1.5 text-sm leading-6 text-foreground shadow-sm placeholder:text-foreground/50 focus:border-accent/10 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary p-2"></textarea></div>
                  <div class="flex flex-shrink-0 items-center justify-end gap-2"><button class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium text-primary-foreground duration-300 disabled:cursor-not-allowed disabled:opacity-75 bg-destructive text-destructive-foreground hover:bg-destructive/90" type="button" data-bs-dismiss="offcanvas" aria-label="Close">Tutup</button><button class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground duration-300 hover:bg-primary/75 disabled:cursor-not-allowed disabled:opacity-75" type="submit">Kirim</button></div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasRating'));
      offcanvas.show();

      const ratingButtons = document.querySelectorAll('button[data-name]');
      const ratingInput = document.getElementById('rating-value');

      ratingButtons.forEach((btn, index) => {
        btn.addEventListener('click', () => {
          const selectedRating = parseInt(btn.getAttribute('data-name'));
          ratingInput.value = selectedRating;

          ratingButtons.forEach((b, i) => {
            if (i < selectedRating) {
              b.classList.add('text-yellow-400');
            } else {
              b.classList.remove('text-yellow-400');
            }
          });
        });
      });

      const textarea = document.getElementById('note');
      const noteHidden = document.getElementById('note-value');
      const noteButtons = document.querySelectorAll('button[data-note]');
      const btnCustom = document.getElementById('btnCustom');
      const container = document.getElementById('containTextarea');

      textarea.addEventListener('input', () => {
        noteHidden.value = textarea.value;
      });

      noteButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
          const text = btn.getAttribute('data-note');
          noteHidden.value = text;

          noteButtons.forEach(b => {
            b.classList.remove('bg-primary');
            b.classList.add('bg-secondary-600');
          });

          btn.classList.add('bg-primary');
          btn.classList.remove('bg-secondary-600');

          container.classList.add('hidden');
        });
      });

      btnCustom.addEventListener('click', () => {
        noteButtons.forEach(b => {
          b.classList.remove('bg-primary');
          b.classList.add('bg-secondary-600');
        });

        container.classList.remove('hidden');
        textarea.focus();
      });
    </script>
  <?php endif; ?>

  <?php if ($invoice['status_pembayaran'] == 'Unpaid'): ?>
<script>

let expiredTime = <?= strtotime($invoice['batas_pembayaran']) ?> * 1000;

function updateCountdown() {

  const now = new Date().getTime();
  const timeLeft = expiredTime - now;

  if (timeLeft <= 0) {

    document.getElementById("waktu-exp")?.classList.add("hidden");
    document.getElementById("gambar-qris")?.classList.add("hidden");

    clearInterval(timer);

    updateNumberFlow("jamExp1", "0");
    updateNumberFlow("jamExp2", "0");
    updateNumberFlow("menitExp1", "0");
    updateNumberFlow("menitExp2", "0");
    updateNumberFlow("detikExp1", "0");
    updateNumberFlow("detikExp2", "0");

    setTimeout(function(){
      location.reload();
    }, 2000);

    return;
  }

  const hours = String(Math.floor((timeLeft / (1000 * 60 * 60)) % 24)).padStart(2, "0");
  const minutes = String(Math.floor((timeLeft / (1000 * 60)) % 60)).padStart(2, "0");
  const seconds = String(Math.floor((timeLeft / 1000) % 60)).padStart(2, "0");

  updateNumberFlow("jamExp1", hours[0]);
  updateNumberFlow("jamExp2", hours[1]);
  updateNumberFlow("menitExp1", minutes[0]);
  updateNumberFlow("menitExp2", minutes[1]);
  updateNumberFlow("detikExp1", seconds[0]);
  updateNumberFlow("detikExp2", seconds[1]);
}

let timer = setInterval(updateCountdown, 1000);
updateCountdown();

function updateNumberFlow(id, newValue) {

  let element = document.getElementById(id);
  if (!element) return;

  let oldValue = element.getAttribute("data-value") || "";

  if (oldValue !== newValue) {

    let oldSpan = document.createElement("span");
    oldSpan.textContent = oldValue;
    oldSpan.classList.add("old-digit");

    let newSpan = document.createElement("span");
    newSpan.textContent = newValue;
    newSpan.classList.add("new-digit");

    element.innerHTML = "";
    element.appendChild(oldSpan);
    element.appendChild(newSpan);

    setTimeout(() => {
      oldSpan.classList.add("animate-up");
      newSpan.classList.add("animate-in");
    }, 50);

    setTimeout(() => {
      element.setAttribute("data-value", newValue);
      element.innerHTML = newValue;
    }, 300);
  }
}


window.addEventListener("DOMContentLoaded", function() {

  const canvas = document.getElementById("canvasTarget");

  if (!canvas) return;

  const ctx = canvas.getContext("2d");

  let img = document.getElementById("imageToDownload");

  if (!img) {
      img = document.getElementById("QRCodeImage");
  }

  if (img) {

      img.onload = function() {
          ctx.clearRect(0, 0, canvas.width, canvas.height);
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
      };

      if (img.complete) {
          ctx.clearRect(0, 0, canvas.width, canvas.height);
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
      }

  } else {

      console.warn("No QR image found to draw on canvas.");

  }

});

</script>
<?php endif; ?>

  <?php if (session()->getFlashdata('success')): ?>
    <script>
      showToastrJquery("success", "<?= session()->getFlashdata('success') ?>");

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
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <script>
      showToastrJquery("error", "<?= session()->getFlashdata('error') ?>");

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
  <?php endif; ?>



  <script>
    function toggleIntruksiTotal() {
      const containIntruksi = document.getElementById("contain-total");
      const icon = document.getElementById("toggleIconTotal");

      const isHidden = containIntruksi.classList.contains("hidden");

      if (isHidden) {
        containIntruksi.classList.remove("hidden");
        icon.classList.add("rotate-180");
      } else {
        containIntruksi.classList.add("hidden");
        icon.classList.remove("rotate-180");
      }
    }

    function toggleElementIntruksi() {
      const containIntruksi = document.getElementById("contain-intruksi");
      const icon = document.getElementById("toggleIconStatus");

      const isHidden = containIntruksi.classList.contains("hidden");

      if (isHidden) {
        containIntruksi.classList.remove("hidden");
        icon.classList.add("rotate-180");
      } else {
        containIntruksi.classList.add("hidden");
        icon.classList.remove("rotate-180");
      }
    }

    function salinKodePayment() {
      const teks = document.getElementById("kodePembayaran").value;
      navigator.clipboard.writeText(teks)
        .then(() => {
          showToastrJquery('success', 'Berhasil di copy ke clipboard!');
        })
        .catch(err => {
          showToastrJquery('error', 'Gagal di copy ke clipboard!');
        });
    }

    function salinInvoice() {
      const teks = document.getElementById("invoice-number").textContent;
      navigator.clipboard.writeText(teks)
        .then(() => {
          showToastrJquery('success', 'Berhasil di copy ke clipboard!');
        })
        .catch(err => {
          showToastrJquery('error', 'Gagal di copy ke clipboard!');
        });
    }

    function salinTotal() {
      const teks = document.getElementById("total-payment").textContent;

      const hanyaAngka = teks.replace(/[^\d]/g, "");

      navigator.clipboard.writeText(hanyaAngka).then(() => {
        showToastrJquery('success', 'Berhasil di copy ke clipboard!');
      }).catch(err => {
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
  
  <?php if (in_array($invoice['status_pembelian'], ['Pending','Proses'])): ?>

<script>

const orderId = "<?= $invoice['order_id'] ?>";

let statusPembelian = "<?= $invoice['status_pembelian'] ?>";
let statusPembayaran = "<?= $invoice['status_pembayaran'] ?>";

let polling = setInterval(function(){

    fetch("<?= base_url('sistem/cekstatus-df/') ?>" + orderId)

    .then(res => res.json())

    .then(data => {

        if(!data) return;

        if(
            data.status_pembelian !== statusPembelian ||
            data.status_pembayaran !== statusPembayaran
        ){
            location.reload();
            return;
        }

        if(["Sukses","Gagal"].includes(data.status_pembelian)){
            clearInterval(polling);
        }

    })

    .catch(err => {
        console.log("Polling error:", err);
    });

}, 3000);

</script>

<?php endif; ?>

<?php if ($invoice['metode_kode'] == 'SQ' || strtolower((string) $invoice['metode_kode']) == 'qris'): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
  const qrString = "<?= $invoice['kode_pembayaran'] ?>";
const canvas = document.getElementById("canvasTarget");
const ctx = canvas.getContext("2d");

ctx.fillStyle = "#fff";
ctx.fillRect(0, 0, canvas.width, canvas.height);

const qrDiv = document.createElement("div");
new QRCode(qrDiv, {
    text: qrString,
    width: canvas.width,
    height: canvas.height,
    colorDark: "#000000",
    colorLight: "#ffffff",
    correctLevel: QRCode.CorrectLevel.H
});

const qrImg = qrDiv.querySelector("img");
qrImg.onload = () => {
    ctx.drawImage(qrImg, 0, 0, canvas.width, canvas.height);
};
</script>
<?php endif; ?>



  <?= $this->endSection() ?>
