<?php
// Get current time
$currentTime = time();
$newYear = strtotime('2026-01-01 00:00:00');
$timeRemaining = $newYear - $currentTime;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Year 2026 Countdown</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            overflow: hidden;
            background: linear-gradient(180deg, #0a0e27 0%, #1a1f4d 50%, #2d1b4e 100%);
            perspective: 1000px;
        }

        .space-container {
            position: fixed;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: twinkle 3s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.5); }
        }

        .countdown-scene {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
            z-index: 10;
        }

        .planet-container {
            position: relative;
            display: flex;
            gap: 200px;
            align-items: center;
        }

        .planet {
            position: relative;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            box-shadow: 0 0 100px rgba(255, 255, 255, 0.3);
            animation: float 4s ease-in-out infinite;
        }

        .planet-2025 {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 50%, #c44569 100%);
            animation: float 4s ease-in-out infinite, fadeOut 2s ease-in forwards;
            filter: grayscale(0.5) brightness(0.7);
        }

        .planet-2026 {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 50%, #43e97b 100%);
            animation: float 4s ease-in-out infinite 0.5s, pulse 2s ease-in-out infinite;
            transform: scale(0.8);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(5deg); }
        }

        @keyframes fadeOut {
            to { 
                opacity: 0.3;
                filter: grayscale(1) brightness(0.4);
            }
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 100px rgba(67, 233, 123, 0.5); }
            50% { box-shadow: 0 0 150px rgba(67, 233, 123, 0.8); }
        }

        .planet-label {
            font-size: 80px;
            font-weight: bold;
            color: white;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.8);
            margin-bottom: 10px;
        }

        .planet-status {
            font-size: 24px;
            color: rgba(255, 255, 255, 0.9);
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .rocket {
            position: absolute;
            width: 60px;
            height: 120px;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            animation: rocketMove 3s ease-in-out infinite;
            z-index: 20;
        }

        .rocket-body {
            width: 60px;
            height: 80px;
            background: linear-gradient(135deg, #ff6348 0%, #ff4757 100%);
            border-radius: 50% 50% 0 0;
            position: relative;
        }

        .rocket-window {
            width: 25px;
            height: 25px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            border: 3px solid #333;
        }

        .rocket-fin {
            width: 0;
            height: 0;
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            border-top: 40px solid #ff6348;
            position: absolute;
            bottom: -40px;
        }

        .rocket-fin.left {
            left: -15px;
        }

        .rocket-fin.right {
            right: -15px;
        }

        .rocket-flame {
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 40px;
            background: linear-gradient(to bottom, #ffd93d 0%, #ff6348 50%, #ff4757 100%);
            border-radius: 50%;
            animation: flameFlicker 0.1s infinite;
        }

        @keyframes flameFlicker {
            0%, 100% { transform: translateX(-50%) scaleY(1); }
            50% { transform: translateX(-50%) scaleY(1.3); }
        }

        @keyframes rocketMove {
            0% { left: 35%; }
            50% { left: 50%; top: 45%; }
            100% { left: 65%; }
        }

        .timer-display {
            position: absolute;
            bottom: 50px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 30px;
            background: rgba(0, 0, 0, 0.5);
            padding: 30px 50px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .time-unit {
            text-align: center;
        }

        .time-value {
            font-size: 60px;
            font-weight: bold;
            color: #00f2fe;
            text-shadow: 0 0 20px rgba(0, 242, 254, 0.8);
            display: block;
        }

        .time-label {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .monster {
            position: absolute;
            font-size: 60px;
            animation: monsterFloat 5s ease-in-out infinite;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
        }

        @keyframes monsterFloat {
            0%, 100% { transform: translate(0, 0) rotate(-10deg); }
            50% { transform: translate(20px, -20px) rotate(10deg); }
        }

        .celebration {
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
            position: relative;
            z-index: 10;
        }

        .celebration.active {
            display: flex;
        }

        .celebration-title {
            font-size: 120px;
            font-weight: bold;
            color: #fff;
            text-shadow: 0 0 60px rgba(255, 255, 255, 0.8);
            margin-bottom: 40px;
            animation: rainbow 3s linear infinite, explode 2s ease-out;
        }

        @keyframes rainbow {
            0% { color: #ff0000; text-shadow: 0 0 60px #ff0000; }
            16% { color: #ff7f00; text-shadow: 0 0 60px #ff7f00; }
            33% { color: #ffff00; text-shadow: 0 0 60px #ffff00; }
            50% { color: #00ff00; text-shadow: 0 0 60px #00ff00; }
            66% { color: #0000ff; text-shadow: 0 0 60px #0000ff; }
            83% { color: #8b00ff; text-shadow: 0 0 60px #8b00ff; }
            100% { color: #ff0000; text-shadow: 0 0 60px #ff0000; }
        }

        @keyframes explode {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.3); }
            100% { transform: scale(1); opacity: 1; }
        }

        .celebration-message {
            font-size: 40px;
            color: #fff;
            max-width: 900px;
            line-height: 1.8;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.6);
            animation: fadeInUp 2s ease-out 1s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .firework {
            position: absolute;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            animation: explodeParticle 1s ease-out forwards;
        }

        @keyframes explodeParticle {
            0% {
                transform: translate(0, 0) scale(1);
                opacity: 1;
            }
            100% {
                transform: translate(var(--x), var(--y)) scale(0);
                opacity: 0;
            }
        }

        .confetti {
            position: absolute;
            width: 12px;
            height: 12px;
            animation: fall 4s linear infinite;
        }

        @keyframes fall {
            to {
                transform: translateY(100vh) rotate(720deg);
            }
        }

        .emoji-rain {
            position: absolute;
            font-size: 40px;
            animation: emojifall 5s linear infinite;
        }

        @keyframes emojifall {
            to {
                transform: translateY(100vh) rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <div class="space-container" id="space"></div>

    <div class="countdown-scene" id="countdown">
        <div class="planet-container">
            <div class="planet planet-2025">
                <div class="planet-label">2025</div>
                <div class="planet-status">Ending...</div>
            </div>

            <div class="rocket">
                <div class="rocket-body">
                    <div class="rocket-window"></div>
                </div>
                <div class="rocket-fin left"></div>
                <div class="rocket-fin right"></div>
                <div class="rocket-flame"></div>
            </div>

            <div class="planet planet-2026">
                <div class="planet-label">2026</div>
                <div class="planet-status">Opening...</div>
            </div>
        </div>

        <div class="timer-display">
            <div class="time-unit">
                <span class="time-value" id="days">00</span>
                <span class="time-label">Days</span>
            </div>
            <div class="time-unit">
                <span class="time-value" id="hours">00</span>
                <span class="time-label">Hours</span>
            </div>
            <div class="time-unit">
                <span class="time-value" id="minutes">00</span>
                <span class="time-label">Minutes</span>
            </div>
            <div class="time-unit">
                <span class="time-value" id="seconds">00</span>
                <span class="time-label">Seconds</span>
            </div>
        </div>
    </div>

    <div class="celebration" id="celebration">
        <div class="celebration-title">🎉 HAPPY NEW YEAR 2026! 🎊</div>
        <div class="celebration-message">
            🌟 May this year bring you endless joy, boundless opportunities, and tremendous growth! 
            Embrace every moment with courage and optimism. Here's to a blessed, progressive, and extraordinary 2026! 🚀✨
        </div>
    </div>

    <script>
        const targetDate = new Date('2026-01-01T00:00:00').getTime();
        const oneHourAfter = targetDate + (60 * 60 * 1000);
        const space = document.getElementById('space');

        // Create stars
        for (let i = 0; i < 200; i++) {
            const star = document.createElement('div');
            star.className = 'star';
            const size = Math.random() * 3 + 1;
            star.style.width = size + 'px';
            star.style.height = size + 'px';
            star.style.left = Math.random() * 100 + '%';
            star.style.top = Math.random() * 100 + '%';
            star.style.animationDelay = Math.random() * 3 + 's';
            space.appendChild(star);
        }

        // Create floating monsters/aliens
        const monsters = ['👾', '👽', '🛸', '🌟', '⭐', '💫', '🪐', '🌙'];
        for (let i = 0; i < 10; i++) {
            const monster = document.createElement('div');
            monster.className = 'monster';
            monster.textContent = monsters[Math.floor(Math.random() * monsters.length)];
            monster.style.left = Math.random() * 90 + 5 + '%';
            monster.style.top = Math.random() * 80 + 10 + '%';
            monster.style.animationDelay = Math.random() * 5 + 's';
            monster.style.animationDuration = (3 + Math.random() * 4) + 's';
            space.appendChild(monster);
        }

        function createFirework(x, y) {
            const colors = ['#ff0000', '#00ff00', '#0000ff', '#ffff00', '#ff00ff', '#00ffff', '#ff6b6b', '#4ecdc4'];
            const color = colors[Math.floor(Math.random() * colors.length)];
            
            for (let i = 0; i < 40; i++) {
                const firework = document.createElement('div');
                firework.className = 'firework';
                firework.style.left = x + 'px';
                firework.style.top = y + 'px';
                firework.style.background = color;
                
                const angle = (Math.PI * 2 * i) / 40;
                const velocity = 50 + Math.random() * 150;
                firework.style.setProperty('--x', Math.cos(angle) * velocity + 'px');
                firework.style.setProperty('--y', Math.sin(angle) * velocity + 'px');
                
                document.body.appendChild(firework);
                
                setTimeout(() => firework.remove(), 1000);
            }
        }

        function createConfetti() {
            const confetti = document.createElement('div');
            confetti.className = 'confetti';
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.top = -20 + 'px';
            confetti.style.background = `hsl(${Math.random() * 360}, 100%, 50%)`;
            confetti.style.animationDuration = (3 + Math.random() * 2) + 's';
            confetti.style.animationDelay = Math.random() + 's';
            document.body.appendChild(confetti);
            
            setTimeout(() => confetti.remove(), 8000);
        }

        function createEmojiRain() {
            const emojis = ['🎉', '🎊', '🎆', '🎇', '✨', '🌟', '⭐', '💫', '🎈', '🎁', '🥳'];
            const emoji = document.createElement('div');
            emoji.className = 'emoji-rain';
            emoji.textContent = emojis[Math.floor(Math.random() * emojis.length)];
            emoji.style.left = Math.random() * 100 + '%';
            emoji.style.top = -50 + 'px';
            emoji.style.animationDuration = (4 + Math.random() * 2) + 's';
            emoji.style.animationDelay = Math.random() * 2 + 's';
            document.body.appendChild(emoji);
            
            setTimeout(() => emoji.remove(), 7000);
        }

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = targetDate - now;

            if (distance <= 0 && now < oneHourAfter) {
                document.getElementById('countdown').style.display = 'none';
                document.getElementById('celebration').classList.add('active');
                
                // Massive fireworks celebration
                setInterval(() => {
                    createFirework(Math.random() * window.innerWidth, Math.random() * window.innerHeight / 2);
                }, 200);
                
                setInterval(() => {
                    createConfetti();
                }, 80);

                setInterval(() => {
                    createEmojiRain();
                }, 150);
                
                return;
            } else if (now >= oneHourAfter) {
                location.reload();
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('days').textContent = String(days).padStart(2, '0');
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');

            // Random fireworks during countdown
            if (Math.random() > 0.97) {
                createFirework(Math.random() * window.innerWidth, Math.random() * window.innerHeight / 2);
            }
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>
<?php
// Alternative: Show animation as a modal overlay on top of your homepage
// Add this code RIGHT BEFORE the closing </body> tag in your index.php

$currentMonth = date('m');
$currentDay = date('d');
$isNewYearEve = ($currentMonth == '12' && $currentDay == '31');

if ($isNewYearEve):
?>
<!-- New Year Countdown Modal -->
<div id="newYearModal" style="
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 99999;
    background: rgba(0, 0, 0, 0.95);
    display: flex;
    justify-content: center;
    align-items: center;
">
    <button id="closeModal" style="
        position: absolute;
        top: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid white;
        color: white;
        padding: 10px 20px;
        border-radius: 50px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        z-index: 100000;
        transition: all 0.3s ease;
    " onmouseover="this.style.background='rgba(255, 255, 255, 0.4)'" 
       onmouseout="this.style.background='rgba(255, 255, 255, 0.2)'">
        ✕ Close & View Website
    </button>
    
    <iframe src="newyear1.php" style="
        width: 100%;
        height: 100%;
        border: none;
    "></iframe>
</div>

<script>
document.getElementById('closeModal').addEventListener('click', function() {
    document.getElementById('newYearModal').style.display = 'none';
    // Store in session to not show again during this visit
    sessionStorage.setItem('newYearModalClosed', 'true');
});

// Check if user already closed the modal
if (sessionStorage.getItem('newYearModalClosed') === 'true') {
    document.getElementById('newYearModal').style.display = 'none';
}
</script>
<?php endif; ?>
</body>
</html>