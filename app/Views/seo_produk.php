<?= $this->extend("template") ?>
<?= $this->section("content") ?>

<h1>Top Up <?= esc($produk['nama']) ?> Murah</h1>

<p>
Top up <?= esc($produk['nama']) ?> murah dan cepat hanya di <?= esc($web['web_title']) ?>.
Proses otomatis dan aman dengan berbagai metode pembayaran.
</p>

<h2>Cara Top Up</h2>

<ol>
<li>Masukkan ID game Anda</li>
<li>Pilih nominal top up</li>
<li>Pilih metode pembayaran</li>
<li>Selesaikan pembayaran</li>
</ol>

<a href="<?= base_url('id-id/'.$produk['brand']) ?>">
Top Up Sekarang
</a>

<?= $this->endSection() ?>