<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  @vite('resources/css/app.css')
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    .bg-primary    { background-color: #F0F8FF; }
    .bg-secondary  { background-color: #2F4165; }
    .bg-biru      { background-color: #C8D9E6; }
    .bg-abu     { background-color: #858585; }

    .text-primary   { color: #2F4165; }
    .text-secondary { color: #F0F8FF; }
    .text-abu    { color: #858585; }
    .text-dark      { color: #5E5E5E; }
  </style>
</head>
<body class="bg-biru text-primary">

  <main>
      @yield('content')
  </main>

  @vite('resources/js/app.js')
</body>
</html>
