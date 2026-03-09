<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BadUX Site</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: bgShift 5s infinite;
        }

        @keyframes bgShift {
            0%, 100% { filter: hue-rotate(0deg); }
            50% { filter: hue-rotate(10deg); }
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 100%;
            position: relative;
            transform: rotate(0.5deg);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-size: 28px;
            cursor: pointer;
            transition: 0.2s;
        }

        h1:hover {
            transform: scale(1.1) rotate(-5deg);
            color: #667eea;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
            font-size: 14px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: all 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.3);
        }

        /* Bad UX: Input randomly changes color */
        input[type="text"],
        input[type="password"] {
            animation: colorShift 3s infinite;
        }

        @keyframes colorShift {
            0%, 100% { border-color: #ddd; }
            25% { border-color: #ff6b6b; }
            50% { border-color: #ffd93d; }
            75% { border-color: #51cf66; }
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
            overflow: hidden;
        }

        /* Bad UX: Button moves on hover */
        .login-btn:hover {
            transform: translate(
                calc(sin(var(--rotation, 0deg)) * 100px),
                calc(cos(var(--rotation, 0deg)) * 100px)
            );
        }

        .login-btn:active {
            transform: scale(0.95);
        }

        .forgot-password {
            text-align: center;
            margin-top: 15px;
        }

        .forgot-password a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .forgot-password a:hover {
            color: #764ba2;
            text-decoration: underline;
            opacity: 0;
        }

        .signup-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }

        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .signup-link a:hover {
            transform: rotate(360deg);
            display: inline-block;
        }

        /* Bad UX: Text that disappears */
        .hint-text {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
            transition: opacity 0.3s;
        }

        .form-group:hover .hint-text {
            opacity: 0;
            pointer-events: none;
        }

        /* Bad UX: Checkbox that's hard to check */
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            cursor: pointer;
            user-select: none;
        }

        .remember-me input {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            cursor: pointer;
            position: relative;
            left: 0;
            transition: left 0.1s;
        }

        .remember-me:hover input {
            left: 50px;
        }

        /* Bad UX: Random rotation */
        .rotating-element {
            display: inline-block;
            animation: rotate 4s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .error-msg {
            background: #ffe0e0;
            color: #d32f2f;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: none;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎭 <span class="rotating-element">BadUX</span> Login</h1>

        <div class="error-msg" id="errorMsg">Invalid credentials!</div>

        <form id="loginForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" placeholder="Try to type here..." required>
                <span class="hint-text">Hint: This text will disappear when you hover (hover me to see!)</span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" placeholder="Watch the border colors change...">
                <span class="hint-text">Hint: Borders change colors randomly!</span>
            </div>

            <div class="remember-me">
                <input type="checkbox" id="remember">
                <label for="remember">Remember me (Good luck clicking this!)</label>
            </div>

            <button type="submit" class="login-btn" id="loginBtn">Login</button>

            <div class="forgot-password">
                <a href="javascript:void(0);" onclick="alert('Oops! This link disappeared on hover!')">Forgot Password?</a>
            </div>

            <div class="signup-link">
                Don't have an account? <a href="register.php">Sign Up (This text spins!)</a>
            </div>
        </form>
    </div>

    <script>
        const loginBtn = document.getElementById('loginBtn');
        const loginForm = document.getElementById('loginForm');
        const errorMsg = document.getElementById('errorMsg');

        // Bad UX: Button that moves randomly when you try to hover
        loginBtn.addEventListener('mousemove', (e) => {
            const randomX = (Math.random() - 0.5) * 150;
            const randomY = (Math.random() - 0.5) * 150;
            loginBtn.style.transform = `translate(${randomX}px, ${randomY}px)`;
        });

        // Bad UX: Show error message on form interaction
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            errorMsg.style.display = 'block';
            setTimeout(() => {
                errorMsg.style.display = 'none';
            }, 3000);

            // Teleport button somewhere else
            const randomX = Math.random() * (window.innerWidth - 100);
            const randomY = Math.random() * (window.innerHeight - 50);
            loginBtn.style.position = 'fixed';
            loginBtn.style.left = randomX + 'px';
            loginBtn.style.top = randomY + 'px';
            loginBtn.style.width = '100px';
        });

        // Bad UX: Add confusing interactions
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                // Invert the page temporarily
                document.body.style.filter = 'invert(1)';
                setTimeout(() => {
                    document.body.style.filter = 'invert(0)';
                }, 500);
            }
        });

        // Bad UX: Random text replacement
        const inputs = document.querySelectorAll('input[type="text"], input[type="password"]');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.placeholder = 'Why are you even trying? 😄';
            });
        });
    </script>
</body>
</html>
