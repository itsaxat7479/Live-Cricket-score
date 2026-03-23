<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "cricket_pro");

// --- LOGIC: HANDLE SCORING ---
if (isset($_POST['action'])) {
    $match = $conn->query("SELECT * FROM matches WHERE id=1")->fetch_assoc();
    $run = (int)$_POST['runs'];
    $type = $_POST['type']; // normal, wide, wicket

    if ($type == 'normal') {
        // Update runs and ball count
        $new_runs = $match['runs'] + $run;
        $new_balls = $match['balls'] + 1;
        
        // Update Batsman score
        if ($match['on_strike'] == 'striker') {
            $conn->query("UPDATE matches SET striker_runs = striker_runs + $run WHERE id=1");
        } else {
            $conn->query("UPDATE matches SET non_striker_runs = non_striker_runs + $run WHERE id=1");
        }

        // Strike Rotation Logic (on 1, 3 runs or end of over)
        $new_strike = $match['on_strike'];
        if ($run == 1 || $run == 3) {
            $new_strike = ($match['on_strike'] == 'striker') ? 'non_striker' : 'striker';
        }
        if ($new_balls % 6 == 0) { // Over change rotation
            $new_strike = ($new_strike == 'striker') ? 'non_striker' : 'striker';
        }

        $conn->query("UPDATE matches SET runs=$new_runs, balls=$new_balls, on_strike='$new_strike' WHERE id=1");

    } elseif ($type == 'wide') {
        $conn->query("UPDATE matches SET runs = runs + 1 WHERE id=1");
    } elseif ($type == 'wicket') {
        $conn->query("UPDATE matches SET wickets = wickets + 1, balls = balls + 1 WHERE id=1");
    }
    header("Location: index.php"); // Refresh to show changes
}

$data = $conn->query("SELECT * FROM matches WHERE id=1")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CricLive - Local Tournament</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .score-box { background: linear-gradient(135deg, #003366, #0066cc); color: white; border-radius: 15px; padding: 20px; }
        .btn-score { width: 60px; height: 60px; border-radius: 50%; font-weight: bold; margin: 5px; }
        .active-batsman { color: #ffcc00; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">🏏 CRICLIVE PRO</a>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="score-box shadow mb-3 text-center">
                <h5><?= $data['team1'] ?> vs <?= $data['team2'] ?></h5>
                <h1 class="display-3"><?= $data['runs'] ?> - <?= $data['wickets'] ?></h1>
                <h4>Overs: <?= floor($data['balls']/6) ?>.<?= $data['balls']%6 ?></h4>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">BATTING SCORECARD</h6>
                    <div class="d-flex justify-content-between <?= ($data['on_strike']=='striker')?'active-batsman':'' ?>">
                        <span>Striker 🏏</span> <span><?= $data['striker_runs'] ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between <?= ($data['on_strike']=='non_striker')?'active-batsman':'' ?>">
                        <span>Non-Striker</span> <span><?= $data['non_striker_runs'] ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-white font-weight-bold">PROFESSIONAL SCORER PANEL</div>
                <div class="card-body text-center">
                    <form method="POST">
                        <input type="hidden" name="type" value="normal">
                        <div class="mb-3">
                            <button name="runs" value="0" class="btn btn-outline-secondary btn-score">0</button>
                            <button name="runs" value="1" class="btn btn-outline-primary btn-score">1</button>
                            <button name="runs" value="2" class="btn btn-outline-primary btn-score">2</button>
                            <button name="runs" value="3" class="btn btn-outline-primary btn-score">3</button>
                            <button name="runs" value="4" class="btn btn-success btn-score">4</button>
                            <button name="runs" value="6" class="btn btn-success btn-score">6</button>
                        </div>
                        <input type="hidden" name="action" value="1">
                    </form>
                    
                    <div class="d-flex justify-content-center gap-2 mt-2">
                        <form method="POST">
                            <input type="hidden" name="action" value="1">
                            <input type="hidden" name="type" value="wide">
                            <input type="hidden" name="runs" value="0">
                            <button type="submit" class="btn btn-warning">WIDE / NB</button>
                        </form>
                        <form method="POST">
                            <input type="hidden" name="action" value="1">
                            <input type="hidden" name="type" value="wicket">
                            <input type="hidden" name="runs" value="0">
                            <button type="submit" class="btn btn-danger">WICKET</button>
                        </form>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <small>Auto-strike rotation enabled</small>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>