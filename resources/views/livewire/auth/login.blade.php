<x-layouts.auth>
    <style>
        :root {
            --cyber-green: #00ff41;
            --cyber-green-dim: #00aa2b;
            --cyber-green-dark: #003d14;
            --neon-blue: #0ff;
            --terminal-bg: #000;
            --glitch-1: #ff00de;
            --glitch-2: #00ffff;
        }

        body {
            background: var(--terminal-bg);
            font-family: 'Share Tech Mono', monospace;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Matrix Rain Background */
        #matrix-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.1;
            z-index: 1;
            pointer-events: none;
        }

        /* Scanlines Effect */
        .scanlines {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(transparent 50%, rgba(0, 255, 65, 0.03) 50%);
            background-size: 100% 4px;
            z-index: 2;
            pointer-events: none;
            animation: scanline 8s linear infinite;
        }

        @keyframes scanline {
            0% { background-position: 0 0; }
            100% { background-position: 0 100%; }
        }

        /* Terminal Window */
        .terminal-window {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 500px;
            background: rgba(0, 0, 0, 0.9);
            border: 2px solid var(--cyber-green);
            box-shadow: 
                0 0 20px rgba(0, 255, 65, 0.3),
                inset 0 0 30px rgba(0, 255, 65, 0.05);
            animation: terminalEntry 0.5s ease-out;
        }

        @keyframes terminalEntry {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .terminal-header {
            background: var(--cyber-green-dark);
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--cyber-green);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .terminal-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--cyber-green);
            box-shadow: 0 0 5px var(--cyber-green);
        }

        .terminal-title {
            font-size: 0.8rem;
            margin-left: auto;
            color: var(--cyber-green);
            font-family: 'VT323', monospace;
        }

        .terminal-body {
            padding: 2rem;
        }

        .cyber-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            text-align: center;
            margin-bottom: 0.5rem;
            color: var(--cyber-green);
            text-shadow: 
                0 0 10px var(--cyber-green),
                0 0 20px var(--cyber-green),
                0 0 30px var(--cyber-green);
            animation: glitch 3s infinite;
        }

        @keyframes glitch {
            0%, 90%, 100% { transform: translate(0); }
            92% { transform: translate(-2px, 2px); }
            94% { transform: translate(2px, -2px); }
            96% { transform: translate(-2px, -2px); }
            98% { transform: translate(2px, 2px); }
        }

        .cyber-subtitle {
            text-align: center;
            color: var(--cyber-green-dim);
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }

        .cyber-subtitle::before {
            content: '> ';
            color: var(--neon-blue);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            color: var(--cyber-green);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05rem;
        }

        .form-label::before {
            content: '# ';
            color: var(--neon-blue);
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid var(--cyber-green-dim);
            color: var(--cyber-green);
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.9rem;
            transition: all 0.3s;
            outline: none;
        }

        .form-input:focus {
            border-color: var(--cyber-green);
            box-shadow: 
                0 0 10px rgba(0, 255, 65, 0.3),
                inset 0 0 10px rgba(0, 255, 65, 0.05);
        }

        .form-input::placeholder {
            color: var(--cyber-green-dark);
        }

        .password-wrapper {
            position: relative;
        }

        .forgot-link {
            position: absolute;
            top: -2rem;
            right: 0;
            color: var(--neon-blue);
            text-decoration: none;
            font-size: 0.8rem;
            transition: all 0.3s;
        }

        .forgot-link:hover {
            text-shadow: 0 0 10px var(--neon-blue);
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .checkbox-wrapper input[type="checkbox"] {
            width: 18px;
            height: 18px;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid var(--cyber-green-dim);
            cursor: pointer;
        }

        .checkbox-wrapper label {
            color: var(--cyber-green-dim);
            font-size: 0.9rem;
            cursor: pointer;
        }

        .cyber-button {
            width: 100%;
            padding: 0.75rem 1.5rem;
            background: transparent;
            border: 2px solid var(--cyber-green);
            color: var(--cyber-green);
            text-decoration: none;
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.2rem;
            font-weight: bold;
        }

        .cyber-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--cyber-green);
            transition: left 0.3s;
            z-index: -1;
        }

        .cyber-button:hover::before {
            left: 0;
        }

        .cyber-button:hover {
            color: var(--terminal-bg);
            box-shadow: 
                0 0 10px var(--cyber-green),
                0 0 20px var(--cyber-green);
        }

        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--cyber-green-dark);
            color: var(--cyber-green-dim);
            font-size: 0.9rem;
        }

        .auth-footer a {
            color: var(--neon-blue);
            text-decoration: none;
            transition: all 0.3s;
        }

        .auth-footer a:hover {
            text-shadow: 0 0 10px var(--neon-blue);
        }

        .status-message {
            padding: 1rem;
            background: rgba(0, 255, 65, 0.1);
            border: 1px solid var(--cyber-green);
            border-left: 4px solid var(--cyber-green);
            color: var(--cyber-green);
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .status-message::before {
            content: '[✓] ';
        }

        .error-message {
            padding: 0.75rem;
            background: rgba(255, 0, 222, 0.1);
            border: 1px solid var(--glitch-1);
            border-left: 4px solid var(--glitch-1);
            color: var(--glitch-1);
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }

        .error-message::before {
            content: '[!] ';
        }

        @media (max-width: 640px) {
            .terminal-body {
                padding: 1.5rem;
            }

            .cyber-title {
                font-size: 1.5rem;
            }
        }
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=VT323&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">

    <canvas id="matrix-canvas"></canvas>
    <div class="scanlines"></div>

    <div class="auth-container">
        <div class="terminal-window">
            <div class="terminal-header">
                <div class="terminal-dot"></div>
                <div class="terminal-dot"></div>
                <div class="terminal-dot"></div>
                <div class="terminal-title">root@chat.os:/auth/login#</div>
            </div>

            <div class="terminal-body">
                <h1 class="cyber-title">ACCESS TERMINAL</h1>
                <p class="cyber-subtitle">AUTHENTICATION REQUIRED</p>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="status-message">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input 
                            id="email"
                            class="form-input" 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autofocus 
                            autocomplete="email"
                            placeholder="user@system.os"
                        >
                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="password-wrapper">
                            @if (Route::has('password.request'))
                              <a class="forgot-link mt-3 block" href="{{ route('password.request') }}">
    [RECOVER ACCESS]
</a>

                            @endif
                            <label for="password" class="form-label">Password</label>
                            <input 
                                id="password"
                                class="form-input" 
                                type="password" 
                                name="password" 
                                required 
                                autocomplete="current-password"
                                placeholder="••••••••••••"
                            >
                            @error('password')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="checkbox-wrapper">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <label for="remember">{{ __('Remember me') }}</label>
                    </div>

                    <button type="submit" class="cyber-button" data-test="login-button">
                        [INITIALIZE LOGIN]
                    </button>
                </form>

                @if (Route::has('register'))
                  <div class="auth-footer flex flex-col items-center">
                     <a href="{{ route('home') }}" style="font-size: 14px;">
        ⬅ {{ __('Back to Dashboard') }}
    </a>
    <span>{{ __('Don\'t have an account?') }}</span>
    <a href="{{ route('register') }}" class="mt-2">
        {{ __('[CREATE NEW ACCESS]') }}
    </a>
</div>

                @endif
            </div>
        </div>
    </div>

    <script>
        // Matrix Rain Effect
        const canvas = document.getElementById('matrix-canvas');
        const ctx = canvas.getContext('2d');

        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const matrix = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789@#$%^&*()*&^%+-/~{[|`]}';
        const matrixChars = matrix.split('');
        const fontSize = 14;
        const columns = canvas.width / fontSize;
        const drops = [];

        for (let x = 0; x < columns; x++) {
            drops[x] = Math.random() * canvas.height;
        }

        function drawMatrix() {
            ctx.fillStyle = 'rgba(0, 0, 0, 0.04)';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = '#00ff41';
            ctx.font = fontSize + 'px monospace';

            for (let i = 0; i < drops.length; i++) {
                const text = matrixChars[Math.floor(Math.random() * matrixChars.length)];
                ctx.fillText(text, i * fontSize, drops[i] * fontSize);

                if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                    drops[i] = 0;
                }
                drops[i]++;
            }
        }

        setInterval(drawMatrix, 35);

        window.addEventListener('resize', () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });
    </script>
</x-layouts.auth>