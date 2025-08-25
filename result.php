<?php
require __DIR__.'/config.php';
if (!isset($_SESSION['participant_id'])) { 
    header("Location: index.php"); 
    exit; 
}

// Get all motions with their statistics
$stmt = $pdo->prepare("
    SELECT 
        m.id,
        m.title,
        m.description,
        COUNT(CASE WHEN p.position = 'Government' THEN 1 END) as gov_count,
        COUNT(CASE WHEN p.position = 'Opposition' THEN 1 END) as opp_count,
        COUNT(*) as total_count
    FROM motions m
    LEFT JOIN answers a ON m.id = a.motion_id
    LEFT JOIN participants p ON a.participant_id = p.id
    GROUP BY m.id, m.title
    ORDER BY m.id DESC
");
$stmt->execute();
$motions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get arguments if motion is selected
$selected_motion = isset($_GET['motion']) ? $_GET['motion'] : null;
$selected_side = isset($_GET['side']) ? $_GET['side'] : null;

if ($selected_motion && $selected_side) {
    $args_stmt = $pdo->prepare("
        SELECT 
            a.argument,
            p.name as participant_name,
            DATE_FORMAT(a.created_at, '%d %M %Y %H:%i') as formatted_date
        FROM answers a
        JOIN participants p ON p.id = a.participant_id
        WHERE a.motion_id = ? AND p.position = ?
        ORDER BY a.created_at DESC
    ");
    $args_stmt->execute([$selected_motion, $selected_side]);
    $arguments = $args_stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Debat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root{ --c1:#f39221; --c2:#f9bb4c; --c3:#f6a637; --c4:#f07e0b; --c5:#fbcd61; }
    </style>
</head>
<body class="min-h-screen bg-[#fff7e6] p-6">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-extrabold text-center mb-8" style="color:var(--c1)">Hasil Debat</h1>
        
        <div class="space-y-6">
            <?php foreach($motions as $motion): ?>
                <?php 
                    $total = $motion['total_count'] ?: 1;
                    $gov_percent = ($motion['gov_count'] / $total) * 100;
                    $opp_percent = ($motion['opp_count'] / $total) * 100;
                ?>
                <div class="bg-white rounded-2xl shadow p-6">
                    <h2 class="font-bold text-xl text-[var(--c1)] mb-4"><?= htmlspecialchars($motion['title']) ?></h2>
                    
                    <!-- Progress Bar -->
                    <div class="h-8 flex rounded-xl overflow-hidden mb-4">
                        <a href="?motion=<?= $motion['id'] ?>&side=Government" 
                           class="h-full bg-[var(--c1)] hover:bg-[var(--c4)] transition-colors"
                           style="width: <?= $gov_percent ?>%">
                            <div class="h-full flex items-center justify-center text-white text-sm">
                                <?= round($gov_percent) ?>%
                            </div>
                        </a>
                        <a href="?motion=<?= $motion['id'] ?>&side=Opposition" 
                           class="h-full bg-[var(--c2)] hover:bg-[var(--c3)] transition-colors"
                           style="width: <?= $opp_percent ?>%">
                            <div class="h-full flex items-center justify-center text-white text-sm">
                                <?= round($opp_percent) ?>%
                            </div>
                        </a>
                    </div>
                    
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Government (<?= $motion['gov_count'] ?>)</span>
                        <span>Opposition (<?= $motion['opp_count'] ?>)</span>
                    </div>

                    <!-- Arguments Section -->
                    <?php if($selected_motion == $motion['id'] && isset($arguments)): ?>
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="font-bold mb-4">
                                Argumen <?= $selected_side == 'Government' ? 'Government' : 'Opposition' ?>:
                            </h3>
                            <div class="space-y-4">
                                <?php foreach($arguments as $arg): ?>
                                    <div class="bg-gray-50 rounded-xl p-4">
                                        <div class="flex justify-between mb-2">
                                            <span class="font-semibold"><?= htmlspecialchars($arg['participant_name']) ?></span>
                                            <span class="text-sm text-gray-500"><?= $arg['formatted_date'] ?></span>
                                        </div>
                                        <p class="text-gray-700"><?= nl2br(htmlspecialchars($arg['argument'])) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-8">
            <a href="index.php" class="inline-block px-6 py-3 bg-[var(--c1)] hover:bg-[var(--c4)] text-white font-bold rounded-xl transition">
                Main Lagi
            </a>
        </div>
    </div>
</body>
</html>
