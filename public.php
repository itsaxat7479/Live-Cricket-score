<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Score - CricLive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .live-indicator { color: red; font-weight: bold; animation: blinker 1.5s linear infinite; }
        @keyframes blinker { 50% { opacity: 0; } }
        .score-card { border-radius: 15px; border: none; overflow: hidden; }
        .bg-cric { background: #003366; color: white; }
    </style>
</head>
<body>

<div class="container mt-4">
    <div id="live-score-container">
        <div class="text-center mt-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p>Loading Live Scores...</p>
        </div>
    </div>
</div>

<script>
function fetchScore() {
    fetch('fetch_data.php')
    .then(response => response.text())
    .then(data => {
        document.getElementById('live-score-container').innerHTML = data;
    });
}

// Har 3 second mein score update hoga
setInterval(fetchScore, 3000);
fetchScore(); // Pehli baar load karne ke liye
</script>

</body>
</html>