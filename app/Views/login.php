<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h1 { color: #1877f2; font-size: 2rem; text-align: center; margin-bottom: 5px; }
        p.sub { text-align: center; color: #666; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        input:focus { outline: none; border-color: #1877f2; }
        button { width: 100%; padding: 12px; background: #1877f2; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: bold; cursor: pointer; margin-top: 5px; }
        button:hover { background: #166fe5; }
        .message { padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; }
        .error { background: #fde8e8; color: #c0392b; }
        .quick-logins { margin-top: 20px; border-top: 1px solid #eee; padding-top: 15px; }
        .quick-logins p { text-align: center; color: #666; margin-bottom: 10px; font-size: 0.9rem; }
        .quick-btn { display: block; width: 100%; padding: 8px; margin-bottom: 8px; border: 1px solid #ddd; border-radius: 6px; background: #f8f9fa; cursor: pointer; font-size: 0.85rem; text-align: left; }
        .quick-btn:hover { background: #e9ecef; }
        .quick-btn span { font-weight: bold; }
        .superuser { border-left: 4px solid #e74c3c; }
        .miniuser  { border-left: 4px solid #1877f2; }
    </style>
</head>
<body>
    <div class="card">

        <div id="message"></div>

        <div class="form-group">
            <input type="email" id="email" placeholder="Email address" required>
        </div>
        <div class="form-group">
            <input type="password" id="password" placeholder="Password" required>
        </div>
        <button onclick="login()">Log In</button>

       
    </div>

    <script>
        const BASE_URL = '<?= base_url() ?>';

        console.log('Login page loaded', { BASE_URL });

        // If already logged in, redirect to feed
        if (localStorage.getItem('jwt_token')) {
            window.location.href = BASE_URL + 'feed';
        }


        async function login() {
            const email    = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            if (!email || !password) {
                showMsg('Please enter email and password', 'error');
                return;
            }

            try {
                const response = await fetch(BASE_URL + 'auth/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });

                const result = await response.json();

                if (response.ok) {
                   
                    localStorage.setItem('jwt_token', result.token);
                    localStorage.setItem('user', JSON.stringify(result.user));
                    window.location.href = BASE_URL + 'feed';
                } else {
                    showMsg(result.message || 'Login failed', 'error');
                }
            } catch (error) {
                showMsg('Connection error: ' + error.message, 'error');
            }
        }
        function showMsg(msg, type) {
            const el = document.getElementById('message');
            el.className = 'message ' + type;
            el.textContent = msg;
        }
        // Allow Enter key to login
        document.addEventListener('keypress', e => {
            if (e.key === 'Enter') login();
        });
    </script>
</body>
</html>