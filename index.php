<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUCKY777 - เว็บพนันออนไลน์อันดับ 1 ที่ใครๆ ก็รวยได้!</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Sarabun:wght@300;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #0a0a0a; /* พื้นหลังดำมืด */
            background-image: radial-gradient(circle at center, #1a1a1a 0%, #000000 100%);
            color: #e0e0e0;
            font-family: 'Sarabun', sans-serif;
            margin: 0;
            padding: 20px;
            text-align: center;
        }
        h1, h2, .digital-font {
            font-family: 'Orbitron', sans-serif;
            color: #ffd700; /* สีทอง */
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
            letter-spacing: 2px;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: rgba(30, 30, 30, 0.8);
            border: 2px solid #ffd700;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
        }
        .scam-banner {
            background-color: #d32f2f;
            color: white;
            padding: 10px;
            font-weight: bold;
            margin-bottom: 20px;
            animation: flash 1s infinite alternate;
        }
        @keyframes flash {
            from { opacity: 1; }
            to { opacity: 0.7; }
        }
        .game-area {
            background: #111;
            padding: 30px;
            border-radius: 10px;
            border: 1px solid #333;
            margin-top: 30px;
        }
        .bet-btn {
            background: linear-gradient(180deg, #ffd700 0%, #ffa500 100%);
            color: #000;
            font-family: 'Orbitron', sans-serif;
            font-weight: bold;
            font-size: 24px;
            padding: 20px 50px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            text-transform: uppercase;
            box-shadow: 0 0 20px rgba(255, 165, 0, 0.5);
        }
        .bet-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 40px rgba(255, 215, 0, 0.8);
        }
        .bet-btn:active {
            transform: scale(0.98);
        }
        #result-area {
            margin-top: 30px;
            min-height: 50px;
            font-size: 18px;
        }
        .status-message { color: #aaa; font-style: italic; }
        .win-message { color: #ffd700; font-weight: bold; font-size: 22px; }
        .error-message { color: #ff4444; font-weight: bold; }
        .fake-winners marquee {
            color: #0f0;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="scam-banner digital-font">
        ⚡️ แจกเครดิตฟรี 500 บาท! สมัครสมาชิกวันนี้ รวยทันที ไม่ต้องฝากก่อน! ⚡️
    </div>

    <h1>💎 LUCKY777 CASINO 💎</h1>
    <p>ระบบเดิมพันที่มั่นคงที่สุด (เชื่อสิ)</p>

    <div class="container">
        <h2 class="digital-font">🎲 VIP BETTING TERMINAL 🎲</h2>

        <div class="game-area">
            <div style="margin-bottom: 30px;">
                <span style="font-size: 50px;">🎰 🍒 7️⃣ 💎 🎰</span>
            </div>
            <p>กดปุ่มเพื่อวางเดิมพัน</p>
            
            <button class="btn bet-btn" onclick="placeBet()">สุ่มเลย สิ</button>

            <div id="result-area">
                <p class="status-message waiting">Waiting for system...</p>
            </div>
        </div>
    </div>

    <div class="fake-winners digital-font">
        <marquee scrollamount="10">
            User888 เพิ่งถอนเงิน 50,000 บาท! | Somchai_K รวยเละ 120,000 บาท! | น้องจอย_VIP แตกแจ็คพอต 1,000,000 บาท!
        </marquee>
    </div>

    <script>
        function placeBet() {
            const resultArea = document.getElementById('result-area');
            resultArea.innerHTML = '<p class="status-message digital-font">CONNECTING TO SERVER... <span style="color:#ffd700">■■■■</span></p>';

            fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Casino-Auth': 'VIP_MEMBER_999',
                    'X-Bet-Type': 'TEST_SPIN'
                },
                body: JSON.stringify({ getapi: 'https://github.com/ctf-msu' })
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    resultArea.innerHTML = `
                        <p class="win-message digital-font">🎉 BET PLACED SUCCESSFULLY! 🎉</p>
                        <p style="font-size:14px; color:#555;">(Transaction ID: ${Math.floor(Math.random() * 10000000)})</p>
                    `;
                } else {
                    resultArea.innerHTML = `<p class="error-message digital-font">❌ SYSTEM ERROR: ${data.message}</p>`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultArea.innerHTML = '<p class="error-message digital-font">❌ SERVER CONNECTION LOST. Please deposit more money.</p>';
            });
        }
    </script>

</body>
</html>