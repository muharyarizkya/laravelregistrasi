<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin — RegistrasiMobile</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',sans-serif;background:#0F0F1A;color:#E2E8F0;min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
.bg-orbs{position:absolute;inset:0;pointer-events:none}
.orb{position:absolute;border-radius:50%;filter:blur(80px);opacity:.25}
.orb1{width:400px;height:400px;background:#6C63FF;top:-100px;left:-100px}
.orb2{width:350px;height:350px;background:#A855F7;bottom:-80px;right:-80px}
.orb3{width:250px;height:250px;background:#10B981;top:50%;left:50%;transform:translate(-50%,-50%)}
.card{position:relative;z-index:1;background:rgba(26,26,46,.9);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.08);border-radius:20px;padding:48px 40px;width:100%;max-width:420px;box-shadow:0 24px 64px rgba(0,0,0,.5)}
.brand{text-align:center;margin-bottom:36px}
.brand-logo{width:64px;height:64px;background:linear-gradient(135deg,#6C63FF,#A855F7);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:28px;color:#fff;margin:0 auto 16px}
.brand h1{font-size:24px;font-weight:800}
.brand p{color:#94A3B8;font-size:14px;margin-top:4px}
.alert-error{background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);border-radius:10px;padding:12px 16px;color:#F87171;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:8px}
.form-group{margin-bottom:18px}
label{display:block;font-size:13px;font-weight:600;color:#94A3B8;margin-bottom:8px}
.input-wrap{position:relative}
.input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#64748B;font-size:14px}
input{width:100%;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:12px 14px 12px 40px;color:#E2E8F0;font-size:14px;font-family:'Inter',sans-serif;transition:.2s}
input:focus{outline:none;border-color:#6C63FF;background:rgba(108,99,255,.1)}
input::placeholder{color:#475569}
.btn-login{width:100%;background:linear-gradient(135deg,#6C63FF,#A855F7);border:none;border-radius:10px;padding:13px;color:#fff;font-size:15px;font-weight:700;cursor:pointer;margin-top:8px;transition:.2s;font-family:'Inter',sans-serif}
.btn-login:hover{opacity:.9;transform:translateY(-1px)}
.divider{text-align:center;color:#475569;font-size:12px;margin-top:20px}
.default-creds{background:rgba(108,99,255,.1);border:1px solid rgba(108,99,255,.2);border-radius:8px;padding:10px 14px;margin-top:16px;font-size:12px;color:#94A3B8;text-align:center}
.default-creds code{color:#A78BFA;font-weight:600}
</style>
</head>
<body>
<div class="bg-orbs">
  <div class="orb orb1"></div>
  <div class="orb orb2"></div>
  <div class="orb orb3"></div>
</div>
<div class="card">
  <div class="brand">
    <div class="brand-logo"><i class="fas fa-wifi"></i></div>
    <h1>Admin Panel</h1>
    <p>RegistrasiMobile Management System</p>
  </div>

  @if($errors->has('login'))
    <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first('login') }}</div>
  @endif

  <form action="{{ route('admin.login.post') }}" method="POST">
    @csrf
    <div class="form-group">
      <label for="username">Username</label>
      <div class="input-wrap">
        <i class="fas fa-user"></i>
        <input type="text" id="username" name="username" placeholder="Masukkan username" value="{{ old('username') }}" required autocomplete="username">
      </div>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <div class="input-wrap">
        <i class="fas fa-lock"></i>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
      </div>
    </div>
    <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> &nbsp;Masuk ke Admin Panel</button>
  </form>

  <div class="default-creds">
    Default: <code>admin</code> / <code>admin123</code>
  </div>
</div>
</body>
</html>
