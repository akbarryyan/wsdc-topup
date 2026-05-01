<?= $this->extend("template") ?>
<?= $this->section("content") ?>

<?php
$utm_sourceParam = isset($_GET["utm_source"]) ? $_GET["utm_source"] : null;
$pvcParam = $_GET["pvc"] ?? null;

$gameName = $games['name'] ?? $games['nama'] ?? $games['games'] ?? 'Game';
$gameImageUrl = base_url('img/games/' . $games["gambar"]);
$gameBannerUrl = !empty($games["banner"])
  ? base_url('img/games/' . $games["banner"])
  : $gameImageUrl;
$gameCategory = trim((string) ($games["kategori"] ?? ""));
$isAkunGameCategory = strcasecmp($gameCategory, "Akun Game") === 0;
$hasOrderQuantity = $gameCategory !== "";
?>

<h1 style="position:absolute;left:-9999px;">
Top Up <?= esc($gameName) ?> Murah dan Cepat - <?= esc($web['web_title']) ?>
</h1>

<p style="position:absolute;left:-9999px;">
Top up <?= esc($gameName) ?> murah, cepat dan aman hanya di <?= esc($web['web_title']) ?>.
Proses otomatis, pembayaran lengkap, dan diamond langsung masuk ke akun Anda.
</p>

<script src="https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs" type="module"></script>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Bungee&display=swap');

  .bg-clip-text {
    font-family: "Bungee", sans-serif;
    font-weight: 400;
    font-style: normal;
  }

  .tab-content {
    display: none;
  }

  .tab-content.active {
    display: block;
  }

  #dataNominal .produk-btn {
    background-image: url("https://cdn.bangjeff.com/meta/background.png") !important;
  }

  .loadingDiskon {
    pointer-events: none;
    position: relative;
    width: 17%;
    height: 32px;
  }

  .loadingDiskon::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    border: 2px solid transparent;
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
  }

  .loadingSubmit {
    pointer-events: none;
    position: relative;
    width: 100%;
    height: 32px;
  }

  .loadingSubmit::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    border: 2px solid transparent;
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
  }

  #details01 {
    overflow: hidden;
    transition: max-height 0.4s ease, opacity 0.4s ease;
    max-height: 0;
    opacity: 1;
  }

  #details01.show {
    max-height: 300px;
    opacity: 1;
  }

  @keyframes spin {
    to {
      transform: rotate(360deg);
    }
  }
  
  .desc-game{
max-height:260px;
overflow-y:auto;
}
</style>

<div class="relative">
  <div class="relative"><img alt="<?= $games["nama"] ?>" fetchpriority="high" width="1280" height="1280" decoding="async" data-nimg="1" class="min-h-56 w-full bg-muted object-cover object-center lg:object-contain" src="<?= $gameBannerUrl ?>" style="color: transparent;"></div>
  <section aria-labelledby="main-title" class="bg-title-product flex min-h-32 w-full items-center border-b bg-transparent lg:min-h-[160px]">
    <div class="container">
      <div class="flex items-center gap-2">
        <div class="flex items-start gap-4">
          <div class="product-thumbnail-container relative -top-16 md:-top-28"><img alt="<?= $games["nama"] ?>" loading="lazy" width="300" height="300" decoding="async" data-nimg="1" class="z-20 -mb-14 aspect-square w-32 rounded-2xl object-cover shadow-2xl md:-mb-20 md:w-60" sizes="100vw" src="<?= $gameImageUrl ?>" style="color: transparent;"></div>
        </div>
        <div class="py-4 sm:py-0">
          <h1 id="main-title" class="text-xs font-bold uppercase leading-7 tracking-wider sm:text-lg"><?= $games["nama"] ?></h1>
          <p class="text-xs font-medium sm:text-base/6"><?= $games["sub_nama"] ?></p>
          <div class="mt-4 hidden gap-2 text-xs md:flex">
            <div class="flex items-center gap-2"><img alt="" loading="lazy" width="150" height="150" decoding="async" data-nimg="1" class="size-8" src="<?= base_url("img/gif/lightning.gif") ?>" style="color: transparent;"><span class="text-xs/7 font-medium">Proses Cepat</span></div>
            <div class="flex items-center gap-2"><img alt="" loading="lazy" width="150" height="150" decoding="async" data-nimg="1" class="size-8" src="<?= base_url("img/gif/contact-support.gif") ?>" style="color: transparent;"><span class="text-xs/7 font-medium">Layanan Chat 24/7</span></div>
            <div class="flex items-center gap-2"><img alt="" loading="lazy" width="150" height="140" decoding="async" data-nimg="1" class="ml-1.5 mr-0.5 size-5" src="<?= base_url("img/gif/secure.gif") ?>" style="color: transparent;"><span class="text-xs/7 font-medium">Pembayaran Aman!</span></div>
          </div>
        </div>
      </div>
      <div class="flex w-full items-center justify-evenly gap-2 md:hidden">
        <div class="flex items-center gap-2"><img alt="" loading="lazy" width="150" height="150" decoding="async" data-nimg="1" class="size-6 md:size-8" src="<?= base_url("img/gif/lightning.gif") ?>" style="color: transparent;"><span class="text-[10px] font-medium">Proses Cepat</span></div>
        <div class="flex items-center gap-2"><img alt="" loading="lazy" width="150" height="150" decoding="async" data-nimg="1" class="size-6 md:size-8" src="<?= base_url("img/gif/contact-support.gif") ?>" style="color: transparent;"><span class="text-[10px] font-medium">Layanan Chat 24/7</span></div>
        <div class="flex items-center gap-2"><img alt="" loading="lazy" width="150" height="140" decoding="async" data-nimg="1" class="ml-1 mr-0.5 size-4 md:size-8" src="<?= base_url("img/gif/secure.gif") ?>" style="color: transparent;"><span class="text-[10px] font-medium">Pembayaran Aman!</span></div>
      </div>
    </div>
  </section>
  <div dir="ltr" data-orientation="horizontal" class="mt-4 lg:mt-8">
    <div class="container flex w-full flex-col gap-4 lg:hidden">
      <div role="tablist" aria-orientation="horizontal" class="h-10 items-center justify-center rounded-xl bg-muted p-1 text-muted-foreground flex w-full" tabindex="0" data-orientation="horizontal" style="outline: none;">
        <button type="button" class="tab active bg-primary inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:bg-primary data-[state=active]:text-primary-foreground data-[state=active]:shadow-sm w-full" onclick="openTab(event, 'transaksi')">Transaksi</button>
        <button type="button" class="tab inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:bg-primary data-[state=active]:text-primary-foreground data-[state=active]:shadow-sm w-full" onclick="openTab(event, 'keterangan')">Keterangan</button>
      </div>
    </div>
    <div class="tab-content active mt-0 lg:block" id="transaksi">
      <div class="container relative mt-4 grid grid-cols-3 gap-4 md:gap-8 lg:mt-8">
        <div class="col-span-3 col-start-1 flex flex-col gap-4 lg:col-span-2 lg:gap-8">
          <section class="relative scroll-mt-20 rounded-xl bg-card/50 shadow-2xl md:scroll-mt-[7.5rem]" id="dataAkun">
            <div class="flex items-center overflow-hidden rounded-t-xl bg-card">
              <div class="flex h-10 w-10 items-center justify-center bg-primary font-semibold text-primary-foreground">1</div>
              <h2 class="px-4 py-2 text-sm/6 font-semibold text-card-foreground"><?= $games["tipe_target"] === "Akun" ? "Informasi Produk" : "Masukkan Data Akun" ?></h2>
            </div>
            <div class="p-4">
              <?php if ($games["tipe_target"] === "Akun") : ?>
                <div class="rounded-lg border border-border/50 bg-background p-4 text-sm text-foreground">
                  <p class="font-semibold">Produk akun siap kirim otomatis.</p>
                  <p class="mt-2 text-xs text-muted-foreground">Anda tidak perlu mengisi ID game. Setelah pembayaran berhasil dan stok tersedia, data akun akan otomatis dikirim ke invoice pesanan Anda.</p>
                </div>
                <input type="hidden" id="uid" name="uid" value="AKUN-GAME">
                <input type="hidden" id="server" name="server" value="NoServer">
              <?php else : ?>
              <div class="space-y-4">
                  <div class="grid grid-cols-2 gap-4">
                    <?php 
                    if ($custom['field_1']) {
                        list($title1, $name1, $type1) = explode(',', $custom['field_1']);
                    ?>
                    <div>
                      <div class="flex items-center gap-2 pb-2">
                        <label for="id" class="block text-xs font-medium text-foreground"><?= $title1 ?></label>
                        <?php if (!empty($games["panduan"]) && $games["panduan"] !== "-"): ?>
                            <button class="cursor-pointer" data-bs-toggle="offcanvas" data-bs-target="#panduanID" aria-controls="panduanID">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 16v-4"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                            </button>
                        <?php endif; ?>
                      </div>
                      <div class="relative flex w-full items-center gap-2">
                        <div class="flex w-full flex-col items-start">
                          <input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="<?= $type1 ?>" id="uid" name="uid" placeholder="<?= $name1 ?>">
                        </div>
                      </div>
                    </div>
                    <?php } ?>
                    
                    <?php 
                    if ($custom['field_2']) {
                        list($title2, $name2, $type2) = explode(',', $custom['field_2']);
                    ?>
                    <div>
                      <div class="flex items-center gap-2 pb-2">
                        <label for="server" class="block text-xs font-medium text-foreground"><?= $title2 ?></label>
                      </div>
                      <div class="relative flex w-full items-center gap-2">
                        <div class="flex w-full flex-col items-start">
                          <?php if ($type2 != 'select') { ?>
                          <input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="<?= $type2 ?>" id="server" name="server" placeholder="<?= $name2 ?>">
                          <?php } else { ?>
                          <select id="server" name="server" class="relative block w-full appearance-none rounded-lg border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75">
                              <?php 
                            $display = explode(',', $custom['field_select_title']); 
                            $values  = explode(',', $custom['field_select']); 
                            ?>
                            
                                <option value=""><?= $name2 ?></option>
                            
                                <?php foreach ($display as $i => $text): 
                                    $val = $values[$i] ?? $text; ?>
                                    <option value="<?= $val ?>"><?= $text ?></option>
                                <?php endforeach; ?>
                          </select>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                    <?php } else { ?>
                        <input type="hidden" id="server" name="server" value="NoServer">
                    <?php } ?>
                  </div>
                  <div class="items- mt-4 flex w-full justify-center hidden" id="nicknameSearch"></div>
                </div>
              <input type="hidden" name="target" id="target" value="<?= $games["validasi_kode"] ?>">
              <?php endif; ?>
              <?php if ($games["tipe_target"] === "Akun") : ?>
                <input type="hidden" name="target" id="target" value="-">
              <?php endif; ?>
            </div>
          </section>
          <section class="relative scroll-mt-20 rounded-xl bg-card/50 shadow-2xl md:scroll-mt-[7.5rem]" id="dataNominal">
            <div class="flex items-center overflow-hidden rounded-t-xl bg-card">
              <div class="flex h-10 w-10 items-center justify-center bg-primary font-semibold text-primary-foreground">2</div>
              <h2 class="px-4 py-2 text-sm/6 font-semibold text-card-foreground">Pilih Nominal</h2>
            </div>
            <div class="overflow-hidden p-4">
              <div class="flex flex-col space-y-4">
                <?php if (!empty($produk)): ?>
<?php

$flashsaleProducts = array_filter($produk, function ($p) {
  return $p["sts_flash_sale"] === "Ya";
});

$produkByTipe = [];

$specialProdukGroups = [
  "First Top Up" => ["first top up", "firsttopup"],
  "Weekly" => ["weekly", "mingguan", "wdp"],
  "Monthly" => ["monthly", "bulanan"],
  "Starlight" => ["starlight"],
  "Twilight Pass" => ["twilight pass", "twilightpass"],
];

$resolveProdukTipe = static function (array $p) use ($specialProdukGroups): string {
  $tipe = trim((string) ($p["tipe"] ?? ""));
  $tipe = $tipe !== "" ? $tipe : "Instant";

  $namaProduk = strtolower((string) ($p["nama"] ?? ""));
  $namaProdukNormalized = preg_replace('/[\s\-_]+/', ' ', $namaProduk);
  $namaProdukCompact = preg_replace('/[^a-z0-9]+/', '', $namaProduk);

  foreach ($specialProdukGroups as $groupName => $keywords) {
    if (stripos($tipe, $groupName) !== false) {
      continue;
    }

    foreach ($keywords as $keyword) {
      $keywordNormalized = preg_replace('/[\s\-_]+/', ' ', strtolower($keyword));
      $keywordCompact = preg_replace('/[^a-z0-9]+/', '', strtolower($keyword));

      if (
        strpos($namaProdukNormalized, $keywordNormalized) !== false ||
        strpos($namaProdukCompact, $keywordCompact) !== false
      ) {
        return $groupName;
      }
    }
  }

  return $tipe;
};

foreach ($produk as $p) {

  if ($p["sts_flash_sale"] === "Ya") {
    continue;
  }

  $tipe = $resolveProdukTipe($p);

  if (!isset($produkByTipe[$tipe])) {
    $produkByTipe[$tipe] = [];
  }

  $produkByTipe[$tipe][] = $p;
}

/* Ambil urutan layanan dari database */
$db = \Config\Database::connect();

$layananList = $db->table("layanan")
  ->orderBy("id", "ASC")
  ->get()
  ->getResultArray();

/* Buat urutan tipe berdasarkan ID layanan */
$sortedProduk = [];

foreach ($layananList as $l) {
  $namaLayanan = $l["nama"];

  if (isset($produkByTipe[$namaLayanan])) {
    $sortedProduk[$namaLayanan] = $produkByTipe[$namaLayanan];
    unset($produkByTipe[$namaLayanan]);
  }
}

$specialProdukOrder = array_keys($specialProdukGroups);

foreach ($specialProdukOrder as $namaLayanan) {
  if (isset($produkByTipe[$namaLayanan])) {
    $sortedProduk[$namaLayanan] = $produkByTipe[$namaLayanan];
    unset($produkByTipe[$namaLayanan]);
  }
}

/* Sisanya masuk paling bawah */
$produkByTipe = $sortedProduk + $produkByTipe;

?>

                  <?php if (!empty($flashsaleProducts)): ?>
                    <section id="flash-sale">
                      <div class="group relative p-[4px]">
                        <div class="absolute inset-0 z-[1] rounded-2xl opacity-60 transition duration-500 will-change-transform group-hover:opacity-100 bg-[linear-gradient(90deg,hsl(var(--primary))_0%,hsl(var(--primary))_100%)]" style="background-size: 400% 400%; background-position: 99.9921% 50%;"></div>
                        <div class="absolute inset-0 z-[1] rounded-2xl will-change-transform bg-[linear-gradient(90deg,hsl(var(--primary))_0%,hsl(var(--primary))_100%)]" style="background-size: 400% 400%; background-position: 99.9921% 50%;"></div>
                        <div class="relative z-10 rounded-[12px] bg-[hsl(var(--card))] px-4 pb-4 pt-4">
                          <h1 class="mb-4 flex items-center gap-2 text-balance text-xl/6 leading-none tracking-tighter __className_02ffdd font-bold"><svg fill="currentColor" viewBox="0 0 256 256" class="size-5 text-[hsl(var(--primary))]">
                              <path d="M213.85,125.46l-112,120a8,8,0,0,1-13.69-7l14.66-73.33L45.19,143.49a8,8,0,0,1-3-13l112-120a8,8,0,0,1,13.69,7L153.18,90.9l57.63,21.61a8,8,0,0,1,3,12.95Z"></path>
                            </svg><span class="relative inline-block "><span class="sr-only">Flash Sale</span><span class="relative animate-aurora bg-[length:200%_auto] bg-clip-text text-transparent" aria-hidden="true" style="background-image: linear-gradient(135deg, hsl(var(--primary)), hsl(var(--card-foreground) / 50%), hsl(var(--primary))); background-clip: text; -webkit-text-fill-color: transparent; animation-duration: 10s;">Flash Sale</span></span></h1>
                          <div>
                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-2 lg:grid-cols-3" role="none">
                              <?php foreach ($flashsaleProducts as $p): ?>
                                <button onclick="selectProduct(event, this)" id="productBtn<?= $p["kode_produk"] ?>" data-kode="<?= $p["kode_produk"] ?>" data-harga="<?= $p["harga"] ?>" data-nama="<?= $p["nama"] ?>" data-hasdesc="<?= !empty($p['descripsi']) ? '1' : '0' ?>" data-ready-stock="<?= (int) ($p["ready_stock"] ?? 0) ?>" class="produk-btn group/variant relative flex min-h-[85px] cursor-pointer gap-4 rounded-xl border border-transparent bg-muted text-muted-foreground shadow-sm outline-none duration-300 bg-order-variant-background text-order-variant-foreground border-none bg-order-variant-image bg-cover bg-center bg-no-repeat <?= $pvcParam == $p["kode_produk"] ? "bj-shadow ring-2 ring-primary ring-offset-2 ring-offset-card" : "" ?> <?= new DateTime($p["waktu_akhir_fs"]) < new DateTime() ? "!cursor-not-allowed opacity-70 grayscale" : "" ?>" <?= new DateTime($p["waktu_akhir_fs"]) < new DateTime() ? "disabled" : "" ?> <?php if (!empty($p['descripsi']) && !($isAkunGameCategory && (int) ($p["ready_stock"] ?? 0) <= 0)): ?>data-bs-toggle="offcanvas" data-bs-target="#panduanProduk<?= $p["id"] ?>" aria-controls="panduanProduk<?= $p["id"] ?>"<?php endif; ?>><span class="relative w-full"><span class="flex h-full flex-col justify-between divide-y divide-muted-foreground/10">
                                    <?php if (!empty($p['descripsi'])): ?>
                                      <div class="absolute bottom-10 right-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info h-4 w-4 text-muted-foreground"><circle cx="12" cy="12" r="10"></circle><path d="M12 16v-4"></path><path d="M12 8h.01"></path></svg></div>
                                      <?php endif; ?>
                                      <div class="flex flex-col justify-start gap-1 p-3"><span class="flex text-xs font-semibold"><?= $p["nama"] ?></span>
                                        <div class="flex w-full gap-2 md:gap-3">
                                          <?php if (!empty($p["logo"])): ?>
                                            <div class="flex aspect-square w-6 md:w-8"><img alt="<?= $games[
                                              "nama"
                                            ] ?> - <?= $p["nama"] ?>" fetchpriority="high" width="300" height="300" decoding="async" data-nimg="1" class="animate-wiggle-scale object-contain object-right" sizes="80vh" src="<?= base_url("img/produk/" . $p["logo"]) ?>" style="color: transparent;"></div>
                                          <?php endif; ?>
                                          <div>
                                            <?php if (
                                              $p["sts_flash_sale"] === "Ya"
                                            ): ?>
                                              <span class="flex items-center text-[14px] font-semibold md:text-[16px] text-primary">Rp <?= number_format(
                                                $p["harga"],
                                                0,
                                                ",",
                                                "."
                                              ) ?></span><span class="flex items-center text-[10px] font-semibold italic line-through decoration-[0.9px] text-destructive decoration-destructive">Rp <?= number_format($p["harga_jual"],0,",",".") ?></span>
                                            <?php endif; ?>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="flex w-full items-end justify-end gap-1 rounded-b-xl bg-gradient-to-b from-muted to-muted/40 p-2">
                                        <?php if (
                                          $p["sts_flash_sale"] === "Ya"
                                        ): ?>
                                          <div class="flex h-full w-fit items-center rounded bg-gradient-to-b from-primary to-primary/60 px-1.5 text-xxs font-semibold text-primary-foreground">Disc <?= number_format(
                                            $p["persen_diskon"]
                                          ) ?>%</div>
                                        <?php endif; ?>
                                        <div class="h-fit w-fit rounded bg-white p-1">
                                          <svg width="52" height="16" viewBox="0 0 52 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-3 w-12">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.57048 14.7439C8.6248 14.8408 8.70983 14.9168 8.81215 14.96C8.87414 14.9852 8.94024 14.9987 9.00714 15C9.08564 14.9969 9.1623 14.9754 9.23093 14.9372C9.29956 14.899 9.35821 14.8451 9.40214 14.78L15.9021 6.28011C15.9546 6.20906 15.9873 6.12536 15.997 6.03753C16.0067 5.94971 15.9929 5.86089 15.9571 5.78012C15.9158 5.69597 15.8518 5.6251 15.7722 5.57559C15.6926 5.52608 15.6008 5.49993 15.5071 5.50012H13.1321L13.9971 1.61017C14.0136 1.53638 14.0132 1.4598 13.9959 1.38618C13.9786 1.31257 13.9448 1.24384 13.8971 1.18518C13.85 1.12717 13.7906 1.08044 13.7231 1.04842C13.6556 1.01641 13.5818 0.999925 13.5071 1.00018H8.50715C8.39226 0.997107 8.27981 1.03371 8.18875 1.10383C8.09768 1.17396 8.03355 1.27331 8.00716 1.38517L7.63451 3H0V4.33333H7.32681L6.86527 6.33333H1.33334V7.66667H6.55758L6.50718 7.88509C6.48953 7.95962 6.48925 8.03721 6.50634 8.11186C6.52344 8.18652 6.55745 8.25625 6.60577 8.31568C6.65408 8.37511 6.7154 8.42264 6.785 8.45461C6.8546 8.48659 6.93061 8.50214 7.00717 8.50008H9.42214L9.24297 9.66667H6V11H9.03819L8.51215 14.425C8.49564 14.5348 8.51616 14.647 8.57048 14.7439ZM3.33334 9.66667H5.33334V11H3.33334V9.66667Z" fill="#285346"></path>
                                            <path d="M20.582 5.042C20.482 5.042 20.408 5.01 20.36 4.946C20.316 4.882 20.3 4.794 20.312 4.682L20.888 1.076C20.904 0.972 20.942 0.896 21.002 0.848C21.062 0.796 21.142 0.77 21.242 0.77H22.514C22.962 0.77 23.306 0.868 23.546 1.064C23.786 1.26 23.906 1.548 23.906 1.928C23.906 2.368 23.768 2.716 23.492 2.972C23.216 3.228 22.814 3.356 22.286 3.356H21.14L20.924 4.736C20.908 4.84 20.872 4.918 20.816 4.97C20.76 5.018 20.682 5.042 20.582 5.042ZM21.224 2.858H22.322C22.642 2.858 22.884 2.782 23.048 2.63C23.216 2.478 23.3 2.258 23.3 1.97C23.3 1.73 23.228 1.554 23.084 1.442C22.944 1.326 22.732 1.268 22.448 1.268H21.476L21.224 2.858ZM25.449 5.054C25.161 5.054 24.911 5.002 24.699 4.898C24.491 4.79 24.329 4.638 24.213 4.442C24.101 4.246 24.045 4.014 24.045 3.746C24.045 3.426 24.111 3.136 24.243 2.876C24.375 2.616 24.559 2.408 24.795 2.252C25.035 2.096 25.313 2.018 25.629 2.018C25.865 2.018 26.063 2.06 26.223 2.144C26.383 2.224 26.509 2.334 26.601 2.474C26.693 2.614 26.753 2.772 26.781 2.948C26.813 3.124 26.819 3.304 26.799 3.488C26.791 3.564 26.771 3.614 26.739 3.638C26.707 3.662 26.661 3.674 26.601 3.674H24.525L24.573 3.302H26.415L26.307 3.386C26.335 3.21 26.329 3.052 26.289 2.912C26.253 2.772 26.181 2.66 26.073 2.576C25.965 2.488 25.815 2.444 25.623 2.444C25.427 2.444 25.261 2.49 25.125 2.582C24.993 2.67 24.889 2.784 24.813 2.924C24.741 3.064 24.691 3.212 24.663 3.368L24.639 3.53C24.583 3.85 24.631 4.106 24.783 4.298C24.939 4.49 25.175 4.586 25.491 4.586C25.623 4.586 25.755 4.57 25.887 4.538C26.019 4.506 26.141 4.454 26.253 4.382C26.317 4.346 26.373 4.33 26.421 4.334C26.473 4.334 26.513 4.35 26.541 4.382C26.573 4.414 26.593 4.454 26.601 4.502C26.609 4.546 26.601 4.594 26.577 4.646C26.557 4.694 26.519 4.736 26.463 4.772C26.327 4.868 26.165 4.94 25.977 4.988C25.789 5.032 25.613 5.054 25.449 5.054ZM27.6036 5.042C27.5116 5.042 27.4436 5.01 27.3996 4.946C27.3556 4.882 27.3416 4.794 27.3576 4.682L27.7296 2.33C27.7456 2.23 27.7836 2.156 27.8436 2.108C27.9036 2.056 27.9816 2.03 28.0776 2.03C28.1656 2.03 28.2316 2.058 28.2756 2.114C28.3196 2.17 28.3316 2.254 28.3116 2.366L28.2456 2.81L28.2096 2.708C28.3096 2.484 28.4536 2.314 28.6416 2.198C28.8336 2.078 29.0596 2.018 29.3196 2.018C29.5356 2.018 29.7156 2.062 29.8596 2.15C30.0076 2.238 30.1116 2.372 30.1716 2.552C30.2356 2.732 30.2456 2.96 30.2016 3.236L29.9676 4.742C29.9556 4.842 29.9196 4.918 29.8596 4.97C29.7996 5.018 29.7196 5.042 29.6196 5.042C29.5236 5.042 29.4536 5.01 29.4096 4.946C29.3656 4.882 29.3516 4.796 29.3676 4.688L29.5956 3.248C29.6356 2.996 29.6156 2.81 29.5356 2.69C29.4556 2.566 29.3116 2.504 29.1036 2.504C28.8356 2.504 28.6216 2.586 28.4616 2.75C28.3056 2.914 28.2056 3.138 28.1616 3.422L27.9516 4.742C27.9236 4.942 27.8076 5.042 27.6036 5.042ZM32.1707 6.134C31.9347 6.134 31.7127 6.104 31.5047 6.044C31.2967 5.988 31.1127 5.91 30.9527 5.81C30.8967 5.778 30.8587 5.738 30.8387 5.69C30.8227 5.642 30.8207 5.594 30.8327 5.546C30.8447 5.498 30.8667 5.456 30.8987 5.42C30.9347 5.388 30.9767 5.368 31.0247 5.36C31.0767 5.352 31.1327 5.366 31.1927 5.402C31.3247 5.482 31.4647 5.546 31.6127 5.594C31.7607 5.642 31.9187 5.666 32.0867 5.666C32.3387 5.666 32.5407 5.606 32.6927 5.486C32.8487 5.366 32.9487 5.176 32.9927 4.916L33.0947 4.286L33.1427 4.292C33.0467 4.492 32.9047 4.648 32.7167 4.76C32.5287 4.872 32.3147 4.928 32.0747 4.928C31.8387 4.928 31.6327 4.88 31.4567 4.784C31.2847 4.688 31.1487 4.55 31.0487 4.37C30.9527 4.19 30.9047 3.976 30.9047 3.728C30.9047 3.504 30.9387 3.29 31.0067 3.086C31.0747 2.878 31.1727 2.694 31.3007 2.534C31.4287 2.374 31.5827 2.248 31.7627 2.156C31.9467 2.064 32.1547 2.018 32.3867 2.018C32.6227 2.018 32.8307 2.076 33.0107 2.192C33.1907 2.304 33.3147 2.474 33.3827 2.702L33.3167 2.822L33.3947 2.324C33.4107 2.224 33.4467 2.15 33.5027 2.102C33.5627 2.054 33.6407 2.03 33.7367 2.03C33.8327 2.03 33.9007 2.062 33.9407 2.126C33.9807 2.186 33.9927 2.272 33.9767 2.384L33.5807 4.886C33.5167 5.298 33.3667 5.608 33.1307 5.816C32.8987 6.028 32.5787 6.134 32.1707 6.134ZM32.2487 4.454C32.4567 4.454 32.6327 4.398 32.7767 4.286C32.9207 4.174 33.0287 4.026 33.1007 3.842C33.1767 3.654 33.2147 3.454 33.2147 3.242C33.2147 3.006 33.1507 2.822 33.0227 2.69C32.8947 2.558 32.7127 2.492 32.4767 2.492C32.2727 2.492 32.0987 2.548 31.9547 2.66C31.8107 2.772 31.7007 2.92 31.6247 3.104C31.5527 3.288 31.5167 3.486 31.5167 3.698C31.5167 3.938 31.5807 4.124 31.7087 4.256C31.8367 4.388 32.0167 4.454 32.2487 4.454ZM34.7972 5.042C34.7052 5.042 34.6372 5.012 34.5932 4.952C34.5492 4.888 34.5352 4.8 34.5512 4.688L34.9292 2.33C34.9452 2.23 34.9812 2.156 35.0372 2.108C35.0972 2.056 35.1772 2.03 35.2772 2.03C35.3692 2.03 35.4372 2.062 35.4812 2.126C35.5252 2.186 35.5392 2.272 35.5232 2.384L35.1452 4.742C35.1292 4.842 35.0932 4.918 35.0372 4.97C34.9812 5.018 34.9012 5.042 34.7972 5.042ZM35.3792 1.418C35.2672 1.418 35.1832 1.39 35.1272 1.334C35.0712 1.278 35.0472 1.2 35.0552 1.1C35.0672 0.98 35.1112 0.89 35.1872 0.83C35.2632 0.766 35.3632 0.734 35.4872 0.734C35.6032 0.734 35.6892 0.762 35.7452 0.818C35.8012 0.874 35.8252 0.952 35.8172 1.052C35.8052 1.172 35.7612 1.264 35.6852 1.328C35.6132 1.388 35.5112 1.418 35.3792 1.418ZM36.3522 5.042C36.2562 5.042 36.1862 5.012 36.1422 4.952C36.0982 4.892 36.0842 4.808 36.1002 4.7L36.4782 2.324C36.4942 2.224 36.5302 2.15 36.5862 2.102C36.6462 2.054 36.7242 2.03 36.8202 2.03C36.9122 2.03 36.9802 2.06 37.0242 2.12C37.0682 2.176 37.0822 2.26 37.0662 2.372L37.0002 2.774H36.9402C37.0202 2.538 37.1562 2.356 37.3482 2.228C37.5402 2.096 37.7602 2.024 38.0082 2.012C38.1082 2.008 38.1742 2.022 38.2062 2.054C38.2422 2.086 38.2602 2.142 38.2602 2.222C38.2602 2.326 38.2362 2.402 38.1882 2.45C38.1402 2.498 38.0622 2.528 37.9542 2.54L37.8102 2.558C37.5142 2.586 37.3022 2.674 37.1742 2.822C37.0462 2.97 36.9602 3.172 36.9162 3.428L36.7062 4.754C36.6942 4.85 36.6582 4.922 36.5982 4.97C36.5382 5.018 36.4562 5.042 36.3522 5.042ZM38.6744 5.042C38.5824 5.042 38.5144 5.012 38.4704 4.952C38.4264 4.888 38.4124 4.8 38.4284 4.688L38.8064 2.33C38.8224 2.23 38.8584 2.156 38.9144 2.108C38.9744 2.056 39.0544 2.03 39.1544 2.03C39.2464 2.03 39.3144 2.062 39.3584 2.126C39.4024 2.186 39.4164 2.272 39.4004 2.384L39.0224 4.742C39.0064 4.842 38.9704 4.918 38.9144 4.97C38.8584 5.018 38.7784 5.042 38.6744 5.042ZM39.2564 1.418C39.1444 1.418 39.0604 1.39 39.0044 1.334C38.9484 1.278 38.9244 1.2 38.9324 1.1C38.9444 0.98 38.9884 0.89 39.0644 0.83C39.1404 0.766 39.2404 0.734 39.3644 0.734C39.4804 0.734 39.5664 0.762 39.6224 0.818C39.6784 0.874 39.7024 0.952 39.6944 1.052C39.6824 1.172 39.6384 1.264 39.5624 1.328C39.4904 1.388 39.3884 1.418 39.2564 1.418ZM40.2354 5.042C40.1434 5.042 40.0754 5.012 40.0314 4.952C39.9874 4.892 39.9734 4.808 39.9894 4.7L40.3674 2.324C40.3834 2.224 40.4194 2.15 40.4754 2.102C40.5354 2.054 40.6114 2.03 40.7034 2.03C40.7954 2.03 40.8634 2.06 40.9074 2.12C40.9514 2.18 40.9654 2.264 40.9494 2.372L40.8774 2.828L40.8294 2.72C40.9414 2.484 41.0874 2.308 41.2674 2.192C41.4514 2.076 41.6514 2.018 41.8674 2.018C42.0954 2.018 42.2814 2.08 42.4254 2.204C42.5734 2.324 42.6674 2.502 42.7074 2.738L42.6294 2.714C42.7294 2.49 42.8714 2.318 43.0554 2.198C43.2434 2.078 43.4634 2.018 43.7154 2.018C43.9194 2.018 44.0914 2.062 44.2314 2.15C44.3754 2.238 44.4754 2.372 44.5314 2.552C44.5874 2.732 44.5934 2.962 44.5494 3.242L44.3094 4.754C44.2974 4.846 44.2634 4.918 44.2074 4.97C44.1514 5.018 44.0734 5.042 43.9734 5.042C43.8734 5.042 43.8014 5.012 43.7574 4.952C43.7134 4.892 43.6994 4.808 43.7154 4.7L43.9434 3.224C43.9794 2.984 43.9614 2.804 43.8894 2.684C43.8174 2.564 43.6874 2.504 43.4994 2.504C43.2794 2.504 43.0954 2.586 42.9474 2.75C42.8034 2.91 42.7074 3.134 42.6594 3.422L42.4554 4.754C42.4394 4.846 42.4014 4.918 42.3414 4.97C42.2814 5.018 42.2034 5.042 42.1074 5.042C42.0114 5.042 41.9394 5.012 41.8914 4.952C41.8474 4.892 41.8334 4.808 41.8494 4.7L42.0894 3.224C42.1254 2.984 42.1054 2.804 42.0294 2.684C41.9574 2.564 41.8294 2.504 41.6454 2.504C41.4214 2.504 41.2354 2.586 41.0874 2.75C40.9434 2.91 40.8474 3.134 40.7994 3.422L40.5894 4.754C40.5614 4.946 40.4434 5.042 40.2354 5.042ZM46.2007 5.054C46.0287 5.054 45.8687 5.016 45.7207 4.94C45.5727 4.86 45.4547 4.754 45.3667 4.622C45.2787 4.486 45.2347 4.334 45.2347 4.166C45.2347 3.958 45.2907 3.79 45.4027 3.662C45.5187 3.534 45.6987 3.44 45.9427 3.38C46.1867 3.316 46.5007 3.284 46.8847 3.284H47.3647L47.3107 3.656H46.9387C46.6627 3.656 46.4427 3.67 46.2787 3.698C46.1187 3.726 46.0047 3.776 45.9367 3.848C45.8687 3.916 45.8347 4.01 45.8347 4.13C45.8347 4.29 45.8867 4.412 45.9907 4.496C46.0987 4.58 46.2267 4.622 46.3747 4.622C46.5107 4.622 46.6367 4.592 46.7527 4.532C46.8687 4.472 46.9667 4.386 47.0467 4.274C47.1307 4.158 47.1847 4.02 47.2087 3.86L47.3227 3.14C47.3587 2.928 47.3287 2.766 47.2327 2.654C47.1407 2.542 46.9747 2.486 46.7347 2.486C46.5947 2.486 46.4587 2.5 46.3267 2.528C46.1987 2.556 46.0687 2.604 45.9367 2.672C45.8767 2.704 45.8207 2.716 45.7687 2.708C45.7167 2.696 45.6747 2.674 45.6427 2.642C45.6107 2.606 45.5927 2.564 45.5887 2.516C45.5847 2.468 45.5967 2.42 45.6247 2.372C45.6567 2.324 45.7087 2.282 45.7807 2.246C45.9407 2.166 46.1107 2.108 46.2907 2.072C46.4707 2.036 46.6427 2.018 46.8067 2.018C47.0987 2.018 47.3287 2.072 47.4967 2.18C47.6687 2.288 47.7847 2.438 47.8447 2.63C47.9087 2.822 47.9207 3.044 47.8807 3.296L47.6527 4.742C47.6407 4.842 47.6047 4.918 47.5447 4.97C47.4887 5.018 47.4147 5.042 47.3227 5.042C47.2347 5.042 47.1687 5.014 47.1247 4.958C47.0807 4.898 47.0667 4.814 47.0827 4.706L47.1487 4.268L47.1967 4.358C47.1447 4.514 47.0647 4.646 46.9567 4.754C46.8527 4.858 46.7347 4.934 46.6027 4.982C46.4747 5.03 46.3407 5.054 46.2007 5.054ZM48.8293 5.042C48.7373 5.042 48.6693 5.01 48.6253 4.946C48.5813 4.882 48.5673 4.794 48.5833 4.682L48.9553 2.33C48.9713 2.23 49.0093 2.156 49.0693 2.108C49.1293 2.056 49.2073 2.03 49.3033 2.03C49.3913 2.03 49.4573 2.058 49.5013 2.114C49.5453 2.17 49.5573 2.254 49.5373 2.366L49.4713 2.81L49.4353 2.708C49.5353 2.484 49.6793 2.314 49.8673 2.198C50.0593 2.078 50.2853 2.018 50.5453 2.018C50.7613 2.018 50.9413 2.062 51.0853 2.15C51.2333 2.238 51.3373 2.372 51.3973 2.552C51.4613 2.732 51.4713 2.96 51.4273 3.236L51.1933 4.742C51.1813 4.842 51.1453 4.918 51.0853 4.97C51.0253 5.018 50.9453 5.042 50.8453 5.042C50.7493 5.042 50.6793 5.01 50.6353 4.946C50.5913 4.882 50.5773 4.796 50.5933 4.688L50.8213 3.248C50.8613 2.996 50.8413 2.81 50.7613 2.69C50.6813 2.566 50.5373 2.504 50.3293 2.504C50.0613 2.504 49.8473 2.586 49.6873 2.75C49.5313 2.914 49.4313 3.138 49.3873 3.422L49.1773 4.742C49.1493 4.942 49.0333 5.042 48.8293 5.042Z" fill="#285346"></path>
                                            <path d="M20.896 15.072C20.6827 15.072 20.5307 15.008 20.44 14.88C20.3493 14.7467 20.3227 14.5653 20.36 14.336L21.064 9.912C21.096 9.704 21.1707 9.54933 21.288 9.448C21.4053 9.34133 21.5653 9.288 21.768 9.288C21.976 9.288 22.1227 9.352 22.208 9.48C22.2987 9.608 22.3253 9.78933 22.288 10.024L21.584 14.44C21.552 14.648 21.48 14.8053 21.368 14.912C21.256 15.0187 21.0987 15.072 20.896 15.072ZM23.231 15.072C23.0497 15.072 22.911 15.0133 22.815 14.896C22.7243 14.7733 22.695 14.6027 22.727 14.384L23.455 9.816C23.487 9.64 23.551 9.50933 23.647 9.424C23.7483 9.33333 23.8737 9.288 24.023 9.288C24.183 9.288 24.303 9.32 24.383 9.384C24.4683 9.44267 24.5537 9.54133 24.639 9.68L26.839 13.36H26.623L27.175 9.864C27.207 9.66667 27.2763 9.52267 27.383 9.432C27.495 9.336 27.647 9.288 27.839 9.288C28.0203 9.288 28.151 9.34933 28.231 9.472C28.3163 9.58933 28.343 9.75467 28.311 9.968L27.591 14.536C27.5643 14.712 27.5057 14.8453 27.415 14.936C27.3243 15.0267 27.2043 15.072 27.055 15.072C26.895 15.072 26.767 15.04 26.671 14.976C26.575 14.912 26.4843 14.8107 26.399 14.672L24.199 11H24.415L23.863 14.496C23.8363 14.688 23.7723 14.832 23.671 14.928C23.5697 15.024 23.423 15.072 23.231 15.072ZM30.8066 15.088C30.588 15.088 30.3693 15.072 30.1506 15.04C29.932 15.008 29.716 14.96 29.5026 14.896C29.2946 14.8267 29.1 14.744 28.9186 14.648C28.796 14.5787 28.7106 14.4933 28.6626 14.392C28.62 14.2853 28.6066 14.1787 28.6226 14.072C28.6386 13.9653 28.6813 13.872 28.7506 13.792C28.82 13.7067 28.908 13.6533 29.0146 13.632C29.1213 13.6053 29.244 13.6267 29.3826 13.696C29.628 13.824 29.884 13.9173 30.1506 13.976C30.4226 14.0293 30.6786 14.056 30.9186 14.056C31.26 14.056 31.524 13.9947 31.7106 13.872C31.9026 13.7493 31.9986 13.592 31.9986 13.4C31.9986 13.2453 31.9426 13.1173 31.8306 13.016C31.7186 12.9147 31.532 12.8347 31.2706 12.776L30.3666 12.56C29.972 12.4693 29.6573 12.3013 29.4226 12.056C29.1933 11.8107 29.0786 11.4933 29.0786 11.104C29.0786 10.816 29.1373 10.56 29.2546 10.336C29.3773 10.1067 29.5453 9.91467 29.7586 9.76C29.9773 9.6 30.2253 9.48 30.5026 9.4C30.7853 9.31467 31.0813 9.272 31.3906 9.272C31.6573 9.272 31.9453 9.30667 32.2546 9.376C32.5693 9.44533 32.86 9.56 33.1266 9.72C33.2333 9.784 33.308 9.86667 33.3506 9.968C33.3933 10.064 33.4066 10.1653 33.3906 10.272C33.38 10.3733 33.34 10.4613 33.2706 10.536C33.2066 10.6107 33.116 10.6587 32.9986 10.68C32.8866 10.696 32.7506 10.6667 32.5906 10.592C32.4146 10.5013 32.2173 10.432 31.9986 10.384C31.7853 10.3307 31.5773 10.304 31.3746 10.304C31.1613 10.304 30.972 10.3333 30.8066 10.392C30.6466 10.4507 30.5213 10.5307 30.4306 10.632C30.3453 10.7333 30.3026 10.8533 30.3026 10.992C30.3026 11.152 30.3533 11.28 30.4546 11.376C30.5613 11.4667 30.7186 11.5387 30.9266 11.592L31.8226 11.808C32.2813 11.9147 32.628 12.0933 32.8626 12.344C33.1026 12.5947 33.2226 12.896 33.2226 13.248C33.2226 13.5573 33.1586 13.8267 33.0306 14.056C32.9026 14.2853 32.724 14.4773 32.4946 14.632C32.2706 14.7813 32.012 14.896 31.7186 14.976C31.4306 15.0507 31.1266 15.088 30.8066 15.088ZM35.6304 15.072C35.4278 15.072 35.2784 15.008 35.1824 14.88C35.0918 14.7467 35.0651 14.568 35.1024 14.344L35.7264 10.384H34.4144C34.2438 10.384 34.1104 10.3467 34.0144 10.272C33.9184 10.1973 33.8704 10.096 33.8704 9.968C33.8704 9.776 33.9238 9.62667 34.0304 9.52C34.1424 9.41333 34.2944 9.36 34.4864 9.36H38.4464C38.6224 9.36 38.7558 9.39733 38.8464 9.472C38.9424 9.54133 38.9904 9.64 38.9904 9.768C38.9904 9.96 38.9371 10.112 38.8304 10.224C38.7238 10.3307 38.5744 10.384 38.3824 10.384H36.9744L36.3264 14.448C36.2944 14.6507 36.2198 14.8053 36.1024 14.912C35.9904 15.0187 35.8331 15.072 35.6304 15.072ZM38.2923 15.072C38.1483 15.072 38.0256 15.04 37.9243 14.976C37.8283 14.9067 37.7723 14.8187 37.7563 14.712C37.735 14.6 37.7643 14.4773 37.8443 14.344L40.7083 9.712C40.799 9.56267 40.8976 9.456 41.0043 9.392C41.111 9.32267 41.247 9.288 41.4123 9.288C41.5776 9.288 41.7136 9.33067 41.8203 9.416C41.9323 9.50133 42.0123 9.62933 42.0603 9.8L43.4123 14.32C43.4603 14.4853 43.4683 14.624 43.4363 14.736C43.4043 14.8427 43.343 14.9253 43.2523 14.984C43.1616 15.0427 43.0523 15.072 42.9243 15.072C42.743 15.072 42.6043 15.0293 42.5083 14.944C42.4176 14.8533 42.3483 14.7147 42.3003 14.528L42.0363 13.52L42.3963 13.776H39.1483L39.5883 13.544L38.9083 14.712C38.839 14.8293 38.7536 14.92 38.6523 14.984C38.5563 15.0427 38.4363 15.072 38.2923 15.072ZM41.2683 10.68L39.8923 13.032L39.7163 12.808H42.1483L41.9083 13.056L41.2843 10.68H41.2683ZM44.6998 15.072C44.5184 15.072 44.3798 15.0133 44.2838 14.896C44.1931 14.7733 44.1638 14.6027 44.1958 14.384L44.9238 9.816C44.9558 9.64 45.0198 9.50933 45.1158 9.424C45.2171 9.33333 45.3424 9.288 45.4918 9.288C45.6518 9.288 45.7718 9.32 45.8518 9.384C45.9371 9.44267 46.0224 9.54133 46.1078 9.68L48.3078 13.36H48.0918L48.6438 9.864C48.6758 9.66667 48.7451 9.52267 48.8518 9.432C48.9638 9.336 49.1158 9.288 49.3078 9.288C49.4891 9.288 49.6198 9.34933 49.6998 9.472C49.7851 9.58933 49.8118 9.75467 49.7798 9.968L49.0598 14.536C49.0331 14.712 48.9744 14.8453 48.8838 14.936C48.7931 15.0267 48.6731 15.072 48.5238 15.072C48.3638 15.072 48.2358 15.04 48.1398 14.976C48.0438 14.912 47.9531 14.8107 47.8678 14.672L45.6678 11H45.8838L45.3318 14.496C45.3051 14.688 45.2411 14.832 45.1398 14.928C45.0384 15.024 44.8918 15.072 44.6998 15.072Z" fill="#285346"></path>
                                          </svg>
                                        </div>
                                      </div>
                                    </span></span>
                                  <div id="selectedIndicator<?= $p[
                                    "kode_produk"
                                  ] ?>" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                                </button>
                                
                                <?php if (!empty($p['descripsi'])): ?>
                                    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="panduanProduk<?= $p['id'] ?>" aria-labelledby="panduanProduk<?= $p['id'] ?>">
                                      <div class="offcanvas-body small">
                                        <div class="fixed inset-0 z-10 overflow-y-auto">
                                            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                                <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-2xl opacity-100 translate-y-0 sm:scale-100">
                                                    <h2 class="pb-2 pt-4 text-center text-sm font-semibold leading-6 text-foreground text-lg uppercase mt-1"><?= $p['nama'] ?></h2>
                                                    <div class="flex flex-col gap-4 p-4">
                                                        <?php if ($games["kategori"] !== "Akun Game" && !empty($p["logo"])): ?>
                                                            <div class="flex justify-center">
                                                                <img alt="<?= $p['nama'] ?>" loading="lazy" width="100" height="100" decoding="async" data-nimg="1" src="<?= base_url("img/produk/" . $p["logo"]) ?>" style="color: transparent;">
                                                            </div>
                                                        <?php endif; ?>
                                                        <div class="prose prose-sm flex w-full flex-col rounded-xl border border-dashed px-4 py-3 text-xs text-foreground prose-p:my-0">
                                                            <?= $p['descripsi'] ?>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center justify-center gap-2 bg-secondary px-4 py-4">
                                                        <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button" data-bs-dismiss="offcanvas" aria-label="Close" tabindex="0">OK, Saya Mengerti</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                      </div>
                                    </div>
                                  <?php endif; ?>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </section>
                  <?php endif; ?>

                  <?php foreach ($produkByTipe as $tipe => $produkTipe): ?>
                    <section id="section-<?= esc($tipe) ?>">
                      <h3 class="pb-4 text-sm/6 font-semibold text-card-foreground"><?= ucfirst(
                        $tipe
                      ) ?></h3>
                      <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-2 lg:grid-cols-3" role="none">
                        <?php foreach ($produkTipe as $p): ?>
                          <button onclick="selectProduct(event, this)" id="productBtn<?= $p["kode_produk"] ?>" data-kode="<?= $p["kode_produk"] ?>" data-harga="<?= $p["harga"] ?>" data-nama="<?= $p["nama"] ?>" data-hasdesc="<?= !empty($p['descripsi']) ? '1' : '0' ?>" data-ready-stock="<?= (int) ($p["ready_stock"] ?? 0) ?>" class="produk-btn group/variant relative flex min-h-[85px] cursor-pointer gap-4 rounded-xl border border-transparent bg-muted text-muted-foreground shadow-sm outline-none duration-300 hover:ring-2 hover:ring-primary hover:ring-offset-2 hover:ring-offset-background bg-order-variant-background text-order-variant-foreground border-none bg-order-variant-image bg-cover bg-center bg-no-repeat" <?php if (!empty($p['descripsi']) && !($isAkunGameCategory && (int) ($p["ready_stock"] ?? 0) <= 0)): ?>data-bs-toggle="offcanvas" data-bs-target="#panduanProduk<?= $p["id"] ?>" aria-controls="panduanProduk<?= $p["id"] ?>"<?php endif; ?>><span class="relative w-full">
                              <span class="flex h-full flex-col justify-between divide-y divide-muted-foreground/10">
                              <?php if (!empty($p['descripsi'])): ?>
                              <div class="absolute bottom-10 right-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info h-4 w-4 text-muted-foreground"><circle cx="12" cy="12" r="10"></circle><path d="M12 16v-4"></path><path d="M12 8h.01"></path></svg></div>
                              <?php endif; ?>
                                <div class="flex flex-col justify-start gap-1 p-3"><span class="flex text-xs font-semibold"><?= $p["nama"] ?></span>
                                  <div class="flex w-full items-center gap-2 md:gap-3">
                                    <?php if (!empty($p["logo"])): ?>
                                      <div class="flex aspect-square w-6 items-center md:w-8">
                                        <img alt="<?= $p[
                                          "nama"
                                        ] ?>" fetchpriority="high" width="300" height="300" decoding="async" data-nimg="1" class="object-contain object-right duration-300 group-hover/variant:rotate-12 group-hover/flashsale:scale-110" sizes="80vh" src="<?= base_url("img/produk/" . $p["logo"]) ?>" style="color: transparent;">
                                      </div>
                                    <?php endif; ?>
                                    <div>
                                      <span class="flex items-center text-[14px] font-semibold md:text-[16px] text-primary">Rp <?= number_format(
                                        $p["harga"],
                                        0,
                                        ",",
                                        "."
                                      ) ?></span>
                                      <?php if ($games["kategori"] === "Akun Game" && isset($p["ready_stock"])): ?>
                                        <span class="mt-1 flex items-center text-[10px] font-medium text-muted-foreground md:text-xs italic">Ready <?= number_format($p["ready_stock"], 0, ",", ".") ?> Stock</span>
                                      <?php endif; ?>
                                    </div>
                                  </div>
                                </div>
                                <div class="flex w-full items-end justify-end gap-1 rounded-b-xl bg-gradient-to-b from-muted to-muted/40 p-2">
                                        <div class="h-fit w-fit rounded bg-white p-1">
                                          <svg width="52" height="16" viewBox="0 0 52 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-3 w-12">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.57048 14.7439C8.6248 14.8408 8.70983 14.9168 8.81215 14.96C8.87414 14.9852 8.94024 14.9987 9.00714 15C9.08564 14.9969 9.1623 14.9754 9.23093 14.9372C9.29956 14.899 9.35821 14.8451 9.40214 14.78L15.9021 6.28011C15.9546 6.20906 15.9873 6.12536 15.997 6.03753C16.0067 5.94971 15.9929 5.86089 15.9571 5.78012C15.9158 5.69597 15.8518 5.6251 15.7722 5.57559C15.6926 5.52608 15.6008 5.49993 15.5071 5.50012H13.1321L13.9971 1.61017C14.0136 1.53638 14.0132 1.4598 13.9959 1.38618C13.9786 1.31257 13.9448 1.24384 13.8971 1.18518C13.85 1.12717 13.7906 1.08044 13.7231 1.04842C13.6556 1.01641 13.5818 0.999925 13.5071 1.00018H8.50715C8.39226 0.997107 8.27981 1.03371 8.18875 1.10383C8.09768 1.17396 8.03355 1.27331 8.00716 1.38517L7.63451 3H0V4.33333H7.32681L6.86527 6.33333H1.33334V7.66667H6.55758L6.50718 7.88509C6.48953 7.95962 6.48925 8.03721 6.50634 8.11186C6.52344 8.18652 6.55745 8.25625 6.60577 8.31568C6.65408 8.37511 6.7154 8.42264 6.785 8.45461C6.8546 8.48659 6.93061 8.50214 7.00717 8.50008H9.42214L9.24297 9.66667H6V11H9.03819L8.51215 14.425C8.49564 14.5348 8.51616 14.647 8.57048 14.7439ZM3.33334 9.66667H5.33334V11H3.33334V9.66667Z" fill="#285346"></path>
                                            <path d="M20.582 5.042C20.482 5.042 20.408 5.01 20.36 4.946C20.316 4.882 20.3 4.794 20.312 4.682L20.888 1.076C20.904 0.972 20.942 0.896 21.002 0.848C21.062 0.796 21.142 0.77 21.242 0.77H22.514C22.962 0.77 23.306 0.868 23.546 1.064C23.786 1.26 23.906 1.548 23.906 1.928C23.906 2.368 23.768 2.716 23.492 2.972C23.216 3.228 22.814 3.356 22.286 3.356H21.14L20.924 4.736C20.908 4.84 20.872 4.918 20.816 4.97C20.76 5.018 20.682 5.042 20.582 5.042ZM21.224 2.858H22.322C22.642 2.858 22.884 2.782 23.048 2.63C23.216 2.478 23.3 2.258 23.3 1.97C23.3 1.73 23.228 1.554 23.084 1.442C22.944 1.326 22.732 1.268 22.448 1.268H21.476L21.224 2.858ZM25.449 5.054C25.161 5.054 24.911 5.002 24.699 4.898C24.491 4.79 24.329 4.638 24.213 4.442C24.101 4.246 24.045 4.014 24.045 3.746C24.045 3.426 24.111 3.136 24.243 2.876C24.375 2.616 24.559 2.408 24.795 2.252C25.035 2.096 25.313 2.018 25.629 2.018C25.865 2.018 26.063 2.06 26.223 2.144C26.383 2.224 26.509 2.334 26.601 2.474C26.693 2.614 26.753 2.772 26.781 2.948C26.813 3.124 26.819 3.304 26.799 3.488C26.791 3.564 26.771 3.614 26.739 3.638C26.707 3.662 26.661 3.674 26.601 3.674H24.525L24.573 3.302H26.415L26.307 3.386C26.335 3.21 26.329 3.052 26.289 2.912C26.253 2.772 26.181 2.66 26.073 2.576C25.965 2.488 25.815 2.444 25.623 2.444C25.427 2.444 25.261 2.49 25.125 2.582C24.993 2.67 24.889 2.784 24.813 2.924C24.741 3.064 24.691 3.212 24.663 3.368L24.639 3.53C24.583 3.85 24.631 4.106 24.783 4.298C24.939 4.49 25.175 4.586 25.491 4.586C25.623 4.586 25.755 4.57 25.887 4.538C26.019 4.506 26.141 4.454 26.253 4.382C26.317 4.346 26.373 4.33 26.421 4.334C26.473 4.334 26.513 4.35 26.541 4.382C26.573 4.414 26.593 4.454 26.601 4.502C26.609 4.546 26.601 4.594 26.577 4.646C26.557 4.694 26.519 4.736 26.463 4.772C26.327 4.868 26.165 4.94 25.977 4.988C25.789 5.032 25.613 5.054 25.449 5.054ZM27.6036 5.042C27.5116 5.042 27.4436 5.01 27.3996 4.946C27.3556 4.882 27.3416 4.794 27.3576 4.682L27.7296 2.33C27.7456 2.23 27.7836 2.156 27.8436 2.108C27.9036 2.056 27.9816 2.03 28.0776 2.03C28.1656 2.03 28.2316 2.058 28.2756 2.114C28.3196 2.17 28.3316 2.254 28.3116 2.366L28.2456 2.81L28.2096 2.708C28.3096 2.484 28.4536 2.314 28.6416 2.198C28.8336 2.078 29.0596 2.018 29.3196 2.018C29.5356 2.018 29.7156 2.062 29.8596 2.15C30.0076 2.238 30.1116 2.372 30.1716 2.552C30.2356 2.732 30.2456 2.96 30.2016 3.236L29.9676 4.742C29.9556 4.842 29.9196 4.918 29.8596 4.97C29.7996 5.018 29.7196 5.042 29.6196 5.042C29.5236 5.042 29.4536 5.01 29.4096 4.946C29.3656 4.882 29.3516 4.796 29.3676 4.688L29.5956 3.248C29.6356 2.996 29.6156 2.81 29.5356 2.69C29.4556 2.566 29.3116 2.504 29.1036 2.504C28.8356 2.504 28.6216 2.586 28.4616 2.75C28.3056 2.914 28.2056 3.138 28.1616 3.422L27.9516 4.742C27.9236 4.942 27.8076 5.042 27.6036 5.042ZM32.1707 6.134C31.9347 6.134 31.7127 6.104 31.5047 6.044C31.2967 5.988 31.1127 5.91 30.9527 5.81C30.8967 5.778 30.8587 5.738 30.8387 5.69C30.8227 5.642 30.8207 5.594 30.8327 5.546C30.8447 5.498 30.8667 5.456 30.8987 5.42C30.9347 5.388 30.9767 5.368 31.0247 5.36C31.0767 5.352 31.1327 5.366 31.1927 5.402C31.3247 5.482 31.4647 5.546 31.6127 5.594C31.7607 5.642 31.9187 5.666 32.0867 5.666C32.3387 5.666 32.5407 5.606 32.6927 5.486C32.8487 5.366 32.9487 5.176 32.9927 4.916L33.0947 4.286L33.1427 4.292C33.0467 4.492 32.9047 4.648 32.7167 4.76C32.5287 4.872 32.3147 4.928 32.0747 4.928C31.8387 4.928 31.6327 4.88 31.4567 4.784C31.2847 4.688 31.1487 4.55 31.0487 4.37C30.9527 4.19 30.9047 3.976 30.9047 3.728C30.9047 3.504 30.9387 3.29 31.0067 3.086C31.0747 2.878 31.1727 2.694 31.3007 2.534C31.4287 2.374 31.5827 2.248 31.7627 2.156C31.9467 2.064 32.1547 2.018 32.3867 2.018C32.6227 2.018 32.8307 2.076 33.0107 2.192C33.1907 2.304 33.3147 2.474 33.3827 2.702L33.3167 2.822L33.3947 2.324C33.4107 2.224 33.4467 2.15 33.5027 2.102C33.5627 2.054 33.6407 2.03 33.7367 2.03C33.8327 2.03 33.9007 2.062 33.9407 2.126C33.9807 2.186 33.9927 2.272 33.9767 2.384L33.5807 4.886C33.5167 5.298 33.3667 5.608 33.1307 5.816C32.8987 6.028 32.5787 6.134 32.1707 6.134ZM32.2487 4.454C32.4567 4.454 32.6327 4.398 32.7767 4.286C32.9207 4.174 33.0287 4.026 33.1007 3.842C33.1767 3.654 33.2147 3.454 33.2147 3.242C33.2147 3.006 33.1507 2.822 33.0227 2.69C32.8947 2.558 32.7127 2.492 32.4767 2.492C32.2727 2.492 32.0987 2.548 31.9547 2.66C31.8107 2.772 31.7007 2.92 31.6247 3.104C31.5527 3.288 31.5167 3.486 31.5167 3.698C31.5167 3.938 31.5807 4.124 31.7087 4.256C31.8367 4.388 32.0167 4.454 32.2487 4.454ZM34.7972 5.042C34.7052 5.042 34.6372 5.012 34.5932 4.952C34.5492 4.888 34.5352 4.8 34.5512 4.688L34.9292 2.33C34.9452 2.23 34.9812 2.156 35.0372 2.108C35.0972 2.056 35.1772 2.03 35.2772 2.03C35.3692 2.03 35.4372 2.062 35.4812 2.126C35.5252 2.186 35.5392 2.272 35.5232 2.384L35.1452 4.742C35.1292 4.842 35.0932 4.918 35.0372 4.97C34.9812 5.018 34.9012 5.042 34.7972 5.042ZM35.3792 1.418C35.2672 1.418 35.1832 1.39 35.1272 1.334C35.0712 1.278 35.0472 1.2 35.0552 1.1C35.0672 0.98 35.1112 0.89 35.1872 0.83C35.2632 0.766 35.3632 0.734 35.4872 0.734C35.6032 0.734 35.6892 0.762 35.7452 0.818C35.8012 0.874 35.8252 0.952 35.8172 1.052C35.8052 1.172 35.7612 1.264 35.6852 1.328C35.6132 1.388 35.5112 1.418 35.3792 1.418ZM36.3522 5.042C36.2562 5.042 36.1862 5.012 36.1422 4.952C36.0982 4.892 36.0842 4.808 36.1002 4.7L36.4782 2.324C36.4942 2.224 36.5302 2.15 36.5862 2.102C36.6462 2.054 36.7242 2.03 36.8202 2.03C36.9122 2.03 36.9802 2.06 37.0242 2.12C37.0682 2.176 37.0822 2.26 37.0662 2.372L37.0002 2.774H36.9402C37.0202 2.538 37.1562 2.356 37.3482 2.228C37.5402 2.096 37.7602 2.024 38.0082 2.012C38.1082 2.008 38.1742 2.022 38.2062 2.054C38.2422 2.086 38.2602 2.142 38.2602 2.222C38.2602 2.326 38.2362 2.402 38.1882 2.45C38.1402 2.498 38.0622 2.528 37.9542 2.54L37.8102 2.558C37.5142 2.586 37.3022 2.674 37.1742 2.822C37.0462 2.97 36.9602 3.172 36.9162 3.428L36.7062 4.754C36.6942 4.85 36.6582 4.922 36.5982 4.97C36.5382 5.018 36.4562 5.042 36.3522 5.042ZM38.6744 5.042C38.5824 5.042 38.5144 5.012 38.4704 4.952C38.4264 4.888 38.4124 4.8 38.4284 4.688L38.8064 2.33C38.8224 2.23 38.8584 2.156 38.9144 2.108C38.9744 2.056 39.0544 2.03 39.1544 2.03C39.2464 2.03 39.3144 2.062 39.3584 2.126C39.4024 2.186 39.4164 2.272 39.4004 2.384L39.0224 4.742C39.0064 4.842 38.9704 4.918 38.9144 4.97C38.8584 5.018 38.7784 5.042 38.6744 5.042ZM39.2564 1.418C39.1444 1.418 39.0604 1.39 39.0044 1.334C38.9484 1.278 38.9244 1.2 38.9324 1.1C38.9444 0.98 38.9884 0.89 39.0644 0.83C39.1404 0.766 39.2404 0.734 39.3644 0.734C39.4804 0.734 39.5664 0.762 39.6224 0.818C39.6784 0.874 39.7024 0.952 39.6944 1.052C39.6824 1.172 39.6384 1.264 39.5624 1.328C39.4904 1.388 39.3884 1.418 39.2564 1.418ZM40.2354 5.042C40.1434 5.042 40.0754 5.012 40.0314 4.952C39.9874 4.892 39.9734 4.808 39.9894 4.7L40.3674 2.324C40.3834 2.224 40.4194 2.15 40.4754 2.102C40.5354 2.054 40.6114 2.03 40.7034 2.03C40.7954 2.03 40.8634 2.06 40.9074 2.12C40.9514 2.18 40.9654 2.264 40.9494 2.372L40.8774 2.828L40.8294 2.72C40.9414 2.484 41.0874 2.308 41.2674 2.192C41.4514 2.076 41.6514 2.018 41.8674 2.018C42.0954 2.018 42.2814 2.08 42.4254 2.204C42.5734 2.324 42.6674 2.502 42.7074 2.738L42.6294 2.714C42.7294 2.49 42.8714 2.318 43.0554 2.198C43.2434 2.078 43.4634 2.018 43.7154 2.018C43.9194 2.018 44.0914 2.062 44.2314 2.15C44.3754 2.238 44.4754 2.372 44.5314 2.552C44.5874 2.732 44.5934 2.962 44.5494 3.242L44.3094 4.754C44.2974 4.846 44.2634 4.918 44.2074 4.97C44.1514 5.018 44.0734 5.042 43.9734 5.042C43.8734 5.042 43.8014 5.012 43.7574 4.952C43.7134 4.892 43.6994 4.808 43.7154 4.7L43.9434 3.224C43.9794 2.984 43.9614 2.804 43.8894 2.684C43.8174 2.564 43.6874 2.504 43.4994 2.504C43.2794 2.504 43.0954 2.586 42.9474 2.75C42.8034 2.91 42.7074 3.134 42.6594 3.422L42.4554 4.754C42.4394 4.846 42.4014 4.918 42.3414 4.97C42.2814 5.018 42.2034 5.042 42.1074 5.042C42.0114 5.042 41.9394 5.012 41.8914 4.952C41.8474 4.892 41.8334 4.808 41.8494 4.7L42.0894 3.224C42.1254 2.984 42.1054 2.804 42.0294 2.684C41.9574 2.564 41.8294 2.504 41.6454 2.504C41.4214 2.504 41.2354 2.586 41.0874 2.75C40.9434 2.91 40.8474 3.134 40.7994 3.422L40.5894 4.754C40.5614 4.946 40.4434 5.042 40.2354 5.042ZM46.2007 5.054C46.0287 5.054 45.8687 5.016 45.7207 4.94C45.5727 4.86 45.4547 4.754 45.3667 4.622C45.2787 4.486 45.2347 4.334 45.2347 4.166C45.2347 3.958 45.2907 3.79 45.4027 3.662C45.5187 3.534 45.6987 3.44 45.9427 3.38C46.1867 3.316 46.5007 3.284 46.8847 3.284H47.3647L47.3107 3.656H46.9387C46.6627 3.656 46.4427 3.67 46.2787 3.698C46.1187 3.726 46.0047 3.776 45.9367 3.848C45.8687 3.916 45.8347 4.01 45.8347 4.13C45.8347 4.29 45.8867 4.412 45.9907 4.496C46.0987 4.58 46.2267 4.622 46.3747 4.622C46.5107 4.622 46.6367 4.592 46.7527 4.532C46.8687 4.472 46.9667 4.386 47.0467 4.274C47.1307 4.158 47.1847 4.02 47.2087 3.86L47.3227 3.14C47.3587 2.928 47.3287 2.766 47.2327 2.654C47.1407 2.542 46.9747 2.486 46.7347 2.486C46.5947 2.486 46.4587 2.5 46.3267 2.528C46.1987 2.556 46.0687 2.604 45.9367 2.672C45.8767 2.704 45.8207 2.716 45.7687 2.708C45.7167 2.696 45.6747 2.674 45.6427 2.642C45.6107 2.606 45.5927 2.564 45.5887 2.516C45.5847 2.468 45.5967 2.42 45.6247 2.372C45.6567 2.324 45.7087 2.282 45.7807 2.246C45.9407 2.166 46.1107 2.108 46.2907 2.072C46.4707 2.036 46.6427 2.018 46.8067 2.018C47.0987 2.018 47.3287 2.072 47.4967 2.18C47.6687 2.288 47.7847 2.438 47.8447 2.63C47.9087 2.822 47.9207 3.044 47.8807 3.296L47.6527 4.742C47.6407 4.842 47.6047 4.918 47.5447 4.97C47.4887 5.018 47.4147 5.042 47.3227 5.042C47.2347 5.042 47.1687 5.014 47.1247 4.958C47.0807 4.898 47.0667 4.814 47.0827 4.706L47.1487 4.268L47.1967 4.358C47.1447 4.514 47.0647 4.646 46.9567 4.754C46.8527 4.858 46.7347 4.934 46.6027 4.982C46.4747 5.03 46.3407 5.054 46.2007 5.054ZM48.8293 5.042C48.7373 5.042 48.6693 5.01 48.6253 4.946C48.5813 4.882 48.5673 4.794 48.5833 4.682L48.9553 2.33C48.9713 2.23 49.0093 2.156 49.0693 2.108C49.1293 2.056 49.2073 2.03 49.3033 2.03C49.3913 2.03 49.4573 2.058 49.5013 2.114C49.5453 2.17 49.5573 2.254 49.5373 2.366L49.4713 2.81L49.4353 2.708C49.5353 2.484 49.6793 2.314 49.8673 2.198C50.0593 2.078 50.2853 2.018 50.5453 2.018C50.7613 2.018 50.9413 2.062 51.0853 2.15C51.2333 2.238 51.3373 2.372 51.3973 2.552C51.4613 2.732 51.4713 2.96 51.4273 3.236L51.1933 4.742C51.1813 4.842 51.1453 4.918 51.0853 4.97C51.0253 5.018 50.9453 5.042 50.8453 5.042C50.7493 5.042 50.6793 5.01 50.6353 4.946C50.5913 4.882 50.5773 4.796 50.5933 4.688L50.8213 3.248C50.8613 2.996 50.8413 2.81 50.7613 2.69C50.6813 2.566 50.5373 2.504 50.3293 2.504C50.0613 2.504 49.8473 2.586 49.6873 2.75C49.5313 2.914 49.4313 3.138 49.3873 3.422L49.1773 4.742C49.1493 4.942 49.0333 5.042 48.8293 5.042Z" fill="#285346"></path>
                                            <path d="M20.896 15.072C20.6827 15.072 20.5307 15.008 20.44 14.88C20.3493 14.7467 20.3227 14.5653 20.36 14.336L21.064 9.912C21.096 9.704 21.1707 9.54933 21.288 9.448C21.4053 9.34133 21.5653 9.288 21.768 9.288C21.976 9.288 22.1227 9.352 22.208 9.48C22.2987 9.608 22.3253 9.78933 22.288 10.024L21.584 14.44C21.552 14.648 21.48 14.8053 21.368 14.912C21.256 15.0187 21.0987 15.072 20.896 15.072ZM23.231 15.072C23.0497 15.072 22.911 15.0133 22.815 14.896C22.7243 14.7733 22.695 14.6027 22.727 14.384L23.455 9.816C23.487 9.64 23.551 9.50933 23.647 9.424C23.7483 9.33333 23.8737 9.288 24.023 9.288C24.183 9.288 24.303 9.32 24.383 9.384C24.4683 9.44267 24.5537 9.54133 24.639 9.68L26.839 13.36H26.623L27.175 9.864C27.207 9.66667 27.2763 9.52267 27.383 9.432C27.495 9.336 27.647 9.288 27.839 9.288C28.0203 9.288 28.151 9.34933 28.231 9.472C28.3163 9.58933 28.343 9.75467 28.311 9.968L27.591 14.536C27.5643 14.712 27.5057 14.8453 27.415 14.936C27.3243 15.0267 27.2043 15.072 27.055 15.072C26.895 15.072 26.767 15.04 26.671 14.976C26.575 14.912 26.4843 14.8107 26.399 14.672L24.199 11H24.415L23.863 14.496C23.8363 14.688 23.7723 14.832 23.671 14.928C23.5697 15.024 23.423 15.072 23.231 15.072ZM30.8066 15.088C30.588 15.088 30.3693 15.072 30.1506 15.04C29.932 15.008 29.716 14.96 29.5026 14.896C29.2946 14.8267 29.1 14.744 28.9186 14.648C28.796 14.5787 28.7106 14.4933 28.6626 14.392C28.62 14.2853 28.6066 14.1787 28.6226 14.072C28.6386 13.9653 28.6813 13.872 28.7506 13.792C28.82 13.7067 28.908 13.6533 29.0146 13.632C29.1213 13.6053 29.244 13.6267 29.3826 13.696C29.628 13.824 29.884 13.9173 30.1506 13.976C30.4226 14.0293 30.6786 14.056 30.9186 14.056C31.26 14.056 31.524 13.9947 31.7106 13.872C31.9026 13.7493 31.9986 13.592 31.9986 13.4C31.9986 13.2453 31.9426 13.1173 31.8306 13.016C31.7186 12.9147 31.532 12.8347 31.2706 12.776L30.3666 12.56C29.972 12.4693 29.6573 12.3013 29.4226 12.056C29.1933 11.8107 29.0786 11.4933 29.0786 11.104C29.0786 10.816 29.1373 10.56 29.2546 10.336C29.3773 10.1067 29.5453 9.91467 29.7586 9.76C29.9773 9.6 30.2253 9.48 30.5026 9.4C30.7853 9.31467 31.0813 9.272 31.3906 9.272C31.6573 9.272 31.9453 9.30667 32.2546 9.376C32.5693 9.44533 32.86 9.56 33.1266 9.72C33.2333 9.784 33.308 9.86667 33.3506 9.968C33.3933 10.064 33.4066 10.1653 33.3906 10.272C33.38 10.3733 33.34 10.4613 33.2706 10.536C33.2066 10.6107 33.116 10.6587 32.9986 10.68C32.8866 10.696 32.7506 10.6667 32.5906 10.592C32.4146 10.5013 32.2173 10.432 31.9986 10.384C31.7853 10.3307 31.5773 10.304 31.3746 10.304C31.1613 10.304 30.972 10.3333 30.8066 10.392C30.6466 10.4507 30.5213 10.5307 30.4306 10.632C30.3453 10.7333 30.3026 10.8533 30.3026 10.992C30.3026 11.152 30.3533 11.28 30.4546 11.376C30.5613 11.4667 30.7186 11.5387 30.9266 11.592L31.8226 11.808C32.2813 11.9147 32.628 12.0933 32.8626 12.344C33.1026 12.5947 33.2226 12.896 33.2226 13.248C33.2226 13.5573 33.1586 13.8267 33.0306 14.056C32.9026 14.2853 32.724 14.4773 32.4946 14.632C32.2706 14.7813 32.012 14.896 31.7186 14.976C31.4306 15.0507 31.1266 15.088 30.8066 15.088ZM35.6304 15.072C35.4278 15.072 35.2784 15.008 35.1824 14.88C35.0918 14.7467 35.0651 14.568 35.1024 14.344L35.7264 10.384H34.4144C34.2438 10.384 34.1104 10.3467 34.0144 10.272C33.9184 10.1973 33.8704 10.096 33.8704 9.968C33.8704 9.776 33.9238 9.62667 34.0304 9.52C34.1424 9.41333 34.2944 9.36 34.4864 9.36H38.4464C38.6224 9.36 38.7558 9.39733 38.8464 9.472C38.9424 9.54133 38.9904 9.64 38.9904 9.768C38.9904 9.96 38.9371 10.112 38.8304 10.224C38.7238 10.3307 38.5744 10.384 38.3824 10.384H36.9744L36.3264 14.448C36.2944 14.6507 36.2198 14.8053 36.1024 14.912C35.9904 15.0187 35.8331 15.072 35.6304 15.072ZM38.2923 15.072C38.1483 15.072 38.0256 15.04 37.9243 14.976C37.8283 14.9067 37.7723 14.8187 37.7563 14.712C37.735 14.6 37.7643 14.4773 37.8443 14.344L40.7083 9.712C40.799 9.56267 40.8976 9.456 41.0043 9.392C41.111 9.32267 41.247 9.288 41.4123 9.288C41.5776 9.288 41.7136 9.33067 41.8203 9.416C41.9323 9.50133 42.0123 9.62933 42.0603 9.8L43.4123 14.32C43.4603 14.4853 43.4683 14.624 43.4363 14.736C43.4043 14.8427 43.343 14.9253 43.2523 14.984C43.1616 15.0427 43.0523 15.072 42.9243 15.072C42.743 15.072 42.6043 15.0293 42.5083 14.944C42.4176 14.8533 42.3483 14.7147 42.3003 14.528L42.0363 13.52L42.3963 13.776H39.1483L39.5883 13.544L38.9083 14.712C38.839 14.8293 38.7536 14.92 38.6523 14.984C38.5563 15.0427 38.4363 15.072 38.2923 15.072ZM41.2683 10.68L39.8923 13.032L39.7163 12.808H42.1483L41.9083 13.056L41.2843 10.68H41.2683ZM44.6998 15.072C44.5184 15.072 44.3798 15.0133 44.2838 14.896C44.1931 14.7733 44.1638 14.6027 44.1958 14.384L44.9238 9.816C44.9558 9.64 45.0198 9.50933 45.1158 9.424C45.2171 9.33333 45.3424 9.288 45.4918 9.288C45.6518 9.288 45.7718 9.32 45.8518 9.384C45.9371 9.44267 46.0224 9.54133 46.1078 9.68L48.3078 13.36H48.0918L48.6438 9.864C48.6758 9.66667 48.7451 9.52267 48.8518 9.432C48.9638 9.336 49.1158 9.288 49.3078 9.288C49.4891 9.288 49.6198 9.34933 49.6998 9.472C49.7851 9.58933 49.8118 9.75467 49.7798 9.968L49.0598 14.536C49.0331 14.712 48.9744 14.8453 48.8838 14.936C48.7931 15.0267 48.6731 15.072 48.5238 15.072C48.3638 15.072 48.2358 15.04 48.1398 14.976C48.0438 14.912 47.9531 14.8107 47.8678 14.672L45.6678 11H45.8838L45.3318 14.496C45.3051 14.688 45.2411 14.832 45.1398 14.928C45.0384 15.024 44.8918 15.072 44.6998 15.072Z" fill="#285346"></path>
                                          </svg>
                                        </div>
                                      </div>
                              </span>
                            </span>
                            <div id="selectedIndicator<?= $p[
                              "kode_produk"
                            ] ?>" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                          </button>
                          
                          <?php if (!empty($p['descripsi'])): ?>
                            <div class="offcanvas offcanvas-bottom" tabindex="-1" id="panduanProduk<?= $p['id'] ?>" aria-labelledby="panduanProduk<?= $p['id'] ?>">
                              <div class="offcanvas-body small">
                                <div class="fixed inset-0 z-10 overflow-y-auto">
                                    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                        <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-2xl opacity-100 translate-y-0 sm:scale-100">
                                            <h2 class="pb-2 pt-4 text-center text-sm font-semibold leading-6 text-foreground text-lg uppercase mt-1"><?= $p['nama'] ?></h2>
                                            <div class="flex flex-col gap-4 p-4">
                                                        <?php if ($games["kategori"] !== "Akun Game" && !empty($p["logo"])): ?>
                                                            <div class="flex justify-center">
                                                                <img alt="<?= $p['nama'] ?>" loading="lazy" width="100" height="100" decoding="async" data-nimg="1" src="<?= base_url("img/produk/" . $p["logo"]) ?>" style="color: transparent;">
                                                            </div>
                                                        <?php endif; ?>
                                                <div class="prose prose-sm flex w-full flex-col rounded-xl border border-dashed px-4 py-3 text-xs text-foreground prose-p:my-0">
                                                    <?= $p['descripsi'] ?>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-center gap-2 bg-secondary px-4 py-4">
                                                <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button" data-bs-dismiss="offcanvas" aria-label="Close" tabindex="0">OK, Saya Mengerti</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                          <?php endif; ?>
                        <?php endforeach; ?>
                      </div>
                    </section>
                  <?php endforeach; ?>
                <?php else: ?>
                  <p class="flex items-center gap-2 rounded-md bg-card px-4 py-2.5 text-xs/6 text-card-foreground"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info h-4 w-4">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 16v-4"></path>
                    <path d="M12 8h.01"></path>
                  </svg><span>Produk sedang tidak tersedia.</span></p>
                <?php endif; ?>
              </div>
            </div>
          </section>
          <?php if ($hasOrderQuantity): ?>
            <section class="relative scroll-mt-20 rounded-xl bg-card/50 shadow-2xl md:scroll-mt-[7.5rem]" id="dataQuantity">
              <div class="flex items-center overflow-hidden rounded-t-xl bg-card">
                <div class="flex h-10 w-10 items-center justify-center bg-primary font-semibold text-primary-foreground">3</div>
                <h2 class="px-4 py-2 text-sm/6 font-semibold text-card-foreground">Jumlah Pembelian</h2>
              </div>
              <div class="p-4">
                <div class="space-y-3">
                  <div class="flex items-center gap-x-4">
                    <div class="flex-1">
                      <div class="flex w-full flex-col items-start">
                        <input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75"
                          type="number"
                          min="1"
                          step="1"
                          value="1"
                          id="orderQuantityInput"
                          placeholder="Masukkan jumlah order"
                          disabled>
                      </div>
                    </div>
                    <div class="flex items-center gap-2">
                      <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 w-9 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100"
                        type="button"
                        onclick="changeOrderQuantity(-1)">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"></path>
                        </svg>
                      </button>
                      <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 w-9 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100"
                        type="button"
                        onclick="changeOrderQuantity(1)">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                        </svg>
                      </button>
                    </div>
                  </div>
                  <p class="text-xs text-muted-foreground"><?= $games["kategori"] === "Akun Game" ? "Pilih nominal terlebih dahulu, lalu tentukan berapa akun yang ingin dibeli sekaligus." : "Pilih nominal terlebih dahulu, lalu tentukan berapa kali pembelian untuk produk ini." ?></p>
                </div>
              </div>
            </section>
          <?php endif; ?>
          <section class="relative scroll-mt-20 rounded-xl bg-card/50 shadow-2xl md:scroll-mt-[7.5rem]" id="dataMetode">
            <div class="flex items-center overflow-hidden rounded-t-xl bg-card">
              <div class="flex h-10 w-10 items-center justify-center bg-primary font-semibold text-primary-foreground"><?= $hasOrderQuantity ? "4" : "3" ?></div>
              <h2 class="px-4 py-2 text-sm/6 font-semibold text-card-foreground">Pilih Pembayaran</h2>
            </div>
            <div class="overflow-hidden p-4">
              <dl class="flex w-full flex-col space-y-4" id="accordion-collapse" data-accordion="collapse">
                <div>
                  <?php foreach ($metode as $m): ?>
                    <?php if ($m["kategori"] == "saldo"): ?>
                      <div class="flex flex-col gap-4" role="none">
                        <button onclick="handleMetodeSelection(this)" id="metodeBtn<?= $m["kode"] ?>" data-kode="<?= $m["kode"] ?>" data-nama="<?= $m["nama"] ?>" data-pay="<?= $m["provider"] ?>" class="relative flex cursor-pointer rounded-lg border border-transparent p-2.5 text-muted-foreground shadow-sm outline-none duration-300 hover:ring-2 hover:ring-primary md:px-5 md:py-3 bg-payment-card-background">
                          <div class="flex w-full items-center justify-between">
                            <div class="flex items-center gap-4">
                              <div><img src="<?= base_url('img/metode/') . $m["gambar"] ?>" alt="<?= $m["nama"] ?>" class="max-h-12"></div>
                              <div>
                                <div class="block text-xs font-semibold sm:text-sm"><?= $m["nama"] ?></div>
                              </div>
                            </div>
                            <div>
                              <div class="relative mr-8 text-xs font-semibold sm:text-base"><span class="text-xs <?= $userLogin ? "text-payment-card-foreground" : "text-destructive" ?>">
                                  <?php if (isset($user)): ?>
                                    <span>Max. Rp <?= number_format($user["balance"],0,",",".") ?></span>
                                    <?php else: ?>Anda Harus Login
                                  <?php endif; ?></span></div>
                            </div>
                            <div class="w-[4.5rem] absolute aspect-square -top-[9px] -right-[9px] overflow-hidden rounded-sm">
                              <div class="absolute top-0 left-0 bg-primary/50 h-2 w-2"></div>
                              <div class="absolute bottom-0 right-0 bg-primary/50 h-2 w-2"></div>
                              <div class="absolute block w-square-diagonal py-1 text-center text-xxs font-semibold uppercase bottom-0 right-0 rotate-45 origin-bottom-right shadow-sm bg-primary text-primary-foreground">Best Price</div>
                            </div>
                          </div>
                          <div id="selectedMetodeIndicator<?= $m["kode"] ?>" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                        </button>
                      </div>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
                <?php foreach ($metode as $m): ?>
                    <?php if ($m["kategori"] == "qris"): ?>
                <div>
                  <div class="flex flex-col gap-4" role="none">
                    <button onclick="handleMetodeSelection(this)" id="metodeBtn<?= $m["kode"] ?>" data-pay="<?= $m["provider"] ?>" data-kode="<?= $m["kode"] ?>" data-nama="<?= $m["nama"] ?>" class="relative flex cursor-pointer rounded-lg border border-transparent p-2.5 text-muted-foreground shadow-sm outline-none duration-300 hover:ring-2 hover:ring-primary md:px-5 md:py-3 bg-payment-card-background opacity-50 metodeBtnCode" disabled="">
                      <div class="flex w-full flex-col items-start justify-between py-1 md:flex-row md:items-center">
                        <div class="w-full"><span class="flex block pb-2.5 text-xs font-semibold sm:text-sm text-payment-card-foreground"><?= $m["nama"] ?> (All Payment)</span><img src="<?= base_url() ?>/img/metode/<?= $m["gambar"] ?>" alt="Logo <?= $m["nama"] ?> (All Payment)" class="max-h-6"></div>
                        <div class="mt-3 w-full md:mt-0">
                          <div class="relative mr-8 text-sm font-semibold sm:text-base w-full rounded-md border border-dashed py-1 text-center md:w-auto md:border-none md:text-right"><span class="text-xs qris-text selectedMetodeHarga text-destructive">Min. Rp 100</span></div>
                        </div>
                        <div class="w-[4.5rem] absolute aspect-square -top-[9px] -right-[9px] overflow-hidden rounded-sm">
                          <div class="absolute top-0 left-0 bg-primary/50 h-2 w-2"></div>
                          <div class="absolute bottom-0 right-0 bg-primary/50 h-2 w-2"></div>
                          <div class="absolute block w-square-diagonal py-1 text-center text-xxs font-semibold uppercase bottom-0 right-0 rotate-45 origin-bottom-right shadow-sm bg-primary text-primary-foreground">Best Price</div>
                        </div>
                      </div>
                      <div id="selectedMetodeIndicator<?= $m["kode"] ?>" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                    </button>
                  </div>
                </div>
                <?php endif; ?>
                  <?php endforeach; ?>
                <div class="flex w-full transform flex-col justify-between rounded-xl bg-background/50 text-left text-sm font-medium duration-300 focus:outline-none">
                  <div class="child-box payment-drawwer">
                    <button class="w-full rounded-t-xl bg-card text-card-foreground disabled:opacity-75 short-payment-support-info-head" onclick="openPaymentDrawer(this)">
                      <div class="flex w-full items-center justify-between px-4 py-2"><span class="transform text-sm/6 font-medium leading-7 duration-300">E-Wallet</span><span class="ml-6 flex h-7 items-center"><svg data-accordion-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5 transform duration-300 shrink-0 bi-chevron-down">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                          </svg></span></div>
                    </button>
                    <div class="overflow-hidden">
                      <div class="overflow-hidden transform max-h-screen button-action-payment" style="display:none;">
                        <div class="px-4 pb-4 pt-2 text-sm">
                          <div>
                            <div class="grid grid-cols-2 gap-4 pt-2 sm:grid-cols-3 md:grid-cols-2 xl:grid-cols-3">
                              <?php foreach ($metode as $m): ?>
                                <?php if ($m["kategori"] == "ewallet"): ?>
                                  <button onclick="handleMetodeSelection(this)" id="metodeBtn<?= $m["kode"] ?>" data-kode="<?= $m["kode"] ?>" data-nama="<?= $m["nama"] ?>" data-pay="<?= $m["provider"] ?>" class="relative flex cursor-pointer rounded-xl border border-transparent shadow-sm outline-none duration-300 hover:ring-2 hover:ring-primary bg-payment-card-background">
                                    <span class="flex w-full flex-col justify-between">
                                      <div class="flex w-full items-center justify-between">
                                        <div class="w-full">
                                          <div class="space-y-3 px-2 pb-1.5 pt-2 md:space-y-4 md:px-3 md:pt-3">
                                            <div class="">
                                              <img src="<?= base_url('img/metode/') . $m["gambar"] ?>" alt="<?= $games["nama"] ?>" class="max-w-[60%] md:max-w-[80%]">
                                            </div>
                                            <div class="flex items-center gap-2">
                                              <div class="relative z-30 text-xs font-semibold leading-4 text-payment-card-foreground selectedMetodeHarga"></div>
                                            </div>
                                          </div>
                                          <div class="border-t border-dashed border-muted-foreground/20 px-2 py-1 md:px-3"><span class="flex block truncate text-xxs italic text-muted-foreground"><?= $m["keterangan"] ?></span></div>
                                        </div>
                                      </div>
                                    </span>
                                    <div id="selectedMetodeIndicator<?= $m["kode"] ?>" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                                  </button>
                                <?php endif; ?>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full rounded-b-xl bg-muted px-4 py-3 short-payment-support-info">
                        <div class="flex justify-end gap-x-2">
                          <?php foreach ($metode as $m): ?>
                            <?php if ($m["kategori"] == "ewallet"): ?>
                              <div class="relative aspect-[6/2] w-10">
                                <img alt="<?= $games["nama"] ?>" fetchpriority="high" decoding="async" data-nimg="fill" class="object-scale-down" sizes="80vw" src="<?= base_url('img/metode/') . $m["gambar"] ?>" style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                              </div>
                            <?php endif; ?>
                          <?php endforeach; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="flex w-full transform flex-col justify-between rounded-xl bg-background/50 text-left text-sm font-medium duration-300 focus:outline-none">
                  <div class="child-box payment-drawwer">
                    <button class="w-full rounded-t-xl bg-card text-card-foreground disabled:opacity-75 short-payment-support-info-head" onclick="openPaymentDrawer(this)">
                      <div class="flex w-full items-center justify-between px-4 py-2"><span class="transform text-sm/6 font-medium leading-7 duration-300">Virtual Account</span><span class="ml-6 flex h-7 items-center"><svg data-accordion-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5 transform duration-300 shrink-0 bi-chevron-down">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                          </svg></span></div>
                    </button>
                    
                    <div class="overflow-hidden">
                      <div class="overflow-hidden transform max-h-screen button-action-payment" style="display:none;">
                        <div class="px-4 pb-4 pt-2 text-sm">
                          <div>
                            <div class="grid grid-cols-2 gap-4 pt-2 sm:grid-cols-3 md:grid-cols-2 xl:grid-cols-3">
                              <?php foreach ($metode as $m): ?>
                                <?php if ($m["kategori"] == "virtual-account"): ?>
                                  <button onclick="handleMetodeSelection(this)" id="metodeBtn<?= $m["kode"] ?>" data-kode="<?= $m["kode"] ?>" data-nama="<?= $m["nama"] ?>" data-pay="<?= $m["provider"] ?>" class="relative flex cursor-pointer rounded-xl border border-transparent shadow-sm outline-none duration-300 hover:ring-2 hover:ring-primary bg-payment-card-background">
                                    <span class="flex w-full flex-col justify-between">
                                      <div class="flex w-full items-center justify-between">
                                        <div class="w-full">
                                          <div class="space-y-3 px-2 pb-1.5 pt-2 md:space-y-4 md:px-3 md:pt-3">
                                            <div class="">
                                              <img src="<?= base_url('img/metode/') . $m["gambar"] ?>" alt="<?= $games["nama"] ?>" class="max-w-[60%] md:max-w-[80%]">
                                            </div>
                                            <div class="flex items-center gap-2">
                                              <div class="relative z-30 text-xs font-semibold leading-4 text-payment-card-foreground selectedMetodeHarga"></div>
                                            </div>
                                          </div>
                                          <div class="border-t border-dashed border-muted-foreground/20 px-2 py-1 md:px-3"><span class="flex block truncate text-xxs italic text-muted-foreground"><?= $m["keterangan"] ?></span></div>
                                        </div>
                                      </div>
                                    </span>
                                    <div id="selectedMetodeIndicator<?= $m["kode"] ?>" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                                  </button>
                                <?php endif; ?>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full rounded-b-xl bg-muted px-4 py-3 short-payment-support-info">
                        <div class="flex justify-end gap-x-2">
                          <?php foreach ($metode as $m): ?>
                            <?php if ($m["kategori"] == "virtual-account"): ?>
                              <div class="relative aspect-[6/2] w-10">
                                <img alt="<?= $games["nama"] ?>" fetchpriority="high" decoding="async" data-nimg="fill" class="object-scale-down" sizes="80vw" src="<?= base_url('img/metode/') . $m["gambar"] ?>" style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                              </div>
                            <?php endif; ?>
                          <?php endforeach; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="flex w-full transform flex-col justify-between rounded-xl bg-background/50 text-left text-sm font-medium duration-300 focus:outline-none">
                  <div class="child-box payment-drawwer">
                    <button class="w-full rounded-t-xl bg-card text-card-foreground disabled:opacity-75 short-payment-support-info-head" onclick="openPaymentDrawer(this)">
                      <div class="flex w-full items-center justify-between px-4 py-2"><span class="transform text-sm/6 font-medium leading-7 duration-300">Retail</span><span class="ml-6 flex h-7 items-center"><svg data-accordion-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5 transform duration-300 shrink-0 bi-chevron-down">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                          </svg></span></div>
                    </button>
                    <div class="overflow-hidden">
                      <div class="overflow-hidden transform max-h-screen button-action-payment" style="display:none;">
                        <div class="px-4 pb-4 pt-2 text-sm">
                          <div>
                            <div class="grid grid-cols-2 gap-4 pt-2 sm:grid-cols-3 md:grid-cols-2 xl:grid-cols-3">
                              <?php foreach ($metode as $m): ?>
                                <?php if ($m["kategori"] == "retail"): ?>
                                  <button onclick="handleMetodeSelection(this)" id="metodeBtn<?= $m["kode"] ?>" data-kode="<?= $m["kode"] ?>" data-nama="<?= $m["nama"] ?>" data-pay="<?= $m["provider"] ?>" class="relative flex cursor-pointer rounded-xl border border-transparent shadow-sm outline-none duration-300 hover:ring-2 hover:ring-primary bg-payment-card-background">
                                    <span class="flex w-full flex-col justify-between">
                                      <div class="flex w-full items-center justify-between">
                                        <div class="w-full">
                                          <div class="space-y-3 px-2 pb-1.5 pt-2 md:space-y-4 md:px-3 md:pt-3">
                                            <div class="">
                                              <img src="<?= base_url('img/metode/') . $m["gambar"] ?>" alt="<?= $games["nama"] ?>" class="max-w-[60%] md:max-w-[80%]">
                                            </div>
                                            <div class="flex items-center gap-2">
                                              <div class="relative z-30 text-xs font-semibold leading-4 text-payment-card-foreground selectedMetodeHarga"></div>
                                            </div>
                                          </div>
                                          <div class="border-t border-dashed border-muted-foreground/20 px-2 py-1 md:px-3"><span class="flex block truncate text-xxs italic text-muted-foreground"><?= $m["keterangan"] ?></span></div>
                                        </div>
                                      </div>
                                    </span>
                                    <div id="selectedMetodeIndicator<?= $m["kode"] ?>" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                                  </button>
                                <?php endif; ?>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full rounded-b-xl bg-muted px-4 py-3 short-payment-support-info">
                        <div class="flex justify-end gap-x-2">
                          <?php foreach ($metode as $m): ?>
                            <?php if ($m["kategori"] == "retail"): ?>
                              <div class="relative aspect-[6/2] w-10">
                                <img alt="<?= $games["nama"] ?>" fetchpriority="high" decoding="async" data-nimg="fill" class="object-scale-down" sizes="80vw" src="<?= base_url('img/metode/') . $m["gambar"] ?>" style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                              </div>
                            <?php endif; ?>
                          <?php endforeach; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="flex w-full transform flex-col justify-between rounded-xl bg-background/50 text-left text-sm font-medium duration-300 focus:outline-none">
                  <div class="child-box payment-drawwer">
                    <button class="w-full rounded-t-xl bg-card text-card-foreground disabled:opacity-75 short-payment-support-info-head" onclick="openPaymentDrawer(this)">
                      <div class="flex w-full items-center justify-between px-4 py-2"><span class="transform text-sm/6 font-medium leading-7 duration-300">Pulsa</span><span class="ml-6 flex h-7 items-center"><svg data-accordion-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5 transform duration-300 shrink-0 bi-chevron-down">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                          </svg></span></div>
                    </button>
                    <div class="overflow-hidden">
                      <div class="overflow-hidden transform max-h-screen button-action-payment" style="display:none;">
                        <div class="px-4 pb-4 pt-2 text-sm">
                          <div>
                            <div class="grid grid-cols-2 gap-4 pt-2 sm:grid-cols-3 md:grid-cols-2 xl:grid-cols-3">
                              <?php foreach ($metode as $m): ?>
                                <?php if ($m["kategori"] == "pulsa"): ?>
                                  <button onclick="handleMetodeSelection(this)" id="metodeBtn<?= $m["kode"] ?>" data-kode="<?= $m["kode"] ?>" data-nama="<?= $m["nama"] ?>" data-pay="<?= $m["provider"] ?>" class="relative flex cursor-pointer rounded-xl border border-transparent shadow-sm outline-none duration-300 hover:ring-2 hover:ring-primary bg-payment-card-background">
                                    <span class="flex w-full flex-col justify-between">
                                      <div class="flex w-full items-center justify-between">
                                        <div class="w-full">
                                          <div class="space-y-3 px-2 pb-1.5 pt-2 md:space-y-4 md:px-3 md:pt-3">
                                            <div class="">
                                              <img src="<?= base_url('img/metode/') . $m["gambar"] ?>" alt="<?= $games["nama"] ?>" class="max-w-[60%] md:max-w-[80%]">
                                            </div>
                                            <div class="flex items-center gap-2">
                                              <div class="relative z-30 text-xs font-semibold leading-4 text-payment-card-foreground selectedMetodeHarga"></div>
                                            </div>
                                          </div>
                                          <div class="border-t border-dashed border-muted-foreground/20 px-2 py-1 md:px-3"><span class="flex block truncate text-xxs italic text-muted-foreground"><?= $m["keterangan"] ?></span></div>
                                        </div>
                                      </div>
                                    </span>
                                    <div id="selectedMetodeIndicator<?= $m["kode"] ?>" class="selected-item absolute inset-0 overflow-hidden hidden"></div>
                                  </button>
                                <?php endif; ?>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full rounded-b-xl bg-muted px-4 py-3 short-payment-support-info">
                        <div class="flex justify-end gap-x-2">
                          <?php foreach ($metode as $m): ?>
                            <?php if ($m["kategori"] == "pulsa"): ?>
                              <div class="relative aspect-[6/2] w-10">
                                <img alt="<?= $games[
                                  "nama"
                                ] ?>" fetchpriority="high" decoding="async" data-nimg="fill" class="object-scale-down" sizes="80vw" src="<?= base_url('img/metode/') . $m["gambar"] ?>" style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                              </div>
                            <?php endif; ?>
                          <?php endforeach; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </dl>
            </div>
          </section>
          <section class="relative scroll-mt-20 rounded-xl bg-card/50 shadow-2xl md:scroll-mt-[7.5rem]" id="dataKontak">

<div class="flex items-center overflow-hidden rounded-t-xl bg-card">
<div class="flex h-10 w-10 items-center justify-center bg-primary font-semibold text-primary-foreground"><?= $hasOrderQuantity ? "5" : "4" ?></div>
<h2 class="px-4 py-2 text-sm/6 font-semibold text-card-foreground">Detail Kontak</h2>
</div>

<div class="p-4">
<div class="flex flex-col gap-3">
<div class="flex flex-col gap-2">
<label for="whatsappFormatted" class="block text-xs font-medium text-foreground">No. WhatsApp</label>
<input type="hidden" name="whatsapp" id="whatsapp">
<input type="tel" id="whatsappFormatted" class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="857XXXXXXXXX"> <span class="text-xxs italic text-card-foreground">**Nomor ini akan dihubungi jika terjadi masalah</span>
</div>
<p class="flex items-center gap-2 rounded-md bg-card px-4 py-2.5 text-xs text-card-foreground">
<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
<circle cx="12" cy="12" r="10"></circle>
<path d="M12 16v-4"></path>
<path d="M12 8h.01"></path>
</svg>
<span>Bukti transaksi akan dikirim ke whatsapp di atas</span>
</p>
</div>
</div>
</section>
          <section class="relative scroll-mt-20 rounded-xl bg-card/50 shadow-2xl md:scroll-mt-[7.5rem]" id="dataPromo">
            <div class="flex items-center overflow-hidden rounded-t-xl bg-card">
              <div class="flex h-10 w-10 items-center justify-center bg-primary font-semibold text-primary-foreground"><?= $hasOrderQuantity ? "6" : "5" ?></div>
              <h2 class="px-4 py-2 text-sm/6 font-semibold text-card-foreground">Kode Promo</h2>
            </div>
            <div class="p-4">
              <div class="flex flex-col gap-4">
                <div class="flex items-center gap-x-4">
                  <div class="flex-1">
                    <div class="flex w-full flex-col items-start"><input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="text" placeholder="Ketik Kode Promo Kamu" name="promo.code" id="promo" oninput="cekInputVoucher(this.value)" style="text-transform: uppercase;"></div>
                  </div>
                  <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="button" onclick="validasiVoucher()" id="buttonPromo">Gunakan</button>
                </div>
                <div class="flex items-center gap-4 hidden" id="dataPotongan">
                  <div class="inline-flex items-center border px-2.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-success bg-success/20 text-success-foreground hover:bg-success/50 rounded-md flex-1 py-2" id="potongan"></div>
                  <div><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-destructive bg-background hover:bg-destructive/75 hover:text-destructive-foreground text-destructive h-9 w-9 bg-transparent" type="button" onclick="removePromo()"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x h-4 w-4">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                      </svg></button></div>
                </div>
                <div><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 gap-2 pl-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#promoCode" aria-controls="promoCode"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-ticket-percent h-4 w-4">
                      <path d="M2 9a3 3 0 1 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 1 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path>
                      <path d="M9 9h.01"></path>
                      <path d="m15 9-6 6"></path>
                      <path d="M15 15h.01"></path>
                    </svg><span>Pakai Promo Yang Tersedia</span></button></div>
              </div>
            </div>
          </section>
        </div>
        <div class="col-span-3 lg:col-span-1">
  <div class="sticky top-[118px] flex flex-col gap-4 md:gap-8">
    <div class="flex w-full flex-col gap-4">

      <div class="hidden lg:block rounded-xl bg-card/50 shadow-2xl">
        <div class="flex items-center overflow-hidden rounded-t-xl bg-card">
          <div class="flex h-10 w-10 items-center justify-center bg-primary font-semibold text-primary-foreground">
            ℹ
          </div>
          <h2 class="px-4 py-2 text-sm font-semibold text-card-foreground">
            Deskripsi <?= $games["nama"] ?>
          </h2>
        </div>
        <div class="p-4 text-xs leading-relaxed text-card-foreground desc-game">
          <?= $games["informasi"] ?>
        </div>
      </div>

      <div class="hidden flex-col items-start justify-center gap-1 rounded-xl bg-card/50 p-4 text-card-foreground shadow-2xl lg:flex">
        <div class="text-sm font-semibold tracking-wide">Ulasan dan rating</div>
        <div class="flex items-baseline gap-4">
          <div class="text-[40px] font-bold leading-none xl:text-[50px]"><?= $averageRating ?></div>
          <div>
            <div class="flex fill-muted-foreground text-muted-foreground/50">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="siz-10 xl:size-11 text-warning">
                  <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z" clip-rule="evenodd"></path>
                </svg>
              <?php endfor; ?>
            </div>
            <div class="ml-1.5 mt-1 flex items-center text-sm font-semibold">
              Berdasarkan total <?= $totalReview ?> rating
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
              <button class="inline-flex items-center justify-start gap-4 rounded-xl bg-card/50 p-4 text-card-foreground shadow-2xl w-full" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSupport" aria-controls="offcanvasSupport"><svg width="32" height="32" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M5.67151 19.7552C6.19123 20.657 7.34509 20.9653 8.24587 20.4446C9.14569 19.9239 9.45403 18.773 8.93431 17.8722L7.35188 15.1301C6.83216 14.2293 5.68121 13.92 4.77946 14.4397L4.55838 14.5667C3.99309 14.8935 3.70802 15.5645 3.90097 16.188C4.24422 17.2991 4.83278 18.4947 5.67151 19.7552Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M19.3415 19.7552C18.8217 20.657 17.6679 20.9653 16.7671 20.4446C15.8673 19.9239 15.559 18.773 16.0787 17.8722L17.6611 15.1301C18.1808 14.2293 19.3318 13.92 20.2335 14.4397L20.4546 14.5667C21.0199 14.8935 21.305 15.5645 21.112 16.188C20.7688 17.2991 20.1802 18.4947 19.3415 19.7552Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M6.10793 7.83938C5.62506 7.3565 5.595 6.56917 6.0643 6.07272C6.1186 6.01551 6.17387 5.9583 6.23107 5.90109C9.69555 2.43661 15.3116 2.43661 18.7761 5.90109C18.8323 5.95733 18.8866 6.01357 18.9409 6.07078C19.4112 6.5682 19.3812 7.35747 18.8973 7.84132C18.3844 8.35425 17.5612 8.3271 17.0589 7.8035C17.0288 7.77247 16.9988 7.74145 16.9678 7.71042C14.502 5.23496 10.5062 5.23496 8.0307 7.71042C8.00064 7.74048 7.97156 7.77053 7.9415 7.80156C7.4402 8.32322 6.61989 8.35134 6.10793 7.83938Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path opacity="0.4" d="M19.1426 7.48242C20.6096 9.08425 21.5007 11.2077 21.5007 13.5474C21.5007 14.3939 21.3834 15.2133 21.1584 15.987" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path opacity="0.4" d="M3.88688 16.1218C3.62605 15.3112 3.5 14.4385 3.5 13.5474C3.5 11.2077 4.39109 9.08425 5.85813 7.48242" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <div class="flex flex-col items-start justify-center">
                  <div class="text-sm font-bold">Butuh Bantuan?</div>
                  <div class="text-sm font-medium">Kamu bisa hubungi admin disini.</div>
                </div>
              </button>
              <div class="hidden space-y-4 lg:block">
                <div class="rounded-lg border border-dashed bg-secondary text-sm text-secondary-foreground">
                  <div class="flex h-[98px] items-center justify-center text-center" id="noProduct2">Belum ada item produk yang dipilih.</div>
                  <div class="flex w-full flex-col gap-2 p-4 hidden" id="yesProduct2">
                    <div class="flex items-center gap-4 pb-2">
                      <?php if ($games["kategori"] !== "Akun Game"): ?>
                      <div class="aspect-square h-16">
                        <img alt="<?= $games["nama"] ?>" loading="lazy" width="300" height="300" decoding="async" data-nimg="1" class="aspect-square h-16 rounded-sm object-cover" sizes="100vw" src="<?= $gameImageUrl ?>" style="color: transparent;">
                      </div>
                      <?php endif; ?>
                      <div>
                        <div class="font-semibold"><?= $games["nama"] ?></div>
                        <div class="mt-1" id="selectedProductNama2"></div>
                      </div>
                    </div>
                    <div class="flex items-center justify-between gap-2 hidden" id="MPayment2">
                      <div class="text-xs font-medium">Metode Pembayaran</div>
                      <div class="text-xs/6" id="pembayaran-02"></div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                      <div class="text-sm font-medium">Harga</div>
                      <div class="text-sm/6" id="harga-02">
                      </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                      <div class="text-xs font-medium">Jumlah Pembelian</div>
                      <div class="text-xs/6" id="orderQuantitySummary2">1</div>
                    </div>
                    <div class="flex items-center justify-between gap-2 hidden" id="dataPotongan2">
                      <div class="text-xs font-medium">Diskon</div>
                      <div class="flex items-center gap-2 text-xs/6"><span id="kodePromo2"></span><span class="text-success" id="potongan2"></span></div>
                    </div>
                    <div data-orientation="horizontal" role="none" class="shrink-0 bg-border h-[1px] w-full my-1"></div>
                    <div class="flex items-center justify-between gap-2">
                      <div class="text-lg font-bold">Total Pembayaran</div>
                      <div class="text-lg/6 font-semibold text-primary">
                        <number-flow-react id="selectedProductHarga2"></number-flow-react>
                      </div>
                    </div>
                  </div>
                </div><button onclick="placeOrder1()" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 w-full gap-2" id="checkoutData01"><svg width="24" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M16.5209 6.87109H8.47891C5.67599 6.87109 3.91895 8.8558 3.91895 11.6636V16.206C3.91895 19.0148 5.66724 20.9985 8.47891 20.9985H16.5199C19.3316 20.9985 21.0818 19.0148 21.0818 16.206V11.6636C21.0818 8.8558 19.3316 6.87109 16.5209 6.87109Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path opacity="0.4" d="M9.38477 11.1445C9.45871 11.8684 9.79338 12.5173 10.275 13.0096C10.8509 13.5748 11.639 13.928 12.5019 13.928C14.116 13.928 15.443 12.7119 15.6191 11.1445" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path opacity="0.4" d="M16.3702 6.87115C16.3702 4.7337 14.6375 3 12.4991 3C10.3616 3 8.62891 4.7337 8.62891 6.87115" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg><span>Pesan Sekarang!</span></button>
              </div>
            </div>
          </div>
        </div>
        <div class="fixed inset-x-0 z-10 bottom-0 block w-full space-y-4 rounded-t-md bg-secondary p-4 lg:hidden" id="selengkapnya">
          <div class="rounded-lg border border-dashed bg-secondary text-sm text-secondary-foreground">
            <div class="flex h-[4em] items-center justify-center text-center text-xs" id="noProduct1">Belum ada item produk yang dipilih.</div>
            <div data-orientation="vertical" class="hidden" id="yesProduct1">
              <div data-state="closed" data-orientation="vertical" class="flex w-full flex-col gap-2 px-3 py-2">
                <button class="flex flex-1 items-center justify-between font-medium transition-all [&amp;[data-state=open]>svg]:rotate-180 py-0 w-full" onclick="detailsOrder()">
                  <div class="flex items-center gap-4">
                    <?php if ($games["kategori"] !== "Akun Game"): ?>
                    <div class="aspect-square h-10"><img alt="<?= $games["nama"] ?>" loading="lazy" width="300" height="300" decoding="async" data-nimg="1" class="aspect-square h-10 rounded-sm object-cover" sizes="100vw" src="<?= $gameImageUrl ?>" style="color: transparent;"></div>
                    <?php endif; ?>
                    <div class="flex flex-col items-start justify-center">
                      <div class="text-xs font-semibold"><?= $games["nama"] ?></div>
                      <div class="mt-1 text-xs" id="selectedProductNama1"></div>
                    </div>
                  </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down h-4 w-4 shrink-0 transition-transform duration-200" id="chevron">
                    <path d="m6 9 6 6 6-6"></path>
                  </svg>
                </button>
                <div class="overflow-hidden text-sm transition-all data-[state=closed]:animate-accordion-up data-[state=open]:animate-accordion-down hidden" style="--radix-accordion-content-height: var(--radix-collapsible-content-height); --radix-accordion-content-width: var(--radix-collapsible-content-width); --radix-collapsible-content-height: 122.96178436279297px; --radix-collapsible-content-width: 493.3121032714844px;" id="details01">
                  <div class="pt-0 pb-0">
                    <div class="flex items-center justify-between gap-2 hidden" id="MPayment1">
                      <div class="text-xs font-medium">Metode Pembayaran</div>
                      <div class="text-xs/6" id="pembayaran-01"></div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                      <div class="text-xs font-medium">Harga</div>
                      <div class="text-sm/6" id="harga-01">
                      </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                      <div class="text-xs font-medium">Jumlah Pembelian</div>
                      <div class="text-xs/6" id="orderQuantitySummary1">1</div>
                    </div>
                    <div class="flex items-center justify-between gap-2 hidden" id="dataPotongan1">
                      <div class="text-xs font-medium">Diskon</div>
                      <div class="flex items-center gap-2 text-xs/6"><span id="kodePromo1"></span><span class="text-success" id="potongan1"></span></div>
                    </div>
                    <div data-orientation="horizontal" role="none" class="shrink-0 bg-border h-[1px] w-full my-1"></div>
                    <div class="flex items-center justify-between gap-2">
                      <div class="text-sm font-bold">Total Pembayaran</div>
                      <div class="text-sm/6 font-semibold text-primary">
                        <number-flow-react id="selectedProductHarga1"></number-flow-react>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div><button onclick="placeOrder1()" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 w-full gap-2" id="checkoutData02"><svg width="24" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M16.5209 6.87109H8.47891C5.67599 6.87109 3.91895 8.8558 3.91895 11.6636V16.206C3.91895 19.0148 5.66724 20.9985 8.47891 20.9985H16.5199C19.3316 20.9985 21.0818 19.0148 21.0818 16.206V11.6636C21.0818 8.8558 19.3316 6.87109 16.5209 6.87109Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path opacity="0.4" d="M9.38477 11.1445C9.45871 11.8684 9.79338 12.5173 10.275 13.0096C10.8509 13.5748 11.639 13.928 12.5019 13.928C14.116 13.928 15.443 12.7119 15.6191 11.1445" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path opacity="0.4" d="M16.3702 6.87115C16.3702 4.7337 14.6375 3 12.4991 3C10.3616 3 8.62891 4.7337 8.62891 6.87115" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg><span>Pesan Sekarang!</span></button>
        </div>
      </div>
    </div>
    <div class="tab-content mt-0 lg:block" id="keterangan">
      <div class="container mt-4 lg:mt-8">
        <section class="relative scroll-mt-20 rounded-xl bg-card/50 shadow-2xl md:scroll-mt-[7.5rem]" id="Deskripsi Blood Strike">
          <div class="flex items-center overflow-hidden rounded-t-xl bg-card">
            <div class="flex h-10 w-10 items-center justify-center bg-primary font-semibold text-primary-foreground"></div>
            <h2 class="px-4 py-2 text-sm/6 font-semibold text-card-foreground">Deskripsi <?= $games[
              "nama"
            ] ?></h2>
          </div>
          <div class="overflow-hidden p-4">
            <div class="text-sm">
              <?= $games["informasi"] ?>
            </div>
          </div>
        </section>
      </div>
      <div class="container col-span-3 mt-4 block px-4 lg:hidden">
        <div>
          <section class="relative scroll-mt-20 rounded-xl bg-card/50 shadow-2xl md:scroll-mt-[7.5rem]" id="Ulasan">
            <div class="flex items-center overflow-hidden rounded-t-xl bg-card">
              <div class="flex h-10 w-10 items-center justify-center bg-primary font-semibold text-primary-foreground"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-star h-4 w-4">
                  <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                </svg></div>
              <h2 class="px-4 py-2 text-sm/6 font-semibold text-card-foreground">Ulasan</h2>
            </div>
            <div class="p-4">
              <div class="pb-4">
                <div class="mb-6 flex flex-col items-center justify-center">
                  <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-10 w-10 flex-shrink-0 text-yellow-400">
                      <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z" clip-rule="evenodd"></path>
                    </svg>
                    <div><span class="text-5xl font-semibold text-card-foreground"><?= $averageRating ?></span><sub class="text-lg font-semibold text-card-foreground">/ 5.0</sub></div>
                  </div>
                  <p class="pt-2 text-center text-sm text-card-foreground">Pelanggan merasa puas dengan produk ini. <br> Dari <span class="font-semibold"><?= $totalReview ?></span> ulasan.</p>
                </div>
                <div>
                  <h3 class="sr-only">Review data</h3>
                  <dl class="space-y-3 text-card-foreground">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                      <div class="flex items-center text-sm">
                        <dt class="flex flex-1 items-center pl-1">
                          <p class="text-text-color w-3 font-medium"><?= $i ?><span class="sr-only"> star reviews</span></p>
                          <div aria-hidden="true" class="ml-1 flex flex-1 items-center"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="text-yellow-400 h-5 w-5 flex-shrink-0">
                              <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z" clip-rule="evenodd"></path>
                            </svg>
                            <div class="relative ml-3 flex-1">
                              <div class="h-3 rounded-[4px] border border-gray-200 bg-gray-100"></div>
                              <?php if (!empty($ratingCount[$i])): ?>
                                <div class="absolute inset-y-0 rounded-[4px] border border-yellow-400 bg-yellow-400" style="width: <?= $styleWidth > 0 ? round(($ratingCount[$i] / $styleWidth) * 100,1) : 0 ?>%;"></div>
                              <?php endif; ?>
                            </div>
                          </div>
                        </dt>
                        <dd class="text-text-color ml-3 w-[3.75rem] text-right text-sm tabular-nums"><?= number_format($ratingCount[$i],0,",",".") ?><span class="sr-only"> reviews</span></dd>
                      </div>
                    <?php endfor; ?>
                  </dl>
                </div>
                <div class="mt-6">
                  <p class="text-sm/6 text-card-foreground">Apakah kamu menyukai produk ini? Beri tahu kami dan calon pembeli lainnya tentang pengalamanmu.</p>
                </div>
              </div>
              <div class="flex flex-col gap-y-4 divide-y divide-card-foreground/25 border-t border-card-foreground/25">
                <?php if (!empty($reviews)): ?>
                  <?php foreach (array_slice($reviews, 0, 5) as $review): ?>
                    <div class="pt-4 text-card-foreground">
                      <div class="flex items-center">
                        <div class="w-full">
                          <div class="flex items-start justify-between">
                            <div>
                              <h4 class="mt-0.5 text-xs font-bold text-foreground"><?= esc($review["username"] ? substr($review["username"], 0, 3) : substr(preg_replace("/^08/","628",$review["whatsapp"]),0,3)) . str_repeat("*",strlen($review["username"] ?:preg_replace("/^08/","628", $review["whatsapp"])) - 3) ?></h4>
                            </div>
                            <div class="flex items-center">
                              <?php for (
                                $i = 1;
                                $i <= (int) $review["rating"];
                                $i++
                              ): ?>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="text-yellow-400 h-4 w-4 flex-shrink-0">
                                  <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z" clip-rule="evenodd"></path>
                                </svg>
                              <?php endfor; ?>
                            </div>
                          </div>
                          <p class="sr-only"><?= $review["rating"] ?> dari 5 bintang</p>
                        </div>
                      </div>
                      <div class="flex w-full justify-between pt-1 text-xxs"><span><?= esc($review["produk"] ?? "-") ?></span><span><?= date("d-m-Y H:i:s",strtotime($review["created_at"])) ?></span></div>
                      <div class="mt-1 space-y-6 text-xs italic text-foreground">“<?= esc($review["note"]) ?>”</div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="mt-4 flex w-full items-center justify-center "><div class="flex w-full items-center gap-1.5 rounded-lg border-primary bg-primary/20 px-2 py-1.5 text-xxs italic md:text-[11px]"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info size-3"><circle cx="12" cy="12" r="10"></circle><path d="M12 16v-4"></path><path d="M12 8h.01"></path></svg>Belum ada ulasan untuk game ini.</div></div>
                <?php endif; ?>
              </div>
              <div class="flex justify-end pt-4"><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 bg-secondary/50 pr-3 text-secondary-foreground flex items-center gap-2" type="button" href="<?= base_url("id-id/reviews") ?>" style="outline: none;"><span>Lihat semua ulasan</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-4 w-4">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                  </svg></a></div>
            </div>
          </section>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($games["panduan"]) && $games["panduan"] !== "-"): ?>
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="panduanID" aria-labelledby="panduanID">
  <div class="offcanvas-body small">
    <div class="fixed inset-0 z-10 overflow-y-auto">
      <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="text-text-color relative transform space-y-4 overflow-hidden rounded-lg border bg-popover px-4 py-4 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg opacity-100 translate-y-0 sm:scale-100">
          <h2>Panduan</h2>
          <div class="flex items-center gap-2 rounded-md bg-card px-4 py-2.5 text-xs/6 text-card-foreground">
            <div class="[&amp;&gt;img]:max-w-full">
              <p><em><?= $games["panduan"] ?></em></p>
            </div>
          </div>
          <div class="flex justify-center gap-2"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 w-40" type="button" tabindex="0" data-bs-dismiss="offcanvas" aria-label="Close">Ok</button></div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasSupport" aria-labelledby="offcanvasSupport">
  <div class="offcanvas-body small">
    <div class="relative z-50 font-sans">
      <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
          <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-md opacity-100 translate-y-0 sm:scale-100">
            <h2 class="pb-2 pt-4 text-center text-sm font-semibold leading-6 text-foreground">Customer Support</h2>
            <div class="flex w-full flex-col gap-2 px-4 pb-4 pt-2"><a href="https://api.whatsapp.com/send?phone=<?= $web["whatsapp_cs"] ?>" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 px-4 py-2" type="button" target="_blank" rel="noopener noreferrer" tabindex="0" style="outline: none;"><img alt="" loading="lazy" width="32" height="32" decoding="async" data-nimg="1" class="aspect-square w-5" src="https://www.bangjeff.com/_next/image?url=https%3A%2F%2Fcdn.bangjeff.com%2Fd78f0b14-86e5-42b4-b382-3aa845b25eb7.webp&w=64&q=75" style="color: transparent;"><span class="pl-2">Whatsapp</span></a><a href="https://t.me/<?= $web["telegram"] ?>" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 px-4 py-2" type="button" target="_blank" rel="noopener noreferrer" style="outline: none;"><img alt="" loading="lazy" width="32" height="32" decoding="async" data-nimg="1" class="aspect-square w-5" src="https://www.bangjeff.com/_next/image?url=https%3A%2F%2Fcdn.bangjeff.com%2Ff233c760-d50d-40f6-a425-800559888c18.webp&w=64&q=75" style="color: transparent;"><span class="pl-2">Telegram</span></a><a href="<?= base_url("id-id/contact-us") ?>" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 px-4 py-2" type="button" target="_blank" rel="noopener noreferrer" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-external-link mr-2 size-4">
                  <path d="M15 3h6v6"></path>
                  <path d="M10 14 21 3"></path>
                  <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                </svg><span>Form Hubungi Kami</span></a></div>
            <div class="flex w-full justify-end px-4 pb-4"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-destructive text-destructive-foreground hover:bg-destructive/90 h-9 px-4 py-2" type="button" data-bs-dismiss="offcanvas" aria-label="Close">Tutup</button></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasOrder" aria-labelledby="offcanvasOrder">
  <div class="offcanvas-body small">
    <div id="offcanvasBodyOrder"></div>
  </div>
</div>
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="error-of-success" aria-labelledby="error-of-success">
  <div class="offcanvas-body small">
    <div class="relative z-50 font-sans">
      <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
          <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-md opacity-100 translate-y-0 sm:scale-100">
            <div class="flex w-full flex-col gap-4 px-4 pb-4">
              <div class="-mb-20 -mt-14 flex justify-center">
                <div style="width: 240px; height: 240px;" id="svgDiskon"></div>
              </div>
              <div class="text-center text-sm/6 font-medium" id="diskonTitle"></div>
              <div class="text-center text-sm/6 font-medium" id="diskonMessage"></div><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 w-full" type="button" data-bs-dismiss="offcanvas" aria-label="Close">Ok</button>
              <div class="text-center text-sm/6">Butuh Bantuan? <a class="font-semibold text-primary" href="<?= base_url(
                "id-id/contact-us"
              ) ?>" style="outline: none;">Hubungi Kami</a></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasOutOfStock" aria-labelledby="offcanvasOutOfStock">
  <div class="offcanvas-body small">
    <div class="fixed inset-0 z-10 overflow-y-auto">
      <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-md opacity-100 translate-y-0 sm:scale-100">
          <div class="flex flex-col items-center gap-3 px-4 py-5 text-center text-foreground">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-destructive/15 text-destructive">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-6 w-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
              </svg>
            </div>
            <div class="text-base font-semibold">Stok Habis</div>
            <p class="text-sm text-muted-foreground">Layanan akun yang Anda pilih sedang habis. Silakan pilih layanan lain atau tunggu admin melakukan restock.</p>
            <button class="inline-flex w-full items-center justify-center whitespace-nowrap rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow-sm hover:bg-primary/90" type="button" data-bs-dismiss="offcanvas" aria-label="Tutup">
              Oke
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="promoCode" aria-labelledby="promoCode">
  <div class="offcanvas-body small">
    <div class="relative z-50 font-sans">
      <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
          <div class="relative w-full transform overflow-hidden rounded-2xl border border-border/25 bg-secondary text-left shadow-xl transition-all sm:my-8 sm:max-w-md opacity-100 translate-y-0 sm:scale-100">
            <div class="absolute right-0 top-0 z-40 block pr-4 pt-4"><button type="button" class="rounded-md bg-background text-foreground hover:text-foreground/75 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background" tabindex="0" data-bs-dismiss="offcanvas" aria-label="Close"><span class="sr-only">Close</span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-6 w-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg></button></div>
            <h2 class="pb-2 pt-4 text-center text-sm font-semibold leading-6 text-foreground">Promo yang tersedia</h2>
            <div class="px-4 pb-4">
              <label class="sr-only">Kode Promo</label>
              <div class="mt-2 grid grid-cols-1 gap-4" role="none">
                <?php if (!empty($voucher)): ?>
                  <?php foreach ($voucher as $vouchers): ?>
                    <?php
                    $isDisabled =
                      $vouchers["stok"] <= 0 ||
                      strtotime($vouchers["kadaluarsa"]) < time() ||
                      $vouchers["status"] != "aktif";
                    $buttonClass =
                      "voucher-btn border-murky-300 bg-muted relative flex cursor-pointer rounded-lg border p-4 shadow-sm focus:outline-none";
                    if ($isDisabled) {
                      $buttonClass .= " opacity-50 !border-transparent";
                    }
                    ?>
                    <button class="<?= $buttonClass ?>" data-kode="<?= $vouchers[
  "kode"
] ?>" onclick="pilihVoucher(this)" <?= $isDisabled ? "disabled" : "" ?>>
                      <span class="flex flex-1">
                        <span class="flex flex-col">
                          <span class="block flex text-sm font-semibold text-primary">Diskon hingga <?= rtrim(
                            rtrim($vouchers["persen_diskon"], "0"),
                            "."
                          ) ?>%</span>
                          <div class="pt-2">
                            <span class="mt-1 flex items-center gap-x-2 text-xs text-foreground">
                              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-4 w-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                              </svg>
                              <span>Promo berlaku hingga <?= date(
                                "d/m/Y",
                                strtotime($vouchers["kadaluarsa"])
                              ) ?></span>
                            </span>
                            <span class="mt-1 flex items-center gap-x-2 text-xs text-foreground">
                              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-4 w-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"></path>
                              </svg>
                              <span>Minimum pembelian Rp. <?= number_format(
                                $vouchers["min_pembelian"],
                                0,
                                ",",
                                "."
                              ) ?></span>
                            </span>
                            <span class="mt-1 flex items-center gap-x-2 text-xs text-foreground">
                              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-4 w-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"></path>
                              </svg>
                              <span>Batas penggunaan <?= $vouchers[
                                "min_per_id"
                              ] ?> kali untuk setiap akun.</span>
                            </span>
                            <?php if ($vouchers["brand_tersedia"]): ?>
                              <span class="mt-1 flex items-start gap-x-2 text-xs text-foreground" id="headlessui-description-:rq5:">
                                <div><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-4 w-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"></path>
                                  </svg></div><span>Promo ini hanya berlaku untuk produk <?= $vouchers[
                                    "brand_tersedia"
                                  ] ?></span>
                              </span>
                            <?php endif; ?>
                          </div>
                          <span class="mt-3 flex text-xs font-medium text-primary">Kode Promo: <span class="font-semibold"><?= $vouchers[
                            "kode"
                          ] ?></span></span>
                        </span>
                      </span>
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="voucher-icon invisible h-5 w-5 text-success">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                      </svg>
                      <span class="voucher-border border-2 border-transparent pointer-events-none absolute -inset-px rounded-lg" aria-hidden="true"></span>
                      <?php
                      $isExpired = strtotime($vouchers["kadaluarsa"]) < time();
                      $isHabis = $vouchers["status"] === "habis";
                      $isActive = $vouchers["status"] === "aktif";
                      if ($isExpired) {
                        $statusText = "Kadaluarsa";
                        $statusClass = "bg-destructive";
                      } elseif ($isHabis) {
                        $statusText = "Habis";
                        $statusClass = "bg-destructive";
                      } elseif ($isActive) {
                        $statusText = "Tersedia";
                        $statusClass = "bg-success";
                      } else {
                        $statusText = "Tidak Tersedia";
                        $statusClass = "bg-destructive";
                      }
                      ?>
                      <span class="absolute bottom-2 right-2 rounded-md px-2 py-1 text-xs font-medium text-foreground <?= $statusClass ?>"><?= $statusText ?></span>
                    </button>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="flex flex-col items-center justify-center rounded-md border border-dashed border-border/50 py-8" role="none"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-ticket-x size-5" role="none">
                      <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" role="none"></path>
                      <path d="m9.5 14.5 5-5" role="none"></path>
                      <path d="m9.5 9.5 5 5" role="none"></path>
                    </svg>
                    <p class="pt-2 text-center text-sm/6 font-semibold" role="none">No promo available!</p>
                    <p class="text-center text-sm/6 font-semibold" role="none">Please check back later!</p>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="loading" style="position: fixed; top: 0; left: 0; width:  100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; display: none; justify-content: center; align-items: center;">
  <div style="width: 50px; height: 50px; border: 5px solid #ffffff; border-top: 5px solid transparent; border-radius: 50%; animation: spin 1s linear infinite;"></div>
</div>

<?php if ($pvcParam): ?>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const btn = document.getElementById("productBtn<?= $pvcParam ?>");
      if (btn && !btn.disabled) {
        btn.click();
      }
    });
  </script>
<?php endif; ?>


<script>
let isSubmittingOrder = false;

  document.querySelectorAll('.produk-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.produk-btn').forEach(b => b.classList.remove('selected'));
      this.classList.add('selected');
    });
  });

  function openPaymentDrawer(elem) {
    var $this = $(elem);

    if ($('.produk-btn.selected').length === 0) {
      showToastrJquery('error', "Silahkan pilih nominal terlebih dahulu.");
      $('html, body').animate({
        scrollTop: $('#dataNominal').offset().top - 300
      }, 400);
      return;
    }

    $('.payment-drawwer').not(this).each(function() {
      var $parents = $(this);

      $parents.find('.button-action-payment').slideUp(function() {
        $parents.removeClass('active');
      });

      $parents.find('.short-payment-support-info').slideDown();
      $parents.find('.short-payment-support-info svg')
        .removeClass('rotate-180')
        .addClass('bi-chevron-down');
    });

    var $parents = $this.parents('.child-box');

    if (!$parents.find('.button-action-payment').is(":hidden")) {
      $parents.find('.button-action-payment').slideUp(function() {
        $parents.removeClass('active');
      });

      $parents.find('.short-payment-support-info').slideDown();
      $parents.find('.short-payment-support-info-head .rotate-180')
        .removeClass('rotate-180')
        .addClass('bi-chevron-down');
    } else {
      $parents.find('.button-action-payment').slideDown(function() {
        $parents.addClass('active');
      });

      $parents.find('.short-payment-support-info').slideUp();
      $parents.find('.short-payment-support-info-head .bi-chevron-down')
        .addClass('rotate-180')
        .removeClass('bi-chevron-down');

      $('html, body').animate({
        scrollTop: $('#openPaymentDrawer').offset().top - 500
      }, 400);
    }
  }

  function openTab(evt, tabId) {
    var tabContent = document.querySelectorAll('.tab-content');
    tabContent.forEach(el => el.classList.remove('active'));

    var tabButtons = document.querySelectorAll('.tab');
    tabButtons.forEach(btn => {
      btn.classList.remove('active');
      btn.classList.remove('bg-primary');
    });

    document.getElementById(tabId).classList.add('active');

    evt.currentTarget.classList.add('active');
    evt.currentTarget.classList.add('bg-primary');

    if (window.matchMedia("(min-width: 992px)").matches) {
      document.getElementById("keterangan").classList.add("active");
    }
  }

  var selectedProductCode = "";
  var selectedProductUnitPrice = 0;
  var selectedOrderQuantity = 1;
  var selectedMetodeCode = "";
  var selectedMetodeName = "";
  var selectedPayment = "";
  var ketentuan = "<?= base_url("id-id/terms-and-condition") ?>";
  const isAkunGameCategory = <?= json_encode($games["kategori"] === "Akun Game") ?>;
  const hasOrderQuantity = <?= json_encode($hasOrderQuantity) ?>;
  
    let scrollAfterClose = false;
    let scrollAfterCloseTargetId = 'dataMetode';
    
    document.addEventListener('hidden.bs.offcanvas', function () {
        if (scrollAfterClose) {
            const scrollTarget = document.getElementById(scrollAfterCloseTargetId);
            if (scrollTarget) {
                scrollTarget.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            scrollAfterClose = false;
            scrollAfterCloseTargetId = 'dataMetode';
        }
        document.getElementById('selengkapnya').classList.add('z-10');
    });

  function getOrderQuantityInput() {
    return document.getElementById('orderQuantityInput');
  }

  function getSelectedProductReadyStock() {
    if (!selectedProductCode) {
      return 0;
    }

    const selectedBtn = document.getElementById('productBtn' + selectedProductCode);
    return Number(selectedBtn?.dataset.readyStock || 0);
  }

  function normalizeOrderQuantity(value) {
    let quantity = parseInt(value, 10);

    if (!Number.isFinite(quantity) || quantity < 1) {
      quantity = 1;
    }

    if (hasOrderQuantity) {
      const maxStock = getSelectedProductReadyStock();
      if (isAkunGameCategory && maxStock > 0) {
        quantity = Math.min(quantity, maxStock);
      }
    } else {
      quantity = 1;
    }

    return quantity;
  }

  function updateSelectedProductTotals() {
    const totalPrice = selectedProductUnitPrice * selectedOrderQuantity;
    const priceText = 'Rp ' + Number(totalPrice).toLocaleString();

    document.getElementById('harga-01').textContent = priceText;
    document.getElementById('harga-02').textContent = priceText;
    document.getElementById('selectedProductHarga1').textContent = priceText;
    document.getElementById('selectedProductHarga2').textContent = priceText;

    const quantitySummary1 = document.getElementById('orderQuantitySummary1');
    const quantitySummary2 = document.getElementById('orderQuantitySummary2');

    if (quantitySummary1) {
      quantitySummary1.textContent = selectedOrderQuantity;
    }

    if (quantitySummary2) {
      quantitySummary2.textContent = selectedOrderQuantity;
    }

    document.querySelectorAll('.selectedMetodeHarga').forEach(function(el) {
      el.textContent = priceText;
    });
  }

  function changeOrderQuantity(delta) {
    if (!hasOrderQuantity || !selectedProductCode) {
      return;
    }

    selectedOrderQuantity = normalizeOrderQuantity(selectedOrderQuantity + delta);

    const input = getOrderQuantityInput();
    if (input) {
      input.value = selectedOrderQuantity;
    }

    updateSelectedProductTotals();
  }

  document.addEventListener('DOMContentLoaded', function() {
    const input = getOrderQuantityInput();

    if (input) {
      input.addEventListener('input', function() {
        selectedOrderQuantity = normalizeOrderQuantity(this.value);
        this.value = selectedOrderQuantity;
        updateSelectedProductTotals();
      });
    }
  });

  function selectProduct(event, element) {
    const readyStock = Number(element.dataset.readyStock || 0);

    if (isAkunGameCategory && readyStock <= 0) {
      if (event) {
        event.preventDefault();
        event.stopPropagation();
      }
      const outOfStockElement = document.getElementById('offcanvasOutOfStock');
      if (outOfStockElement) {
        const outOfStock = bootstrap.Offcanvas.getOrCreateInstance(outOfStockElement);
        outOfStock.show();
      }
      return;
    }

    const kodeProduk = element.dataset.kode;
    const hargaJual = Number(element.dataset.harga || 0);
    const namaProduk = element.dataset.nama;

    document.querySelectorAll('[id^="productBtn"]').forEach(btn => {
      btn.classList.remove('bj-shadow', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-card');
      document.getElementById('yesProduct1').classList.remove('hidden');
      document.getElementById('noProduct1').classList.add('hidden');
      document.getElementById('yesProduct2').classList.remove('hidden');
      document.getElementById('noProduct2').classList.add('hidden');
    });

    document.querySelectorAll('[id^="selectedIndicator"]').forEach(indicator => {
      indicator.classList.add('hidden');
    });

    element.classList.add('bj-shadow', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-card');
    document.getElementById('selectedIndicator' + kodeProduk).classList.remove('hidden');

    selectedProductCode = kodeProduk;
    selectedProductUnitPrice = hargaJual;
    selectedOrderQuantity = 1;

    const quantityInput = getOrderQuantityInput();
    if (quantityInput) {
      quantityInput.disabled = false;
      if (isAkunGameCategory) {
        quantityInput.max = readyStock > 0 ? readyStock : 1;
      } else {
        quantityInput.removeAttribute('max');
      }
      quantityInput.value = selectedOrderQuantity;
    }

    document.getElementById('selectedProductNama1').textContent = namaProduk;
    document.getElementById('selectedProductNama2').textContent = namaProduk;
    updateSelectedProductTotals();

    <?php foreach ($metode as $m): ?>
      <?php if ($m["kategori"] == "qris"): ?>
        document.querySelectorAll('.qris-text').forEach(el => {
          el.classList.remove('text-destructive');
          el.classList.add('text-payment-card-foreground');
        });
        document.querySelectorAll('.metodeBtnCode').forEach(el => {
          el.classList.remove('opacity-50');
          el.disabled = false;
        });
      <?php endif; ?>
    <?php endforeach; ?>
    
    const hasDesc = element.dataset.hasdesc;
    
    if (hasDesc === '0') {
        const scrollTarget = document.getElementById(hasOrderQuantity ? 'dataQuantity' : 'dataMetode');
        if (scrollTarget) {
            scrollTarget.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }
    
    if (hasDesc === '1') {
        scrollAfterClose = true;
        scrollAfterCloseTargetId = hasOrderQuantity ? 'dataQuantity' : 'dataMetode';
        document.getElementById('selengkapnya').classList.remove('z-10');
    }
  }

  function handleMetodeSelection(element) {
    const kodeMetode = element.dataset.kode;
    const namaMetode = element.dataset.nama;
    const payMetode = element.dataset.pay;

    document.querySelectorAll('[id^="metodeBtn"]').forEach(btn => {
      btn.classList.remove('bj-shadow', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-card');
    });

    document.querySelectorAll('[id^="selectedMetodeIndicator"]').forEach(indicator => {
      indicator.classList.add('hidden');
    });

    element.classList.add('bj-shadow', 'ring-2', 'ring-primary', 'ring-offset-2', 'ring-offset-card');
    document.getElementById('selectedMetodeIndicator' + kodeMetode).classList.remove('hidden');

    document.getElementById('pembayaran-01').textContent = namaMetode;
    document.getElementById('pembayaran-02').textContent = namaMetode;

    document.getElementById('MPayment1').classList.remove('hidden');
    document.getElementById('MPayment2').classList.remove('hidden');
    selectedMetodeCode = kodeMetode;
    selectedMetodeName = namaMetode;
    selectedPayment = payMetode;
    
    const scrollTarget = document.getElementById('dataKontak');
    if (scrollTarget) {
      scrollTarget.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  }

  function pilihVoucher(button) {
    const kode = button.getAttribute('data-kode');

    const uid = document.getElementById("uid").value;
    const server = document.getElementById("server")?.value;
    const target = document.getElementById("target").value;
    const selectedProductCode = window.selectedProductCode;
    const selectedMetodeCode = window.selectedMetodeCode;
    const whatsappNumber = document.getElementById("whatsapp").value;
    const tipeTarget = "<?= $games['tipe_target']; ?>";
    const offcanvas = document.getElementById('promoCode');
    const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvas);

    // Fungsi bantu untuk close dan scroll setelah tertutup
    const closeAndScroll = (targetId, message) => {
      const handler = () => {
        showToastrJquery('error', message);
        document.getElementById(targetId).scrollIntoView({
          behavior: 'smooth'
        });
        offcanvas.removeEventListener('hidden.bs.offcanvas', handler); // Clean up
      };

      offcanvas.addEventListener('hidden.bs.offcanvas', handler);
      offcanvasInstance.hide();
    };

    if (!uid) {
      closeAndScroll('dataAkun', 'Silahkan masukkan data akun terlebih dahulu.');
      return;
    }

    if ((tipeTarget === 'Id-Server' || tipeTarget === 'joki') && !server) {
      closeAndScroll('dataAkun', 'Silahkan masukkan data akun terlebih dahulu.');
      return;
    }

    if (!selectedProductCode) {
      closeAndScroll('dataNominal', 'Silahkan pilih nominal terlebih dahulu.');
      return;
    }

    if (!selectedMetodeCode) {
      closeAndScroll('dataMetode', 'Silahkan pilih metode pembayaran terlebih dahulu.');
      return;
    }

    if (!whatsappNumber) {
      closeAndScroll('dataKontak', 'Silahkan masukkan nomor WhatsApp terlebih dahulu.');
      return;
    }

    // Jika valid, lanjut proses voucher
    document.getElementById('promo').value = kode;
    highlightVoucher(kode);
    validasiVoucher();

    offcanvasInstance.hide();
  }

  function cekInputVoucher(inputKode) {
    highlightVoucher(inputKode);
  }

  function removePromo() {
    const promoInput = document.getElementById('promo');
    const harga01 = document.getElementById('harga-01').innerText.replace('Rp ', '').replace(/,/g, '').replace(/\./g, '');
    const resultEl1 = document.getElementById('selectedProductHarga1');
    const resultEl2 = document.getElementById('selectedProductHarga2');
    const potongan = document.getElementById('potongan');
    const potongan1 = document.getElementById('potongan1');
    const potongan2 = document.getElementById('potongan2');
    const dataPotongan = document.getElementById('dataPotongan');
    const dataPotongan1 = document.getElementById('dataPotongan1');
    const dataPotongan2 = document.getElementById('dataPotongan2');
    const kodePromo1 = document.getElementById('kodePromo1');
    const kodePromo2 = document.getElementById('kodePromo2');

    promoInput.value = '';
    potongan.innerText = '';
    potongan1.innerText = '';
    potongan2.innerText = '';
    kodePromo1.innerText = '';
    kodePromo2.innerText = '';
    dataPotongan.classList.add('hidden');
    dataPotongan1.classList.add('hidden');
    dataPotongan2.classList.add('hidden');

    const formData = new FormData();
    formData.append('harga01', harga01);

    fetch("<?= base_url("id-id/promo/remove") ?>", {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(res => {
        if (res.status) {
          showToastrJquery('success', res.msg);
          if (res.harga01) {
            resultEl1.innerText = `Rp ${parseInt(res.harga01).toLocaleString('id-ID')}`;
            resultEl2.innerText = `Rp ${parseInt(res.harga01).toLocaleString('id-ID')}`;
          }
        }
      });

    unhighlightAllVoucher();
  }

  function unhighlightAllVoucher() {
    const buttons = document.querySelectorAll('.voucher-btn');

    buttons.forEach(btn => {
      const svg = btn.querySelector('.voucher-icon');
      btn.classList.remove('border-success');
      btn.classList.add('border-transparent');
      if (svg) svg.classList.add('invisible');
    });
  }

  function highlightVoucher(kode) {
    const buttons = document.querySelectorAll('.voucher-btn');

    buttons.forEach(btn => {
      const kodeBtn = btn.getAttribute('data-kode');
      const svg = btn.querySelector('.voucher-icon');
      const borderSpan = btn.querySelector('span.voucher-border');

      if (kodeBtn.toLowerCase() === kode.toLowerCase()) {
        btn.classList.remove('border-transparent');
        btn.classList.add('border-success');
        svg.classList.remove('invisible');
      } else {
        btn.classList.remove('border-success');
        btn.classList.add('border-transparent');
        svg.classList.add('invisible');
      }
    });
  }

  var hargaReal = "";

  function validasiVoucher() {
    const promo = document.getElementById('promo').value;
    const userId = document.getElementById('uid').value;
    const hargaText = document.getElementById('harga-01').innerText;

    var uid = document.getElementById("uid").value;
    var server = document.getElementById("server").value;
    var target = document.getElementById("target").value;
    var selectedProductPrice = document.getElementById('selectedProductHarga1').innerText.replace('Rp ', '').replace(/,/g, '').replace(/\./g, '');
    var selectedProductName = document.getElementById('selectedProductNama1').innerText;
    var whatsappNumber = document.getElementById("whatsapp").value;

    const tipeTarget = "<?= $games['tipe_target']; ?>";

    if (!uid) {
      showToastrJquery('error', 'Silahkan masukan data akun terlebih dahulu.');
      document.getElementById('dataAkun').scrollIntoView({
        behavior: 'smooth'
      });
      return;
    }

    if ((tipeTarget === 'Id-Server' || tipeTarget === 'joki') && !server) {
      showToastrJquery('error', 'Silahkan masukan data akun terlebih dahulu.');
      document.getElementById('dataAkun').scrollIntoView({
        behavior: 'smooth'
      });
      return;
    }

    if (!selectedProductCode) {
      showToastrJquery('error', 'Silahkan pilih nominal terlebih dahulu.');
      document.getElementById('dataNominal').scrollIntoView({
        behavior: 'smooth'
      });
      return;
    }

    if (!selectedMetodeCode) {
      showToastrJquery('error', 'Silahkan pilih pembayaran terlebih dahulu.');
      document.getElementById('dataMetode').scrollIntoView({
        behavior: 'smooth'
      });
      return;
    }

    if (!whatsappNumber) {
      showToastrJquery('error', 'Silahkan masukan no. whatsapp terlebih dahulu.');
      document.getElementById('dataKontak').scrollIntoView({
        behavior: 'smooth'
      });
      return;
    }

    if (tipeTarget === 'joki') {
      const emailJoki = document.getElementById("email_joki").value;
      const passwordJoki = document.getElementById("password_joki").value;
      const loginJoki = document.getElementById("login_joki").value;
      const requestJoki = document.getElementById("request_joki").value;

      if (!emailJoki || !passwordJoki || !loginJoki || !requestJoki) {
        showToastrJquery('error', 'Silahkan masukan data akun terlebih dahulu.');
        document.getElementById('dataAkun').scrollIntoView({
          behavior: 'smooth'
        });
        return;
      }
    }

    // Clean up harga value
    const harga = hargaText.replace('Rp', '').replace(/\./g, '').replace(/,/g, '').trim();

    const formData = new FormData();
    formData.append("kode", promo);
    formData.append("id_game", userId);
    formData.append("nominal", harga);
    formData.append("kode_produk", selectedProductCode);

    const promoButton = document.getElementById('buttonPromo');
    promoButton.innerHTML = '<div class="spinner-border" role="status"></div>';
    promoButton.classList.add('loadingDiskon');

    fetch('<?= base_url("id-id/promo/validasi") ?>', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(res => {
        const resultEl1 = document.getElementById('selectedProductHarga1');
        const resultEl2 = document.getElementById('selectedProductHarga2');
        const potongan = document.getElementById('potongan');
        const potongan1 = document.getElementById('potongan1');
        const potongan2 = document.getElementById('potongan2');
        const dataPotongan = document.getElementById('dataPotongan');
        const dataPotongan1 = document.getElementById('dataPotongan1');
        const dataPotongan2 = document.getElementById('dataPotongan2');
        const kodePromo1 = document.getElementById('kodePromo1');
        const kodePromo2 = document.getElementById('kodePromo2');

        promoButton.innerHTML = 'Gunakan';
        promoButton.classList.remove('loadingDiskon');

        if (res.status) {
          const hargaAkhir = Math.round(res.harga_akhir);
          const nilaiPotongan = Math.round(res.potongan);

          resultEl1.innerText = `Rp ${hargaAkhir.toLocaleString('id-ID')}`;
          resultEl2.innerText = `Rp ${hargaAkhir.toLocaleString('id-ID')}`;
          potongan.innerText = `Diskon: Rp ${nilaiPotongan.toLocaleString('id-ID')}`;
          potongan1.innerText = `-Rp ${nilaiPotongan.toLocaleString('id-ID')}`;
          potongan2.innerText = `-Rp ${nilaiPotongan.toLocaleString('id-ID')}`;
          kodePromo1.innerText = `(${res.kode})`;
          kodePromo2.innerText = `(${res.kode})`;

          dataPotongan.classList.remove('hidden');
          dataPotongan1.classList.remove('hidden');
          dataPotongan2.classList.remove('hidden');

          hargaReal = hargaAkhir;

          handleDiskonResult(res.status, res.msg, res.animateGif, 0);
        } else {
          potongan.innerText = '';
          potongan2.innerText = '';
          kodePromo1.innerText = '';
          kodePromo2.innerText = '';

          dataPotongan.classList.add('hidden');
          dataPotongan2.classList.add('hidden');

          handleDiskonResult(res.status, res.msg, res.animateGif, 0);
        }
      })
      .catch(err => {
        console.error('Error:', err);
        promoButton.innerHTML = 'Gunakan';
        promoButton.classList.remove('loadingDiskon');

        showToastrJquery('error', 'Kesalahan jaringan saat memvalidasi voucher.');
      });
  }

  function detailsOrder() {
    const details01 = document.getElementById('details01');
    const chevron = document.getElementById('chevron');

    if (details01.classList.contains('show')) {
      details01.classList.remove('show');
      chevron.classList.remove('rotate-180');
    } else {
      details01.style.display = 'block';
      details01.classList.add('show');
      chevron.classList.add('rotate-180');

      details01.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  }

let selectedApiUrl = "";
let requestBody = {};


<?php if ($games["validasi_status"] == "YA"): ?>
document.addEventListener("DOMContentLoaded", function() {
  const uidInput = document.getElementById('uid');
  const serverInput = document.getElementById('server');
  const targetinput = document.getElementById('target');
  const nicknameSearch = document.getElementById('nicknameSearch');
  const apiId = "<?= getenv("api.id") ?>";
  const apiKey = "<?= getenv("api.key") ?>";
  const signature = md5(apiId + apiKey);

  let debounceTimer;
  let loadingHtml = `
    <div class="w-full rounded-lg border border-muted-foreground/10 bg-input/80 px-2 py-1.5 text-xxs italic md:text-[11px]">
      <div class="flex flex-wrap items-center gap-x-1">
        <span class="font-semibold text-blue-600 animate-pulse">Sedang diperiksa...</span>
      </div>
    </div>
  `;

  function validateID() {
    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => {
      const uid = uidInput.value.trim();
      const zone = serverInput.value.trim();
      const code = targetinput.value.trim();

      if (uid.length < 3 || zone.length < 1 || code.length === 0) {
  nicknameSearch.classList.add('hidden');
  nicknameSearch.innerHTML = "";
  return;
}

      const bankTargets = ["DANA"];

if (bankTargets.includes(code.toUpperCase())) {

    selectedApiUrl = "<?= getenv('app.bank') ?>";

    requestBody = {
        api_id: apiId,
        api_key: apiKey,
        signature: signature,
        bank_code: code,
        account_number: uid,
    };

} else {

    selectedApiUrl = "<?= base_url('api/v1/nickname') ?>";

    requestBody = {
        id: uid,
        zone: zone,
        code: code,
    };
}

      nicknameSearch.classList.remove('hidden');
      nicknameSearch.innerHTML = loadingHtml;

      fetch(selectedApiUrl, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(requestBody),
})
        .then(async response => {
          const text = await response.text(); // ambil RAW response
        
          let data;
          try {
            data = JSON.parse(text);
          } catch (e) {
            throw new Error("Response bukan JSON: " + text);
          }
        
          return data;
        })
        .then(res => {

  let isSuccess = false;
  let username = "Tidak ditemukan";
  let region = "";

      if (res.status) {
          isSuccess = true;
          username =
            res.data?.username ||
            res.data?.nickname ||
            res.data?.name ||
            "Tidak ditemukan";

          region = res.data?.region || "";
      }

  if (!isSuccess) {

      nicknameSearch.innerHTML = `
      <div class="w-full rounded-lg border border-destructive/40 bg-destructive/10 px-2 py-1.5 text-xxs italic md:text-[11px]">
        <div class="flex flex-wrap items-center gap-x-1">
          <span class="font-semibold text-destructive">
            ${res.message || 'Terjadi kesalahan'}
          </span>
        </div>
      </div>
      `;

  } else {

      let regionHtml = "";

function getCountryInfo(code){

  const countries = {
    ID:{name:"Indonesia",flag:"🇮🇩"},
    SG:{name:"Singapore",flag:"🇸🇬"},
    MY:{name:"Malaysia",flag:"🇲🇾"},
    PH:{name:"Philippines",flag:"🇵🇭"},
    TH:{name:"Thailand",flag:"🇹🇭"},
    VN:{name:"Vietnam",flag:"🇻🇳"},
    KH:{name:"Cambodia",flag:"🇰🇭"},
    LA:{name:"Laos",flag:"🇱🇦"},
    MM:{name:"Myanmar",flag:"🇲🇲"},
    BR:{name:"Brazil",flag:"🇧🇷"},
    US:{name:"United States",flag:"🇺🇸"},
    TR:{name:"Turkey",flag:"🇹🇷"},
    RU:{name:"Russia",flag:"🇷🇺"},
    AE:{name:"United Arab Emirates",flag:"🇦🇪"},
    EG:{name:"Egypt",flag:"🇪🇬"},
    ES:{name:"Spain",flag:"🇪🇸"}
  };

  return countries[code] || null;

}

if(region.trim()){

  const country = getCountryInfo(region);

  let regionDisplay = country
    ? `${country.name} ${country.flag}`
    : region;

  regionHtml = `<span>from</span><span class="font-semibold">${regionDisplay}</span>`;

}

nicknameSearch.innerHTML = `
<div class="w-full rounded-lg border border-success/40 bg-success/10 px-2 py-1.5 text-xxs italic md:text-[11px]">
  <div class="flex flex-wrap items-center gap-x-1">
    <span>Your account is</span>
    <span class="font-semibold text-success">${username}</span>
    ${regionHtml}
  </div>
</div>
`;

  }

})
        .catch(err => {
          console.error("FETCH ERROR:", err);
        
          nicknameSearch.innerHTML = `
            <div class="w-full rounded-lg border border-orange-400 bg-orange-50 px-2 py-1.5 text-xxs italic md:text-[11px]">
              <div class="flex flex-wrap items-center gap-x-1">
                <span class="font-semibold text-orange-600">
                  ${err.message}
                </span>
              </div>
            </div>
          `;
        });


    }, 500);
  }

  uidInput.addEventListener('input', validateID);
  serverInput.addEventListener('input', validateID);
});
<?php endif; ?>


  function placeOrder1() {

    var uid = document.getElementById("uid").value;
    var zone = document.getElementById("server").value;
    var code = document.getElementById("target").value;

    var selectedProductPrice = document.getElementById('selectedProductHarga1')
        .innerText.replace('Rp ', '').replace(/,/g, '').replace(/\./g, '');

    var selectedProductName = document.getElementById('selectedProductNama1').innerText;

    var whatsappNumber = "";

    if (typeof iti !== "undefined" && iti) {

        let number = iti.getNumber();

        if (number) {
            whatsappNumber = number.replace("+","");
        }

    }

    if (!whatsappNumber) {

        const input = document.getElementById("whatsappFormatted");

        if (input && input.value) {

            let number = input.value.replace(/\D/g,'');

            if (typeof iti !== "undefined" && iti) {

                const countryData = iti.getSelectedCountryData();
                const dialCode = countryData.dialCode;

                if (!number.startsWith(dialCode)) {

                    if (number.startsWith("0")) {
                        number = number.substring(1);
                    }

                    number = dialCode + number;

                }

            } else {

                if (number.startsWith("0")) {
                    number = "62" + number.substring(1);
                }

            }

            whatsappNumber = number;

        }

    }

    document.getElementById("whatsapp").value = whatsappNumber;

    var apiId = "<?= getenv("api.id") ?>";
    var apiKey = "<?= getenv("api.key") ?>";
    var signature = md5(apiId + apiKey);

    const tipeTarget = "<?= $games['tipe_target']; ?>";

    const checkoutData01 = document.getElementById('checkoutData01');
    const checkoutData02 = document.getElementById('checkoutData02');

    const loadingIcon = '<div class="spinner-border" role="status"></div>';

    const errorIcon = `
          <svg width="24" height="24" viewBox="0 0 25 24" fill="none">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M16.5209 6.87109H8.47891C5.67599 6.87109 3.91895 8.8558 3.91895 11.6636V16.206C3.91895 19.0148 5.66724 20.9985 8.47891 20.9985H16.5199C19.3316 20.9985 21.0818 19.0148 21.0818 16.206V11.6636C21.0818 8.8558 19.3316 6.87109 16.5209 6.87109Z" stroke="currentColor" stroke-width="1.5"></path>
              <path opacity="0.4" d="M9.38477 11.1445C9.45871 11.8684 9.79338 12.5173 10.275 13.0096C10.8509 13.5748 11.639 13.928 12.5019 13.928C14.116 13.928 15.443 12.7119 15.6191 11.1445" stroke="currentColor" stroke-width="1.5"></path>
              <path opacity="0.4" d="M16.3702 6.87115C16.3702 4.7337 14.6375 3 12.4991 3C10.3616 3 8.62891 4.7337 8.62891 6.87115" stroke="currentColor" stroke-width="1.5"></path>
          </svg>
          <span>Pesan Sekarang!</span>
    `;


    function setLoadingState() {
      checkoutData01.innerHTML = loadingIcon;
      checkoutData02.innerHTML = loadingIcon;
      checkoutData01.classList.add('loadingSubmit');
      checkoutData02.classList.add('loadingSubmit');
    }

    function resetToOriginalState() {
      checkoutData01.innerHTML = errorIcon;
      checkoutData02.innerHTML = errorIcon;
      checkoutData01.classList.remove('loadingSubmit');
      checkoutData02.classList.remove('loadingSubmit');
    }


    // =========================
    // VALIDASI DATA
    // =========================

    if (tipeTarget !== 'Akun' && !uid) {
      resetToOriginalState();
      showToastrJquery('error','Silahkan masukan data akun terlebih dahulu.');
      document.getElementById('dataAkun').scrollIntoView({behavior:'smooth'});
      return;
    }

    if ((tipeTarget === 'Id-Server' || tipeTarget === 'joki') && !zone) {
      resetToOriginalState();
      showToastrJquery('error','Silahkan masukan data akun terlebih dahulu.');
      document.getElementById('dataAkun').scrollIntoView({behavior:'smooth'});
      return;
    }

    if (!selectedProductCode) {
      resetToOriginalState();
      showToastrJquery('error','Silahkan pilih nominal terlebih dahulu.');
      document.getElementById('dataNominal').scrollIntoView({behavior:'smooth'});
      return;
    }

    if (!selectedMetodeCode) {
      resetToOriginalState();
      showToastrJquery('error','Silahkan pilih pembayaran terlebih dahulu.');
      document.getElementById('dataMetode').scrollIntoView({behavior:'smooth'});
      return;
    }

    if (!whatsappNumber) {
      resetToOriginalState();
      showToastrJquery('error','Silahkan masukan no. whatsapp terlebih dahulu.');
      document.getElementById('dataKontak').scrollIntoView({behavior:'smooth'});
      return;
    }


    // =========================
    // VALIDASI JOKI
    // =========================

    if (tipeTarget === 'joki') {

      const emailJoki = document.getElementById("email_joki").value;
      const passwordJoki = document.getElementById("password_joki").value;
      const loginJoki = document.getElementById("login_joki").value;
      const requestJoki = document.getElementById("request_joki").value;

      if (!emailJoki || !passwordJoki || !loginJoki || !requestJoki) {

        resetToOriginalState();
        showToastrJquery('error','Silahkan masukan data akun terlebih dahulu.');

        document.getElementById('dataAkun').scrollIntoView({
          behavior:'smooth'
        });

        return;

      }
    }


    // =========================
    // LANJUTKAN PROSES
    // =========================

    setLoadingState();


    <?php if ($games["validasi_status"] == "YA"): ?>

    fetch(selectedApiUrl,{
  method:'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify(requestBody),
})

.then(res=>res.json())

.then(res=>{

  let isSuccess=false;
  let nickname='Tidak ditemukan';

    if(res.status){
      isSuccess=true;
      nickname=res?.data?.username ?? 'Tidak ditemukan';
    }

  if(!isSuccess){

    resetToOriginalState();

    showToastrJquery('warning',res.message || 'Nickname tidak ditemukan, pesanan tetap bisa dilanjutkan.');
  }

  resetToOriginalState();

  tampilkanKonfirmasi(nickname);

  return;

})

    .catch(error=>{

      resetToOriginalState();

      showToastrJquery('warning','Validasi nickname gagal, pesanan tetap bisa dilanjutkan.');

      console.error(error);

      tampilkanKonfirmasi('Tidak ditemukan');

    });

    <?php else: ?>
      tampilkanKonfirmasi("Off", tipeTarget === 'joki', {
        emailJoki: document.getElementById("email_joki") ? document.getElementById("email_joki").value : '',
        passwordJoki: document.getElementById("password_joki") ? document.getElementById("password_joki").value : '',
        loginJoki: document.getElementById("login_joki") ? document.getElementById("login_joki").value : '',
        requestJoki: document.getElementById("request_joki") ? document.getElementById("request_joki").value : ''
      });
    <?php endif; ?>

    setLoadingState();

    function tampilkanKonfirmasi(username, joki, jokiData = {}) {
      const {
        emailJoki = '',
          passwordJoki = '',
          loginJoki = '',
          requestJoki = ''
      } = jokiData;
      const isiHTML = `
          <div class="relative z-50 font-sans">
            <div class="fixed inset-0 z-10 overflow-y-auto">
              <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-lg border border-border/25 bg-background px-4 pb-4 pt-5 text-left text-foreground shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6 opacity-100 translate-y-0 sm:scale-100">
                  <div>
                    <div class="-my-8 flex justify-center">
                      <div style="width: 240px; height: 240px; cursor: default;">
                        <dotlottie-player src="https://lottie.host/9cdc3db8-c6e4-42e7-b773-cb0d52866331/mHmGBms3w9.lottie" background="transparent" speed="1" width="153" height="151" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;" autoplay></dotlottie-player></div>
                    </div>
                    <div class="text-center text-sm">
                      <h3 class="text-lg font-semibold leading-6 text-foreground">Buat Pesanan</h3>
                      <p class="pt-1">Pastikan data akun Kamu dan produk yang Kamu pilih valid dan sesuai.</p>
                      <div class="mt-2">
                        <div class="my-4 grid grid-cols-3 gap-3 rounded-md bg-secondary/50 p-4 text-left text-sm text-secondary-foreground">
                        ${joki ? `
                          <div class="line-clamp-1">Email</div>
                          <div class="col-span-2 truncate">${emailJoki}</div>
                          <div class="line-clamp-1">Password</div>
                          <div class="col-span-2 truncate">${passwordJoki}</div>
                          <div class="line-clamp-1">Login</div>
                          <div class="col-span-2 truncate">${loginJoki}</div>
                          <div class="line-clamp-1">Request</div>
                          <div class="col-span-2 truncate">${requestJoki}</div>
                          ` : `
                          ${username !== 'Off' ? `
                          <div class="line-clamp-1">Username</div>
                          <div class="col-span-2 truncate">${username}</div>` : ''}
                          ${tipeTarget !== 'Akun' ? `
                          <div class="line-clamp-1">ID</div>
                          <div class="col-span-2 truncate">${uid}</div>` : ''}
                          ${tipeTarget !== 'Akun' && zone !== 'NoServer' ? `
                          <div class="line-clamp-1">Server</div>
                          <div class="col-span-2 truncate">${zone}</div>` : ''}
                          `}
                          <div class="line-clamp-1">Item</div>
                          <div class="col-span-2 truncate">${selectedProductName}</div>
                          <div class="line-clamp-1">Jumlah</div>
                          <div class="col-span-2 truncate">${selectedOrderQuantity}</div>
                          <div class="line-clamp-1">Harga</div>
                          <div class="col-span-2 truncate">${Number(selectedProductPrice).toLocaleString()}</div>
                          <div class="line-clamp-1">Payment</div>
                          <div class="col-span-2 truncate">${selectedMetodeName}</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="flex items-start">
                    <div class="pt-1">
                      <div class="flex items-center"><input type="checkbox" class="h-4 w-4 cursor-pointer rounded border bg-background text-primary focus:ring-primary focus:ring-offset-background !h-3.5 !w-3.5" checked=""><label class="block text-xs font-medium text-foreground ml-3 block select-none text-sm text-foreground"></label></div>
                    </div>
                    <div class="text-xxs/[22px]"><span>Dengan mengklik <span class="font-semibold text-primary">Pesan Sekarang</span>, kamu sudah menyetujui <a href="${ketentuan}" class="text-primary font-semibold" target="_blank">Syarat &amp; Ketentuan</a> yang berlaku</span></div>
                  </div>
                  <div class="mt-3 flex flex-col gap-2 sm:mt-5 sm:grid sm:grid-flow-row-dense sm:grid-cols-2 sm:gap-3"><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100 w-full" type="button" id="handlePayment" data-username="${username}">Pesan Sekarang!</button><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80 h-8 rounded-lg px-4 w-full" type="button" data-bs-dismiss="offcanvas" aria-label="Close">Batalkan</button></div>
                </div>
              </div>
            </div>
          </div>
        `;


document.getElementById("offcanvasBodyOrder").innerHTML = isiHTML;

const btn = document.getElementById("handlePayment");

btn.replaceWith(btn.cloneNode(true));

const newBtn = document.getElementById("handlePayment");

newBtn.addEventListener("click", function () {

  if (newBtn.disabled || isSubmittingOrder) return;

  isSubmittingOrder = true;
  newBtn.disabled = true;

  const usernameValue = newBtn.dataset.username;
  handlePaymentProcess(usernameValue);

});

const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasOrder'));
offcanvas.show();
}

resetToOriginalState();
}

function handlePaymentProcess(username) {

  if (isSubmittingOrder === false) {
    return;
  }

  var uid = document.getElementById("uid") ? document.getElementById("uid").value : null;
  var server = document.getElementById("server") ? document.getElementById("server").value : null;
  var selectedProductName = document.getElementById('selectedProductNama1') 
      ? document.getElementById('selectedProductNama1').innerText 
      : null;

  var selectedProductPrice = document.getElementById('selectedProductHarga1')
      ? document.getElementById('selectedProductHarga1').innerText
          .replace('Rp ', '')
          .replace(/,/g, '')
          .replace(/\./g, '')
      : null;

  var whatsappNumber = document.getElementById("whatsapp")
      ? document.getElementById("whatsapp").value
      : null;

  const promo = document.getElementById('promo')
      ? document.getElementById('promo').value
      : null;

  const finalHarga = window.hargaReal ? window.hargaReal : selectedProductPrice;

  const handlePayment = document.getElementById('handlePayment');

  const loadingIcon = '<div class="spinner-border" role="status"></div>';
  const errorIcon = `Pesan Sekarang!`;

  function setLoadingState() {
    handlePayment.innerHTML = loadingIcon;
    handlePayment.classList.add('loadingSubmit');
    handlePayment.disabled = true;
  }

  function resetToOriginalState() {
    handlePayment.innerHTML = errorIcon;
    handlePayment.classList.remove('loadingSubmit');
    handlePayment.disabled = false;
    isSubmittingOrder = false;
  }

  setLoadingState();

  const tipeTarget = "<?= $games['tipe_target']; ?>";

  fetch('<?= base_url("id-id/prosesPayment") ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        uid: uid,
        server: server,
        username: username,
        productCode: selectedProductCode,
        productPrice: finalHarga,
        productName: selectedProductName,
        orderQuantity: selectedOrderQuantity,
        metodeName: selectedMetodeName,
        metodeCode: selectedMetodeCode,
        selectedPayment: selectedPayment,
        whatsapp: whatsappNumber,
        voucherCode: promo,
        emailJoki: tipeTarget === 'joki' ? document.getElementById("email_joki").value : null,
        passwordJoki: tipeTarget === 'joki' ? document.getElementById("password_joki").value : null,
        loginJoki: tipeTarget === 'joki' ? document.getElementById("login_joki").value : null,
        requestJoki: tipeTarget === 'joki' ? document.getElementById("request_joki").value : null,
      }),
    })
    .then(paymentResponse => paymentResponse.json())
    .then(responseData => {

      if (responseData.success && responseData.orderID) {
      
        handlePayment.innerHTML = "Memproses...";
        handlePayment.disabled = true;

        showToastrJquery('success', 'Pembelian berhasil, silakan lakukan pembayaran.');

        window.location.href = `<?= base_url("id-id/invoices/") ?>${responseData.orderID}`;

      } else {

        resetToOriginalState();
        showToastrJquery('error', responseData.message || 'Gagal memproses pembayaran');

      }

    })
    .catch(error => {

      resetToOriginalState();
      showToastrJquery('error', 'Kesalahan jaringan saat memproses pembayaran');
      console.error(error);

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
  
  let iti;

document.addEventListener("DOMContentLoaded", function() {

  const input = document.querySelector("#whatsappFormatted");
  const raw = document.getElementById("whatsapp");

  if (!input || !raw) return;

  iti = window.intlTelInput(input,{
    initialCountry:"id",
    separateDialCode:true,
    preferredCountries:["id","my","sg","ph"],
    loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/js/utils.js")
  });

  function updateWhatsApp() {

    let number = "";

    if (window.intlTelInputUtils) {
      number = iti.getNumber(intlTelInputUtils.numberFormat.E164);
    } else {
      number = iti.getNumber();
    }

    if (number) {
      raw.value = number.replace("+","");
    } else {
      raw.value = "";
    }

  }

  input.addEventListener("input", updateWhatsApp);
  input.addEventListener("countrychange", updateWhatsApp);
  input.addEventListener("blur", updateWhatsApp);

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

  const handleDiskonResult = (success, message, iconPath = 0) => {
    const offcanvasElement = document.getElementById('error-of-success');
    const offcanvas = new bootstrap.Offcanvas(offcanvasElement);
    offcanvas.show();
    document.getElementById('diskonTitle').textContent = success ? "Transaksi Berhasil" : "Transaksi Dibatalkan";
    document.getElementById('diskonMessage').textContent = message;
    document.getElementById('svgDiskon').innerHTML = `<dotlottie-player src="${iconPath}" background="transparent" speed="1" width="153" height="151" style="width: 100%; height: 100%; transform: translate3d(0px, 0px, 0px); content-visibility: visible;" autoplay></dotlottie-player>`;
  };
</script>

<?= $this->endSection() ?>
