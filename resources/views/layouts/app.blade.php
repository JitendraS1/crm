<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.json">
    <title>LandERP ULTRA PRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {--primary:#0C2C55;--secondary:#296374;--accent:#629FAD;--bg:#EDEDCE;--highlight:#571184;}
        body{background:var(--bg);} .navbar{background:var(--primary)!important}
        .card-header{background:var(--secondary);color:#fff}.btn-primary{background:var(--primary);border-color:var(--primary)}
        .text-highlight{color:var(--highlight)}
        .status-Available{background:#198754;color:white}.status-Sold{background:#dc3545;color:white}.status-Hold{background:#ffc107}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/dashboard">LandERP ULTRA PRO</a>
  </div>
</nav>
<main class="container py-4">@yield('content')</main>
<script>
if ('serviceWorker' in navigator) { navigator.serviceWorker.register('/service-worker.js'); }
</script>
</body>
</html>
