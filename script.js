/* ==========================================================================
   DREAM COMMUNICATION INTERACTIVE COMPONENT LOGIC
   Animates Tor network packet flow, console logs, and handles client form hashing
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
    // ── Setup Network Visualizer ─────────────────────────────────────────────
    const sender = document.getElementById("node-sender");
    const receiver = document.getElementById("node-receiver");
    const relays = [
        document.getElementById("relay-1"),
        document.getElementById("relay-2"),
        document.getElementById("relay-3")
    ];
    const pathEl = document.getElementById("traffic-flow-path");
    const packet = document.getElementById("traffic-packet");
    const svgContainer = document.querySelector(".flow-svg-container");
    const consoleLines = document.querySelectorAll(".console-line");

    let animationId = null;
    let restartTimeoutId = null; // Track timeout to prevent multi-looping

    // Helper to get coordinates of element relative to SVG container
    function getCenterCoords(element) {
        if (!element || !svgContainer) return { x: 0, y: 0 };
        const containerRect = svgContainer.getBoundingClientRect();
        const elementRect = element.querySelector(".node-circle")
            ? element.querySelector(".node-circle").getBoundingClientRect()
            : element.getBoundingClientRect();

        return {
            x: (elementRect.left + elementRect.width / 2) - containerRect.left,
            y: (elementRect.top + elementRect.height / 2) - containerRect.top
        };
    }

    // Draw connection lines dynamically
    function drawConnectionLine() {
        const pSender = getCenterCoords(sender);
        const pRelays = relays.map(r => getCenterCoords(r));
        const pReceiver = getCenterCoords(receiver);

        const d = `M ${pSender.x} ${pSender.y} 
                   L ${pRelays[0].x} ${pRelays[0].y} 
                   L ${pRelays[1].x} ${pRelays[1].y} 
                   L ${pRelays[2].x} ${pRelays[2].y} 
                   L ${pReceiver.x} ${pReceiver.y}`;

        pathEl.setAttribute("d", d);
        return [pSender, ...pRelays, pReceiver];
    }

    // Set console outputs based on status
    const logs = [
        "> Local Client A: encrypting payload with peer B X25519 public key...",
        "> Local Client A: packet sealed. Initiating Tor circuit...",
        "> Relay Node 1 [dc_node_a.onion]: routing encrypted packet...",
        "> Relay Node 2 [dc_relay_b.onion]: routing encrypted packet (zero logs)...",
        "> Relay Node 3 [dc_exit_c.onion]: forwarding payload to recipient's hidden service...",
        "> Recipient Client B: packet received at port 8080. Verifying ECDH signature...",
        "> Recipient Client B: successfully decrypted E2EE message payload! (AES-256-GCM ✓)"
    ];

    function updateConsole(step) {
        if (!consoleLines || consoleLines.length < 3) return;

        let logIndex = 0;
        if (step === 0) logIndex = 0;
        else if (step === 1) logIndex = 2;
        else if (step === 2) logIndex = 3;
        else if (step === 3) logIndex = 4;
        else if (step === 4) logIndex = 5;

        // Shift lines up
        consoleLines[0].textContent = logs[logIndex];
        consoleLines[1].textContent = logs[logIndex + 1] || "";

        // Add final highlight status to last line
        if (step === 4) {
            consoleLines[2].textContent = logs[6];
            consoleLines[2].classList.add("text-green");
        } else {
            consoleLines[2].textContent = "> Awaiting packet response stream...";
            consoleLines[2].classList.remove("text-green");
        }
    }

    // Main packet animation loop
    function animatePacket() {
        const points = drawConnectionLine();
        let currentStep = 0;
        let progress = 0; // 0 to 1

        const speed = 0.02; // animation speed

        function step() {
            if (currentStep >= points.length - 1) {
                // Restart cycle after a delay
                restartTimeoutId = setTimeout(() => {
                    relays.forEach(r => r.classList.remove("active"));
                    animatePacket();
                }, 2000);
                return;
            }

            const pStart = points[currentStep];
            const pEnd = points[currentStep + 1];

            // Interpolate position
            const x = pStart.x + (pEnd.x - pStart.x) * progress;
            const y = pStart.y + (pEnd.y - pStart.y) * progress;

            packet.setAttribute("cx", x);
            packet.setAttribute("cy", y);

            // Trigger active relays visual
            if (currentStep > 0 && currentStep <= relays.length) {
                relays[currentStep - 1].classList.add("active");
            }

            progress += speed;

            if (progress >= 1) {
                progress = 0;
                currentStep++;
                updateConsole(currentStep);
            }

            animationId = requestAnimationFrame(step);
        }

        animationId = requestAnimationFrame(step);
    }

    // Initialize animation
    animatePacket();

    // Redraw connections on window resize to ensure responsiveness
    let resizeTimeout;
    window.addEventListener("resize", () => {
        // Clear all running animations and timeouts
        clearTimeout(resizeTimeout);
        if (animationId) cancelAnimationFrame(animationId);
        if (restartTimeoutId) clearTimeout(restartTimeoutId);

        // Debounce the resize event to prevent lag
        resizeTimeout = setTimeout(() => {
            drawConnectionLine();
            animatePacket();
        }, 150);
    });

    // ── Client-side email hashing for extra privacy ───────────────────────────
    const form = document.getElementById("queue-form");
    if (form) {
        form.addEventListener("submit", async (e) => {
            // Note: In real production client, hashing is done before submitting.
            // Since this is a promotional demo about page, we submit standard email 
            // and the PHP handles the SHA-256 hashing to show the flow.
            // If the client wants to be 100% pure client-side:

            /*
            e.preventDefault();
            const emailInput = document.getElementById("email");
            const email = emailInput.value.trim().toLowerCase();
            
            // Generate SHA-256 client side
            const encoder = new TextEncoder();
            const data = encoder.encode(email);
            const hashBuffer = await crypto.subtle.digest("SHA-256", data);
            const hashArray = Array.from(new Uint8Array(hashBuffer));
            const hashHex = hashArray.map(b => b.toString(16).padStart(2, '0')).join('');
            
            // Set hidden field and clear clear-text email
            // Then submit hashHex instead of raw email
            */
        });
    }
});
