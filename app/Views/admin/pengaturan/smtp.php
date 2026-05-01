<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
        <?php if (session()->getFlashdata('success')) : ?>
        <section class="mb-8 space-y-2">
          <div class="relative rounded-md border bg-gradient-to-r bg-success to-info p-4 text-info-foreground">
            <div>
              <div class="text-xl font-bold">Sukses!</div> <?= session()->getFlashdata('success') ?>
            </div>
          </div>
          </section>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')) : ?>
        <section class="mb-8 space-y-2">
          <div class="relative rounded-md border bg-gradient-to-r bg-destructive to-info p-4 text-info-foreground">
            <div>
              <div class="text-xl font-bold">Gagal!</div> <?= session()->getFlashdata('error') ?>
            </div>
          </div>
        </section>
        <?php endif; ?>
        <?php if (session()->getFlashdata('info')) : ?>
        <section class="mb-8 space-y-2">
          <div class="relative rounded-md border bg-gradient-to-r from-info/50 to-info p-4 text-info-foreground">
            <div>
              <div class="text-xl font-bold">Warning!</div> <?= session()->getFlashdata('info') ?>
            </div>
          </div>
        </section>
        <?php endif; ?>
      <div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/admin/dashboard/smtp/update') ?>" method="post" enctype="multipart/form-data">
                  <div class="col-span-2"><label for="web_title" class="block text-xs font-medium text-foreground pb-2">From Email</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="email.fromEmail" placeholder="Masukkan From Email" value="<?= esc($env['email.fromEmail']) ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_title" class="block text-xs font-medium text-foreground pb-2">From Name</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="email.fromName" placeholder="Masukkan From Name" value="<?= esc($env['email.fromName']) ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_title" class="block text-xs font-medium text-foreground pb-2">Protocol</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="email.protocol" placeholder="Masukkan Protocol" value="<?= esc($env['email.protocol']) ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_title" class="block text-xs font-medium text-foreground pb-2">SMTP Host</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="email.SMTPHost" placeholder="Masukkan SMTPHost" value="<?= esc($env['email.SMTPHost']) ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_title" class="block text-xs font-medium text-foreground pb-2">SMTP User</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="email.SMTPUser" placeholder="Masukkan User" value="<?= esc($env['email.SMTPUser']) ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_title" class="block text-xs font-medium text-foreground pb-2">SMTP Password</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="email.SMTPPass" placeholder="Masukkan Password" value="<?= esc($env['email.SMTPPass']) ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_title" class="block text-xs font-medium text-foreground pb-2">SMTP Port</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="email.SMTPPort" placeholder="Masukkan Port" value="<?= esc($env['email.SMTPPort']) ?>">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="web_title" class="block text-xs font-medium text-foreground pb-2">SMTP Crypto</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="email.SMTPCrypto">
                        <option value="ssl" <?= esc($env['email.SMTPCrypto'] == 'ssl') ? 'selected' : '' ?>>Ssl</option>
                        <option value="tls" <?= esc($env['email.SMTPCrypto'] == 'tls') ? 'selected' : '' ?>>Tls</option>
                      </select>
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

  <?= $this->endSection(); ?>