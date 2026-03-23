<?php
$conn = new mysqli("localhost", "root", "", "cricket_pro");
$data = $conn->query("SELECT * FROM matches WHERE id=1")->fetch_assoc();

$overs = floor($data['balls'] / 6) . "." . ($data['balls'] % 6);
?>

<div class="card score-card shadow">
    <div class="card-header bg-cric d-flex justify-content-between">
        <span>LIVE TOURNAMENT MATCH</span>
        <span class="live-indicator">● LIVE</span>
    </div>
    <div class="card-body text-center">
        <h4 class="text-muted"><?= $data['team1'] ?> vs <?= $data['team2'] ?></h4>
        <h1 class="display-2 fw-bold text-dark"><?= $data['runs'] ?> - <?= $data['wickets'] ?></h1>
        <h3 class="text-secondary">Overs: <?= $overs ?></h3>
        
        <div class="row mt-4">
            <div class="col-6 border-end">
                <p class="mb-0 text-muted">Striker</p>
                <h5 class="<?= ($data['on_strike']=='striker') ? 'text-primary fw-bold' : '' ?>">
                    Batsman A <?= ($data['on_strike']=='striker') ? '🏏' : '' ?>
                    <span class="badge bg-dark ms-2"><?= $data['striker_runs'] ?></span>
                </h5>
            </div>
            <div class="col-6">
                <p class="mb-0 text-muted">Non-Striker</p>
                <h5 class="<?= ($data['on_strike']=='non_striker') ? 'text-primary fw-bold' : '' ?>">
                    Batsman B <?= ($data['on_strike']=='non_striker') ? '🏏' : '' ?>
                    <span class="badge bg-dark ms-2"><?= $data['non_striker_runs'] ?></span>
                </h5>
            </div>
        </div>
    </div>
    <div class="card-footer bg-light text-center">
        <strong>Recent Balls:</strong> <span class="text-muted">Update live from ground...</span>
    </div>
</div>