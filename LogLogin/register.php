<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BadUX Site</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-size: 28px;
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
            transition: 0.3s;
        }

        .form-group:hover label {
            transform: translateX(-50px) rotate(180deg);
            opacity: 0;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: all 0.3s;
            animation: colorPulse 3s infinite;
        }

        @keyframes colorPulse {
            0%, 100% { border-color: #ddd; }
            50% { border-color: #f5576c; }
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="tel"]:focus {
            outline: none;
            border-color: #f093fb;
            box-shadow: 0 0 15px rgba(245, 87, 108, 0.3);
            transform: scale(1.02) rotate(1deg);
        }

        input::placeholder {
            color: #999;
            font-style: italic;
        }

        .password-strength {
            height: 5px;
            background: #ddd;
            border-radius: 3px;
            margin-top: 8px;
            overflow: hidden;
            animation: shrink 2s infinite;
        }

        @keyframes shrink {
            0%, 100% { width: 100%; }
            50% { width: 50%; }
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            background: #f5576c;
            transition: width 0.3s;
        }

        .terms-box {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #666;
            max-height: 100px;
            overflow-y: auto;
            border: 2px solid transparent;
            transition: all 0.3s;
        }

        .terms-box:hover {
            background: #fff;
            border-color: #f5576c;
            transform: rotate(-1deg);
        }

        .terms-agree {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            cursor: pointer;
            user-select: none;
        }

        .terms-agree input {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            cursor: pointer;
        }

        .terms-agree:hover input {
            animation: jump 0.5s;
        }

        @keyframes jump {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .register-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .register-btn:hover {
            transform: scale(1.05) rotate(2deg);
            box-shadow: 0 10px 25px rgba(245, 87, 108, 0.4);
        }

        .register-btn:active {
            transform: scale(0.95);
        }

        .register-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }

        .login-link a {
            color: #f5576c;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            display: inline-block;
        }

        .login-link a:hover {
            transform: scale(2) rotate(-15deg);
            text-decoration: underline;
        }

        .form-warning {
            background: #ffe0e0;
            color: #d32f2f;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 12px;
            display: none;
            animation: flash 0.5s infinite;
        }

        @keyframes flash {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .success-msg {
            background: #e0f7e0;
            color: #2e7d32;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎉 Create BadUX Account</h1>

        <div class="form-warning" id="formWarning">⚠️ This form might not work as expected!</div>
        <div class="success-msg" id="successMsg">✅ Account created (or did it)?</div>

        <form id="registerForm" onsubmit="handleRegister(event)">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" placeholder="Enter your name... if you can find the field!" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" placeholder="something@example.com" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number (Optional)</label>
                <input type="tel" id="phone" placeholder="+1-234-567-8900">
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" placeholder="Pick a username..." required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" placeholder="Make it strong..." required>
                <div class="password-strength">
                    <div class="password-strength-bar" id="strengthBar"></div>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" placeholder="Type it again..." required>
            </div>

            <div class="terms-box">
                <strong>Terms & Conditions:</strong>
                <p>By signing up, you agree that:</p>
                <ul>
                    <li>Your data is NOT safe</li>
                    <li>UI/UX will be deliberately bad</li>
                    <li>Buttons may move unexpectedly</li>
                    <li>Text might disappear</li>
                    <li>Everything is intentionally broken</li>
                    <li>Proceed at your own risk! 😄</li>
                </ul>
            </div>

            <div class="terms-agree">
                <input type="checkbox" id="agreeTerms" required>
                <label for="agreeTerms">I have read and agree to the Terms & Conditions</label>
            </div>

            <button type="submit" class="register-btn" id="submitBtn">Create Account</button>

            <div class="login-link">
                Already have an account? <a href="login.php">Login Here</a>
            </div>
        </form>
    </div>

    <script>
        const form = document.getElementById('registerForm');
        const formWarning = document.getElementById('formWarning');
        const successMsg = document.getElementById('successMsg');
        const strengthBar = document.getElementById('strengthBar');
        const passwordInput = document.getElementById('password');
        const submitBtn = document.getElementById('submitBtn');

        // Bad UX: Password strength meter that does the opposite
        passwordInput.addEventListener('input', () => {
            const strength = passwordInput.value.length;
            strengthBar.style.width = (100 - strength * 5) + '%';
        });

        // Bad UX: Show warning randomly
        setInterval(() => {
            if (Math.random() > 0.8) {
                formWarning.style.display = 'block';
                setTimeout(() => {
                    formWarning.style.display = 'none';
                }, 2000);
            }
        }, 3000);

        // Bad UX: Form handling with unexpected behavior
        function handleRegister(event) {
            event.preventDefault();

            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm-password').value;

            if (password !== confirm) {
                alert('Passwords do not match! (But maybe you can fool the system by refreshing? 😄)');
                return;
            }

            // Show success but do weird things
            successMsg.style.display = 'block';
            formWarning.style.display = 'block';

            // Rotate the entire form
            form.style.transform = 'rotate(5deg)';

            // Disable button and show confusing message
            submitBtn.textContent = 'Processing... Maybe...';
            submitBtn.disabled = true;

            setTimeout(() => {
                submitBtn.textContent = '✨ Done! Redirecting...';
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 2000);
            }, 2000);
        }

        // Bad UX: Random input focus stealing
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('blur', () => {
                if (Math.random() > 0.7) {
                    inputs[Math.floor(Math.random() * inputs.length)].focus();
                }
            });
        });

        // Bad UX: Shake form on double-click
        document.addEventListener('dblclick', () => {
            form.style.animation = 'shake 0.5s';
            setTimeout(() => {
                form.style.animation = 'none';
            }, 500);
        });

        // Add shake animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: rotate(5deg) translateX(0); }
                25% { transform: rotate(5deg) translateX(-10px); }
                75% { transform: rotate(5deg) translateX(10px); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
