<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Masuk Admin | TransFamily Bakery</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
<style>
:root{--blue:#2257A5;--red:#E53935;--yellow:#FFC83D;--cream:#FFF7E6;--navy:#17324D;--line:#e1e7f0;--muted:#64758a}
*{box-sizing:border-box}
body{display:grid;place-items:center;min-height:100vh;margin:0;padding:24px;background:var(--cream);color:var(--navy);font-family:Inter,Arial,sans-serif}
.login-shell{display:grid;grid-template-columns:1fr 1fr;width:min(920px,100%);overflow:hidden;border:1px solid rgba(23,50,77,.08);border-radius:26px;background:#fff;box-shadow:0 24px 70px rgba(23,50,77,.16)}
.login-story{position:relative;display:flex;flex-direction:column;justify-content:space-between;min-height:520px;overflow:hidden;padding:38px;background:var(--blue);color:#fff}
.login-story:after{content:'';position:absolute;right:-110px;bottom:-130px;width:340px;height:340px;border:38px solid rgba(255,255,255,.1);border-radius:50%}
.login-brand{position:relative;z-index:1;display:grid;gap:15px}
.login-brand img{width:135px;height:65px;object-fit:contain;object-position:left center;filter:brightness(0) invert(1)}
.login-brand span{color:var(--yellow);font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase}
.login-story h2{position:relative;z-index:1;max-width:380px;margin:0 0 12px;font:700 clamp(28px,4vw,43px)/1.15 Poppins,Arial,sans-serif}
.login-story p{position:relative;z-index:1;max-width:380px;color:rgba(255,255,255,.82);font-size:14px;line-height:1.75}
.login-form{align-self:center;padding:clamp(25px,5vw,55px)}
.login-form h1{margin:0 0 7px;font:700 29px Poppins,Arial,sans-serif}
.login-form>p{margin:0 0 22px;color:var(--muted);font-size:13px}
.login-form label{display:block;margin:14px 0 6px;font-size:12px;font-weight:700}
.login-form input[type=email],.login-form input[type=password],.login-form input[type=text]{width:100%;min-height:46px;padding:11px 13px;border:1px solid var(--line);border-radius:11px;background:#fbfcfe;color:var(--navy);font:inherit}
.login-form input:focus{outline:2px solid rgba(34,87,165,.2);border-color:var(--blue)}
.password-field{position:relative}.password-field input{padding-right:84px!important}
.password-toggle{position:absolute;right:9px;top:50%;padding:5px;border:0;background:none;color:var(--blue);font:600 10px Inter,Arial,sans-serif;cursor:pointer;transform:translateY(-50%)}
.remember{display:flex;align-items:center;gap:8px;margin-top:13px;font-size:11px}
.submit{width:100%;min-height:47px;margin-top:20px;border:0;border-radius:11px;background:var(--red);color:#fff;font:700 13px Inter,Arial,sans-serif;cursor:pointer}
.submit:hover{background:#c92e2b}
.err{margin:12px 0;padding:10px 12px;border:1px solid #f4c4bf;border-radius:9px;background:#fff0ee;color:#a62620;font-size:12px}
.back-link{display:block;margin-top:17px;color:var(--blue);font-size:11px;text-align:center}
@media(max-width:680px){body{padding:12px}.login-shell{grid-template-columns:1fr;border-radius:20px}.login-story{min-height:210px;padding:23px}.login-story h2{font-size:25px}.login-story p{font-size:12px}.login-brand img{width:105px;height:42px}.login-form{padding:26px 22px}.login-form h1{font-size:25px}}
</style>
</head>
<body>
<main class="login-shell">
 <section class="login-story">
  <div class="login-brand">
   @if (file_exists(public_path('images/logo.webp')))<img src="{{ asset('images/logo.webp') }}" alt="Trans Family Bakery">@endif
   <span>Area khusus staf</span>
  </div>
  <div><h2>Kelola promo dan cerita kami.</h2><p>Masuk untuk mengatur konten yang tampil di website Trans Family Bakery.</p></div>
 </section>
 <form class="login-form" method="POST" action="{{ route('admin.login.post') }}">
  @csrf
  <h1>Masuk Admin</h1>
  <p>Gunakan akun staf Trans Family Bakery.</p>
  @if ($errors->any())<div class="err" role="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
  <label for="email">Email</label>
  <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
  <label for="password">Kata sandi</label>
  <div class="password-field"><input id="password" type="password" name="password" autocomplete="current-password" required><button class="password-toggle" type="button" aria-controls="password" aria-label="Tampilkan kata sandi">Lihat</button></div>
  <label class="remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
  <button class="submit" type="submit">Masuk →</button>
  <a class="back-link" href="{{ route('home') }}">← Kembali ke website</a>
 </form>
</main>
<script>
document.querySelector('.password-toggle').addEventListener('click', function () {
    var password = document.getElementById('password');
    var visible = password.type === 'password';
    password.type = visible ? 'text' : 'password';
    this.textContent = visible ? 'Sembunyikan' : 'Lihat';
    this.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
});
</script>
</body>
</html>
