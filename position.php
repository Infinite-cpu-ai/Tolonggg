<?php
require __DIR__.'/config.php';
if (!isset($_SESSION['participant_id'])) { header("Location: index.php"); exit; }

$motion_id = $_GET['motion_id'] ?? null;
if (!$motion_id) {
    header("Location: motion.php");
    exit;
}

// Get motion details
$stmt = $pdo->prepare("SELECT title, description FROM motions WHERE id = ?");
$stmt->execute([$motion_id]);
$motion = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $pos = $_POST['position'] ?? '';
  if (in_array($pos, ['Government','Opposition'])) {
    $stmt = $pdo->prepare("UPDATE participants SET position=? WHERE id=?");
    $stmt->execute([$pos, $_SESSION['participant_id']]);
    $_SESSION['participant_position'] = $pos;
    header("Location: answer.php?motion_id=" . $motion_id);
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pilih Posisi</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#f9bb4c]">
  <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-lg text-center">
    <h1 class="text-2xl font-bold mb-6 text-[#f39221]">Mosi</h1>
    <div class="mb-8">
      <p class="font-semibold mb-2"><?= htmlspecialchars($motion['title']) ?></p>
      <?php if(!empty($motion['description'])): ?>
        <p class="text-gray-600"><?= htmlspecialchars($motion['description']) ?></p>
      <?php endif; ?>
    </div>

    <form method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <input type="hidden" name="motion_id" value="<?= htmlspecialchars($motion_id) ?>">
      <button name="position" value="Government" class="flex flex-col items-center justify-center w-full h-40 rounded-xl bg-[#f39221] hover:bg-[#f07e0b] text-white font-extrabold transition">
        <div class="text-2xl">Government</div>
        <p class="text-sm font-normal mt-2">Mendukung mosi</p>
      </button>
      <button name="position" value="Opposition" class="flex flex-col items-center justify-center w-full h-40 rounded-xl bg-[#f39221] hover:bg-[#f07e0b] text-white font-extrabold transition">
        <div class="text-2xl">Opposition</div>
        <p class="text-sm font-normal mt-2">Menolak mosi</p>
      </button>
    </form>
  </div>
</body>
</html>
