
<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary SEO Meta Tags -->
    <title>Dream Communication (DC) — Zero-Knowledge Encrypted Messaging Over Tor | Private P2P Chat</title>
    <meta name="description"
        content="Dream Communication (DC) is a privacy-first, zero-knowledge, end-to-end encrypted peer-to-peer messaging platform built natively on Tor hidden services. DC provides absolute anonymity, metadata isolation, sealed-sender channels, and amnesic identity wash for truly private communication.">
    <meta name="keywords"
        content="Dream Communication, DC, DC messaging, dream communication app, encrypted messaging, private messaging, zero-knowledge messaging, Tor messaging app, P2P encrypted chat, end-to-end encryption, anonymous messaging, privacy messenger, onion routing, hidden service chat, secure communication, E2EE chat, metadata protection, Ghost mode messaging, sealed sender, identity wash, dark web messenger, Tor hidden service">
    <meta name="author" content="Dream Communication Protocol Group">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="theme-color" content="#07090e">
    <meta name="application-name" content="Dream Communication">
    <meta name="rating" content="general">

    <!-- Canonical URL — update when domain is live -->
    <link rel="canonical" href="https://dreamcommunication.42web.io/">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Dream Communication">
    <meta property="og:title" content="Dream Communication (DC) — Zero-Knowledge Encrypted Messaging Over Tor">
    <meta property="og:description"
        content="DC is a privacy-first P2P encrypted messaging platform running natively over Tor. True metadata protection, sealed-sender channels, and absolute anonymity by design.">
    <meta property="og:url" content="https://dreamcommunication.42web.io/">
    <meta property="og:image" content="https://dreamcommunication.42web.io/og-image.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Dream Communication — Zero-Knowledge P2P Messaging Network">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Dream Communication (DC) — Zero-Knowledge P2P Messaging Over Tor">
    <meta name="twitter:description"
        content="Privacy-first encrypted messaging built natively on Tor hidden services. E2EE, metadata isolation, sealed-sender, identity wash.">
    <meta name="twitter:image" content="https://dreamcommunication.42web.io/og-image.png">
    <meta name="twitter:image:alt" content="Dream Communication — Encrypted P2P Messaging">

    <!-- JSON-LD Structured Data: SoftwareApplication -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "SoftwareApplication",
        "name": "Dream Communication",
        "alternateName": ["DC", "Dream Com", "DC Messaging", "Dream Communication App"],
        "description": "Dream Communication (DC) is a zero-knowledge, peer-to-peer encrypted messaging platform built natively on Tor hidden services. It provides absolute anonymity, metadata isolation, end-to-end encryption with X25519 ECDH and AES-256-GCM, sealed-sender ghost channels, and amnesic identity wash.",
        "applicationCategory": "CommunicationApplication",
        "operatingSystem": "Android, iOS",
        "url": "https://dreamcommunication.42web.io/",
        "offers": [
            {
                "@type": "Offer",
                "name": "Free Tier",
                "price": "0.00",
                "priceCurrency": "USD",
                "description": "Basic 1:1 encrypted chat with mailbox delivery over Tor"
            },
            {
                "@type": "Offer",
                "name": "Advance Tier",
                "price": "3.98",
                "priceCurrency": "USD",
                "description": "File transfers, voice notes, direct P2P Tor communication"
            },
            {
                "@type": "Offer",
                "name": "Ghost Tier",
                "price": "9.99",
                "priceCurrency": "USD",
                "description": "Complete search de-indexing, sealed-sender channels, identity wash"
            }
        ],
        "featureList": [
            "End-to-end encryption via X25519 ECDH + AES-256-GCM",
            "Native Tor hidden service on every device",
            "Zero-knowledge server architecture",
            "Direct P2P messaging over .onion addresses",
            "Sealed-sender anonymous public channel",
            "Amnesic identity wash with new .onion generation",
            "Encrypted file transfers with streaming side-loading",
            "At-rest SQLite vault encryption with PBKDF2",
            "Metadata isolation via Tor routing",
            "Ghost tier invisibility and search de-indexing"
        ],
        "provider": {
            "@type": "Organization",
            "name": "Dream Communication Protocol Group",
            "url": "https://dreamcommunication.42web.io/"
        }
    }
    </script>

    <!-- JSON-LD Structured Data: Organization -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Dream Communication",
        "alternateName": "DC",
        "url": "https://dreamcommunication.42web.io/",
        "description": "Dream Communication Protocol Group builds privacy-first, zero-knowledge encrypted messaging infrastructure over Tor.",
        "foundingDate": "2026",
        "knowsAbout": ["Tor Network", "End-to-End Encryption", "P2P Messaging", "Zero-Knowledge Architecture", "Privacy Technology"]
    }
    </script>

    <!-- JSON-LD Structured Data: FAQPage (long-tail SEO) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "What is Dream Communication (DC)?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Dream Communication (DC) is a privacy-first, zero-knowledge, peer-to-peer encrypted messaging platform that runs natively over Tor hidden services. It provides absolute anonymity, end-to-end encryption, and metadata protection."
                }
            },
            {
                "@type": "Question",
                "name": "How does DC encrypt messages?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "DC uses X25519 Elliptic Curve Diffie-Hellman (ECDH) for key agreement, deriving a shared AES-256-GCM symmetric key. The session key is computed independently on both devices and never travels over the network."
                }
            },
            {
                "@type": "Question",
                "name": "What is Ghost mode in Dream Communication?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Ghost mode is DC's highest privacy tier. Ghost users are fully de-indexed from searches (lookups return 404), can communicate via sealed-sender anonymous channels, and have access to the Identity Wash feature that generates a new Tor .onion address."
                }
            },
            {
                "@type": "Question",
                "name": "Is Dream Communication free to use?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Yes, DC offers a free tier with basic 1:1 encrypted chat and mailbox delivery. Premium tiers (Advance at $3.98/mo and Ghost at $9.99/mo) unlock file transfers, voice notes, and advanced privacy features."
                }
            },
            {
                "@type": "Question",
                "name": "Does DC use Tor for all communications?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Yes, DC runs a native Tor Expert Bundle daemon directly on your device. All API calls and peer-to-peer messages route exclusively through Tor SOCKS5 tunnels, completely hiding your IP address and network metadata."
                }
            }
        ]
    }
    </script>

    <!-- Google Fonts: Space Grotesk & Orbitron for high-tech aesthetic -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Space+Grotesk:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Top Decorative Glowing Line -->
    <div class="top-glow-line"></div>

    <!-- Navigation Header -->
    <header class="navbar">
        <div class="logo">
            <svg class="logo-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="#00F0FF" stroke-width="2" stroke-linejoin="round" />
                <path d="M2 17L12 22L22 17" stroke="#39FF14" stroke-width="2" stroke-linejoin="round" />
                <path d="M2 12L12 17L22 12" stroke="#00F0FF" stroke-width="2" stroke-linejoin="round"
                    stroke-dasharray="2 2" />
            </svg>
            <span class="logo-text">DREAM COMMUNICATION</span>
        </div>
        <nav class="nav-links">
            <a href="#philosophy">Philosophy</a>
            <a href="#cryptography">Cryptography</a>
            <a href="#features">Features</a>
            <a href="#tiers">Tiers</a>
            <a href="#faq">FAQ</a>
            <a href="#early-access" class="btn-primary-outline">Get Access</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <main>

        <!-- Hero Section — primary keyword-rich content for crawlers -->
        <section class="hero" aria-label="Dream Communication hero">
            <div class="hero-content">
                <div class="status-tag">
                    <span class="pulse-dot"></span>
                    <span>UNDER PROTOCOL DEVELOPMENT</span>
                </div>
                <h1><strong>Dream Communication</strong> (<abbr title="Dream Communication">DC</abbr>) — The
                    <strong>Zero-Knowledge</strong> <br><span class="text-gradient-cyan"><strong>P2P Encrypted
                            Messaging</strong> Network</span>
                </h1>
                <p class="hero-desc">
                    <strong>Dream Communication</strong> (<abbr title="Dream Communication">DC</abbr>) is the final
                    frontier in <em>digital sovereignty</em>. A truly <strong>private, end-to-end encrypted messaging
                        app</strong> running natively over <strong>Tor hidden services</strong> — securing not just your
                    messages, but your <em>location</em>, <em>identity</em>, and entire <em>network metadata</em>.
                    <strong>No logs. No tracking. No compromise.</strong>
                </p>
                <div class="hero-actions">
                    <a href="#tiers" class="btn-primary">Explore Tiers</a>
                    <a href="#cryptography" class="btn-secondary">Technical Details</a>
                </div>
            </div>

            <!-- Interactive Network Visualizer Card -->
            <div class="hero-visual">
                <div class="glass-card visualizer-card">
                    <div class="visualizer-header">
                        <span class="dot red"></span>
                        <span class="dot yellow"></span>
                        <span class="dot green"></span>
                        <span class="terminal-title">tor_traffic_route.sh</span>
                    </div>
                    <div class="visualizer-body">
                        <div class="network-nodes">
                            <!-- Node 1: Client A -->
                            <div class="node-wrapper" id="node-sender">
                                <div class="node-circle active-blue">
                                    <svg class="icon-small" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21"
                                            stroke="#00F0FF" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <circle cx="12" cy="7" r="4" stroke="#00F0FF" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <span class="node-label">Client A (Sender)</span>
                                <span class="node-sublabel">Onion Service</span>
                            </div>

                            <!-- Onion relays in middle -->
                            <div class="relay-group">
                                <div class="relay-node" id="relay-1">
                                    <span class="relay-glow"></span>
                                    <span class="relay-label">Relay 1</span>
                                </div>
                                <div class="relay-node" id="relay-2">
                                    <span class="relay-glow"></span>
                                    <span class="relay-label">Relay 2</span>
                                </div>
                                <div class="relay-node" id="relay-3">
                                    <span class="relay-glow"></span>
                                    <span class="relay-label">Relay 3</span>
                                </div>
                            </div>

                            <!-- Node 2: Client B -->
                            <div class="node-wrapper" id="node-receiver">
                                <div class="node-circle active-green">
                                    <svg class="icon-small" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21"
                                            stroke="#39FF14" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <circle cx="12" cy="7" r="4" stroke="#39FF14" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <span class="node-label">Client B (Recipient)</span>
                                <span class="node-sublabel">Onion Service</span>
                            </div>
                        </div>

                        <!-- Flow path overlay (svg connection line) -->
                        <div class="flow-svg-container">
                            <svg class="connection-line-svg" width="100%" height="100%">
                                <path id="traffic-flow-path" d="" fill="none" stroke="rgba(0, 240, 255, 0.4)"
                                    stroke-width="2" stroke-dasharray="6 6" />
                                <circle id="traffic-packet" r="6" fill="#00F0FF" />
                            </svg>
                        </div>

                        <div class="visualizer-console">
                            <div class="console-line">> Initializing local X25519 keys...</div>
                            <div class="console-line">> Resolving peer Tor hidden service...</div>
                            <div class="console-line text-green">> Establishing E2E encrypted circuit (AES-256-GCM)...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Core Philosophy Section -->
        <section id="philosophy" class="section philosophy-sec" aria-label="Dream Communication privacy philosophy">
            <h2 class="section-title">Why <strong>Dream Communication</strong> — Designed for <em>Digital
                    Sovereignty</em></h2>
            <p class="section-subtitle"><abbr title="Dream Communication">DC</abbr> doesn't just <strong>encrypt your
                    messages</strong>. It removes the capability of <em>surveillance</em> entirely. True
                <strong>zero-knowledge privacy</strong> for the modern era.
            </p>

            <div class="grid-cards">
                <!-- Card 1 -->
                <div class="glass-card feature-card">
                    <div class="card-icon cyan-shadow">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                stroke="#00F0FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12 6V12L16 14" stroke="#00F0FF" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h3><strong>Metadata Isolation</strong></h3>
                    <p>Because every message uses a native <strong>Tor daemon</strong>, your <em>IP address is never
                            revealed</em>. Centralized entities cannot see <em>who you talk to</em>, <em>when you
                            talk</em>, or <em>how often</em>.</p>
                </div>

                <!-- Card 2 -->
                <div class="glass-card feature-card">
                    <div class="card-icon green-shadow">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" stroke="#39FF14" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M7 11V7C7 5.67392 7.52678 4.40215 8.46447 3.46447C9.40215 2.52678 10.6739 2 12 2C13.3261 2 14.5979 2.52678 15.5355 3.46447C16.4732 4.40215 17 5.67392 17 7V11"
                                stroke="#39FF14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h3><strong>Zero-Knowledge</strong> Hosting</h3>
                    <p>The <strong>Handshaker server</strong> is a <em>blind coordinator</em>. It stores only
                        <strong>cryptographic public keys</strong> and <em>opaque message blobs</em> for offline
                        fallback. It has <strong>zero capacity to decrypt</strong> message payloads.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="glass-card feature-card">
                    <div class="card-icon gold-shadow">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19 11H5C3.89543 11 3 11.8954 3 13V20C3 21.1046 3.89543 22 5 22H19C20.1046 22 21 21.1046 21 20V13C21 11.8954 20.1046 11 19 11Z"
                                stroke="#E5A93B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M7 11V7C7 4.23858 9.23858 2 12 2C14.7614 2 17 4.23858 17 7V11" stroke="#E5A93B"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h3>True <strong>P2P Architecture</strong></h3>
                    <p>When you and your peer are online, messages <strong>bypass the Handshaker entirely</strong>. Your
                        device <em>directly connects</em> to their <strong>Tor hidden service</strong>
                        (<code>.onion</code> address), <em>eliminating intermediary servers</em>.</p>
                </div>
            </div>
        </section>

        <!-- Technical Cryptography Section -->
        <section id="cryptography" class="section tech-sec">
            <div class="tech-container">
                <div class="tech-info">
                    <h2 class="section-title text-left"><abbr title="Dream Communication">DC</abbr>
                        <strong>Cryptographic Architecture</strong> — <em>Math, Not Trust</em>
                    </h2>
                    <p class="section-subtitle text-left">Explore the battle-tested <strong>cryptographic
                            primitives</strong> securing every <strong>Dream Communication</strong> message and
                        <em>encrypted file transfer</em>.
                    </p>

                    <ul class="tech-list">
                        <li>
                            <strong>X25519 Key Agreement (<abbr
                                    title="Elliptic Curve Diffie-Hellman">ECDH</abbr>)</strong>
                            <p>Used to derive a shared <strong>256-bit AES key</strong>. The key is generated
                                <em>dynamically and independently</em> on both devices using <strong>Elliptic Curve
                                    Diffie-Hellman</strong>. The session key <em>never travels across the network</em>.
                            </p>
                        </li>
                        <li>
                            <strong><abbr title="Advanced Encryption Standard">AES</abbr>-256-GCM Symmetrical
                                Shield</strong>
                            <p>All payloads, text, and file transfers are encrypted using <strong>AES-256-GCM</strong>.
                                The <em>initialization vector</em> (nonce) and <abbr
                                    title="Message Authentication Code">MAC</abbr> authentication tags <strong>prevent
                                    tampering or replay attacks</strong>.</p>
                        </li>
                        <li>
                            <strong>Ed25519 Digital Signatures</strong>
                            <p>To prevent <em>identity spoofing</em>, the Handshaker verifies the <strong>cryptographic
                                    signature</strong> of all <strong>Tor hidden service</strong> address updates using
                                the user's permanent <strong>Ed25519 identity key</strong>.</p>
                        </li>
                        <li>
                            <strong>At-Rest SQLite Vault Encryption</strong>
                            <p>Stored data is sealed with a <strong>Data Encryption Key</strong> (<abbr
                                    title="Data Encryption Key">DEK</abbr>) derived deterministically from the user's
                                password using <strong><abbr
                                        title="Password-Based Key Derivation Function 2">PBKDF2</abbr></strong> with
                                <em>600,000 iterations</em> and a server salt.
                            </p>
                        </li>
                    </ul>
                </div>

                <div class="tech-diagram glass-card">
                    <div class="diagram-header">
                        <h4>CRYPTOGRAPHIC LIFECYCLE</h4>
                    </div>
                    <div class="diagram-body">
                        <!-- Key derivation process visual -->
                        <div class="diagram-step">
                            <span class="step-num">1</span>
                            <div>
                                <h5>Local Key Generation</h5>
                                <code class="code-block">Ed25519 Identity (Signing) + X25519 (Encryption)</code>
                            </div>
                        </div>

                        <div class="diagram-arrow">↓</div>

                        <div class="diagram-step">
                            <span class="step-num">2</span>
                            <div>
                                <h5>Phonebook Anchor</h5>
                                <code
                                    class="code-block">POST /auth/register → Public keys uploaded, private keys saved in secure enclave</code>
                            </div>
                        </div>

                        <div class="diagram-arrow">↓</div>

                        <div class="diagram-step">
                            <span class="step-num">3</span>
                            <div>
                                <h5>ECDH Shared Secret Agreement</h5>
                                <code class="code-block">Secret = X25519(Our_Priv, Peer_Pub) → AES-256 Key</code>
                            </div>
                        </div>

                        <div class="diagram-arrow">↓</div>

                        <div class="diagram-step">
                            <span class="step-num">4</span>
                            <div>
                                <h5>Ciphertext Seal</h5>
                                <code class="code-block">Payload = Nonce(12) | MAC(16) | AES-GCM(plaintext)</code>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Protocol Features & Specifications Section -->
        <section id="features" class="section features-sec">
            <h2 class="section-title"><strong>Protocol Features</strong> &amp; Specifications</h2>
            <p class="section-subtitle">A deep dive into every capability built into the <strong>Dream
                    Communication</strong> client and <strong>Handshaker</strong> backend.</p>

            <div class="features-grid">
                <!-- Feature 1: Tor Native -->
                <div class="glass-card feature-detail-card">
                    <div class="feature-header">
                        <span class="feature-badge cyan">Network</span>
                        <h4>Embedded Tor Expert Daemon</h4>
                    </div>
                    <p class="feature-desc">
                        <abbr title="Dream Communication">DC</abbr> Mobile hosts a full background <strong>Tor Expert
                            Bundle</strong> binary daemon (<code>libTor.so</code>) sandboxed on the device. All <abbr
                            title="Application Programming Interface">API</abbr> requests to the
                        <strong>Handshaker</strong> and <strong>direct P2P</strong> connection payloads are routed
                        exclusively through <strong>SOCKS5</strong> (<code>9054</code>) and <abbr
                            title="Hypertext Transfer Protocol">HTTP</abbr> (<code>9052</code>) tunnels, <em>completely
                            hiding clear-net IP addresses</em>.
                    </p>
                    <ul class="feature-specs">
                        <li>Real-time <strong>bootstrap percentage stream</strong> (0-100%) on startup.</li>
                        <li><strong>SOCKS5h DNS resolution</strong> prevents <em>DNS leak</em>.</li>
                        <li>Automatic <strong><code>.onion</code> address generation</strong> and <em>ownership
                                signatures</em>.</li>
                    </ul>
                </div>

                <!-- Feature 2: E2EE Crypto -->
                <div class="glass-card feature-detail-card">
                    <div class="feature-header">
                        <span class="feature-badge cyan">Security</span>
                        <h4>Zero-Knowledge Cryptography</h4>
                    </div>
                    <p class="feature-desc">
                        <strong>Private keys never leave</strong> your <em>secure hardware enclave</em> (Android
                        Keystore / iOS Keychain). On registration, the app generates two distinct keypairs:
                        <strong>Ed25519</strong> for signing <strong>onion</strong> updates, and <strong>X25519</strong>
                        for <abbr title="Elliptic Curve Diffie-Hellman">ECDH</abbr> <strong>key agreements</strong>.
                    </p>
                    <ul class="feature-specs">
                        <li>Symmetric <strong>AES-256-GCM</strong> payload seals.</li>
                        <li><strong>Zero</strong> central server key exposure or negotiation involvement.</li>
                        <li><strong>At-rest SQLite</strong> <abbr title="Database">DB</abbr> encryption via
                            <strong>PBKDF2</strong> with <em>600k iterations</em>.
                        </li>
                    </ul>
                </div>

                <!-- Feature 3: Smart Routing -->
                <div class="glass-card feature-detail-card">
                    <div class="feature-header">
                        <span class="feature-badge cyan">Comms</span>
                        <h4>Adaptive Dual-Path Messaging</h4>
                    </div>
                    <p class="feature-desc">
                        <abbr title="Dream Communication">DC</abbr> implements an intelligent <strong>dual-path sender
                            logic</strong>. If the peer's <strong>Tor hidden service</strong> is online and reachable,
                        the client connects and POSTs messages <em>directly</em> to their <strong>P2P</strong>
                        <code>HttpServer</code> on port <code>8080</code>. If unreachable, the app automatically drops
                        an <strong><abbr title="End-to-End Encrypted">E2EE</abbr> opaque blob</strong> in the
                        <strong>Handshaker's Mailbox</strong>.
                    </p>
                    <ul class="feature-specs">
                        <li>Smart <strong>P2P direct path</strong> for <em>true serverless messaging</em>.</li>
                        <li>Asynchronous <strong>mailbox fallback</strong> buffer for offline nodes.</li>
                        <li><em>Self-healing</em> stale <strong>onion directory</strong> address recovery.</li>
                    </ul>
                </div>

                <!-- Feature 4: Side Loading -->
                <div class="glass-card feature-detail-card">
                    <div class="feature-header">
                        <span class="feature-badge gold">Advance</span>
                        <h4>Side-Loaded File Encryption</h4>
                    </div>
                    <p class="feature-desc">
                        To prevent database bloat and memory exhaustion, the <strong>Advance tier</strong> utilizes a
                        <strong>Streaming Side-Loading</strong> architecture. Large files (<em>Images, PDFs,
                            Videos</em>) are <strong>encrypted in 1MB chunks</strong> using unique session keys and
                        side-loaded directly to the file system outside the SQLite <abbr title="Database">DB</abbr>.
                    </p>
                    <ul class="feature-specs">
                        <li><strong>Background isolates</strong> manage <em>multi-threaded chunk encryption</em>.</li>
                        <li>Temporary <strong>cache decryption</strong> for immediate view-on-tap.</li>
                        <li><strong>Amnesic wipe</strong> deletes decrypted cache when the viewer closes.</li>
                    </ul>
                </div>

                <!-- Feature 5: Sealed Sender -->
                <div class="glass-card feature-detail-card">
                    <div class="feature-header">
                        <span class="feature-badge green">Ghost</span>
                        <h4>Sealed-Sender Public Channel</h4>
                    </div>
                    <p class="feature-desc">
                        For <em>anonymous broadcasts</em>, <strong>Ghost VIPs</strong> utilize an ephemeral
                        <strong>sealed-sender</strong> bulletin board. The broadcaster generates a <strong>disposable
                            X25519 keypair</strong> per message, deriving an <strong>AES-GCM key</strong> with the
                        recipient's public key. The server relays a <em>completely opaque blob</em> with <strong>no
                            sender metadata</strong>.
                    </p>
                    <ul class="feature-specs">
                        <li><strong>Forward secrecy</strong> per-message (<em>disposable private key discarded</em>).
                        </li>
                        <li><strong><abbr title="Server-Sent Events">SSE</abbr></strong> public stream of <em>opaque
                                blobs</em>.</li>
                        <li>Recipient <strong>unseals messages passively</strong> in the background.</li>
                    </ul>
                </div>

                <!-- Feature 6: Amnesic Wash -->
                <div class="glass-card feature-detail-card">
                    <div class="feature-header">
                        <span class="feature-badge green">Ghost</span>
                        <h4>Amnesic Identity Wash</h4>
                    </div>
                    <p class="feature-desc">
                        The <em>extreme privacy option</em> for <strong>high-security operations</strong>. A single tap
                        triggers a <strong>complete system flush</strong>. Local SQLite databases, contact folders, and
                        cached settings are <em>scrubbed</em>. The app <strong>purges registration entries</strong> on
                        the Handshaker server, and <strong>wipes Tor identity files</strong>.
                    </p>
                    <ul class="feature-specs">
                        <li>Generates a brand new <strong>V3 Tor <code>.onion</code> address</strong>.</li>
                        <li>Clears <em>persistent connection request anchors</em>.</li>
                        <li>Leaves <strong>zero forensic traces</strong> on the server database.</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Subscription Tiers Section -->
        <section id="tiers" class="section tiers-sec">
            <h2 class="section-title"><strong>Dream Communication</strong> Pricing — Ecosystem Tier Structure</h2>
            <p class="section-subtitle">Pick the level of <strong>privacy</strong> that fits your operational needs.
                <em>Transparent, subscription-funded</em>, <strong>no ads</strong>. Launching soon.
            </p>

            <div class="tiers-container">
                <!-- Free Tier Card -->
                <div class="tier-card glass-card">
                    <div class="tier-badge">Default</div>
                    <h3>FREE</h3>
                    <div class="price">
                        <span class="old-price">$1.98</span>
                        <span class="curr-price">$0.00</span>
                        <span class="period">/ mo</span>
                    </div>
                    <p class="tier-summary">Essential <strong>encrypted messaging</strong> via <strong>Tor
                            routing</strong> and central <em>mailbox fallback</em>.</p>
                    <div class="divider"></div>
                    <ul class="tier-features">
                        <li><span class="check-green">✓</span> <strong>1:1 Encrypted Chat</strong></li>
                        <li><span class="check-green">✓</span> <strong>Mailbox-based Delivery</strong></li>
                        <li><span class="check-green">✓</span> Search Directory Listing</li>
                        <li><span class="check-green">✓</span> 50-Character Limit</li>
                        <li class="disabled"><span class="cross-red">✗</span> <em>File &amp; Audio Transfers</em></li>
                        <li class="disabled"><span class="cross-red">✗</span> <em>Ghost Sealed Channels</em></li>
                    </ul>
                    <span class="btn-tier btn-tier-soon">Coming Soon</span>
                </div>

                <!-- Advance Tier Card (Recommended) -->
                <div class="tier-card glass-card recommended">
                    <div class="tier-badge recommended-badge">Most Popular</div>
                    <h3>ADVANCE</h3>
                    <div class="price">
                        <span class="curr-price">$3.98</span>
                        <span class="period">/ mo</span>
                    </div>
                    <p class="tier-summary"><strong>Encrypted file transfers</strong>, <strong>voice notes</strong>, and
                        <em>direct <strong>P2P</strong> Tor connections</em>.
                    </p>
                    <div class="divider"></div>
                    <ul class="tier-features">
                        <li><span class="check-green">✓</span> All FREE Features</li>
                        <li><span class="check-green">✓</span> Unlimited Characters</li>
                        <li><span class="check-green">✓</span> <strong>Encrypted File Transfers</strong> (<abbr
                                title="Advanced Encryption Standard">AES</abbr>-256)</li>
                        <li><span class="check-green">✓</span> <strong>Compressed Voice Notes</strong></li>
                        <li><span class="check-green">✓</span> <strong>Direct P2P Tor Communication</strong></li>
                        <li class="disabled"><span class="cross-red">✗</span> <em>Ghost Metadata Purging</em></li>
                    </ul>
                    <span class="btn-tier btn-tier-cyan btn-tier-soon">Coming Soon</span>
                </div>

                <!-- Ghost Tier Card -->
                <div class="tier-card glass-card ghost-tier">
                    <div class="tier-badge ghost-badge">Stealth VIP</div>
                    <h3>GHOST</h3>
                    <div class="price">
                        <span class="curr-price">$9.99</span>
                        <span class="period">/ mo</span>
                    </div>
                    <p class="tier-summary"><strong>Extreme operational security</strong>. Complete <strong>search
                            de-indexing</strong> and <em>amnesic identity wash</em> features.</p>
                    <div class="divider"></div>
                    <ul class="tier-features">
                        <li><span class="check-green">✓</span> All ADVANCE Features</li>
                        <li><span class="check-green">✓</span> <strong>Full Search De-indexing</strong> (404 on lookups)
                        </li>
                        <li><span class="check-green">✓</span> <strong>Invisible Presence Mode</strong></li>
                        <li><span class="check-green">✓</span> <strong>Ephemeral Public Channel</strong> Writes</li>
                        <li><span class="check-green">✓</span> <strong>One-Tap Identity Reset</strong> (<em>Wash</em>)
                        </li>
                        <li><span class="check-green">✓</span> <strong>Encrypted Contacts</strong> Survives Sessions
                        </li>
                    </ul>
                    <span class="btn-tier btn-tier-green btn-tier-soon">Coming Soon</span>
                </div>
            </div>
        </section>

        <!-- Early Access Form Section -->
        <section id="early-access" class="section contact-sec">
            <div class="glass-card contact-card">
                <h3>Enter the <strong>Dream Communication</strong> Network Queue</h3>
                <p>We are currently operating in a <em>private closed beta</em>. Submit your email to receive a
                    <strong>registration token</strong>. True to our <strong>zero-knowledge</strong> design, your email
                    is immediately <strong>double-encrypted</strong> using <strong><abbr title="Advanced Encryption Standard">AES</abbr>-256-CBC</strong> before being securely queued.
                </p>

                <?php if (!empty($success_msg)): ?>
                    <div class="alert success">
                        <span class="alert-icon">✓</span>
                        <span class="alert-text"><?php echo htmlspecialchars($success_msg); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error_msg)): ?>
                    <div class="alert danger">
                        <span class="alert-icon">!</span>
                        <span class="alert-text"><?php echo htmlspecialchars($error_msg); ?></span>
                    </div>
                <?php endif; ?>

                <form action="#early-access" method="POST" id="queue-form">
                    <input type="hidden" name="action" value="early_access">
                    <div class="form-group">
                        <input type="email" name="email" id="email" placeholder="Enter your email address" required>
                        <button type="submit" class="btn-submit">
                            <span>Request Token</span>
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </form>
                <span class="disclaimer"><strong>Zero clear-text database retention</strong>. We do <em>not</em> sell,
                    share, or log your information.</span>
            </div>
        </section>

        <!-- FAQ Section — visible on-page for long-tail SEO queries -->
        <section id="faq" class="section faq-sec" aria-label="Frequently asked questions about Dream Communication">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-subtitle">Common questions about Dream Communication (DC), privacy, encryption, and how it
                works.</p>

            <div class="faq-container">
                <details class="faq-item glass-card" open>
                    <summary>What is Dream Communication (DC)?</summary>
                    <p>Dream Communication (DC) is a privacy-first, zero-knowledge, peer-to-peer encrypted messaging
                        platform that runs natively over Tor hidden services. Every device hosts its own Tor daemon and
                        .onion address, enabling truly private communication without exposing your IP, location, or
                        metadata to any central server.</p>
                </details>

                <details class="faq-item glass-card">
                    <summary>How does DC encrypt messages?</summary>
                    <p>DC uses <strong>X25519 Elliptic Curve Diffie-Hellman (ECDH)</strong> for key agreement,
                        independently deriving a shared <strong>AES-256-GCM</strong> symmetric key on both sender and
                        receiver devices. The session key is never transmitted over the network. All payloads follow the
                        format: <code>Nonce(12) | MAC(16) | Ciphertext</code>.</p>
                </details>

                <details class="faq-item glass-card">
                    <summary>What is Ghost mode in Dream Communication?</summary>
                    <p>Ghost mode is DC's highest privacy tier ($9.99/mo). Ghost users are fully de-indexed from
                        phonebook searches — any lookup returns a <code>404 Not Found</code>, making the account
                        indistinguishable from non-existent. Ghost users communicate via sealed-sender anonymous
                        channels using disposable ephemeral keypairs, and can trigger a one-tap <strong>Identity
                            Wash</strong> that generates a new Tor .onion address and purges all server-side traces.</p>
                </details>

                <details class="faq-item glass-card">
                    <summary>Is Dream Communication free to use?</summary>
                    <p>Yes. DC offers a free tier with basic 1:1 encrypted text chat and offline mailbox delivery over
                        Tor. Premium tiers unlock additional capabilities: <strong>Advance ($3.98/mo)</strong> adds file
                        transfers, voice notes, and direct P2P connections. <strong>Ghost ($9.99/mo)</strong> adds
                        complete search invisibility, sealed-sender channels, and the amnesic identity wash feature.</p>
                </details>

                <details class="faq-item glass-card">
                    <summary>Does DC use Tor for all communications?</summary>
                    <p>Yes. DC runs a native <strong>Tor Expert Bundle</strong> daemon (<code>libTor.so</code>) directly
                        on your device. All API calls to the Handshaker coordination server and all peer-to-peer message
                        transmissions route exclusively through Tor SOCKS5 tunnels, completely hiding your clear-net IP
                        address and network metadata from any observer.</p>
                </details>

                <details class="faq-item glass-card">
                    <summary>What happens when my peer is offline?</summary>
                    <p>DC implements an adaptive dual-path messaging system. If the peer's Tor hidden service is
                        reachable, messages are sent directly P2P. If not, the app automatically falls back to the
                        Handshaker's encrypted mailbox — storing only opaque E2EE blobs that the server cannot decrypt.
                        When the peer comes online, they poll and retrieve their queued messages.</p>
                </details>

                <details class="faq-item glass-card">
                    <summary>Can the DC server read my messages?</summary>
                    <p>No. The DC Handshaker server follows a strict <strong>zero-knowledge architecture</strong>. It
                        stores only public cryptographic keys and opaque encrypted blobs. All encryption and decryption
                        happens exclusively on your device using locally-generated private keys stored in the hardware
                        secure enclave (Android Keystore / iOS Keychain). The server has zero capacity to decrypt any
                        payload.</p>
                </details>
            </div>
            
            <div class="faq-cta" style="text-align: center; margin-top: 3rem;">
                <p class="section-subtitle" style="margin-bottom: 1.5rem; text-align: center;">Have more technical questions? Want to discuss protocol architecture?</p>
                <a href="https://discord.gg/HjyfnKF54" target="_blank" rel="noopener noreferrer" class="btn-secondary">
                    Join our Developer Discord
                </a>
            </div>
        </section>

    </main>

    <!-- Footer with semantic nav -->
    <footer role="contentinfo">
        <div class="footer-container">
            <div class="footer-brand">
                <span class="brand-text">DREAM COMMUNICATION</span>
                <p>Dream Communication (DC) — Decentralized, metadata-resistant, zero-knowledge encrypted communications
                    protocol built on Tor.</p>
            </div>
            <nav class="footer-links" aria-label="Footer navigation">
                <a href="#philosophy">Philosophy</a>
                <a href="#features">Features</a>
                <a href="#tiers">Pricing</a>
                <a href="#faq">FAQ</a>
                <a href="https://discord.gg/HjyfnKF54" target="_blank" rel="noopener noreferrer">Community Discord</a>
                <a href="https://www.torproject.org/" target="_blank" rel="noopener noreferrer">About Tor</a>
                <a href="#early-access">Join Waitlist</a>
            </nav>
        </div>
        <div class="footer-bottom">
            <span>© <?php echo date("Y"); ?> Dream Communication Protocol Group. All rights reserved.</span>
            <span class="onion-signature">Signed: dc_authority_node_v1.onion</span>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>
