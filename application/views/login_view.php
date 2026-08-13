<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Coffee POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f172a;
            --surface-color: #1e293b;
            --surface-highlight: #334155;
            --primary-color: #eab308;
            --primary-hover: #ca8a04;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --accent-red: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background-color: var(--surface-color);
            padding: 40px;
            border-radius: 20px;
            width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .login-logo {
            font-size: 48px;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 8px;
            color: var(--primary-color);
        }

        p.subtitle {
            color: var(--text-muted);
            margin-bottom: 30px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-muted);
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 14px;
            background: var(--surface-highlight);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            border-radius: 12px;
            outline: none;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-control:focus { border-color: var(--primary-color); }

        .btn-login {
            width: 100%;
            background: var(--primary-color);
            color: var(--bg-color);
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s, transform 0.1s;
        }

        .btn-login:hover { background: var(--primary-hover); }
        .btn-login:active { transform: scale(0.98); }

        .error-message {
            color: var(--accent-red);
            font-size: 14px;
            margin-top: 16px;
            display: none;
            background: rgba(239, 68, 68, 0.1);
            padding: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-logo">☕</div>
        <h1>Kopi POS</h1>
        <p class="subtitle">Please sign in to continue</p>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" class="form-control" placeholder="Enter your username" autocomplete="off">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" class="form-control" placeholder="Enter your password">
        </div>

        <!-- Hint block for UAS Project -->
        <div style="background-color: var(--surface-highlight); padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; color: var(--text-muted); border: 1px dashed var(--border-color);">
            <strong style="color: var(--text-main);">Demo Accounts (UAS):</strong><br>
            • <b>Admin:</b> ipul / password123<br>
            • <b>Cashier:</b> kasir1 / password123
        </div>

        <button class="btn-login" id="btnLogin" onclick="doLogin()">Sign In</button>
        <div class="error-message" id="errorMsg"></div>
    </div>

    <script>
        const doLogin = async () => {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            const btn = document.getElementById('btnLogin');
            const errorMsg = document.getElementById('errorMsg');

            if(!username || !password) {
                errorMsg.innerText = "Please fill in all fields.";
                errorMsg.style.display = 'block';
                return;
            }

            btn.disabled = true;
            btn.innerText = 'Signing In...';
            errorMsg.style.display = 'none';

            try {
                // Post to CodeIgniter Auth controller
                const formData = new FormData();
                formData.append('username', username);
                formData.append('password', password);

                const res = await fetch('/pos-kopi/index.php/auth/process_login', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await res.json();
                
                if (result.status === 'success') {
                    window.location.href = '/pos-kopi/index.php/pos';
                } else {
                    errorMsg.innerText = result.message || "Login failed.";
                    errorMsg.style.display = 'block';
                    btn.disabled = false;
                    btn.innerText = 'Sign In';
                }
            } catch (err) {
                console.error(err);
                errorMsg.innerText = "Connection error.";
                errorMsg.style.display = 'block';
                btn.disabled = false;
                btn.innerText = 'Sign In';
            }
        };

        // Allow pressing Enter to login
        document.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                doLogin();
            }
        });
    </script>
</body>
</html>
