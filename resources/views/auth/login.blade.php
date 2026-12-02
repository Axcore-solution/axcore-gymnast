<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log in - Gymnast</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  *{box-sizing:border-box}
  body{margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center; background:#f7f7fb; font-family:"Inter",sans-serif;}
  .box{background:#fff; border:1px solid #e6e7ef; border-radius:18px; padding:32px; width:100%; max-width:380px; box-shadow:0 20px 40px -20px rgba(16,19,31,0.15);}
  h1{font-family:"Space Grotesk"; font-size:22px; margin:0 0 4px;}
  p.sub{color:#5b637a; font-size:14px; margin:0 0 20px;}
  label{display:block; font-size:12px; font-weight:700; color:#2b3147; margin:14px 0 5px;}
  input{width:100%; box-sizing:border-box; padding:11px 12px; border-radius:10px; border:1px solid #d4d6e3; font-size:14px;}
  .err{color:#c23b3b; font-size:12px; margin-top:4px;}
  button{width:100%; margin-top:20px; padding:12px; border-radius:10px; border:0; background:#4b3de0; color:#fff; font-weight:700; font-size:14px; cursor:pointer;}
  button:hover{background:#3d2fc4}
  .g{width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#4b3de0,#22c3ab); margin-bottom:12px;}
</style>
</head>
<body>
<div class="box">
  <div class="g"></div>
  <h1>Log in to Gymnast</h1>
  <p class="sub">Use the login details we sent you after your demo.</p>
  @error('email')<div class="err">{{ $message }}</div>@enderror
  <form method="POST" action="{{ route('login') }}">
    @csrf
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    <button type="submit">Log in</button>
  </form>
</div>
</body>
</html>
