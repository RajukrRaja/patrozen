<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Page not found | Patrozen</title>
<meta name="robots" content="noindex,follow">
<link rel="icon" type="image/png" href="{{ asset('apple-touch-icon.png') }}">
<style>
body{margin:0;background:#080912;color:#f5f7fb;font:16px/1.65 system-ui,sans-serif}
.wrap{max-width:860px;margin:auto;padding:24px clamp(20px,4vw,48px) 64px}
header{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;padding:14px 0;border-bottom:1px solid #51465f}
header a{color:#a9e8cf;text-decoration:none;font-weight:700}
nav{display:flex;gap:18px;flex-wrap:wrap}nav a{color:#dce0e9;font-weight:600}
main{padding:56px 0 32px}h1{font-size:clamp(34px,6vw,56px);line-height:1.1;margin:0 0 16px}
p{color:#c9cede;max-width:60ch}.actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:26px}
.actions a{padding:12px 20px;border-radius:9px;background:linear-gradient(115deg,#6647d6,#385dbd);color:#fff;text-decoration:none;font-weight:700}
.actions a.alt{background:transparent;border:1px solid #54b99f;color:#a3f0d4}
footer{border-top:1px solid #51465f;padding-top:18px;color:#aab2c4;font-size:14px}
footer a{color:#a9e8cf}
</style>
</head>
<body>
<div class="wrap">
<header>
  <a href="{{ route('home') }}">Patrozen</a>
  <nav aria-label="Main">
    <a href="{{ route('services.index') }}">Services</a>
    <a href="{{ route('pricing') }}">Pricing</a>
    <a href="{{ route('blog.index') }}">Blog</a>
    <a href="{{ route('contact') }}">Contact</a>
  </nav>
</header>
<main>
  <h1>Page not found</h1>
  <p>The page you are looking for may have moved. Try the homepage, explore our services, or contact us and we will point you to the right place.</p>
  <div class="actions">
    <a href="{{ route('home') }}">Go to homepage</a>
    <a class="alt" href="{{ route('noida') }}">Patrozen in Noida</a>
    <a class="alt" href="{{ route('contact') }}">Contact us</a>
  </div>
</main>
<footer>
  <p>Patrozen · Noida, India · <a href="mailto:info@patrozen.com">info@patrozen.com</a> · <a href="tel:+917903185457">+91 79031 85457</a></p>
</footer>
</div>
</body>
</html>
