<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stellar Airlines - Flight Schedule</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo-section">
                <span class="plane-icon">✈️</span>
                <h1>Stellar Airlines</h1>
            </div>
            <div class="time-section">
                <div class="current-time" id="realtime-clock">
                    <?php
                    // Display initial time in Manila timezone
                    $manilaTime = new DateTime('now', new DateTimeZone('Asia/Manila'));
                    echo $manilaTime->format('h:i:s A');
                    ?>
                </div>
                <div class="time-label">Manila Time (Asia/Manila)</div>
            </div>
        </div>
    </header>
    
    <script>
        // Real-time clock update
        function updateClock() {
            const now = new Date();
            // Convert to Manila time
            const manilaTime = now.toLocaleString('en-US', {
                timeZone: 'Asia/Manila',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true
            });
            document.getElementById('realtime-clock').textContent = manilaTime;
        }
        
        // Update every second
        setInterval(updateClock, 1000);
        updateClock();
    </script>
