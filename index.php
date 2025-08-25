<?php
require __DIR__.'/config.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name']);
  if ($name) {
    $stmt = $pdo->prepare("INSERT INTO participants (name, position) VALUES (?, 'Government')");
    $stmt->execute([$name]);
    $_SESSION['participant_id'] = $pdo->lastInsertId();
    $_SESSION['participant_name'] = $name;
    header("Location: motion.php");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>UCDS</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#fbcd61]">
  <div class="relative mt-20"> 
    <img src="Burunghantu.png" alt="Owl" class="absolute -top-36 left-1/2 -translate-x-1/2 w-48 h-auto -z-10" />
    
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md text-center relative">
      <img src="Logo.png" alt="Owl" class="w-48 h-auto mx-auto mb-6" />
      <h1 class="text-2xl font-bold text-[#f07e0b] mb-6">Masukkan Nama</h1>
      <form method="post" class="space-y-4">
        <input type="text" name="name" placeholder="Contoh: Mario Ruby Ariesusandi" required
          class="w-full p-3 rounded-xl border focus:ring-2 focus:ring-[#f39221] outline-none" />
        <button type="submit" class="w-full py-3 rounded-xl font-bold text-white bg-[#f39221] hover:bg-[#f07e0b] transition">
          Lanjut
        </button>
      </form>
      
      <div class="mt-4">
        <a href="result.php" class="text-[#f39221] hover:text-[#f07e0b] font-medium transition">
          Lihat Semua Argumen →
        </a>
      </div>
    </div>
  </div>
</body>
</html>
