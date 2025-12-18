<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>// CHAT.OS - UNIVERSAL COMMUNICATION SYSTEM //</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=VT323&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
        
        <style>
            :root {
                --cyber-green: #00ff41;
                --cyber-green-dim: #00aa2b;
                --cyber-green-dark: #003d14;
                --neon-blue: #0ff;
                --neon-pink: #f0f;
                --terminal-bg: #000;
                --terminal-text: #0f0;
                --glitch-1: #ff00de;
                --glitch-2: #00ffff;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Share Tech Mono', monospace;
                background: var(--terminal-bg);
                color: var(--cyber-green);
                min-height: 100vh;
                overflow-x: hidden;
                position: relative;
            }

            /* Matrix Rain Background */
            #matrix-canvas {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                opacity: 0.15;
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
                background: linear-gradient(
                    transparent 50%,
                    rgba(0, 255, 65, 0.03) 50%
                );
                background-size: 100% 4px;
                z-index: 2;
                pointer-events: none;
                animation: scanline 8s linear infinite;
            }

            @keyframes scanline {
                0% { background-position: 0 0; }
                100% { background-position: 0 100%; }
            }

            /* CRT Flicker */
            .crt-flicker {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 255, 65, 0.05);
                z-index: 3;
                pointer-events: none;
                animation: flicker 0.15s infinite;
            }

            @keyframes flicker {
                0% { opacity: 0.27861; }
                5% { opacity: 0.34769; }
                10% { opacity: 0.23604; }
                15% { opacity: 0.90626; }
                20% { opacity: 0.18128; }
                25% { opacity: 0.83891; }
                30% { opacity: 0.65583; }
                35% { opacity: 0.67807; }
                40% { opacity: 0.26559; }
                45% { opacity: 0.84693; }
                50% { opacity: 0.96019; }
                55% { opacity: 0.08594; }
                60% { opacity: 0.20313; }
                65% { opacity: 0.71988; }
                70% { opacity: 0.53455; }
                75% { opacity: 0.37288; }
                80% { opacity: 0.71428; }
                85% { opacity: 0.70419; }
                90% { opacity: 0.7003; }
                95% { opacity: 0.36108; }
                100% { opacity: 0.24387; }
            }

            /* Main Container */
            .container {
                position: relative;
                z-index: 10;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                padding: 2rem;
            }

            /* Header Navigation */
            header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 2rem;
                padding-bottom: 1rem;
                border-bottom: 1px solid var(--cyber-green-dim);
                position: relative;
                flex-wrap: wrap;
                gap: 1rem;
            }

            header::before {
                content: '>';
                position: absolute;
                left: 0;
                color: var(--cyber-green);
                animation: blink 1s infinite;
            }

            @keyframes blink {
                0%, 50% { opacity: 1; }
                51%, 100% { opacity: 0; }
            }

            .logo {
                font-family: 'Orbitron', monospace;
                font-size: 1.5rem;
                font-weight: 900;
                letter-spacing: 0.3rem;
                text-shadow: 
                    0 0 10px var(--cyber-green),
                    0 0 20px var(--cyber-green),
                    0 0 30px var(--cyber-green);
                animation: glitch 3s infinite;
                padding-left: 2rem;
            }

            @keyframes glitch {
                0%, 90%, 100% {
                    transform: translate(0);
                }
                92% {
                    transform: translate(-2px, 2px);
                }
                94% {
                    transform: translate(2px, -2px);
                }
                96% {
                    transform: translate(-2px, -2px);
                }
                98% {
                    transform: translate(2px, 2px);
                }
            }

            nav {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .btn {
                padding: 0.5rem 1.5rem;
                background: transparent;
                border: 1px solid var(--cyber-green);
                color: var(--cyber-green);
                text-decoration: none;
                font-family: 'Share Tech Mono', monospace;
                font-size: 0.9rem;
                position: relative;
                overflow: hidden;
                transition: all 0.3s;
                cursor: pointer;
                text-transform: uppercase;
                letter-spacing: 0.1rem;
            }

            .btn::before {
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

            .btn:hover::before {
                left: 0;
            }

            .btn:hover {
                color: var(--terminal-bg);
                box-shadow: 
                    0 0 10px var(--cyber-green),
                    0 0 20px var(--cyber-green);
            }

            .btn-primary {
                background: var(--cyber-green-dark);
                border: 2px solid var(--cyber-green);
            }

            /* Main Content */
            main {
                flex: 1;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 4rem;
                max-width: 1400px;
                margin: 0 auto;
                width: 100%;
            }

            /* Terminal Window */
            .terminal-window {
                flex: 1;
                max-width: 600px;
                background: rgba(0, 0, 0, 0.8);
                border: 2px solid var(--cyber-green);
                box-shadow: 
                    0 0 20px rgba(0, 255, 65, 0.3),
                    inset 0 0 30px rgba(0, 255, 65, 0.05);
                position: relative;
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
                padding: 0.5rem 1rem;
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
                opacity: 0.7;
                font-family: 'VT323', monospace;
            }

            .terminal-body {
                padding: 2rem;
            }

            .terminal-prompt {
                color: var(--cyber-green);
                margin-bottom: 1.5rem;
                font-size: 1.1rem;
                line-height: 1.6;
            }

            .terminal-prompt::before {
                content: '$ ';
                color: var(--neon-blue);
            }

            .typing-text {
                display: inline;
                border-right: 2px solid var(--cyber-green);
                animation: typing 2s steps(40) 0.5s infinite;
            }

            @keyframes typing {
                from { border-color: var(--cyber-green); }
                to { border-color: transparent; }
            }

            .access-list {
                list-style: none;
                margin: 2rem 0;
            }

            .access-item {
                padding: 0.8rem 0;
                border-left: 2px solid var(--cyber-green-dark);
                padding-left: 1rem;
                margin-bottom: 0.5rem;
                position: relative;
                transition: all 0.3s;
            }

            .access-item::before {
                content: '[✓]';
                position: absolute;
                left: -10px;
                color: var(--cyber-green);
            }

            .access-item:hover {
                border-left-color: var(--cyber-green);
                padding-left: 1.5rem;
                background: rgba(0, 255, 65, 0.05);
            }

            .access-item a {
                color: var(--cyber-green);
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .access-item a:hover {
                color: var(--neon-blue);
                text-shadow: 0 0 10px var(--neon-blue);
            }

            .arrow {
                font-size: 0.8rem;
                transition: transform 0.3s;
            }

            .access-item:hover .arrow {
                transform: translateX(5px);
            }

            .action-buttons {
                display: flex;
                gap: 1rem;
                margin-top: 2rem;
                flex-wrap: wrap;
            }

            .action-buttons .btn {
                flex: 1;
                min-width: 120px;
            }

            /* ASCII Art Section */
            .ascii-art {
                flex: 1;
                max-width: 600px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                animation: fadeIn 1s ease-out 0.3s both;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: scale(0.95);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            .ascii-container {
                font-family: 'VT323', monospace;
                font-size: 0.9rem;
                line-height: 1.1;
                white-space: pre;
                color: var(--cyber-green);
                text-shadow: 0 0 5px var(--cyber-green);
                text-align: center;
                position: relative;
                overflow-x: auto;
            }

            .cyber-logo {
                font-family: 'Orbitron', monospace;
                font-size: 3.5rem;
                font-weight: 900;
                text-align: center;
                margin-bottom: 2rem;
                background: linear-gradient(
                    45deg,
                    var(--cyber-green),
                    var(--neon-blue),
                    var(--cyber-green)
                );
                background-size: 200% 200%;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                animation: gradient-shift 3s ease infinite;
                filter: drop-shadow(0 0 20px var(--cyber-green));
            }

            @keyframes gradient-shift {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            /* OS Logos Section */
            .os-logos {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 1.5rem;
                margin: 2rem 0;
                width: 100%;
                max-width: 500px;
            }

            .os-icon {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
                padding: 1rem;
                background: rgba(0, 255, 65, 0.05);
                border: 1px solid var(--cyber-green-dark);
                border-radius: 8px;
                transition: all 0.3s;
                cursor: pointer;
            }

            .os-icon:hover {
                background: rgba(0, 255, 65, 0.1);
                border-color: var(--cyber-green);
                transform: translateY(-5px);
                box-shadow: 0 5px 20px rgba(0, 255, 65, 0.3);
            }

            .os-icon svg {
                width: 50px;
                height: 50px;
                fill: var(--cyber-green);
                filter: drop-shadow(0 0 5px var(--cyber-green));
                transition: all 0.3s;
            }

            .os-icon:hover svg {
                fill: var(--neon-blue);
                filter: drop-shadow(0 0 10px var(--neon-blue));
            }

            .os-name {
                font-size: 0.75rem;
                color: var(--cyber-green);
                font-family: 'Share Tech Mono', monospace;
                text-transform: uppercase;
            }

            .status-display {
                margin-top: 2rem;
                padding: 1.5rem;
                background: rgba(0, 255, 65, 0.05);
                border: 1px solid var(--cyber-green-dim);
                border-left: 4px solid var(--cyber-green);
                width: 100%;
                max-width: 500px;
            }

            .status-line {
                display: flex;
                justify-content: space-between;
                margin-bottom: 0.5rem;
                font-size: 0.9rem;
            }

            .status-value {
                color: var(--neon-blue);
            }

            .progress-bar {
                width: 100%;
                height: 4px;
                background: var(--cyber-green-dark);
                margin-top: 1rem;
                position: relative;
                overflow: hidden;
            }

            .progress-fill {
                height: 100%;
                background: var(--cyber-green);
                box-shadow: 0 0 10px var(--cyber-green);
                animation: progress 2s ease-in-out infinite;
            }

            @keyframes progress {
                0% { width: 0%; }
                50% { width: 100%; }
                100% { width: 0%; }
            }

            /* Glitch Text Effect */
            .glitch {
                position: relative;
                display: inline-block;
            }

            .glitch::before,
            .glitch::after {
                content: attr(data-text);
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
            }

            .glitch::before {
                left: 2px;
                text-shadow: -2px 0 var(--glitch-1);
                clip: rect(24px, 550px, 90px, 0);
                animation: glitch-anim-1 2s infinite linear alternate-reverse;
            }

            .glitch::after {
                left: -2px;
                text-shadow: -2px 0 var(--glitch-2);
                clip: rect(85px, 550px, 140px, 0);
                animation: glitch-anim-2 2s infinite linear alternate-reverse;
            }

            @keyframes glitch-anim-1 {
                0% { clip: rect(63px, 9999px, 37px, 0); }
                20% { clip: rect(21px, 9999px, 100px, 0); }
                40% { clip: rect(55px, 9999px, 23px, 0); }
                60% { clip: rect(91px, 9999px, 52px, 0); }
                80% { clip: rect(44px, 9999px, 78px, 0); }
                100% { clip: rect(17px, 9999px, 90px, 0); }
            }

            @keyframes glitch-anim-2 {
                0% { clip: rect(12px, 9999px, 88px, 0); }
                20% { clip: rect(77px, 9999px, 34px, 0); }
                40% { clip: rect(45px, 9999px, 99px, 0); }
                60% { clip: rect(28px, 9999px, 61px, 0); }
                80% { clip: rect(83px, 9999px, 15px, 0); }
                100% { clip: rect(56px, 9999px, 72px, 0); }
            }

            /* Responsive */
            @media (max-width: 1024px) {
                main {
                    flex-direction: column;
                    gap: 2rem;
                }

                .ascii-art {
                    order: -1;
                }

                .cyber-logo {
                    font-size: 2.5rem;
                }

                .ascii-container {
                    font-size: 0.6rem;
                }

                .os-logos {
                    grid-template-columns: repeat(4, 1fr);
                    gap: 1rem;
                }

                .os-icon svg {
                    width: 40px;
                    height: 40px;
                }
            }

            @media (max-width: 768px) {
                .container {
                    padding: 1rem;
                }

                header {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .logo {
                    font-size: 1.2rem;
                    letter-spacing: 0.2rem;
                }

                nav {
                    width: 100%;
                }

                .btn {
                    font-size: 0.8rem;
                    padding: 0.5rem 1rem;
                    flex: 1;
                }

                .cyber-logo {
                    font-size: 2rem;
                }

                .terminal-body {
                    padding: 1.5rem;
                }

                .action-buttons {
                    flex-direction: column;
                }

                .os-logos {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 1rem;
                    max-width: 300px;
                }

                .os-icon {
                    padding: 0.8rem;
                }

                .os-icon svg {
                    width: 35px;
                    height: 35px;
                }

                .os-name {
                    font-size: 0.65rem;
                }
            }

            @media (max-width: 480px) {
                .logo {
                    font-size: 1rem;
                    letter-spacing: 0.1rem;
                    padding-left: 1.5rem;
                }

                .cyber-logo {
                    font-size: 1.5rem;
                }

                .ascii-container {
                    font-size: 0.45rem;
                }

                .terminal-body {
                    padding: 1rem;
                }

                .terminal-prompt {
                    font-size: 0.9rem;
                }

                .os-logos {
                    gap: 0.8rem;
                }

                .os-icon {
                    padding: 0.6rem;
                }

                .os-icon svg {
                    width: 30px;
                    height: 30px;
                }

                .status-display {
                    padding: 1rem;
                }

                .status-line {
                    font-size: 0.8rem;
                }
            }

            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 10px;
                height: 10px;
            }

            ::-webkit-scrollbar-track {
                background: var(--terminal-bg);
            }

            ::-webkit-scrollbar-thumb {
                background: var(--cyber-green-dim);
                border: 1px solid var(--cyber-green);
            }

            ::-webkit-scrollbar-thumb:hover {
                background: var(--cyber-green);
                box-shadow: 0 0 10px var(--cyber-green);
            }
        </style>
    </head>
    <body>
        <!-- Matrix Rain Background -->
        <canvas id="matrix-canvas"></canvas>
        
        <!-- Scanlines Effect -->
        <div class="scanlines"></div>
        
        <!-- CRT Flicker -->
        <div class="crt-flicker"></div>

        <div class="container">
            <!-- Header -->
            <header>
                <div class="logo glitch" data-text="CHAT.OS">CHAT.OS</div>
                
                <nav>
                    <a href="login" class="btn">
                        [LOGIN]
                    </a>
                    <a href="register" class="btn btn-primary">
                        [REGISTER]
                    </a>
                    <a href="dashboard" class="btn">
                        [DASHBOARD]
                    </a>
                </nav>
            </header>

            <!-- Main Content -->
            <main>
                <!-- Terminal Window -->
                <div class="terminal-window">
                    <div class="terminal-header">
                        <div class="terminal-dot"></div>
                        <div class="terminal-dot"></div>
                        <div class="terminal-dot"></div>
                        <div class="terminal-title">root@chat.os:~#</div>
                    </div>
                    <div class="terminal-body">
                        <div class="terminal-prompt">
                            SYSTEM INITIALIZED
                            <span class="typing-text">_</span>
                        </div>
                        
                        <p style="margin-bottom: 1rem; opacity: 0.8;">
                            > MULTI-OS COMMUNICATION PROTOCOL ACTIVE
                        </p>
                        
                        <ul class="access-list">
                            <li class="access-item">
                                <a href="#docs">
                                    <span>./connect_windows.sh</span>
                                    <span class="arrow">→</span>
                                </a>
                            </li>
                            <li class="access-item">
                                <a href="#tutorials">
                                    <span>./connect_macos.sh</span>
                                    <span class="arrow">→</span>
                                </a>
                            </li>
                            <li class="access-item">
                                <a href="#deploy">
                                    <span>./connect_linux.sh</span>
                                    <span class="arrow">→</span>
                                </a>
                            </li>
                            <li class="access-item">
                                <a href="#mobile">
                                    <span>./connect_mobile.sh</span>
                                    <span class="arrow">→</span>
                                </a>
                            </li>
                        </ul>

                        <div class="action-buttons">
                            <a href="#start" class="btn btn-primary">
                                [START CHAT]
                            </a>
                            <a href="#explore" class="btn">
                                [EXPLORE]
                            </a>
                        </div>
                    </div>
                </div>

                <!-- ASCII Art Section -->
                <div class="ascii-art">
              
                    
                    <div class="ascii-container">
     ██████╗██╗  ██╗ █████╗ ████████╗   ██████╗ ███████╗
    ██╔════╝██║  ██║██╔══██╗╚══██╔══╝   ██╔═══██╗██╔════╝
    ██║     ███████║███████║   ██║      ██║   ██║███████╗
    ██║     ██╔══██║██╔══██║   ██║      ██║   ██║╚════██║
    ╚██████╗██║  ██║██║  ██║   ██║   ██╗╚██████╔╝███████║
     ╚═════╝╚═╝  ╚═╝╚═╝  ╚═╝   ╚═╝   ╚═╝ ╚═════╝ ╚══════╝
                    </div>

                    <!-- OS Logos Grid -->
                    <div class="os-logos">
                        <!-- Windows -->
                        <div class="os-icon">
                            <svg viewBox="0 0 88 88" xmlns="http://www.w3.org/2000/svg">
                                <path d="m0 12.402 35.687-4.8602.0156 34.423-35.67.20313zm35.67 33.529.0277 34.453-35.67-4.9041-.002-29.78zm4.3261-39.025 47.318-6.906v41.527l-47.318.37565zm47.329 39.349-.0111 41.34-47.318-6.6784-.0663-34.739z"/>
                            </svg>
                            <span class="os-name">Windows</span>
                        </div>

                        <!-- macOS -->
                        <div class="os-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                            </svg>
                            <span class="os-name">macOS</span>
                        </div>

                        <!-- Linux -->
                        <div class="os-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.504 0c-.155 0-.315.008-.48.021-4.226.333-3.105 4.807-3.17 6.298-.076 1.092-.3 1.953-1.05 3.02-.885 1.051-2.127 2.75-2.716 4.521-.278.84-.41 1.73-.348 2.642.136 2.48 1.607 3.612 2.56 4.369.53.42 1.109.82 1.718 1.1 1.013.46 2.082.797 3.14 1.1 2.1.6 4.226.991 6.347 1.245 1.276.153 2.562.266 3.84.328.655.03 1.29-.008 1.898-.098.98-.14 1.868-.49 2.616-1.05.892-.668 1.426-1.607 1.669-2.699.244-1.092.14-2.205-.21-3.158-.35-.953-.91-1.778-1.669-2.434-1.522-1.309-3.743-1.928-5.68-2.51-.386-.116-.77-.23-1.155-.344-.77-.23-1.578-.53-2.3-.888-.362-.179-.72-.374-1.05-.593-.66-.438-1.24-.98-1.669-1.642-.43-.662-.67-1.42-.78-2.205-.11-.785-.07-1.579.09-2.334.16-.755.46-1.47.89-2.092.43-.622.98-1.14 1.628-1.532.648-.392 1.388-.665 2.127-.818 1.479-.307 3.003-.01 4.285.787 1.282.796 2.314 1.978 2.892 3.318.577 1.34.69 2.817.337 4.205-.354 1.388-1.088 2.627-2.075 3.563-1.98 1.87-4.74 2.54-7.28 1.988-1.272-.276-2.47-.78-3.458-1.54-.988-.76-1.77-1.77-2.205-2.893-.436-1.123-.58-2.334-.42-3.486.16-1.152.58-2.234 1.195-3.158.614-.923 1.413-1.7 2.334-2.205 1.837-1.007 4.078-1.086 5.982-.232 1.904.854 3.42 2.502 4.013 4.471.178.593.267 1.215.267 1.838 0 .623-.089 1.245-.267 1.838-.355 1.184-.99 2.244-1.838 3.02-.848.776-1.906 1.3-3.02 1.495-1.115.195-2.27.088-3.319-.31-.524-.198-1.01-.468-1.438-.794-.427-.327-.79-.71-1.05-1.145-.26-.436-.415-.916-.465-1.42-.05-.504 0-1.016.15-1.495.298-.96.896-1.768 1.656-2.334.76-.566 1.656-.86 2.561-.862.905-.002 1.806.29 2.567.854.76.565 1.36 1.37 1.66 2.33.15.48.21.98.18 1.48-.03.5-.14.99-.34 1.45-.4.92-1.09 1.66-1.91 2.12-.82.46-1.76.64-2.68.52-.92-.12-1.77-.52-2.42-1.13-.65-.61-1.07-1.43-1.18-2.31-.11-.88.04-1.77.46-2.54.42-.77 1.06-1.4 1.82-1.78.76-.38 1.61-.49 2.42-.34.81.15 1.54.52 2.08 1.05.54.53.9 1.2 1.03 1.93.13.73.03 1.48-.29 2.16-.32.68-.81 1.27-1.43 1.67-1.24.8-2.81.92-4.19.33-1.38-.59-2.46-1.78-2.86-3.16-.2-.69-.27-1.41-.22-2.13.05-.72.21-1.43.47-2.08.26-.65.62-1.25 1.06-1.77.44-.52.97-.96 1.55-1.3.58-.34 1.22-.59 1.88-.73.66-.14 1.34-.18 2.01-.13.67.05 1.34.18 1.97.39.63.21 1.23.51 1.77.88 1.08.74 1.93 1.79 2.45 2.99.52 1.2.7 2.53.52 3.82-.18 1.29-.67 2.51-1.44 3.54-.77 1.03-1.79 1.85-2.96 2.38-2.34 1.06-5.08 1.06-7.42 0-1.17-.53-2.19-1.35-2.96-2.38-.77-1.03-1.26-2.25-1.44-3.54-.18-1.29 0-2.62.52-3.82.52-1.2 1.37-2.25 2.45-2.99.54-.37 1.14-.67 1.77-.88.63-.21 1.3-.34 1.97-.39.67-.05 1.35-.01 2.01.13.66.14 1.3.39 1.88.73.58.34 1.11.78 1.55 1.3.44.52.8 1.12 1.06 1.77.26.65.42 1.36.47 2.08.05.72-.02 1.44-.22 2.13-.4 1.38-1.48 2.57-2.86 3.16-1.38.59-2.95.47-4.19-.33-.62-.4-1.11-.99-1.43-1.67-.32-.68-.42-1.43-.29-2.16.13-.73.49-1.4 1.03-1.93.54-.53 1.27-.9 2.08-1.05.81-.15 1.66-.04 2.42.34.76.38 1.4 1.01 1.82 1.78.42.77.57 1.66.46 2.54-.11.88-.53 1.7-1.18 2.31-.65.61-1.5 1.01-2.42 1.13-.92.12-1.86-.06-2.68-.52-.82-.46-1.51-1.2-1.91-2.12-.2-.46-.31-.95-.34-1.45-.03-.5.03-1 .18-1.48.3-.96.9-1.765 1.65-2.33.75-.565 1.662-.856 2.567-.854.905.002 1.801.296 2.561.862.76.566 1.358 1.374 1.656 2.334.15.479.2.991.15 1.495-.05.504-.205.984-.465 1.42-.26.436-.623.818-1.05 1.145-.428.326-.914.596-1.438.794-1.049.398-2.204.505-3.319.31-1.114-.195-2.172-.719-3.02-1.495-.848-.776-1.483-1.836-1.838-3.02-.178-.593-.267-1.215-.267-1.838 0-.623.089-1.245.267-1.838.593-1.969 2.109-3.617 4.013-4.471 1.904-.854 4.145-.775 5.982.232.921.505 1.72 1.282 2.334 2.205.615.924 1.035 2.006 1.195 3.158.16 1.152.016 2.363-.42 3.486-.435 1.123-1.217 2.133-2.205 2.893-.988.76-2.186 1.264-3.458 1.54-2.54.552-5.3-.118-7.28-1.988-.987-.936-1.721-2.175-2.075-3.563-.353-1.388-.24-2.865.337-4.205.578-1.34 1.61-2.522 2.892-3.318 1.282-.797 2.806-1.094 4.285-.787.739.153 1.479.426 2.127.818.648.392 1.198.91 1.628 1.532.43.622.73 1.337.89 2.092.16.755.2 1.549.09 2.334-.11.785-.35 1.543-.78 2.205-.429.662-1.009 1.204-1.669 1.642-.33.219-.688.414-1.05.593-.722.358-1.53.658-2.3.888-.385.114-.769.228-1.155.344-1.937.582-4.158 1.201-5.68 2.51-.759.656-1.319 1.481-1.669 2.434-.35.953-.454 2.066-.21 3.158.243 1.092.777 2.031 1.669 2.699.748.56 1.636.91 2.616 1.05.608.09 1.243.128 1.898.098 1.278-.062 2.564-.175 3.84-.328 2.121-.254 4.247-.645 6.347-1.245 1.058-.303 2.127-.64 3.14-1.1.609-.28 1.188-.68 1.718-1.1.953-.757 2.424-1.889 2.56-4.369.062-.912-.07-1.802-.348-2.642-.589-1.771-1.831-3.47-2.716-4.521-.75-1.067-.974-1.928-1.05-3.02-.065-1.491 1.056-5.965-3.17-6.298-.165-.013-.325-.021-.48-.021z"/>
                            </svg>
                            <span class="os-name">Linux</span>
                        </div>

                        <!-- Android -->
                        <div class="os-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.523 15.341c-.538 0-.97.432-.97.97s.432.97.97.97.97-.432.97-.97-.432-.97-.97-.97zm-11.046 0c-.538 0-.97.432-.97.97s.432.97.97.97.97-.432.97-.97-.432-.97-.97-.97zm11.405-6.02l1.997-3.46a.416.416 0 0 0-.152-.567.414.414 0 0 0-.566.152l-2.03 3.512a9.068 9.068 0 0 0-8.262 0L6.84 5.446a.414.414 0 0 0-.566-.152.416.416 0 0 0-.152.567l1.997 3.46C5.583 10.77 3.846 13.48 3.549 16.59h16.902c-.297-3.11-2.034-5.82-4.569-7.27zM1.5 17.59c0 .828.672 1.5 1.5 1.5h1.5v3.41c0 .828.672 1.5 1.5 1.5s1.5-.672 1.5-1.5v-3.41h6v3.41c0 .828.672 1.5 1.5 1.5s1.5-.672 1.5-1.5v-3.41H18c.828 0 1.5-.672 1.5-1.5v-1H1.5v1zm20-3.5h-1.5v-2.5c0-.828-.672-1.5-1.5-1.5s-1.5.672-1.5 1.5v2.5h-12v-2.5c0-.828-.672-1.5-1.5-1.5s-1.5.672-1.5 1.5v2.5H1.5c-.828 0-1.5.672-1.5 1.5s.672 1.5 1.5 1.5h19.5c.828 0 1.5-.672 1.5-1.5s-.672-1.5-1.5-1.5z"/>
                            </svg>
                            <span class="os-name">Android</span>
                        </div>

                        <!-- iOS -->
                        <div class="os-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                            </svg>
                            <span class="os-name">iOS</span>
                        </div>

                        <!-- Ubuntu -->
                        <div class="os-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 0c6.623 0 12 5.377 12 12s-5.377 12-12 12S0 18.623 0 12 5.377 0 12 0zm3.279 17.68c-.766.441-1.029 1.422-.586 2.189.441.765 1.422 1.028 2.188.584.766-.441 1.029-1.422.588-2.187-.442-.765-1.423-1.029-2.19-.586zm-1.257-1.631l.935-1.617c1.38.488 2.553 1.448 3.325 2.691l-1.817.47c-.508-.93-1.277-1.678-2.193-2.111-.066-.036-.155-.089-.25-.133zm-1.043-1.018c-.966 0-1.859.296-2.6.798l-.91-1.574c1.066-.721 2.35-1.142 3.734-1.142 1.206 0 2.353.311 3.346.862l-.928 1.604c-.784-.39-1.665-.612-2.597-.612zm2.742.855l.93 1.61c-1.039.621-2.263.982-3.577.982-1.448 0-2.791-.443-3.907-1.2l.915-1.583c.88.59 1.938.935 3.075.935.931 0 1.816-.222 2.596-.612zm-7.113-3.855c.266-.767.695-1.452 1.255-2.003-.044.134-.078.269-.104.407-.104.547-.129 1.098-.076 1.642zm.551-5.993c.441.766 1.422 1.028 2.188.585.766-.441 1.03-1.422.588-2.188-.441-.766-1.422-1.029-2.189-.587-.765.443-1.028 1.423-.587 2.19zm.991 5.367c-.089-.548-.065-1.099.04-1.642.266-1.38 1.145-2.555 2.388-3.328l.927 1.604c-.917.531-1.621 1.383-1.931 2.395-.058.188-.096.376-.116.568l-1.308.403zm1.026-6.763l.932-1.612c1.303.757 2.328 1.973 2.867 3.394l-1.783.535c-.353-1.04-1.009-1.966-1.89-2.627z"/>
                            </svg>
                            <span class="os-name">Ubuntu</span>
                        </div>

                        <!-- Chrome OS -->
                        <div class="os-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm0 4.8c1.059 0 2.07.216 2.988.606L12 9.6a2.394 2.394 0 0 0-2.4 2.4c0 .386.096.75.258 1.074L7.2 17.268A7.194 7.194 0 0 1 4.8 12c0-3.978 3.222-7.2 7.2-7.2zm0 14.4a7.17 7.17 0 0 1-3.726-1.038l2.658-4.602H12c.882 0 1.674-.48 2.094-1.194l2.658 4.602A7.17 7.17 0 0 1 12 19.2zm7.2-7.2c0 1.302-.348 2.52-.954 3.57l-2.658-4.602c.162-.324.258-.688.258-1.074a2.394 2.394 0 0 0-2.4-2.4h-.012l2.658-4.602A7.194 7.194 0 0 1 19.2 12z"/>
                            </svg>
                            <span class="os-name">Chrome OS</span>
                        </div>

                        <!-- FreeBSD -->
                        <div class="os-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M23.725 10.79c-.145-.486-.41-.918-.768-1.254a2.624 2.624 0 0 0-1.575-.594c-.24 0-.477.034-.704.102a3.713 3.713 0 0 0-.816-1.655c.247-.13.476-.297.676-.498.332-.332.565-.753.676-1.22.111-.469.099-.957-.034-1.418a3.067 3.067 0 0 0-.768-1.254 2.633 2.633 0 0 0-2.28-.596c-.466.111-.888.344-1.22.676-.201.2-.368.43-.498.677a3.714 3.714 0 0 0-1.655-.816 2.61 2.61 0 0 0-1.417.034c-.468.111-.889.344-1.22.676-.333.332-.566.753-.677 1.22-.11.468-.098.957.034 1.418.132.461.364.883.677 1.22.313.338.7.597 1.127.753-.41.74-.639 1.574-.666 2.426 0 .05-.005.1-.005.15 0 1.066.274 2.118.795 3.054a6.81 6.81 0 0 1-1.453 1.228 7.264 7.264 0 0 1-1.842.84c-.148.044-.293.094-.442.133-.197.05-.397.085-.598.106-.33.034-.663.034-.993 0-.342-.035-.68-.102-1.008-.2a5.955 5.955 0 0 1-.975-.36 5.36 5.36 0 0 1-.9-.52 4.754 4.754 0 0 1-.794-.665c-.24-.239-.457-.5-.648-.781a4.857 4.857 0 0 1-.486-.906 5.12 5.12 0 0 1-.304-1.007 5.372 5.372 0 0 1-.082-1.064c.01-.356.061-.71.15-1.056.09-.344.218-.678.382-.994.165-.315.363-.61.59-.881.228-.272.486-.518.77-.734.285-.216.594-.404.92-.56.327-.157.67-.281 1.022-.37.352-.088.713-.14 1.078-.156.364-.015.73.002 1.09.052.18.025.358.06.532.104.174.044.345.098.512.162.167.064.33.137.489.218.159.08.313.169.463.265.15.097.295.2.434.312.14.111.274.23.402.355.256.25.49.52.703.806.106.143.206.29.3.44l.024.042c.178.296.543.4.85.243a.673.673 0 0 0 .263-.261.627.627 0 0 0 .096-.366.627.627 0 0 0-.095-.366 7.41 7.41 0 0 0-.397-.582 6.885 6.885 0 0 0-.488-.59 6.566 6.566 0 0 0-.562-.565 6.225 6.225 0 0 0-.626-.508 6.052 6.052 0 0 0-.681-.425 5.88 5.88 0 0 0-.727-.323 5.743 5.743 0 0 0-.764-.212 5.64 5.64 0 0 0-.788-.094 5.568 5.568 0 0 0-.794.013 5.613 5.613 0 0 0-.779.106 5.69 5.69 0 0 0-.752.194 5.8 5.8 0 0 0-.716.276 5.945 5.945 0 0 0-.67.35 6.16 6.16 0 0 0-.615.417 6.407 6.407 0 0 0-.553.476 6.703 6.703 0 0 0-.485.527 6.993 6.993 0 0 0-.41.57 7.298 7.298 0 0 0-.33.605c-.098.206-.184.417-.258.631a7.716 7.716 0 0 0-.178.656 7.964 7.964 0 0 0-.084.67c-.015.226-.017.453-.005.68.012.227.037.452.076.676.04.223.092.444.157.662.066.217.143.431.233.641.09.21.192.415.305.614.113.2.238.394.374.58.136.187.283.366.441.537.158.17.327.332.505.483.179.15.367.29.564.418.197.128.403.245.617.35.214.104.436.196.663.276.228.08.462.148.7.204.239.056.482.1.728.132.246.032.495.052.745.059.25.008.501.003.751-.014.25-.017.5-.046.748-.088.248-.042.493-.096.736-.164.243-.067.482-.148.717-.242.235-.095.466-.203.692-.323.226-.12.446-.252.66-.397.214-.144.422-.3.622-.466.2-.167.392-.345.577-.533.185-.189.361-.388.528-.596.167-.208.325-.425.473-.65.148-.226.286-.46.414-.7.127-.242.243-.49.349-.744.105-.254.199-.514.282-.777.082-.264.153-.532.212-.803.06-.271.107-.545.142-.82a9.36 9.36 0 0 0 .051-.836c0-.28-.017-.56-.05-.838a9.684 9.684 0 0 0-.142-.82c-.06-.271-.13-.539-.212-.803a9.999 9.999 0 0 0-.282-.777 10.292 10.292 0 0 0-.349-.744 10.556 10.556 0 0 0-.414-.7 10.795 10.795 0 0 0-.473-.65c-.167-.208-.343-.407-.528-.596-.185-.188-.377-.366-.577-.533a11.02 11.02 0 0 0-.622-.466 11.221 11.221 0 0 0-.66-.397 11.398 11.398 0 0 0-.692-.323 11.55 11.55 0 0 0-.717-.242 11.683 11.683 0 0 0-.736-.164 11.798 11.798 0 0 0-.748-.088c-.25-.017-.501-.022-.751-.014-.25.007-.499.027-.745.059-.246.032-.489.076-.728.132a11.89 11.89 0 0 0-.7.204c-.227.08-.449.172-.663.276a12.027 12.027 0 0 0-.617.35 12.144 12.144 0 0 0-.564.418c-.178.151-.347.313-.505.483-.158.17-.305.35-.441.537a12.4 12.4 0 0 0-.374.58 12.642 12.642 0 0 0-.305.614c-.09.21-.167.424-.233.641a12.964 12.964 0 0 0-.157.662 13.162 13.162 0 0 0-.076.676c-.012.227-.01.454.005.68.015.226.043.45.084.67.041.22.094.437.157.651.064.214.14.425.228.631.089.206.19.408.303.605.114.197.24.388.377.574.137.185.286.363.446.533.16.17.332.331.513.482.182.15.374.29.575.418.201.128.411.245.629.35.218.104.444.196.676.276.232.08.47.148.712.204.243.056.49.1.74.132.25.032.503.052.757.059.254.008.508.003.76-.014.252-.017.503-.046.752-.088.248-.042.494-.096.736-.164.243-.067.482-.148.717-.242.235-.095.466-.203.692-.323.226-.12.446-.252.66-.397.214-.144.422-.3.622-.466.2-.167.392-.345.577-.533.185-.189.361-.388.528-.596.167-.208.325-.425.473-.65.148-.226.286-.46.414-.7.127-.242.243-.49.349-.744.105-.254.199-.514.282-.777.082-.264.153-.532.212-.803.06-.271.107-.545.142-.82.035-.275.058-.551.07-.828.012-.277.012-.556 0-.834a9.636 9.636 0 0 0-.07-.828 9.684 9.684 0 0 0-.142-.82c-.06-.271-.13-.539-.212-.803a9.999 9.999 0 0 0-.282-.777 10.292 10.292 0 0 0-.349-.744 10.556 10.556 0 0 0-.414-.7 10.795 10.795 0 0 0-.473-.65c-.167-.208-.343-.407-.528-.596-.185-.188-.377-.366-.577-.533a11.02 11.02 0 0 0-.622-.466 11.221 11.221 0 0 0-.66-.397 11.398 11.398 0 0 0-.692-.323 11.55 11.55 0 0 0-.717-.242 11.683 11.683 0 0 0-.736-.164 11.798 11.798 0 0 0-.748-.088c-.25-.017-.501-.022-.751-.014-.25.007-.499.027-.745.059-.246.032-.489.076-.728.132a11.89 11.89 0 0 0-.7.204c-.227.08-.449.172-.663.276a12.027 12.027 0 0 0-.617.35 12.144 12.144 0 0 0-.564.418c-.178.151-.347.313-.505.483-.158.17-.305.35-.441.537a12.4 12.4 0 0 0-.374.58c-.113.199-.217.404-.305.614-.09.21-.167.424-.233.641a12.964 12.964 0 0 0-.157.662 13.162 13.162 0 0 0-.076.676c-.012.227-.01.454.005.68.015.226.043.45.084.67.041.22.094.437.157.651.064.214.14.425.228.631.089.206.19.408.303.605.114.197.24.388.377.574.137.185.286.363.446.533.16.17.332.331.513.482.182.15.374.29.575.418.201.128.411.245.629.35.218.104.444.196.676.276.232.08.47.148.712.204.243.056.49.1.74.132.25.032.503.052.757.059.254.008.508.003.76-.014.252-.017.503-.046.752-.088.248-.042.494-.096.736-.164.243-.067.482-.148.717-.242.235-.095.466-.203.692-.323.226-.12.446-.252.66-.397.214-.144.422-.3.622-.466.2-.167.392-.345.577-.533.185-.189.361-.388.528-.596.167-.208.325-.425.473-.65.148-.226.286-.46.414-.7.127-.242.243-.49.349-.744.105-.254.199-.514.282-.777.082-.264.153-.532.212-.803.06-.271.107-.545.142-.82.035-.275.058-.551.07-.828.012-.277.012-.556 0-.834a9.636 9.636 0 0 0-.07-.828c-.035-.275-.083-.549-.142-.82a9.768 9.768 0 0 0-.212-.803 9.999 9.999 0 0 0-.282-.777 10.292 10.292 0 0 0-.349-.744 10.556 10.556 0 0 0-.414-.7 10.795 10.795 0 0 0-.473-.65c-.167-.208-.343-.407-.528-.596-.185-.188-.377-.366-.577-.533a11.02 11.02 0 0 0-.622-.466 11.221 11.221 0 0 0-.66-.397 11.398 11.398 0 0 0-.692-.323 11.55 11.55 0 0 0-.717-.242 11.683 11.683 0 0 0-.736-.164 11.798 11.798 0 0 0-.748-.088c-.25-.017-.501-.022-.751-.014-.25.007-.499.027-.745.059-.246.032-.489.076-.728.132a11.89 11.89 0 0 0-.7.204c-.227.08-.449.172-.663.276a12.027 12.027 0 0 0-.617.35 12.144 12.144 0 0 0-.564.418c-.178.151-.347.313-.505.483-.158.17-.305.35-.441.537a12.4 12.4 0 0 0-.374.58 12.642 12.642 0 0 0-.305.614c-.09.21-.167.424-.233.641a12.964 12.964 0 0 0-.157.662 13.162 13.162 0 0 0-.076.676c-.012.227-.01.454.005.68.015.226.043.45.084.67.041.22.094.437.157.651.064.214.14.425.228.631.089.206.19.408.303.605.114.197.24.388.377.574.137.185.286.363.446.533.16.17.332.331.513.482.182.15.374.29.575.418.201.128.411.245.629.35.218.104.444.196.676.276.232.08.47.148.712.204.243.056.49.1.74.132.25.032.503.052.757.059.254.008.508.003.76-.014.252-.017.503-.046.752-.088.248-.042.494-.096.736-.164.243-.067.482-.148.717-.242.235-.095.466-.203.692-.323.226-.12.446-.252.66-.397.214-.144.422-.3.622-.466.2-.167.392-.345.577-.533.185-.189.361-.388.528-.596.167-.208.325-.425.473-.65.148-.226.286-.46.414-.7.127-.242.243-.49.349-.744.105-.254.199-.514.282-.777.082-.264.153-.532.212-.803.06-.271.107-.545.142-.82.035-.275.058-.551.07-.828.012-.277.012-.556 0-.834a9.636 9.636 0 0 0-.07-.828 9.684 9.684 0 0 0-.142-.82c-.06-.271-.13-.539-.212-.803a9.999 9.999 0 0 0-.282-.777 10.292 10.292 0 0 0-.349-.744 10.556 10.556 0 0 0-.414-.7 10.795 10.795 0 0 0-.473-.65c-.167-.208-.343-.407-.528-.596-.185-.188-.377-.366-.577-.533a11.02 11.02 0 0 0-.622-.466c-.214-.144-.433-.28-.66-.397zm-6.23 1.785a1.623 1.623 0 0 1 1.623 1.623 1.623 1.623 0 0 1-1.623 1.622 1.623 1.623 0 0 1-1.622-1.622 1.623 1.623 0 0 1 1.622-1.623z"/>
                            </svg>
                            <span class="os-name">FreeBSD</span>
                        </div>
                    </div>

                    <div class="status-display">
                        <div class="status-line">
                            <span>STATUS:</span>
                            <span class="status-value">ONLINE</span>
                        </div>
                        <div class="status-line">
                            <span>CONNECTION:</span>
                            <span class="status-value">SECURE</span>
                        </div>
                        <div class="status-line">
                            <span>PLATFORM:</span>
                            <span class="status-value">MULTI-OS</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill"></div>
                        </div>
                    </div>
                </div>
            </main>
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

            // Resize canvas on window resize
            window.addEventListener('resize', () => {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            });

            // Terminal typing effect
            const texts = [
                'INITIALIZING CHAT.OS...',
                'LOADING MULTI-OS PROTOCOLS...',
                'ESTABLISHING CONNECTIONS...',
                'SYSTEM INITIALIZED'
            ];
            let currentTextIndex = 0;
            let currentCharIndex = 0;
            const typingElement = document.querySelector('.terminal-prompt');
            
            function typeText() {
                if (currentTextIndex < texts.length) {
                    if (currentCharIndex < texts[currentTextIndex].length) {
                        currentCharIndex++;
                        setTimeout(typeText, 50);
                    } else {
                        currentCharIndex = 0;
                        currentTextIndex++;
                        setTimeout(typeText, 1000);
                    }
                }
            }

            // Start typing animation after page load
            setTimeout(typeText, 500);

            // OS Icon hover effects
            const osIcons = document.querySelectorAll('.os-icon');
            osIcons.forEach(icon => {
                icon.addEventListener('mouseenter', function() {
                    this.style.animation = 'none';
                    setTimeout(() => {
                        this.style.animation = '';
                    }, 10);
                });
            });
        </script>
    </body>
</html>