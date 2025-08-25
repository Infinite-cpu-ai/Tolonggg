<?php
require __DIR__.'/config.php';
if (!isset($_SESSION['participant_id'])) { header("Location: index.php"); exit; }
$motions = $pdo->query("SELECT * FROM motions LIMIT 6")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pilih Mosi</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex flex-col items-center justify-center bg-[#fff7e6]">
  <h1 class="text-3xl font-bold text-[#f39221] mb-6">Mosi Gacha</h1>

  <div id="motionGrid" class="grid grid-cols-3 gap-4 mb-6">
    <?php foreach ($motions as $i=>$m): ?>
      <div id="motion-<?=$i?>" data-motion-id="<?=$m['id']?>" class="w-24 h-24 flex items-center justify-center font-bold text-xl rounded-2xl bg-[#fbcd61] border-4 border-[#f6a637] transition">
        <?=$i+1?>
      </div>
    <?php endforeach; ?>
  </div>

  <button id="startBtn" class="px-6 py-3 bg-[#f39221] hover:bg-[#f07e0b] text-white font-bold rounded-xl">Mulai</button>

<script>
const motions = document.querySelectorAll('[id^="motion-"]');
let interval, activeIndex = -1;

document.getElementById('startBtn').addEventListener('click', ()=>{
  // Disable button while animating
  const startBtn = document.getElementById('startBtn');
  startBtn.disabled = true;
  startBtn.classList.add('opacity-50');

  clearInterval(interval);
  let rounds = Math.floor(Math.random()*20)+20;
  let count = 0;
  let delay = 100; // Start fast
  const maxDelay = 500; // End slow
  
  const animate = () => {
    if (activeIndex >= 0) motions[activeIndex].classList.remove("bg-[#f07e0b]","text-white");
    activeIndex = (activeIndex+1) % motions.length;
    motions[activeIndex].classList.add("bg-[#f07e0b]","text-white");
    count++;

    // Calculate next delay with easing
    if (count > rounds/2) {
      delay = Math.min(maxDelay, delay * 1.2); // Increase delay exponentially
    }

    if (count > rounds) {
      const selectedMotion = motions[activeIndex];
      const motionId = selectedMotion.dataset.motionId;
      
      // Add final "bounce" effect
      setTimeout(() => {
        motions[activeIndex].classList.remove("bg-[#f07e0b]");
        setTimeout(() => {
          motions[activeIndex].classList.add("bg-[#f07e0b]");
          setTimeout(() => {
            window.location.href = `position.php?motion_id=${motionId}`;
          }, 500);
        }, 250);
      }, 175);

    } else {
      setTimeout(animate, delay);
    }
  };

  animate();
});
</script>
</body>
</html>
