<?php
// 1. DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "cricket_db");

if ($conn->connect_error) {
    die("<div class='alert alert-danger'>Database Connection Failed: " . $conn->connect_error . "</div>");
}

// Data Fetching
$query = $conn->query("SELECT * FROM matches WHERE id=1");
$data = $query->fetch_assoc();

if (!$data) {
    die("<div class='alert alert-warning'>Match data not found in database. Please reset match from Admin.</div>");
}

// 2. VALUES
$runs = $data['runs'] ?? 0;
$wickets = $data['wickets'] ?? 0;
$balls_bowled = $data['balls'] ?? 0;
$target = $data['target'] ?? 0;
$innings = $data['innings'] ?? 1;
$ball_history = $data['ball_history'] ?? '';
$on_strike = $data['on_strike'] ?? 'striker';

// --- DYNAMIC CALCULATION (FIXED) ---
// Admin panel mein hum 'total_match_balls' save kar rahe hain. 
// Agar wo khali hai tabhi 120 (20 overs) default lega.
$total_match_balls = (!empty($data['total_match_balls'])) ? $data['total_match_balls'] : 120;
$remaining_balls = $total_match_balls - $balls_bowled;

// Safety check: Minus mein na dikhaye
if($remaining_balls < 0) $remaining_balls = 0;

// Over calculation
$overs = floor($balls_bowled / 6) . "." . ($balls_bowled % 6);

// Winning Logic
$win_msg = "";
if($innings == 2) {
    if($runs >= $target && $target > 0) {
        $win_msg = "🏆 " . htmlspecialchars($data['team2'] ?? 'Team B') . " WON THE MATCH!";
    } elseif($wickets >= 10 || ($remaining_balls <= 0 && $runs < $target - 1)) {
        $win_msg = "🏆 " . htmlspecialchars($data['team1'] ?? 'Team A') . " WON THE MATCH!";
    }
}
?>

<style>
    /* Batsman Highlight Style */
    .active-name { color: #007bff; font-weight: bold; }
    .strike-card { border: 2px solid #007bff !important; background-color: #f0f7ff !important; transition: 0.3s; }
    
    /* LIVE BLINKING ANIMATION */
    .blink-live { animation: blinker 1.2s linear infinite; }
    @keyframes blinker { 50% { opacity: 0.2; } }

    /* Ball History Design */
    .ball-circle {
        width: 35px; height: 35px; 
        border-radius: 50%; 
        display: inline-flex; 
        align-items: center; 
        justify-content: center; 
        font-weight: bold; 
        margin: 2px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border: 1px solid #ddd;
        background: white;
    }
    .ball-boundary { background: #28a745 !important; color: white !important; border: none; }
    .ball-wicket { background: #dc3545 !important; color: white !important; border: none; }
    .ball-extra { background: #ffc107 !important; color: black !important; border: none; }
    .ball-freehit { background: #007bff !important; color: white !important; border: none; }

    /* Akshat Raj Branding Footer */
    .dev-footer {
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        margin-top: 20px;
        box-shadow: 0 -5px 15px rgba(0,0,0,0.05);
    }
    .dev-name {
        color: #003366;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 10px;
        text-transform: uppercase;
    }
    .social-links a {
        text-decoration: none;
        margin: 0 10px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
    }
    .social-links img { width: 18px; margin-right: 5px; }
    .tournament-label { font-size: 0.8rem; color: #777; margin-top: 10px; font-style: italic; }
</style>

<div class="card score-card shadow border-0" style="border-radius: 20px; overflow: hidden;">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
        <span class="fw-bold">🏏 <?= ($innings == 1) ? "1ST INNINGS" : "2ND INNINGS" ?></span>
        <span class="badge bg-danger blink-live px-3">● LIVE</span>
    </div>
    
    <div class="card-body text-center">
        <?php if($win_msg): ?>
            <div class="alert alert-success fw-bold h3 border-2 shadow-sm mb-4"><?= $win_msg ?></div>
        <?php endif; ?>

        <h4 class="text-muted text-uppercase mb-3">
            <?= htmlspecialchars($data['team1'] ?? 'Team 1') ?> 
            <span class="small text-danger font-weight-bold mx-2">vs</span> 
            <?= htmlspecialchars($data['team2'] ?? 'Team 2') ?>
        </h4>
        
        <h1 class="display-1 fw-bold mb-0" style="color: #003366; letter-spacing: -2px;">
            <?= $runs ?> - <?= $wickets ?>
        </h1>
        <h3 class="text-secondary mb-2">Overs: <?= $overs ?></h3>

        <?php if($innings == 2 && !$win_msg && $target > 0): ?>
            <div class="alert alert-warning py-2 shadow-sm d-inline-block px-4 rounded-pill">
                <h5 class="mb-0">Target: <strong><?= $target ?></strong> | 
                Need <strong><?= ($target - $runs) ?></strong> runs in <strong><?= $remaining_balls ?></strong> balls</h5>
            </div>
        <?php endif; ?>

        <div class="mt-4 mb-4">
            <p class="small text-muted mb-1 fw-bold text-uppercase">Recent Balls</p>
            <div class="d-flex justify-content-center flex-wrap">
                <?php 
                $history_arr = array_reverse(explode(',', $ball_history));
                $count = 0;
                foreach($history_arr as $ball) {
                    $ball = trim($ball);
                    if($ball === "" || $count >= 8) continue;
                    $class = "";
                    if($ball == '4' || $ball == '6') $class = "ball-boundary";
                    elseif($ball == 'W') $class = "ball-wicket";
                    elseif($ball == 'WD' || $ball == 'NB') $class = "ball-extra";
                    elseif($ball == 'FH') $class = "ball-freehit"; 
                    echo "<span class='ball-circle $class'>$ball</span>";
                    $count++;
                }
                ?>
            </div>
        </div>
        
        <hr class="mt-4 opacity-50">

        <div class="row mt-4 g-3">
            <div class="col-6 border-end">
                <div class="p-3 rounded-4 <?= ($on_strike == 'striker') ? 'strike-card shadow-sm' : 'bg-light' ?>">
                    <p class="mb-1 text-muted small fw-bold text-uppercase">Striker</p>
                    <h5 class="<?= ($on_strike == 'striker') ? 'active-name' : 'text-dark' ?> text-truncate mb-1">
                        <?= htmlspecialchars($data['striker_name'] ?? 'Batsman 1') ?> 
                        <?= ($on_strike == 'striker') ? '🏏' : '' ?>
                    </h5>
                    <h2 class="fw-bold mb-0"><?= $data['striker_runs'] ?? 0 ?></h2>
                </div>
            </div>
            
            <div class="col-6">
                <div class="p-3 rounded-4 <?= ($on_strike == 'non_striker') ? 'strike-card shadow-sm' : 'bg-light' ?>">
                    <p class="mb-1 text-muted small fw-bold text-uppercase">Non-Striker</p>
                    <h5 class="<?= ($on_strike == 'non_striker') ? 'active-name' : 'text-dark' ?> text-truncate mb-1">
                        <?= htmlspecialchars($data['non_striker_name'] ?? 'Batsman 2') ?> 
                        <?= ($on_strike == 'non_striker') ? '🏏' : '' ?>
                    </h5>
                    <h2 class="fw-bold mb-0"><?= $data['non_striker_runs'] ?? 0 ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="dev-footer text-center">
        <div class="dev-name">Developed by Akshat Raj</div>
        <div class="social-links">
            <a href="https://www.instagram.com/its_axat_" target="_blank" style="color: #E1306C;">
                <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png"> Instagram
            </a>
            <a href="https://akshatraj.liveblog365.com/" target="_blank" style="color: #007bff;">
                <img src="https://cdn-icons-png.flaticon.com/512/1006/1006771.png"> My Website
            </a>
            <p class="tournament-label">Developed for Local Tournament Live Streaming</p>
        </div>
    </div>
</div>