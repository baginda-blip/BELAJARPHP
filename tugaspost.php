<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lomba Qoutes</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 min-h-screen flex items-center justify-center">

  <div class="bg-white/90 backdrop-blur-md rounded-2xl shadow-2xl p-8 w-full max-w-md">
    <h2 class="text-2xl font-bold text-center text-indigo-700 mb-6">Daftar Peserta </h2>
    <form action="submit.php" method="POST" class="space-y-5">
      
      <!-- Nama -->
      <div>
        <label for="nama" class="block text-gray-700 font-semibold">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" required
               class="w-full mt-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none" 
               placeholder="Masukkan nama kamu">
      </div>

      <!-- Email -->
      <div>
        <label for="email" class="block text-gray-700 font-semibold">Email</label>
        <input type="email" id="email" name="email" required
               class="w-full mt-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none"
               placeholder="contoh@email.com">
      </div>

      <!-- quotes -->
      <div>
        <label for="pesan" class="block text-gray-700 font-semibold">quotes</label>
        <textarea id="pesan" name="pesan" rows="4" required
                  class="w-full mt-2 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                  placeholder="Tulis pesan kamu di sini..."></textarea>
      </div>

      <!-- Tombol -->
      <button type="submit"
              class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition-all duration-300 font-semibold shadow-lg">
        Kirim Pesan
      </button>

    </form>
  </div>

</body>
</html>
