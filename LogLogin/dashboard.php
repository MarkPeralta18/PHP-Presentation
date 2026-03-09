<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BadUX Site</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            min-height: 100vh;
            padding: 20px;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .navbar {
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .navbar h1 {
            color: white;
            font-size: 24px;
            cursor: pointer;
            transition: 0.3s;
        }

        .navbar h1:hover {
            transform: scale(1.2) rotate(10deg);
            color: #ff6b6b;
        }

        .logout-btn {
            background: #ff6b6b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            position: relative;
        }

        .logout-btn:hover {
            background: #ee5a52;
            transform: rotate(5deg);
        }

        .logout-btn:active {
            transform: scale(0.9) rotate(360deg);
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .welcome-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
            transform: skewY(-2deg);
        }

        .welcome-box h2 {
            color: #333;
            margin-bottom: 15px;
            animation: wiggle 0.5s infinite;
        }

        @keyframes wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-1deg); }
            75% { transform: rotate(1deg); }
        }

        .welcome-box p {
            color: #666;
            line-height: 1.6;
            transition: all 0.3s;
        }

        .welcome-box:hover p {
            color: transparent;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-50px) rotate(3deg);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .stat-card h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #333;
            animation: bounce 1s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .action-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 20px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .action-btn:hover {
            transform: scale(1.1) rotate(-2deg);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .action-btn:active {
            transform: scale(0.95) rotate(10deg);
        }

        .action-btn.dangerous {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
        }

        /* Bad UX: Element that follows cursor */
        .follower {
            position: fixed;
            width: 30px;
            height: 30px;
            background: rgba(255, 107, 107, 0.8);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            display: none;
        }

        /* Bad UX: Text that randomly appears */
        .hidden-message {
            position: fixed;
            font-size: 20px;
            color: rgba(255, 255, 255, 0.7);
            pointer-events: none;
            z-index: 10000;
            font-weight: bold;
            animation: float 3s infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(5deg); }
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ff6b6b;
            color: white;
            padding: 15px 25px;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            animation: slideIn 0.5s ease;
            z-index: 10000;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <div class="follower" id="follower"></div>

    <div class="navbar">
        <h1>📊 BadUX Dashboard</h1>
        <button class="logout-btn" onclick="logout()">Logout</button>
    </div>

    <div class="container">
        <div class="welcome-box">
            <h2>Welcome back! 👋</h2>
            <p>This dashboard has been carefully designed to provide you with the WORST possible user experience. Hover over things, click buttons, interact with the page and watch the chaos unfold! Everything you expect to work will probably do something unexpected instead. Enjoy! 😄</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Tasks Completed</h3>
                <div class="stat-number" id="tasks">42</div>
            </div>
            <div class="stat-card">
                <h3>Messages Received</h3>
                <div class="stat-number" id="messages">137</div>
            </div>
            <div class="stat-card">
                <h3>Projects Active</h3>
                <div class="stat-number" id="projects">8</div>
            </div>
        </div>

        <h2 style="color: white; margin-bottom: 20px; margin-top: 30px;">Quick Actions</h2>
        <div class="actions">
            <button class="action-btn" onclick="randomAction()">Create New Project</button>
            <button class="action-btn" onclick="randomAction()">View Reports</button>
            <button class="action-btn" onclick="randomAction()">Settings</button>
            <button class="action-btn dangerous" onclick="randomAction()">Delete Everything</button>
        </div>
    </div>

    <script>
        // Bad UX: Numbers that change randomly
        const tasks = document.getElementById('tasks');
        const messages = document.getElementById('messages');
        const projects = document.getElementById('projects');

        setInterval(() => {
            tasks.textContent = Math.floor(Math.random() * 1000);
            messages.textContent = Math.floor(Math.random() * 1000);
            projects.textContent = Math.floor(Math.random() * 1000);
        }, 1000);

        // Bad UX: Cursor follower
        const follower = document.getElementById('follower');
        document.addEventListener('mousemove', (e) => {
            if (Math.random() > 0.9) {
                follower.style.display = 'block';
                follower.style.left = (e.clientX - 15) + 'px';
                follower.style.top = (e.clientY - 15) + 'px';
            }
        });

        // Bad UX: Random floating messages
        const messages_text = [
            '404: User Experience Not Found',
            'Click me! 👆',
            'Are you sure?',
            'This button does nothing',
            'Just keep clicking...',
            'You are doomed to click',
            'Abandon all hope!'
        ];

        setInterval(() => {
            if (Math.random() > 0.7) {
                const msg = document.createElement('div');
                msg.className = 'hidden-message';
                msg.textContent = messages_text[Math.floor(Math.random() * messages_text.length)];
                msg.style.left = Math.random() * window.innerWidth + 'px';
                msg.style.top = Math.random() * window.innerHeight + 'px';
                document.body.appendChild(msg);

                setTimeout(() => msg.remove(), 3000);
            }
        }, 2000);

        // Bad UX: Random notifications
        function showNotification(text) {
            const notif = document.createElement('div');
            notif.className = 'notification';
            notif.textContent = text;
            document.body.appendChild(notif);
            setTimeout(() => notif.remove(), 3000);
        }

        // Random action with unexpected results
        function randomAction() {
            const actions = [
                '🔄 Action executed successfully!',
                '❌ Action failed mysteriously',
                '⚠️ Action did something unexpected',
                '🎲 Action result is random',
                '🚀 Action launched into space',
                '💥 Action exploded!',
                '👻 Action disappeared',
                '🌀 Action is spinning out of control'
            ];

            showNotification(actions[Math.floor(Math.random() * actions.length)]);

            // Invert page temporarily
            if (Math.random() > 0.5) {
                document.body.style.filter = 'invert(0.5)';
                setTimeout(() => {
                    document.body.style.filter = 'invert(0)';
                }, 1000);
            }

            // Shake page
            if (Math.random() > 0.5) {
                document.body.style.animation = 'shake 0.5s';
                setTimeout(() => {
                    document.body.style.animation = 'none';
                }, 500);
            }
        }

        function logout() {
            showNotification('✅ You have been logged out... or have you?');
            setTimeout(() => {
                window.location.href = 'login.php';
            }, 2000);
        }

        // Add shake animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-10px); }
                75% { transform: translateX(10px); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
