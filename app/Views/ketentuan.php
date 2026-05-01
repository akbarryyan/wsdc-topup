<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
  p {
    font-weight: 400;
    font-size: 14px;
  }
</style>

<main class="relative bg-background">
  <div class="container mx-auto max-w-4xl pt-4 md:mx-auto md:pt-16">
    <div class="prose prose-sm">
      <div>
        <p><strong>UMUM</strong></p>
        <p>1. Ketentuan Penggunaan ini mengatur tentang pemanfaatan seluruh layanan yang tersedia di sistem <?= strtoupper($web['web_title']) ?> dan berlaku bagi semua Pengguna serta pihak manapun yang mengajukan permintaan atau memberikan informasi kepada <?= strtoupper($web['web_title']) ?>. Ketentuan ini merupakan perjanjian yang mengikat secara hukum antara Pengguna dan <?= strtoupper($web['web_title']) ?> ketika Pengguna memanfaatkan sistem maupun layanan pada <?= strtoupper($web['web_title']) ?>.</p>
        <p>2. Ketentuan Penggunaan ini bisa kami ubah, modifikasi, tambahkan, hapus, atau perbaiki kapan saja sejalan dengan perkembangan <?= strtoupper($web['web_title']) ?> dan peraturan perUndang-Undangan yang berlaku dengan atau tanpa pemberitahuan kepada masing-masing akun Pengguna.<br><br><strong>DEFINISI</strong></p>
        <p>Bahwa dalam ketentuan penggunaan layanan pada <?= strtoupper($web['web_title']) ?>, sepanjang tidak ditentukan definisi lain, maka istilah-istilah dibawah ini memiliki arti sebagai berikut :</p>
        <p>- <?= strtoupper($web['web_title']) ?> adalah platform penyedia layanan top up voucher game online.</p>
        <p>- Sistem <?= strtoupper($web['web_title']) ?> adalah situs resmi <?= strtoupper($web['web_title']) ?> termasuk afiliasi dan Pihak Ketiga yang bekerja sama dengan <?= strtoupper($web['web_title']) ?>.</p>
        <p>- Layanan <?= strtoupper($web['web_title']) ?> adalah keseluruhan hal yang didalamnya terdapat hubungan timbal balik antara Pengguna dengan <?= strtoupper($web['web_title']) ?> maupun Pihak ketiga dengan <?= strtoupper($web['web_title']) ?>.</p>
        <p>- Aturan Penggunaan adalah perjanjian yang mengikat secara hukum antara Pengguna dengan <?= strtoupper($web['web_title']) ?> yang memuat aturan-aturan berisikan hak, kewajiban, serta tanggung jawab kedua belah pihak, dan prosedur penggunaan pada sistem <?= strtoupper($web['web_title']) ?>.</p>
        <p>- Pengguna adalah Pihak yang terdaftar maupun tidak terdaftar yang menggunakan sistem <?= strtoupper($web['web_title']) ?>.</p>
        <p>- Akun adalah data pengguna terdaftar pada sistem <?= strtoupper($web['web_title']) ?> yang mencakup nama pengguna, kata sandi, nomor telepon, dan alamat email.</p>
        <p>- Data dan Informasi adalah informasi yang berkaitan dengan Pengguna yang dapat diidentifikasi secara langsung ataupun tidak langsung, baik secara individu atau melalui kombinasi dengan informasi lain, menggunakan sistem elektronik maupun non-elektronik.</p>
        <p>- Partner Pembayaran adalah penyedia jasa pembayaran yang bekerja sama dengan <?= strtoupper($web['web_title']) ?> untuk mendukung sistem pembayaran pada layanan <?= strtoupper($web['web_title']) ?>.</p>
        <p>- <?= (new \App\Models\MetodePembayaranModel())->find(18)['nama'] ?> adalah kredit pada akun Pengguna yang dapat digunakan untuk membeli produk pada sistem dan layanan <?= strtoupper($web['web_title']) ?>.<br><br><strong>PENGGUNA</strong></p>
        <p>1. Pengguna wajib untuk membaca, memahami, serta mematuhi segala aturan kebijakan pada Sistem <?= strtoupper($web['web_title']) ?> saat Pengguna menggunakan atau memanfaatkan platform pada sistem <?= strtoupper($web['web_title']) ?>.</p>
        <p>2. Pengguna wajib mengisi data pribadi secara benar, jujur, dan sesuai dengan identitas pribadi saat menggunakan sistem pada <?= strtoupper($web['web_title']) ?>.</p>
        <p>3. Pengguna akan memberitahukan perubahan data pribadinya yang berkaitan dengan penggunaan layanan <?= strtoupper($web['web_title']) ?> kepada sistem <?= strtoupper($web['web_title']) ?> dari waktu ke waktu.</p>
        <p>4. Pengguna wajib memahami bahwa rincian informasi akun Pengguna adalah bersifat rahasia. Oleh karena itu, Pengguna tidak diperkenankan mengungkapkan informasi akun atau identitas kepemilikan kepada pihak ketiga mana pun.</p>
        <p>5. Pengguna dilarang mempergunakan robot atau sejenis lainnya untuk aktivitas pemantauan maupun menyalin setiap hal pada sistem <?= strtoupper($web['web_title']) ?>.</p>
        <p>6. Pengguna dilarang mempergunakan sistem <?= strtoupper($web['web_title']) ?> dengan tujuan melanggar hukum di Indonesia maupun hukum di negara lain.</p>
        <p>7. Pengguna dianggap memahami segala aturan hukum dalam Peraturan PerUndang-Undangan di Indonesia dan berkomitmen untuk menaati segala ketentuan hukum yang berlaku di Indonesia dalam menggunakan sistem <?= strtoupper($web['web_title']) ?>.</p>
        <p>8. Ketika Pengguna melakukan laporan dan/atau pengaduan masyarakat terhadap layanan <?= strtoupper($web['web_title']) ?>, maka hal tersebut wajib diberitahukan kepada <?= strtoupper($web['web_title']) ?> dengan iktikad baik demi terselesaikannya masalah.</p>
        <p>9. <?= strtoupper($web['web_title']) ?> berhak melakukan blokir penggunaan sistem <?= strtoupper($web['web_title']) ?> pada akun Pengguna tanpa pemberitahuan terlebih dahulu bilamana ditemukan pelanggaran hukum atau norma yang dilakukan oleh Pengguna.</p>
        <p>10. Pengguna dilarang keras menggunakan logo, gambar, atau tampilan dari <?= strtoupper($web['web_title']) ?> untuk keperluan pribadi tanpa sepengetahuan <?= strtoupper($web['web_title']) ?>.</p>
        <p>11. Pengguna menyatakan bahwa <?= strtoupper($web['web_title']) ?> tidak bertanggung jawab atas kerugian maupun masalah yang timbul akibat penyalahgunaan akun oleh Pengguna yang disebabkan oleh kelalaian Pengguna terhadap akun yang dimiliki, melakukan klik tautan yang diberikan orang lain, maupun kelalaian lainnya yang berakibat pada kerugian pengguna.</p>
        <p>12. Pengguna menyatakan bahwa segala identitas pribadi yang diberikan pada sistem maupun layanan <?= strtoupper($web['web_title']) ?> adalah milik sendiri dan bukan milik Pihak lain.</p>
        <p>13. Pengguna dilarang memanfaatkan platform <?= strtoupper($web['web_title']) ?> untuk mengambil, mengumpulkan, maupun menggunakan data pribadi pengguna lain dengan tujuan melanggar Kebijakan Privasi atau melanggar hukum yang berlaku di Indonesia.</p>
        <p>14. Pengguna dilarang melakukan tindakan yang dapat mempengaruhi, merusak, atau mengganggu layanan dan perangkat lunak yang digunakan oleh pengguna lain dalam mengakses sistem <?= strtoupper($web['web_title']) ?>.</p>
        <p>15. Pengguna dilarang melakukan tindakan yang merugikan bagi kelangsungan usaha <?= strtoupper($web['web_title']) ?>.</p>
        <p>16. Pengguna dilarang memanfaatkan Layanan <?= strtoupper($web['web_title']) ?> untuk memalsukan atau menyamarkan identitasnya sebagai Pihak lain secara melawan hukum.</p>
        <p>17. Pengguna wajib berusia diatas 13 tahun kecuali atas persetujuan orang tua.&nbsp;<br><br><strong>TRANSAKSI</strong></p>
        <p>1. Pengguna harus mengikuti prosedur dan tata cara pembelian pada system <?= strtoupper($web['web_title']) ?>.</p>
        <p>2. Pengguna menyetujui untuk tidak memberikan bukti transaksi yang dilakukan di sistem <?= strtoupper($web['web_title']) ?> kepada pihak lain. Adapun jika terdapat kerugian oleh karena adanya pengungkapan bukti transaksi kepada Pihak Lain, maka tanggung jawab sepenuhnya ada pada Pengguna.</p>
        <p>3. Pengguna memahami bahwa terdapat biaya tambahan pada masing-masing saluran pembayaran yang ditentukan oleh Partner Pembayaran.</p>
        <p>4. Pengguna akan melakukan transfer uang sesuai dengan jumlah total transaksi dalam batas waktu yang telah ditentukan oleh sistem <?= strtoupper($web['web_title']) ?>. Apabila terjadi kesalahan transfer, maka <?= strtoupper($web['web_title']) ?> tidak bertanggung jawab atas kerugian yang dialami pengguna.</p>
        <p>5. Apabila ditemukan transaksi mencurigakan yang dilakukan Pengguna, <?= strtoupper($web['web_title']) ?> berhak untuk membawa ke jalur hukum.</p>
        <p>6. Pengguna menyatakan tidak akan mengikutsertakan Pihak <?= strtoupper($web['web_title']) ?> apabila terjadi penipuan yang mengatasnamakan Platform <?= strtoupper($web['web_title']) ?> oleh karena diakibatkan kelalaian Pengguna.</p>
        <p>7. Pengguna membebaskan <?= strtoupper($web['web_title']) ?> dari segala tuntutan maupun ganti kerugian apabila Pengguna mengalami perselisihan dengan Pengguna lainnya.<br><br><strong>PEMBAYARAN</strong></p>
        <p>1. Dalam melakukan transaksi pada <?= strtoupper($web['web_title']) ?>, Pengguna menggunakan saluran pembayaran yang disedikan oleh Partner Pembayaran diantaranya E-Wallet, QRIS, Virtual Account, dan Convenience Store.<br>2. <?= strtoupper($web['web_title']) ?> juga menyediakan pembayaran melalui BJCredit yang dapat dibeli melalui transfer bank yang tersedia. Adapun kredit pada BJCredit hanya dapat digunakan untuk membeli produk di <?= strtoupper($web['web_title']) ?> dan tidak dapat dicairkan menjadi uang cash atau cashless.<br><br><strong>REFUND</strong></p>
        <p>1. <?= strtoupper($web['web_title']) ?> tidak menerima pengembalian uang dalam bentuk uang cash maupun cashless.</p>
        <p>2. <?= strtoupper($web['web_title']) ?> akan melakukan pengembalian uang Pengguna dalam bentuk BJCredit apabila kesalahan berasal dari sistem <?= strtoupper($web['web_title']) ?>.</p>
        <p>3. Pengguna sepakat apabila <?= strtoupper($web['web_title']) ?> atas kebijakannya sendiri, dapat memberikan pengembalian uang Pengguna untuk melindungi dari segala risiko dan kerugian yang mungkin terjadi apabila <?= strtoupper($web['web_title']) ?> menilai bahwa tindakan transaksi yang dilakukan Pengguna terindikasi melakukan kecurangan, pelanggaran hukum, pelanggaran aturan Penggunaan, serta jika akun Pengguna terindikasi telah diakses oleh pihak lain.</p>
        <p>4. <?= strtoupper($web['web_title']) ?> berhak melakukan pemeriksaan, penundaan, atau pembatalan pengembalian uang dalam bentuk BJCredit apabila ditemukan adanya pelanggaran terhadap syarat dan ketentuan dan hukum.&nbsp;<br><br><strong>PROMOSI</strong></p>
        <p>1. <?= strtoupper($web['web_title']) ?> dapat melakukan promosi kapanpun dengan ketentuan yang telah ditetapkan oleh Pihak <?= strtoupper($web['web_title']) ?>.</p>
        <p>2. <?= strtoupper($web['web_title']) ?> berhak untuk melakukan pembatalan terhadap promosi yang diberikan kepada Pengguna tanpa pemberitahuan terlebih dahulu kepada Pengguna oleh karena alasan keamanan dan kenyamanan Pihak lain.&nbsp;<br><br><strong>PENYELESAIAN SENGKETA</strong></p>
        <p>1. Bahwa layanan <?= strtoupper($web['web_title']) ?> tunduk terhadap ketentuan yang diatur dalam PerUndang-Undangan Negara Republik Indonesia.</p>
        <p>2. Pengguna sepakat untuk menyelesaikan sengketa yang mungkin timbul terhadap layanan <?= strtoupper($web['web_title']) ?> secara musyawarah.</p>
        <p>3. Apabila musyawarah dan kekeluargaan tidak menemukan solusi untuk menyudahi sengketa, maka penyelesaian sengketa akan dilaksanakan melalui Pengadilan Negeri Situbondo, Jawa Timur.&nbsp;<br><br><strong>GANTI RUGI</strong></p>
        <p>Pengguna sepakat untuk membebaskan <?= strtoupper($web['web_title']) ?> dari tuntutan ganti rugi dan melindungi <?= strtoupper($web['web_title']) ?> dari segala tuntutan, kewajiban, kerugian, dan biaya hukum yang diajukan oleh Pihak Ketiga yang diakibatkan oleh karena kesalahan atau tindakan Pengguna yang melanggar syarat kebijakan dan hukum yang berlaku.&nbsp;<br><br><strong>HUBUNGI KAMI</strong></p>
        <p>Pengguna dapat mengajukan keluhan dan saran pada kontak person <?= strtoupper($web['web_title']) ?> melalui</p>
        <p>WhatsApp&nbsp; : +<?= $web['whatsapp_cs'] ?></p>
        <p>Email&nbsp;&nbsp;&nbsp;&nbsp; : <a target="_blank" rel="noopener noreferrer nofollow" href="mailto:<?= $web['email'] ?>"><?= $web['email'] ?></a>&nbsp;<br><br><br></p>
        <p><em>Diperbarui pada :</em></p>
        <p><em>25 Desember 2024</em></p>
      </div>
    </div>
  </div>
</main>

<?= $this->endSection() ?>