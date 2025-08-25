<?php
require __DIR__.'/config.php';
if (!isset($_SESSION['participant_id'])) { header("Location: index.php"); exit; }


$motion_id = $_GET['motion_id'] ?? $_POST['motion_id'] ?? null;
if (!$motion_id) { 
    error_log("Gagal");
    header("Location: motion.php"); 
    exit; 
}
$motion_id = (int)$motion_id;


$stmt = $pdo->prepare("SELECT id, title, description FROM motions WHERE id=?");
$stmt->execute([$motion_id]);
$motion = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$motion) { die("Motion tidak ditemukan."); }


if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['argument'])) {
  $argument = trim($_POST['argument']);
  if ($argument !== '') {
    $ins = $pdo->prepare("INSERT INTO answers (participant_id, motion_id, argument) VALUES (?,?,?)");
    $ins->execute([$_SESSION['participant_id'], $motion_id, $argument]);
    header("Location: result.php");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Isi Argumen</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  :root{ --c1:#f39221; --c2:#f9bb4c; --c3:#f6a637; --c4:#f07e0b; --c5:#fbcd61; }
</style>
</head>
<body class="min-h-screen bg-[#fff7e6] flex items-center justify-center p-6">
  <div class="w-full max-w-2xl bg-white rounded-2xl shadow p-8">
    <h1 class="text-2xl font-extrabold text-center mb-4" style="color:var(--c1)">Mosi</h1>
    <p class="text-center font-semibold mb-2"><?= htmlspecialchars($motion['title'],ENT_QUOTES) ?></p>
    <?php if(!empty($motion['description'])): ?>
      <p class="text-center text-gray-600 mb-6"><?= htmlspecialchars($motion['description'],ENT_QUOTES) ?></p>
    <?php endif; ?>

    <div class="text-center mb-6">
      <div class="flex justify-center gap-4">
        <span class="inline-block px-4 py-2 rounded-xl font-bold text-white bg-[var(--c1)]">
          Posisi: <?= htmlspecialchars($_SESSION['participant_position']) ?>
        </span>
      </div>
    </div>

    <form method="post" class="space-y-4" id="argumentForm">
      <input type="hidden" name="motion_id" value="<?= $motion_id ?>">
      
      <div class="flex justify-between items-center mb-4">
        <span class="font-bold text-[var(--c1)]">Waktu Tersisa:</span>
        <span id="timer" class="text-xl font-bold text-[var(--c4)]">01:00</span>
      </div>
      
      <textarea name="argument" id="argumentText" rows="5" required
        class="w-full p-3 rounded-xl border focus:ring-2 focus:ring-[var(--c1)] outline-none"
        placeholder="Tulis argumenmu di sini..."></textarea>
      <button type="submit" class="w-full py-3 rounded-xl font-bold text-white bg-[var(--c1)] hover:bg-[var(--c4)] transition">
        Simpan Jawaban
      </button>
    </form>
    <div id="warningModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
      <div class="bg-white p-6 rounded-xl max-w-md w-full mx-4">
        <h3 class="text-xl font-bold mb-4 text-[var(--c4)]">Waktu Habis!</h3>
        <p class="mb-6">Apakah Anda ingin submit jawaban sekarang atau lanjut mengerjakan?</p>
        <div class="flex space-x-4">
          <button id="submitNow" class="flex-1 py-2 bg-[var(--c1)] text-white rounded-lg">Submit Sekarang</button>
          <button id="continue" class="flex-1 py-2 bg-gray-200 rounded-lg">Lanjut</button>
        </div>
      </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
      const timerDisplay = document.getElementById('timer');
      const form = document.getElementById('argumentForm');
      const modal = document.getElementById('warningModal');
      const submitBtn = document.getElementById('submitNow');
      const continueBtn = document.getElementById('continue');
      const textarea = document.getElementById('argumentText');
      
      let timeLeft = 60; 
      let warningCount = 0;
      let intervalId = null;
      let extraTimeInterval = null;
      
      textarea.addEventListener('focus', function() {
        if (!intervalId) {
          startTimer();
        }
      });

      function startTimer() {
        intervalId = setInterval(updateTimer, 1000);
      }

      function updateTimer() {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timerDisplay.textContent = `${String(minutes).padStart(1, '0')}:${String(seconds).padStart(1, '0')}`;
        
        if (timeLeft <= 0) {
          clearInterval(intervalId);
          showWarning();
        }
        timeLeft--;
      }

      function showWarning() {
        modal.classList.remove('hidden');
      }

      submitBtn.addEventListener('click', function() {
        form.submit();
      });

      continueBtn.addEventListener('click', function() {
        modal.classList.add('hidden');
        warningCount = 0;
        
        if (extraTimeInterval) {
          clearInterval(extraTimeInterval);
        }
        
        extraTimeInterval = setInterval(() => {
          warningCount++;
          showWarning();
          
          if (warningCount >= 3) {
            clearInterval(extraTimeInterval);
            form.submit();
          }
        }, 10000); 
      });

      form.addEventListener('submit', function(e) {
        if (intervalId) {
          clearInterval(intervalId);
        }
        if (extraTimeInterval) {
          clearInterval(extraTimeInterval);
        }
      });
    });
    </script>
  </div>
</body>
</html>
