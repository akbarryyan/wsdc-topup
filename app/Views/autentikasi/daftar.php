<?= $this->extend("autentikasi/template") ?>
<?= $this->section("content") ?>



<div class="relative flex bg-background">
  <div class="absolute left-4 top-4 z-50"><a class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80 h-9 w-9" type="button" style="outline:none" href="<?= base_url() ?>"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x h-5 w-5">
        <path d="M18 6 6 18"></path>
        <path d="m6 6 12 12"></path>
      </svg></a></div>
  <div class="flex min-h-dvh w-full flex-col items-center justify-center gap-8 px-4 py-20 md:w-[550px] md:px-20">
    <div class="mx-auto w-full max-w-md space-y-8 lg:mx-0">
      <div>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-foreground sm:text-3xl">Daftar</h2>
        <p class="mt-2 text-sm text-foreground">Masukkan informasi pendaftaran yang valid.</p>
      </div>
      <form id="sign-upForm" class="mt-8 space-y-6" action="<?= base_url(
        "id-id/sign-up/validasi"
      ) ?>" method="post">
        <div class="space-y-3 rounded-md shadow-sm">
          <div class="flex space-x-4">
            <div class="w-1/2"><label for="name" class="block text-xs font-medium text-foreground pb-2">Nama lengkap</label>
              <div class="flex w-full flex-col items-start"><input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="text" placeholder="Nama lengkap" name="nama" id="name"></div><span class="text-xs text-destructive" id="nameErr"></span>
            </div>
            <div class="w-1/2"><label for="username" class="block text-xs font-medium text-foreground pb-2">Username</label>
              <div class="flex w-full flex-col items-start"><input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="text" placeholder="Username" name="username" id="username"></div><span class="text-xs text-destructive" id="usernameErr"></span>
            </div>
          </div>
          <div><label for="email" class="block text-xs font-medium text-foreground pb-2">Alamat email</label>
            <div class="flex w-full flex-col items-start"><input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="text" placeholder="Alamat email" name="email" id="email"></div><span class="text-xs text-destructive" id="emailErr"></span>
          </div>
          <div>
<label class="block text-xs font-medium text-foreground pb-2">
Nomor WhatsApp
</label>

<input type="hidden" name="whatsapp" id="whatsappRaw">

<input
type="tel"
id="whatsappFormatted"
class="flex h-9 w-full rounded-md border border-input bg-input px-3 py-2 text-xs"
placeholder="Masukkan nomor WhatsApp">

<span class="text-xs text-destructive" id="whatsappErr"></span>
</div>
          <div class="flex space-x-4">
            <div class="w-1/2"><label for="password" class="block text-xs font-medium text-foreground pb-2">Kata sandi</label>
              <div class="relative">
                <div class="flex w-full flex-col items-start"><input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="password" id="password" placeholder="Kata sandi" name="password"></div><button type="button" class="text-murky-700 absolute right-4 top-0 z-20 h-full" onclick="togglePassword1()"><svg id="iconEye1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                  </svg></button>
              </div><span class="text-xs text-destructive" id="passwordErr"></span>
            </div>
            <div class="w-1/2"><label for="confirm" class="block text-xs font-medium text-foreground pb-2">Konfirmasi kata sandi</label>
              <div class="relative">
                <div class="flex w-full flex-col items-start"><input class="relative block h-9 w-full appearance-none rounded-lg border border-border bg-input px-3 text-xs text-foreground placeholder-muted-foreground/50 focus:z-10 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:opacity-75" type="password" id="confirm" placeholder="Konfirmasi kata sandi" name="confirm"></div><button type="button" class="text-murky-700 absolute right-4 top-0 z-20 h-full" onclick="togglePassword2()"><svg id="iconEye2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                  </svg></button>
              </div><span class="text-xs text-destructive" id="confirmErr"></span>
            </div>
          </div>
        </div>
        <div class="flex items-center justify-between">
          <div class="flex items-center"><input type="checkbox" class="h-4 w-4 cursor-pointer rounded border bg-background text-primary focus:ring-primary focus:ring-offset-background" id="tac"><label for="tac" class="block text-xs font-medium text-foreground ml-3 block select-none text-sm text-foreground">Saya setuju dengan <a class="text-primary" href="<?= base_url(
            "id-id/privacy-policy"
          ) ?>" style="outline: none;">Syarat dan Ketentuan</a> dan <a class="text-primary" href="<?= base_url(
  "id-id/terms-and-condition"
) ?>" style="outline: none;">Kebijakan Pribadi</a>.</label></div>
        </div><span class="text-xs text-destructive" id="tacErr"></span>
        <div><button class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 group relative flex w-full hover:bg-primary/75" type="submit"><span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="h-5 w-5 text-primary-foreground transition-colors group-hover:text-primary-foreground/75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"></path>
              </svg></span>Daftar</button></div>
        <div class="relative mt-6">
          <div class="relative flex justify-center text-sm"><span class="px-2 text-foreground">Sudah memiliki akun? <a class="font-semibold text-primary" href="<?= base_url(
            "id-id/sign-in"
          ) ?>" style="outline: none;">Masuk</a></span></div>
        </div>
      </form>
    </div>
    <div class="mx-auto flex w-full max-w-md flex-col gap-8 lg:mx-0"><span class="flex w-auto">
        <div data-orientation="horizontal" role="none" class="bg-border h-[1px] w-full my-2 shrink"></div><span class="whitespace-nowrap px-4 text-sm">Atau lanjutkan dengan</span>
        <div data-orientation="horizontal" role="none" class="bg-border h-[1px] w-full my-2 shrink"></div>
      </span><a href="<?= base_url(
        "id-id/auth/google"
      ) ?>" class="inline-flex items-center justify-center whitespace-nowrap transition-all rounded-lg shadow-sm text-sm font-medium ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-border/50 bg-transparent hover:bg-accent/75 hover:text-accent-foreground h-9 px-4 py-2 group relative flex w-full rounded-lg text-sm" type="button"><span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 48 48" class="h-5 w-5">
            <path fill="#fbc02d" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12 s5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24s8.955,20,20,20 s20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path>
            <path fill="#e53935" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039 l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path>
            <path fill="#4caf50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36 c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path>
            <path fill="#1565c0" d="M43.611,20.083L43.595,20L42,20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571 c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
          </svg></span>Google</a></div>
  </div>
  <div class="hidden flex-1 md:flex">
    <div class="size-full bg-primary"></div>
  </div>
</div>

<script>
  function togglePassword1() {
    const input = document.getElementById("password");
    const icon = document.getElementById("iconEye1");

    const eyeOpen = `
      <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
    `;

    const eyeClosed = `
      <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
    `;

    if (input.type === "password") {
      input.type = "text";
      icon.innerHTML = eyeOpen;
    } else {
      input.type = "password";
      icon.innerHTML = eyeClosed;
    }
  }

  function togglePassword2() {
    const input = document.getElementById("confirm");
    const icon = document.getElementById("iconEye2");

    const eyeOpen = `
      <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
    `;

    const eyeClosed = `
      <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
    `;

    if (input.type === "password") {
      input.type = "text";
      icon.innerHTML = eyeOpen;
    } else {
      input.type = "password";
      icon.innerHTML = eyeClosed;
    }
  }
</script>

<?php if (session()->getFlashdata("error")): ?>
  <?php foreach (session()->getFlashdata("error") as $error): ?>
    <script>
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
      showToastrJquery("error", "<?php echo $error; ?>.");
    </script>
  <?php endforeach; ?>
<?php endif; ?>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const formattedInput = document.getElementById("whatsappFormatted");
    const rawInput = document.getElementById("whatsappRaw");

    const nameInput = document.getElementById("name");
    const usernameInput = document.getElementById("username");
    const emailInput = document.getElementById("email");
    const whatsappInput = document.getElementById("whatsappFormatted");
    const passwordInput = document.getElementById("password");
    const confirmPasswordInput = document.getElementById("confirm");
    const checkbox = document.getElementById("tac");


    document.getElementById("sign-upForm").addEventListener("submit", function(e) {
      let hasError = false;
      rawInput.value = formattedInput.value.replace(/\D/g, "");

      if (!nameInput.value.trim()) {
        document.getElementById('nameErr').textContent = "Nama adalah field yang wajib diisi";
        hasError = true;
      } else {
        document.getElementById('nameErr').textContent = "";
      }

      if (!usernameInput.value.trim()) {
        document.getElementById('usernameErr').textContent = "Username adalah field yang wajib diisi";
        hasError = true;
      } else {
        document.getElementById('usernameErr').textContent = "";
      }

      if (!emailInput.value.trim()) {
        document.getElementById('emailErr').textContent = "Alamat email adalah field yang wajib diisi";
        hasError = true;
      } else {
        document.getElementById('emailErr').textContent = "";
      }

      if (!whatsappInput.value.trim()) {
        document.getElementById('whatsappErr').textContent = "No. WhatsApp adalah field yang wajib diisi";
        hasError = true;
      } else {
        document.getElementById('whatsappErr').textContent = "";
      }

      if (!passwordInput.value.trim()) {
        document.getElementById('passwordErr').textContent = "Password adalah field yang wajib diisi";
        hasError = true;
      } else {
        document.getElementById('passwordErr').textContent = "";
      }

      if (!confirmPasswordInput.value.trim()) {
        hasError = true;
      } else if (confirmPasswordInput.value !== passwordInput.value) {
        document.getElementById('confirmErr').textContent = "Password field tidak sama";
        hasError = true;
      } else {
        document.getElementById('confirmErr').textContent = "";
      }

      if (!checkbox.checked) {
        document.getElementById('tacErr').textContent = "Kamu harus menyetujui syarat dan ketentuan ini";
        hasError = true;
      } else {
        document.getElementById('tacErr').textContent = "";
      }

      if (hasError) {
        e.preventDefault();
      }
    });
  });
</script>

<script>
let iti;

document.addEventListener("DOMContentLoaded", function(){

const form = document.getElementById("sign-upForm");
const input = document.getElementById("whatsappFormatted");
const raw = document.getElementById("whatsappRaw");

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

input.addEventListener("input",updateHidden);
input.addEventListener("countrychange",updateHidden);
input.addEventListener("blur",updateHidden);

if(form){
form.addEventListener("submit",function(){
updateHidden();
});
}

});
</script>

<?= $this->endSection() ?>
