<?php
// Custom 404 / 403 Error Page for Dream Communication (DC)
header("HTTP/1.0 404 Not Found");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Access Denied | Dream Communication (DC)</title>
    <link rel="stylesheet" href="/style.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Space+Grotesk:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        .error-page {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .error-code {
            font-family: var(--font-mono);
            font-size: 8rem;
            font-weight: 900;
            color: var(--neon-cyan);
            text-shadow: 0 0 20px rgba(0, 240, 255, 0.4);
            margin-bottom: 1rem;
            line-height: 1;
        }

        .error-title {
            font-family: var(--font-mono);
            font-size: 2rem;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .error-desc {
            color: var(--text-secondary);
            font-size: 1.1rem;
            max-width: 500px;
            margin-bottom: 3rem;
            line-height: 1.6;
        }

        /* Matrix-like background effect for the error page */
        .glitch-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: 
                radial-gradient(circle at center, transparent 0%, var(--bg-dark) 100%),
                repeating-linear-gradient(0deg, rgba(0, 240, 255, 0.03) 0px, rgba(0, 240, 255, 0.03) 1px, transparent 1px, transparent 4px);
            z-index: -1;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="glitch-overlay"></div>
    
    <div class="error-page">
        <div class="error-code">404</div>
        <h1 class="error-title">Endpoint Nullified</h1>
        <p class="error-desc">
            The resource you are attempting to access does not exist or has been cryptographically sealed. This connection attempt has been terminated.
        </p>
        
        <a href="/" class="btn-primary">
            <span class="btn-text">RETURN TO ORIGIN</span>
            <span class="btn-glow"></span>
        </a>
    </div>
</body>
</html>
