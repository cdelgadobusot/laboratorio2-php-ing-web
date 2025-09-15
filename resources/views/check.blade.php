<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Check Laravel + MAMP</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,sans-serif;
         margin:40px; line-height:1.45; background:#f7fafc}
    .card{background:white; border-radius:16px; padding:28px; box-shadow:0 8px 30px rgba(0,0,0,0.08); max-width:720px}
    h1{margin:0 0 12px}
    code{background:#edf2f7; padding:2px 6px; border-radius:6px}
    .ok{color:#16a34a; font-weight:600}
    .bad{color:#dc2626; font-weight:600}
    ul{padding-left:20px}
  </style>
</head>
<body>
  <div class="card">
    <h1>✅ Laravel + MAMP OK</h1>
    <p>Si ves esta página, routing y Blade funcionan.</p>
    <ul>
      <li>APP_NAME: <code>{{ config('app.name') }}</code></li>
      <li>ENV: <code>{{ app()->environment() }}</code></li>
      <li>PHP: <code>{{ PHP_VERSION }}</code></li>
      <li>Ahora: <code>{{ now() }}</code></li>
    </ul>
  </div>
</body>
</html>
