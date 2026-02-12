<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>404 Not Found</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="text-center p-4">
    <lottie-player
      src="https://assets2.lottiefiles.com/packages/lf20_qh5z2fdq.json"
      background="transparent"
      speed="1"
      style="width: 300px; height: 300px;"
      loop
      autoplay>
    </lottie-player>
    <h1 class="text-4xl font-bold text-gray-800 mt-4">404 - Halaman Tidak Ditemukan</h1>
    <p class="text-lg text-gray-600 mt-2">Ups... Sepertinya halaman yang kamu cari tidak tersedia.</p>
    <a href="{{ url('/') }}" class="mt-6 inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
      Kembali ke Beranda
    </a>
  </div>
</body>
</html>
