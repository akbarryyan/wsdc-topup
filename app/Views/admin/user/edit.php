<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<div class="relative bg-background">
  <div class="container grid grid-cols-8 gap-8 pt-8 sm:pt-16">
    <?= view('partials/aside-admin') ?>
    <div class="col-span-8 sm:col-span-7 sm:col-start-2 md:col-span-7 md:col-start-3">
      <div>
        <div><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-8 rounded-lg px-4 pl-3 inline-flex items-center gap-x-2" type="button" href="<?= base_url('id-id/admin/dashboard/user') ?>" style="outline: none;"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-4 w-4">
              <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd"></path>
            </svg><span>Kembali</span></a></div>
        <div class="pb-16 pt-8 sm:pb-24">
          <div class="max-w-3xl space-y-8 divide-y divide-border">
            <div class="space-y-8 divide-y divide-border">
              <div class="space-y-6">
                <div>
                  <h3 class="text-base font-semibold leading-6 text-foreground">Edit Member #<?= esc($userId['username'], 'html') ?></h3>
                </div>
                <form id="formTambah" class="grid grid-cols-2 gap-4" action="<?= base_url('id-id/admin/dashboard/user/update/' . $userId['id']) ?>" method="post" enctype="multipart/form-data">
                  <div class="col-span-2"><label for="nama" class="block text-xs font-medium text-foreground pb-2">Nama</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="nama" placeholder="Masukkan nama" value="<?= esc($userId['nama'], 'html') ?>">
                    </div>
                    <span class="text-xs text-destructive" id="namaErr"></span>
                  </div>
                  <div class="col-span-2"><label for="username" class="block text-xs font-medium text-foreground pb-2">Username</label>
                    <div class="flex flex-col items-start">
                      <input type="text" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="username" placeholder="Masukkan username" value="<?= esc($userId['username'], 'html') ?>">
                    </div>
                    <span class="text-xs text-destructive" id="usernameErr"></span>
                  </div>
                  <div class="col-span-2"><label for="email" class="block text-xs font-medium text-foreground pb-2">Email</label>
                    <div class="flex flex-col items-start">
                      <input type="email" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="email" placeholder="Masukkan email" value="<?= esc($userId['email'], 'html') ?>">
                    </div>
                    <span class="text-xs text-destructive" id="emailErr"></span>
                  </div>
                  <div class="col-span-2">
<label class="block text-xs font-medium text-foreground">Nomor WhatsApp</label>

<div class="flex flex-col items-start PhoneInput w-full">

<input 
type="hidden"
name="whatsapp"
id="whatsapp"
value="<?= esc($userId['whatsapp'], 'html') ?>">

<input
type="tel"
id="whatsappFormatted"
data-number="<?= esc($userId['whatsapp'], 'html') ?>"
class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md"
placeholder="857XXXXXXXX">

<span class="text-xs text-destructive" id="whatsappErr"></span>

</div>
</div>
                  <div class="col-span-2"><label for="balance" class="block text-xs font-medium text-foreground pb-2">Saldo</label>
                    <div class="flex flex-col items-start">
                      <input type="number" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="balance" placeholder="Masukkan balance" value="<?= esc($userId['balance'], 'html') ?>">
                    </div>
                    <span class="text-xs text-destructive" id="saldoErr"></span>
                  </div>
                  <div class="col-span-2"><label for="kategori" class="block text-xs font-medium text-foreground pb-2">Role</label>
                    <div class="flex flex-col items-start">
                      <select class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="role">
                        <option value="admin" <?= ($userId['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                        <option value="Basic" <?= ($userId['role'] == 'Basic') ? 'selected' : '' ?>>Basic</option>
                        <option value="Gold" <?= ($userId['role'] == 'Gold') ? 'selected' : '' ?>>Gold</option>
                        <option value="Platinum" <?= ($userId['role'] == 'Platinum') ? 'selected' : '' ?>>Platinum</option>
                      </select>
                    </div>
                    <span class="text-xs text-destructive" id="roleErr"></span>
                  </div>
                  <div class="col-span-2"><label for="password" class="block text-xs font-medium text-foreground pb-2">Password Baru</label>
                    <div class="flex flex-col items-start">
                      <input type="password" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="password" placeholder="Masukkan password">
                    </div>
                  </div>
                  <div class="col-span-2"><label for="confirm_password" class="block text-xs font-medium text-foreground pb-2">Confirm Password Baru</label>
                    <div class="flex flex-col items-start">
                      <input type="password" class="relative block w-full appearance-none rounded-lg border border-border bg-input px-3 py-2 text-xs text-foreground placeholder-muted-foreground focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75 !rounded-md" name="confirm_password" placeholder="Masukkan confirm password">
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
let iti;

document.addEventListener("DOMContentLoaded", function(){

const form = document.getElementById("formTambah");
const input = document.getElementById("whatsappFormatted");
const raw = document.getElementById("whatsapp");

if(!input || !raw) return;

iti = window.intlTelInput(input,{
initialCountry:"id",
separateDialCode:true,
preferredCountries:["id","my","sg","ph"],
loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.11/build/js/utils.js")
});

function updateHidden(){

let number = input.value.replace(/\D/g,"");

const country = iti.getSelectedCountryData();
const dialCode = country.dialCode;

if(number.startsWith("0")){
number = number.substring(1);
}

if(!number.startsWith(dialCode)){
number = dialCode + number;
}

raw.value = number;

}

const oldNumber = raw.value;

if(oldNumber){

iti.setNumber("+" + oldNumber);

const dialCode = iti.getSelectedCountryData().dialCode;

let display = oldNumber;

if(display.startsWith(dialCode)){
display = display.substring(dialCode.length);
}

input.value = display;

}

input.addEventListener("input",updateHidden);
input.addEventListener("countrychange",updateHidden);
input.addEventListener("blur",updateHidden);

if(form){
form.addEventListener("submit",function(e){

updateHidden();

let hasError=false;

const nama=form.querySelector('[name="nama"]');
const username=form.querySelector('[name="username"]');
const email=form.querySelector('[name="email"]');
const balance=form.querySelector('[name="balance"]');
const role=form.querySelector('[name="role"]');
const whatsapp=input;

if(!nama.value.trim()){
document.getElementById('namaErr').textContent='Nama adalah field yang wajib di isi';
hasError=true;
}else{
document.getElementById('namaErr').textContent='';
}

if(!username.value.trim()){
document.getElementById('usernameErr').textContent='Username adalah field yang wajib di isi';
hasError=true;
}else{
document.getElementById('usernameErr').textContent='';
}

if(!email.value.trim()){
document.getElementById('emailErr').textContent='Email adalah field yang wajib di isi';
hasError=true;
}else{
document.getElementById('emailErr').textContent='';
}

if(!whatsapp.value.trim()){
document.getElementById('whatsappErr').textContent='No. whatsapp adalah field yang wajib di isi';
hasError=true;
}else{
document.getElementById('whatsappErr').textContent='';
}

if(!balance.value.trim()){
document.getElementById('saldoErr').textContent='Saldo adalah field yang wajib di isi';
hasError=true;
}else{
document.getElementById('saldoErr').textContent='';
}

if(!role.value.trim()){
document.getElementById('roleErr').textContent='Role adalah field yang wajib di isi';
hasError=true;
}else{
document.getElementById('roleErr').textContent='';
}

if(hasError){
e.preventDefault();
}

});
}

});
</script>

  <?= $this->endSection(); ?>
