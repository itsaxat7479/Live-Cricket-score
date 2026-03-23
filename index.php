<?php
// 1. DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "cricket_db");

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// 2. UPDATE NAMES & TEAMS LOGIC
if (isset($_POST['update_names'])) {
    $s_name = $conn->real_escape_string($_POST['s_name']);
    $ns_name = $conn->real_escape_string($_POST['ns_name']);
    $team1 = $conn->real_escape_string($_POST['team1']);
    $team2 = $conn->real_escape_string($_POST['team2']);
    $conn->query("UPDATE matches SET striker_name='$s_name', non_striker_name='$ns_name', team1='$team1', team2='$team2' WHERE id=1");
    header("Location: index.php"); exit();
}

// 3. SET OVERS & TOTAL MATCH OVERS (FIXED LOGIC)
if (isset($_POST['set_overs_btn'])) {
    $ov = (int)$_POST['manual_overs'];
    $bl = (int)$_POST['manual_balls'];
    $total_m_ov = (int)$_POST['total_match_ov']; 
    
    $current_balls = ($ov * 6) + $bl;
    $total_match_balls = $total_m_ov * 6; 
    
    // Database mein update kar rahe hain taaki reload par value change na ho
    $conn->query("UPDATE matches SET balls=$current_balls, total_match_balls=$total_match_balls WHERE id=1");
    header("Location: index.php"); exit();
}

// 4. MANUAL STRIKE SWAP
if (isset($_POST['swap_strike'])) {
    $m = $conn->query("SELECT on_strike FROM matches WHERE id=1")->fetch_assoc();
    $new_s = ($m['on_strike'] == 'striker') ? 'non_striker' : 'striker';
    $conn->query("UPDATE matches SET on_strike='$new_s' WHERE id=1");
    header("Location: index.php"); exit();
}

// 5. START 2nd INNINGS
if (isset($_POST['start_2nd_inning'])) {
    $match = $conn->query("SELECT runs FROM matches WHERE id=1")->fetch_assoc();
    $target = $match['runs'] + 1;
    $conn->query("UPDATE matches SET innings=2, target=$target, runs=0, wickets=0, balls=0, striker_runs=0, non_striker_runs=0, ball_history='', wide_runs=0, noball_runs=0 WHERE id=1");
    header("Location: index.php"); exit();
}

// 6. RESET MATCH
if (isset($_POST['reset_match'])) {
    $conn->query("UPDATE matches SET runs=0, wickets=0, balls=0, striker_runs=0, non_striker_runs=0, wide_runs=0, noball_runs=0, on_strike='striker', innings=1, target=0, ball_history='', total_match_balls=120 WHERE id=1");
    header("Location: index.php"); exit();
}

// 7. SCORING LOGIC
if (isset($_POST['action'])) {
    $match = $conn->query("SELECT * FROM matches WHERE id=1")->fetch_assoc();
    $run = (int)$_POST['runs'];
    $type = $_POST['type']; 
    
    $history = $match['ball_history'];
    if($type == 'normal') $val = $run;
    elseif($type == 'wicket') $val = 'W';
    elseif($type == 'wide') $val = 'WD';
    elseif($type == 'freehit') $val = 'FH';
    else $val = 'NB';
    $new_history = $history ? $history . "," . $val : $val;

    if ($type == 'normal') {
        $new_balls = $match['balls'] + 1;
        $col = ($match['on_strike'] == 'striker') ? 'striker_runs' : 'non_striker_runs';
        $conn->query("UPDATE matches SET $col = $col + $run WHERE id=1");

        $new_strike = $match['on_strike'];
        if ($run % 2 != 0) {
            $new_strike = ($match['on_strike'] == 'striker') ? 'non_striker' : 'striker';
        }
        if ($new_balls % 6 == 0) { 
            $new_strike = ($new_strike == 'striker') ? 'non_striker' : 'striker';
        }
        $conn->query("UPDATE matches SET runs=runs+$run, balls=$new_balls, on_strike='$new_strike', ball_history='$new_history' WHERE id=1");

    } elseif ($type == 'wide' || $type == 'noball' || $type == 'freehit') {
        $extra_col = ($type == 'wide') ? 'wide_runs' : 'noball_runs';
        $conn->query("UPDATE matches SET runs = runs + 1, $extra_col = $extra_col + 1, ball_history='$new_history' WHERE id=1");
    } elseif ($type == 'wicket') {
        $conn->query("UPDATE matches SET wickets = wickets + 1, balls = balls + 1, ball_history='$new_history' WHERE id=1");
    }
    header("Location: index.php"); exit();
}

$result = $conn->query("SELECT * FROM matches WHERE id=1");
$data = $result->fetch_assoc();

// Default 20 overs (120 balls) agar DB khali ho toh
$current_total_match_balls = $data['total_match_balls'] ?? 120;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Akshat Raj</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .score-display { background: linear-gradient(135deg, #002b5b 0%, #004080 100%); color: #fff; border-radius: 15px; padding: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .btn-run { width: 55px; height: 55px; font-weight: bold; margin: 4px; border-radius: 50%; font-size: 1.2rem; transition: 0.2s; border: 2px solid #ddd; }
        .btn-run:hover { transform: scale(1.1); background-color: #007bff; color: white; }
        .on-strike { border: 4px solid #ffcc00 !important; background: #fffde7 !important; transform: scale(1.02); }
        .history-badge { width: 35px; height: 35px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; margin: 2px; border: 1px solid #ccc; background: #fff; font-size: 0.8rem; }
        .credit-footer { margin-top: 40px; padding: 15px; text-align: center; background: #fff; border-top: 1px solid #ddd; font-weight: bold; color: #555; }
    </style>
</head>
<body>

<div class="container py-3">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-dark text-white fw-bold">⚙️ MATCH SETTINGS</div>
                <div class="card-body">
                    <form method="POST" class="mb-3">
                        <label class="small fw-bold">Team Names:</label>
                        <div class="row g-2 mb-2">
                            <div class="col"><input type="text" name="team1" class="form-control form-control-sm" value="<?= htmlspecialchars($data['team1']) ?>"></div>
                            <div class="col"><input type="text" name="team2" class="form-control form-control-sm" value="<?= htmlspecialchars($data['team2']) ?>"></div>
                        </div>
                        <label class="small fw-bold">Batsmen Names:</label>
                        <input type="text" name="s_name" class="form-control form-control-sm mb-2" value="<?= htmlspecialchars($data['striker_name']) ?>">
                        <input type="text" name="ns_name" class="form-control form-control-sm mb-2" value="<?= htmlspecialchars($data['non_striker_name']) ?>">
                        <button name="update_names" class="btn btn-primary w-100 btn-sm fw-bold">Update Details</button>
                    </form>

                    <label class="small fw-bold text-danger">Overs Correction & Match Limit:</label>
                    <form method="POST" class="mb-3 p-2 border rounded bg-light">
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">Total Match Overs</span>
                            <input type="number" name="total_match_ov" class="form-control" value="<?= $current_total_match_balls / 6 ?>">
                        </div>
                        <div class="d-flex gap-1">
                            <input type="number" name="manual_overs" class="form-control form-control-sm" placeholder="Over" value="<?= floor($data['balls']/6) ?>">
                            <input type="number" name="manual_balls" class="form-control form-control-sm" placeholder="Ball" value="<?= $data['balls']%6 ?>">
                            <button name="set_overs_btn" class="btn btn-dark btn-sm fw-bold">SET</button>
                        </div>
                        <small class="text-muted" style="font-size: 10px;">*Public scoreboard balls update from here.</small>
                    </form>

                    <hr>
                    <div class="d-grid gap-2">
                        <form method="POST" onsubmit="return confirm('Switch to 2nd Innings?');">
                            <button name="start_2nd_inning" class="btn btn-warning btn-sm w-100 fw-bold">🚀 Start 2nd Inning</button>
                        </form>
                        <form method="POST">
                            <button name="swap_strike" class="btn btn-outline-secondary btn-sm w-100 fw-bold">🔄 Manual Swap Strike</button>
                        </form>
                        <form method="POST" onsubmit="return confirm('⚠️ FULL RESET?');">
                            <button name="reset_match" class="btn btn-danger btn-sm w-100 opacity-75 fw-bold">🔴 Reset Full Match</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8 text-center">
            <div class="score-display mb-3">
                <span class="badge bg-danger mb-2 px-3"><?= ($data['innings']==1)?'1st INNINGS':'2nd INNINGS' ?></span>
                <h4 class="text-uppercase opacity-75 mb-1"><?= $data['team1'] ?> vs <?= $data['team2'] ?></h4>
                <h1 class="display-2 fw-bold mb-0"><?= $data['runs'] ?> - <?= $data['wickets'] ?></h1>
                <h3 class="mb-0">Overs: <?= floor($data['balls']/6) ?>.<?= $data['balls']%6 ?></h3>
                <?php if($data['innings']==2): ?>
                    <div class="mt-2 text-warning fw-bold h5">Target: <?= $data['target'] ?> | Need <?= $data['target']-$data['runs'] ?> to win</div>
                <?php endif; ?>
            </div>

            <div class="card p-2 mb-3 shadow-sm border-0">
                <small class="text-muted fw-bold d-block mb-1">BALL HISTORY (RECENT 12)</small>
                <div class="d-flex justify-content-center flex-wrap">
                    <?php 
                    $ball_list = array_reverse(explode(',', $data['ball_history']));
                    $shown = 0;
                    foreach($ball_list as $b) {
                        if($b === "" || $shown >= 12) continue;
                        echo "<span class='history-badge'>$b</span>";
                        $shown++;
                    }
                    ?>
                </div>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-6">
                    <div class="card p-3 shadow-sm <?= ($data['on_strike']=='striker')?'on-strike':'' ?>">
                        <small class="text-muted fw-bold">STRIKER</small>
                        <h5 class="mb-1 text-truncate"><?= htmlspecialchars($data['striker_name']) ?> <?= ($data['on_strike']=='striker')?'🏏':'' ?></h5>
                        <h2 class="fw-bold mb-0 text-primary"><?= $data['striker_runs'] ?></h2>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card p-3 shadow-sm <?= ($data['on_strike']=='non_striker')?'on-strike':'' ?>">
                        <small class="text-muted fw-bold">NON-STRIKER</small>
                        <h5 class="mb-1 text-truncate"><?= htmlspecialchars($data['non_striker_name']) ?> <?= ($data['on_strike']=='non_striker')?'🏏':'' ?></h5>
                        <h2 class="fw-bold mb-0 text-primary"><?= $data['non_striker_runs'] ?></h2>
                    </div>
                </div>
            </div>

            <div class="card p-4 shadow-sm border-0">
                <h5 class="text-muted mb-3">Tap to Add Runs</h5>
                <form method="POST">
                    <input type="hidden" name="type" value="normal">
                    <input type="hidden" name="action" value="1">
                    <div class="d-flex flex-wrap justify-content-center mb-4">
                        <button name="runs" value="0" class="btn btn-outline-dark btn-run">0</button>
                        <button name="runs" value="1" class="btn btn-outline-primary btn-run">1</button>
                        <button name="runs" value="2" class="btn btn-outline-primary btn-run">2</button>
                        <button name="runs" value="3" class="btn btn-outline-primary btn-run">3</button>
                        <button name="runs" value="4" class="btn btn-success btn-run">4</button>
                        <button name="runs" value="6" class="btn btn-success btn-run">6</button>
                    </div>
                </form>

                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <form method="POST"><input type="hidden" name="action" value="1"><input type="hidden" name="type" value="wide"><input type="hidden" name="runs" value="0"><button class="btn btn-warning px-3 py-2 fw-bold shadow-sm">WIDE</button></form>
                    <form method="POST"><input type="hidden" name="action" value="1"><input type="hidden" name="type" value="noball"><input type="hidden" name="runs" value="0"><button class="btn btn-info text-white px-3 py-2 fw-bold shadow-sm">NB</button></form>
                    <form method="POST"><input type="hidden" name="action" value="1"><input type="hidden" name="type" value="freehit"><input type="hidden" name="runs" value="0"><button class="btn btn-success px-3 py-2 fw-bold shadow-sm">FREE HIT</button></form>
                    <form method="POST"><input type="hidden" name="action" value="1"><input type="hidden" name="type" value="wicket"><input type="hidden" name="runs" value="0"><button class="btn btn-danger px-3 py-2 fw-bold shadow-sm">WICKET</button></form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="credit-footer">
    Developed by <span style="color: #004080;">Akshat Raj</span>
</footer>

</body>
</html>