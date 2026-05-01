<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url('id-id/admin/dashboard/produk') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
              <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
            </svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Edit Produk #<?= $produk['id'] ?></h3>
                </div>
                <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/admin/dashboard/produk/update/' . $produk['id']) ?>" method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Nama Produk</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="nama" placeholder="Masukkan nama produk" value="<?= $produk['nama'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="namaErr"></span>
                  </div>
                  <div class="col-span-2"><label for="brand" class="block text-xs font-medium text-foreground pb-2">Brand</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="brand" placeholder="Masukkan brand provider" value="<?= $produk['brand'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="brandErr"></span>
                  </div>
                  <div class="col-span-2"><label for="game_type" class="block text-xs font-medium text-foreground pb-2">Type</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="game_type" placeholder="Masukkan type games" value="<?= $produk['game_type'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="typeErr"></span>
                  </div>
                  <div class="col-span-2">
  <label for="tipe" class="block text-xs font-medium text-foreground pb-2">
    Layanan
  </label>

  <div class="flex flex-col items-start">
    <select
      name="tipe"
      id="tipe"
      class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md"
    >
      <option value="">-- Pilih Layanan --</option>

      <?php foreach ($layanan as $l): ?>
        <option value="<?= $l['nama']; ?>"
          <?= ($produk['tipe'] == $l['nama']) ? "selected" : "" ?>>
          <?= $l['nama']; ?>
        </option>
      <?php endforeach; ?>

    </select>
  </div>

  <span class="text-xs text-destructive" id="tipeErr"></span>
</div>
                  <div class="col-span-2"><label for="harga_provider" class="block text-xs font-medium text-foreground pb-2">Harga Provider</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="harga_provider" placeholder="Masukkan harga provider" value="<?= $produk['harga_provider'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="providerErr"></span>
                  </div>
                  <div class="col-span-2"><label for="harga_jual" class="block text-xs font-medium text-foreground pb-2">Harga Jual</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="harga_jual" placeholder="Masukkan harga jual" value="<?= $produk['harga_jual'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="jualErr"></span>
                  </div>
                  <div class="col-span-2"><label for="harga_basic" class="block text-xs font-medium text-foreground pb-2">Harga Basic</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="harga_basic" placeholder="Masukkan harga basic" value="<?= $produk['harga_basic'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="basicErr"></span>
                  </div>
                  <div class="col-span-2"><label for="harga_gold" class="block text-xs font-medium text-foreground pb-2">Harga Gold</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="harga_gold" placeholder="Masukkan harga gold" value="<?= $produk['harga_gold'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="goldErr"></span>
                  </div>
                  <div class="col-span-2"><label for="harga_platinum" class="block text-xs font-medium text-foreground pb-2">Harga Platinum</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="harga_platinum" placeholder="Masukkan harga platinum" value="<?= $produk['harga_platinum'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="platinumErr"></span>
                  </div>
                  <div class="col-span-2"><label for="keuntungan" class="block text-xs font-medium text-foreground pb-2">Profit</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="keuntungan" placeholder="Masukkan harga profit" value="<?= $produk['keuntungan'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="profitErr"></span>
                  </div>
                  <div class="col-span-2"><label for="keuntungan_basic" class="block text-xs font-medium text-foreground pb-2">Profit Basic</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="keuntungan_basic" placeholder="Masukkan harga profit basic" value="<?= $produk['keuntungan_basic'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="profitBasicErr"></span>
                  </div>
                  <div class="col-span-2"><label for="keuntungan_gold" class="block text-xs font-medium text-foreground pb-2">Profit Gold</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="keuntungan_gold" placeholder="Masukkan harga profit gold" value="<?= $produk['keuntungan_gold'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="profitGoldErr"></span>
                  </div>
                  <div class="col-span-2"><label for="keuntungan_platinum" class="block text-xs font-medium text-foreground pb-2">Profit Platinum</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="keuntungan_platinum" placeholder="Masukkan harga profit platinum" value="<?= $produk['keuntungan_platinum'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="profitPlatinumErr"></span>
                  </div>
                  <div class="col-span-2"><label for="kode_produk" class="block text-xs font-medium text-foreground pb-2">Kode Produk</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="kode_produk" placeholder="Masukkan kode produk" value="<?= $produk['kode_produk'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="kodeProdukErr"></span>
                  </div>
                  <div class="col-span-2"><label for="status" class="block text-xs font-medium text-foreground pb-2">Status</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="status">
                        <option value="aktif">Aktif</option>
                        <option value="tidak aktif">tidak aktif</option>
                      </select>
                    </div>
                    <span class="text-xs text-destructive" id="statusErr"></span>
                  </div>
                  <div class="col-span-2"><label for="status" class="block text-xs font-medium text-foreground pb-2">Provider</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="provider">
                        <option value="Vip" <?= ($produk['provider'] == 'Vip') ? 'selected' : '' ?>>Vip Reseller</option>
                        <option value="DF" <?= ($produk['provider'] == 'DF') ? 'selected' : '' ?>>DigiFlazz</option>
                        <option value="Manual" <?= ($produk['provider'] == 'Manual') ? 'selected' : '' ?>>Manual</option>
                      </select>
                    </div>
                    <span class="text-xs text-destructive" id="providerErr"></span>
                  </div>
                  <div class="col-span-2">
                    <label for="gambar" class="block text-xs font-medium text-foreground pb-2">Logo</label>

                    <div class="mt-2">
                      <img id="logoPreview"
                        src="<?= !empty($produk['logo']) ? base_url('/img/produk/' . $produk['logo']) : '' ?>"
                        alt="Preview Logo"
                        class="max-h-32 rounded-md <?= empty($produk['logo']) ? 'hidden' : '' ?>">
                    </div>

                    <div class="w-full mt-3 relative">
                      <label for="gambar"
                        class="flex items-center justify-between gap-2 cursor-pointer rounded-md border border-border bg-input px-3 py-2 text-xs text-muted-foreground hover:bg-accent transition-all duration-200">
                        <span class="truncate" id="logoLabel"><?= !empty($produk['logo']) ? $produk['logo'] : 'Pilih file logo...' ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-foreground" fill="none" viewBox="0 0 24 24"
                          stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0-8l-3 3m3-3l3 3M12 4v4m0-4l-3 3m3-3l3 3" />
                        </svg>
                      </label>
                      <input type="file" name="logo" id="gambar" class="hidden" accept="image/*" />
                    </div>

                    <span class="text-xs text-destructive mt-1 block" id="logoErr"></span>
                  </div>
                  <div class="col-span-2 joki-status hidden">
                    <label for="quantity" class="block text-xs font-medium text-foreground pb-2">Status Quantity Joki</label>
                    <div class="flex items-center space-x-2">

                      <input type="hidden" name="quantity" value="<?= $produk['quantity'] ?>">

                      <input type="checkbox" id="quantity" <?= ($produk['quantity'] == 'Ya') ? 'checked' : '' ?>
                        class="h-4 w-4 text-primary border-gray-300 rounded focus:ring-primary cursor-pointer">

                      <label for="quantity" class="text-sm text-foreground cursor-pointer select-none">Aktifkan Quantity</label>
                    </div>
                  </div>
                  <div class="col-span-2 quantity-number joki-status hidden"><label for="quantity_number" class="block text-xs font-medium text-foreground pb-2">Quantity Per Star</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="quantity_number" placeholder="5" value="<?= $produk['quantity_number'] ?>">
                    </div>
                  </div>
                  <div class="col-span-2">
                    <label for="sts_flash_sale" class="block text-xs font-medium text-foreground pb-2">Status Flash Sale</label>
                    <div class="flex items-center space-x-2">

                      <input type="hidden" name="sts_flash_sale" value="<?= $produk['sts_flash_sale'] ?>">

                      <input type="checkbox" id="sts_flash_sale_checkbox" <?= ($produk['sts_flash_sale'] == 'Ya') ? 'checked' : '' ?>
                        class="h-4 w-4 text-primary border-gray-300 rounded focus:ring-primary cursor-pointer">

                      <label for="sts_flash_sale" class="text-sm text-foreground cursor-pointer select-none">Aktifkan Flash Sale</label>
                    </div>
                  </div>
                  <div class="col-span-2 flash-sale-input"><label for="persen_diskon" class="block text-xs font-medium text-foreground pb-2">Persen Diskon</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="persen_diskon" placeholder="5" value="<?= $produk['persen_diskon'] ?>">
                    </div>
                    <span class="text-xs text-destructive" id="persenDiskonErr"></span>
                  </div>
                  <div class="col-span-2 flash-sale-input"><label for="harga_fs" class="block text-xs font-medium text-foreground pb-2">Harga Flash Sale</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="harga_fs" value="<?= $produk['harga_fs'] ?>" readonly>
                    </div>
                  </div>
                  <div class="col-span-2 flash-sale-input"><label for="harga_fs_basic" class="block text-xs font-medium text-foreground pb-2">Harga Flash Sale Basic</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="harga_fs_basic" value="<?= $produk['harga_fs_basic'] ?>" readonly>
                    </div>
                  </div>
                  <div class="col-span-2 flash-sale-input"><label for="harga_fs_gold" class="block text-xs font-medium text-foreground pb-2">Harga Flash Sale Gold</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="harga_fs_gold" value="<?= $produk['harga_fs_gold'] ?>" readonly>
                    </div>
                  </div>
                  <div class="col-span-2 flash-sale-input"><label for="harga_fs_platinum" class="block text-xs font-medium text-foreground pb-2">Harga Flash Sale Platinum</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="harga_fs_platinum" value="<?= $produk['harga_fs_platinum'] ?>" readonly>
                    </div>
                  </div>
                  <div class="col-span-2 flash-sale-input">
                    <label for="waktu_akhir_fs" class="block text-xs font-medium text-foreground pb-2">
                      Waktu Akhir Flash Sale
                    </label>
                    <div class="relative w-full">
                      <input type="date" id="waktu_akhir_fs" name="waktu_akhir_fs" value="<?= $produk['waktu_akhir_fs'] ?>" class="block w-full rounded-md border border-border bg-input px-3 py-2 text-sm text-foreground placeholder-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 transition-all" />
                    </div>
                  </div>
                  <div class="">
                    <button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-8 rounded-lg px-4 bg-button-gradient-theme bg-size-200 bg-pos-0 duration-500 before:animate-rainbow hover:bg-pos-100" type="submit">Simpan</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const profilForm = document.getElementById("formTambah");
      if (profilForm) {
        profilForm.addEventListener("submit", function(e) {
          let hasError = false;

          const nama = profilForm.querySelector('[name="nama"]');
          const harga_provider = profilForm.querySelector('[name="harga_provider"]');
          const harga_jual = profilForm.querySelector('[name="harga_jual"]');
          const harga_basic = profilForm.querySelector('[name="harga_basic"]');
          const harga_gold = profilForm.querySelector('[name="harga_gold"]');
          const harga_platinum = profilForm.querySelector('[name="harga_platinum"]');
          const keuntungan = profilForm.querySelector('[name="keuntungan"]');
          const keuntungan_basic = profilForm.querySelector('[name="keuntungan_basic"]');
          const keuntungan_gold = profilForm.querySelector('[name="keuntungan_gold"]');
          const keuntungan_platinum = profilForm.querySelector('[name="keuntungan_platinum"]');
          const kode_produk = profilForm.querySelector('[name="kode_produk"]');
          const tipe = profilForm.querySelector('[name="tipe"]');
          const status = profilForm.querySelector('[name="status"]');
          const provider = profilForm.querySelector('[name="provider"]');
          const brand = profilForm.querySelector('[name="brand"]');
          const game_type = profilForm.querySelector('[name="game_type"]');
          const sts_flash_sale_checkbox = document.getElementById('sts_flash_sale_checkbox');
          const persen_diskon = profilForm.querySelector('[name="persen_diskon"]');

          if (sts_flash_sale_checkbox.checked) {
            if (!persen_diskon.value.trim() || isNaN(persen_diskon.value) || persen_diskon.value <= 0 || persen_diskon.value > 100) {
              document.getElementById('persenDiskonErr').textContent = 'Diskon adalah field yang wajib di isi 1-100';
              hasError = true;
            } else {
              persenDiskonErr.textContent = '';
            }
          }

          if (!nama.value.trim()) {
            document.getElementById('namaErr').textContent = 'Nama produk adalah field yang wajib di isi';
            hasError = true;
          }
          if (!harga_provider.value.trim()) {
            document.getElementById('providerErr').textContent = 'Provider adalah field yang wajib di isi';
            hasError = true;
          }
          if (!harga_jual.value.trim()) {
            document.getElementById('jualErr').textContent = 'Harga jual adalah field yang wajib di isi';
            hasError = true;
          }
          if (!harga_basic.value.trim()) {
            document.getElementById('basicErr').textContent = 'Harga basic adalah field yang wajib di isi';
            hasError = true;
          }
          if (!harga_gold.value.trim()) {
            document.getElementById('goldErr').textContent = 'Harga gold adalah field yang wajib di isi';
            hasError = true;
          }
          if (!harga_platinum.value.trim()) {
            document.getElementById('platinumErr').textContent = 'Harga platinum adalah field yang wajib di isi';
            hasError = true;
          }
          if (!keuntungan.value.trim()) {
            document.getElementById('profitErr').textContent = 'Harga profit adalah field yang wajib di isi';
            hasError = true;
          }
          if (!keuntungan_basic.value.trim()) {
            document.getElementById('profitBasicErr').textContent = 'Harga profit basic adalah field yang wajib di isi';
            hasError = true;
          }
          if (!keuntungan_gold.value.trim()) {
            document.getElementById('profitGoldErr').textContent = 'Harga profit gold adalah field yang wajib di isi';
            hasError = true;
          }
          if (!keuntungan_platinum.value.trim()) {
            document.getElementById('profitPlatinumErr').textContent = 'Harga profit platinum adalah field yang wajib di isi';
            hasError = true;
          }
          if (!kode_produk.value.trim()) {
            document.getElementById('kodeProdukErr').textContent = 'Kode Produk adalah field yang wajib di isi';
            hasError = true;
          }
          if (!tipe.value.trim()) {
            document.getElementById('tipeErr').textContent = 'Tipe Produk adalah field yang wajib di isi';
            hasError = true;
          }
          if (!status.value.trim()) {
            document.getElementById('statusErr').textContent = 'Status adalah field yang wajib di isi';
            hasError = true;
          }
          if (!provider.value.trim()) {
            document.getElementById('providerErr').textContent = 'Provider adalah field yang wajib di isi';
            hasError = true;
          }
          if (!brand.value.trim()) {
            document.getElementById('brandErr').textContent = 'Provider adalah field yang wajib di isi';
            hasError = true;
          }
          if (!game_type.value.trim()) {
            document.getElementById('typeErr').textContent = 'Type Provider adalah field yang wajib di isi';
            hasError = true;
          }

          if (hasError) e.preventDefault();
        });
      }
    });

    document.addEventListener("DOMContentLoaded", function() {
      const brandElement = document.querySelector('select[name="brand"]');
      const jokiElements = document.querySelectorAll(".joki-status");
      const checkbox = document.getElementById("quantity");
      const hiddenInput = document.querySelector('input[name="quantity"][type="hidden"]');
      const quantityInputs = document.querySelectorAll(".quantity-number");
      const quantityNumber = document.querySelector('input[name="quantity_number"]');

      function toggleJokiFields(brand) {
        jokiElements.forEach(function(el) {
          if (brand.toLowerCase().includes("joki")) {
            el.classList.remove("hidden");

            if (checkbox) {
              checkbox.checked = false;
            }
            if (hiddenInput) {
              hiddenInput.value = "Tidak";
            }

            if (quantityNumber) {
              quantityNumber.value = "";
            }
            quantityInputs.forEach(input => {
              input.style.display = "none";
              input.setAttribute("disabled", true);
            });
          } else {
            el.classList.add("hidden");

            if (hiddenInput) {
              hiddenInput.value = "Tidak";
            }
            if (checkbox) {
              checkbox.checked = false;
            }
            quantityInputs.forEach(input => {
              input.style.display = "none";
              input.setAttribute("disabled", true);
            });
          }
        });
      }

      if (brandElement) {
        toggleJokiFields(brandElement.value);

        brandElement.addEventListener("change", function() {
          toggleJokiFields(this.value);
        });
      }

      if (checkbox) {
        checkbox.addEventListener("change", function() {
          if (this.checked) {
            if (hiddenInput) hiddenInput.value = "Ya";

            quantityInputs.forEach(input => {
              input.style.display = "block";
              input.removeAttribute("disabled");
            });
          } else {
            if (hiddenInput) hiddenInput.value = "Tidak";

            quantityInputs.forEach(input => {
              input.style.display = "none";
              input.setAttribute("disabled", true);
            });
          }
        });
      }
    });

    const gambarInput = document.getElementById('gambar');
    const labelSpanGambar = document.getElementById('logoLabel');
    const previewImg = document.getElementById('logoPreview');

    gambarInput.addEventListener('change', function() {
      const file = this.files[0];

      labelSpanGambar.textContent = file?.name || 'Pilih file logo...';

      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          previewImg.src = e.target.result;
          previewImg.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
      } else {
        previewImg.src = '';
        previewImg.classList.add('hidden');
      }
    });

    document.addEventListener('DOMContentLoaded', function() {
      const checkbox = document.getElementById('sts_flash_sale_checkbox');
      const hiddenInput = document.querySelector('input[name="sts_flash_sale"]');
      const flashSaleInputs = document.querySelectorAll('.flash-sale-input');

      hiddenInput.value = checkbox.checked ? 'Ya' : 'Tidak';

      checkbox.addEventListener('change', function() {
        hiddenInput.value = this.checked ? 'Ya' : 'Tidak';

        flashSaleInputs.forEach(input => {
          if (this.checked) {
            input.style.display = 'block';
            input.removeAttribute('disabled');
          } else {
            input.style.display = 'none';
            input.setAttribute('disabled', true);
          }
        });
      });
    });

    document.addEventListener('DOMContentLoaded', function() {
      const hargaJualInput = document.querySelector('input[name="harga_jual"]');
      const hargaBasicInput = document.querySelector('input[name="harga_basic"]');
      const hargaGoldInput = document.querySelector('input[name="harga_gold"]');
      const hargaPlatinumInput = document.querySelector('input[name="harga_platinum"]');
      const persenDiskonInput = document.querySelector('input[name="persen_diskon"]');

      const hargaFsInput = document.querySelector('input[name="harga_fs"]');
      const hargaFsBasicInput = document.querySelector('input[name="harga_fs_basic"]');
      const hargaFsGoldInput = document.querySelector('input[name="harga_fs_gold"]');
      const hargaFsPlatinumInput = document.querySelector('input[name="harga_fs_platinum"]');

      function updateHargaFs() {
        const hargaJual = parseFloat(hargaJualInput.value);
        const persenDiskon = parseFloat(persenDiskonInput.value);

        if (!isNaN(hargaJual) && !isNaN(persenDiskon)) {
          const diskon = (persenDiskon / 100) * hargaJual;
          const hargaSetelahDiskon = hargaJual - diskon;

          hargaFsInput.value = parseInt(hargaSetelahDiskon);
        }
      }

      function updateHargaFsByType(input, hargaFsInput) {
        const harga = parseFloat(input.value);
        const persenDiskon = parseFloat(persenDiskonInput.value);

        if (!isNaN(harga) && !isNaN(persenDiskon)) {
          const diskon = (persenDiskon / 100);
          const hargaFs = harga * (1 - diskon);
          hargaFsInput.value = parseInt(hargaFs);
        }
      }

      hargaJualInput.addEventListener('input', updateHargaFs);
      hargaBasicInput.addEventListener('input', function() {
        updateHargaFsByType(this, hargaFsBasicInput);
      });
      hargaGoldInput.addEventListener('input', function() {
        updateHargaFsByType(this, hargaFsGoldInput);
      });
      hargaPlatinumInput.addEventListener('input', function() {
        updateHargaFsByType(this, hargaFsPlatinumInput);
      });
      persenDiskonInput.addEventListener('input', function() {
        updateHargaFs();
        updateHargaFsByType(hargaBasicInput, hargaFsBasicInput);
        updateHargaFsByType(hargaGoldInput, hargaFsGoldInput);
        updateHargaFsByType(hargaPlatinumInput, hargaFsPlatinumInput);
      });
    });
  </script>


  <?= $this->endSection(); ?>
