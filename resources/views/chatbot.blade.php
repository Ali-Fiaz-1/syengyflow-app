<!-- SynergyFlow Floating Chatbot Component -->
<div id="synergy-chatbot" class="synergy-chatbot-wrapper" style="font-family: 'Poppins', sans-serif;">
    <!-- Pulse Badge Button -->
    <button id="chatbot-toggle-btn" class="chatbot-trigger-btn" onclick="toggleChatbot()">
        <span class="chatbot-pulse-dot"></span>
        <i class="fa-solid fa-comments text-white" style="font-size: 24px;"></i>
    </button>

    <!-- Chat Dialog Panel -->
    <div id="chatbot-panel" class="chatbot-panel-window chatbot-hidden">
        <!-- Direct Header -->
        <div class="chatbot-header">
            <div class="chatbot-header-profile">
                <div class="chatbot-avatar-container">
                    <i class="fa-solid fa-robot chatbot-robot-avatar"></i>
                    <span class="chatbot-online-indicator"></span>
                </div>
                <div class="chatbot-header-text">
                    <span class="chatbot-title">SynergyBot</span>
                    <span class="chatbot-subtitle">Virtual Assistant</span>
                </div>
            </div>
            <button class="chatbot-close-btn" onclick="toggleChatbot()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Chat Area -->
        <div id="chatbot-messages" class="chatbot-messages-body">
            <!-- Bot Bubble -->
            <div class="chat-message bot-message">
                <div class="message-content">
                    Hello! Welcome to <strong>SynergyFlow Support</strong>. I am your virtual assistant. How can I help you today?
                </div>
                <span class="message-time">Just now</span>
            </div>

            <!-- Quick Chips Area -->
            <div id="chatbot-quick-chips" class="quick-chips-wrapper">
                <button class="chip-btn" onclick="sendQuickQuestion('How do I request leave?')">Request Leave Info</button>
                <button class="chip-btn" onclick="sendQuickQuestion('Can I play a game?')">Play Game</button>
                <button class="chip-btn" onclick="sendQuickQuestion('Where are my targets?')">My Targets</button>
                <button class="chip-btn" onclick="sendQuickQuestion('How to view my profile?')">My Profile</button>
                <button class="chip-btn" onclick="sendQuickQuestion('What is my petty cash balance?')">Check Balance</button>
                <button class="chip-btn" onclick="sendQuickQuestion('What is my target status regression?')">Target Status</button>
                <button class="chip-btn" onclick="sendQuickQuestion('Show my skills proficiency matrix')">Skills Matrix</button>
                <button class="chip-btn" onclick="sendQuickQuestion('Verify compliance statistics')">Compliance Audit</button>
            </div>
        </div>

        <!-- Typing Indicator (Hidden Initially) -->
        <div id="chatbot-typing" class="chatbot-typing-indicator chatbot-hidden">
            <span class="typing-dot"></span>
            <span class="typing-dot"></span>
            <span class="typing-dot"></span>
        </div>

        <!-- Footer Input Form -->
        <div class="chatbot-footer">
            <input type="text" id="chatbot-input" placeholder="Type your question..." onkeydown="handleChatInput(event)">
            <button id="chatbot-send-btn" onclick="submitChatMessage()">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<style>
    /* Styling variables scoped for Chatbot */
    .synergy-chatbot-wrapper {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 99999;
        direction: ltr;
    }

    .chatbot-trigger-btn {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        border: none;
        box-shadow: 0 8px 24px rgba(30, 64, 175, 0.4);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .chatbot-trigger-btn:hover {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 12px 30px rgba(30, 64, 175, 0.6);
    }

    .chatbot-pulse-dot {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 12px;
        height: 12px;
        background-color: #10b981;
        border: 2px solid white;
        border-radius: 50%;
        animation: chatbotPulse 2s infinite;
    }

    @keyframes chatbotPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .chatbot-panel-window {
        position: absolute;
        bottom: 76px;
        right: 0;
        width: 370px;
        height: 520px;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 20px;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        transform-origin: bottom right;
        opacity: 1;
        transform: scale(1);
    }

    .chatbot-panel-window.chatbot-hidden {
        opacity: 0;
        transform: scale(0.8) translateY(40px);
        pointer-events: none;
    }

    .chatbot-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: white;
        border-top-left-radius: 19px;
        border-top-right-radius: 19px;
    }

    .chatbot-header-profile {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chatbot-avatar-container {
        position: relative;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chatbot-robot-avatar {
        font-size: 20px;
        color: #3b82f6;
    }

    .chatbot-online-indicator {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 10px;
        height: 10px;
        background-color: #10b981;
        border: 2px solid #0f172a;
        border-radius: 50%;
    }

    .chatbot-header-text {
        display: flex;
        flex-direction: column;
    }

    .chatbot-title {
        font-weight: 600;
        font-size: 15px;
        letter-spacing: 0.3px;
    }

    .chatbot-subtitle {
        font-size: 11px;
        color: #94a3b8;
    }

    .chatbot-close-btn {
        background: none;
        border: none;
        color: #94a3b8;
        font-size: 18px;
        cursor: pointer;
        padding: 4px;
        transition: color 0.2s;
    }

    .chatbot-close-btn:hover {
        color: white;
    }

    .chatbot-messages-body {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    /* Message Bubbles styling */
    .chat-message {
        max-width: 82%;
        display: flex;
        flex-direction: column;
        gap: 4px;
        animation: messageFadeIn 0.3s ease-out forwards;
    }

    @keyframes messageFadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .chat-message .message-content {
        padding: 12px 16px;
        border-radius: 16px;
        font-size: 13.5px;
        line-height: 1.5;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .bot-message {
        align-self: flex-start;
    }

    .bot-message .message-content {
        background-color: white;
        color: #1e293b;
        border-bottom-left-radius: 4px;
        border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .user-message {
        align-self: flex-end;
    }

    .user-message .message-content {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        color: white;
        border-bottom-right-radius: 4px;
    }

    .chat-message .message-time {
        font-size: 10px;
        color: #94a3b8;
        padding: 0 4px;
    }

    .bot-message .message-time {
        align-self: flex-start;
    }

    .user-message .message-time {
        align-self: flex-end;
    }

    /* Quick Chips list styles */
    .quick-chips-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 6px;
    }

    .chip-btn {
        background-color: white;
        border: 1px solid #dbeafe;
        color: #1e40af;
        padding: 6px 12px;
        border-radius: 50px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        font-weight: 500;
        box-shadow: 0 2px 6px rgba(59, 130, 246, 0.05);
    }

    .chip-btn:hover {
        background-color: #ef4444; /* Highlight accent standard */
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        color: white;
        border-color: transparent;
        transform: translateY(-1px);
    }

    /* Typing Indicator inside container */
    .chatbot-typing-indicator {
        align-self: flex-start;
        display: flex;
        align-items: center;
        gap: 4px;
        background-color: white;
        border: 1px solid rgba(226, 232, 240, 0.8);
        padding: 12px 18px;
        border-radius: 16px;
        border-bottom-left-radius: 4px;
        margin-left: 20px;
        margin-bottom: 12px;
        width: fit-content;
    }

    .typing-dot {
        width: 6px;
        height: 6px;
        background-color: #94a3b8;
        border-radius: 50%;
        animation: typingBounce 1.4s infinite ease-in-out both;
    }

    .typing-dot:nth-child(1) { animation-delay: -0.32s; }
    .typing-dot:nth-child(2) { animation-delay: -0.16s; }

    @keyframes typingBounce {
        0%, 80%, 100% { transform: scale(0); }
        40% { transform: scale(1.0); }
    }

    .chatbot-footer {
        padding: 16px 20px;
        background: white;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chatbot-footer input {
        flex: 1;
        border: 1px solid #cbd5e1;
        border-radius: 50px;
        padding: 10px 18px;
        font-size: 13px;
        color: #1e293b;
        outline: none;
        transition: border 0.2s;
    }

    .chatbot-footer input:focus {
        border-color: #3b82f6;
    }

    .chatbot-footer button {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background-color: #3b82f6;
        border: none;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .chatbot-footer button:hover {
        background-color: #1e40af;
    }

    .chatbot-link {
        color: #2563eb;
        text-decoration: underline;
        font-weight: 500;
        cursor: pointer;
    }

    .chatbot-hidden {
        display: none !important;
    }
</style>

<script>
    function toggleChatbot() {
        const panel = document.getElementById('chatbot-panel');
        if (panel) {
            panel.classList.toggle('chatbot-hidden');
            if (!panel.classList.contains('chatbot-hidden')) {
                // Focus input when opened
                setTimeout(() => {
                    const input = document.getElementById('chatbot-input');
                    if (input) input.focus();
                }, 100);
            }
        }
    }

    function sendQuickQuestion(questionText) {
        addUserMsg(questionText);
        simulateBotReply(questionText);
    }

    function handleChatInput(event) {
        if (event.key === 'Enter') {
            submitChatMessage();
        }
    }

    function submitChatMessage() {
        const input = document.getElementById('chatbot-input');
        if (!input) return;
        const msg = input.value.trim();
        if (msg === '') return;

        // Add user bubble
        addUserMsg(msg);
        input.value = '';

        // Simulate reply
        simulateBotReply(msg);
    }

    function addUserMsg(text) {
        const msgsContainer = document.getElementById('chatbot-messages');
        if (!msgsContainer) return;

        const date = new Date();
        const timeStr = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        const userMsgDiv = document.createElement('div');
        userMsgDiv.className = 'chat-message user-message';
        userMsgDiv.innerHTML = `
            <div class="message-content">${escapeHTML(text)}</div>
            <span class="message-time">${timeStr}</span>
        `;

        msgsContainer.appendChild(userMsgDiv);
        scrollToBottom();

        // Hide quick chips once custom interaction starts
        const chips = document.getElementById('chatbot-quick-chips');
        if (chips) {
            chips.style.display = 'none';
        }
    }

    function simulateBotReply(query) {
        const typing = document.getElementById('chatbot-typing');
        if (typing) {
            typing.classList.remove('chatbot-hidden');
            scrollToBottom();
        }

        // POST request to chatbot intent gateway
        fetch('/chatbot/intent', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: query })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Server error');
            }
            return response.json();
        })
        .then(json => {
            if (typing) {
                typing.classList.add('chatbot-hidden');
            }

            const msgsContainer = document.getElementById('chatbot-messages');
            if (!msgsContainer) return;

            const date = new Date();
            const timeStr = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

            // 1. Intercept target biometric verification flag
            if (json.trigger_camera) {
                const cameraBubble = document.createElement('div');
                cameraBubble.className = 'chat-message bot-message';
                
                const bubbleId = 'bot-cam-' + Date.now();
                cameraBubble.innerHTML = `
                    <div class="message-content" style="width: 280px; max-width: 100%;">
                        <div style="font-weight: 600; font-size: 12px; margin-bottom: 6px; color: #1e40af; display: flex; items-center gap: 6px;">
                            <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#ef4444; class="animate-ping"></span>
                            Biometric Verification Active
                        </div>
                        <div style="position: relative; width: 100%; aspect-ratio: 4/3; border-radius: 8px; overflow: hidden; background: #000;">
                            <video id="${bubbleId}-video" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1);"></video>
                            <div id="${bubbleId}-countdown" style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.4); text-white; font-size: 32px; font-weight: 700; color: #fff; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">3</div>
                        </div>
                        <div id="${bubbleId}-status" style="font-size: 11px; color: #64748b; margin-top: 6px; text-align: center;">
                            Align your face in the camera view
                        </div>
                    </div>
                    <span class="message-time">${timeStr}</span>
                `;
                
                msgsContainer.appendChild(cameraBubble);
                scrollToBottom();

                // Access webcam
                navigator.mediaDevices.getUserMedia({
                    video: { width: 320, height: 240, facingMode: "user" },
                    audio: false
                })
                .then(stream => {
                    const videoEl = document.getElementById(`${bubbleId}-video`);
                    const countdownEl = document.getElementById(`${bubbleId}-countdown`);
                    const statusEl = document.getElementById(`${bubbleId}-status`);
                    
                    if (videoEl) {
                        videoEl.srcObject = stream;
                    }

                    // 3-second Countdown Timer
                    let count = 3;
                    const countdownInterval = setInterval(() => {
                        count--;
                        if (count > 0) {
                            if (countdownEl) countdownEl.innerText = count;
                        } else {
                            clearInterval(countdownInterval);
                            if (countdownEl) countdownEl.style.display = 'none';
                            if (statusEl) statusEl.innerText = 'Capturing frame...';
                            
                            // Capture frame to canvas
                            const captureCanvas = document.createElement('canvas');
                            captureCanvas.width = 320;
                            captureCanvas.height = 240;
                            const ctx = captureCanvas.getContext('2d');
                            
                            if (videoEl) {
                                // Mirror frame to match webcam preview
                                ctx.translate(captureCanvas.width, 0);
                                ctx.scale(-1, 1);
                                ctx.drawImage(videoEl, 0, 0, captureCanvas.width, captureCanvas.height);
                                ctx.setTransform(1, 0, 0, 1, 0, 0);
                            }

                            // Disconnect camera stream cleanly
                            stream.getTracks().forEach(track => track.stop());

                            const base64Data = captureCanvas.toDataURL('image/jpeg');

                            if (statusEl) statusEl.innerText = 'Verifying identity...';

                            // Dispatch verification request
                            fetch('/api/attendance/biometric/verify', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    image: base64Data,
                                    type: json.action_type
                                })
                            })
                            .then(res => {
                                if (!res.ok) {
                                    return res.json().then(errData => { throw new Error(errData.error || 'Verification failed') });
                                }
                                return res.json();
                            })
                            .then(resData => {
                                if (statusEl) {
                                    statusEl.innerHTML = `<span style="color: #10b981; font-weight:600;"><i class="fa-solid fa-circle-check"></i> Identity Verified</span>`;
                                }
                                
                                // Append success chat bubble
                                setTimeout(() => {
                                    const successBubble = document.createElement('div');
                                    successBubble.className = 'chat-message bot-message';
                                    successBubble.innerHTML = `
                                        <div class="message-content" style="background-color: #ecfdf5; border-color: #a7f3d0; color: #065f46;">
                                            <i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i>
                                            <strong>Identity verified successfully. Welcome back!</strong><br>
                                            Daily attendance record has been logged in.
                                        </div>
                                        <span class="message-time">${new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</span>
                                    `;
                                    msgsContainer.appendChild(successBubble);
                                    scrollToBottom();
                                }, 500);
                            })
                            .catch(err => {
                                console.error(err);
                                if (statusEl) {
                                    statusEl.innerHTML = `<span style="color: #ef4444; font-weight:600;"><i class="fa-solid fa-triangle-exclamation"></i> Verification Failed</span>`;
                                }
                                
                                // Append error chat bubble
                                setTimeout(() => {
                                    const errorBubble = document.createElement('div');
                                    errorBubble.className = 'chat-message bot-message';
                                    errorBubble.innerHTML = `
                                        <div class="message-content" style="background-color: #fef2f2; border-color: #fecaca; color: #991b1b;">
                                            <i class="fa-solid fa-triangle-exclamation" style="margin-right: 6px;"></i>
                                            Biometric match failed: ${err.message || 'Face verification failed.'}
                                        </div>
                                        <span class="message-time">${new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</span>
                                    `;
                                    msgsContainer.appendChild(errorBubble);
                                    scrollToBottom();
                                }, 500);
                            });
                        }
                    }, 1000);

                })
                .catch(camErr => {
                    console.error("Camera access error:", camErr);
                    const statusEl = document.getElementById(`${bubbleId}-status`);
                    if (statusEl) {
                        statusEl.innerHTML = `<span style="color: #ef4444;">Camera access denied or unavailable.</span>`;
                    }
                });

                return; // Stop generic message layout rendering
            }

            // 2. Standard chatbot message rendering
            const botMsgDiv = document.createElement('div');
            botMsgDiv.className = 'chat-message bot-message';

            let bodyHTML = `<div>${json.message || 'Error occurred.'}</div>`;
            
            if (json.action_executed && json.redirect_url) {
                bodyHTML += `
                    <div style="margin-top: 10px; background: rgba(59, 130, 246, 0.08); padding: 10px; border-radius: 8px; border: 1px solid rgba(59, 130, 246, 0.2);">
                        <span style="font-size: 11px; font-weight: 600; color: #1e40af; display: block; margin-bottom: 6px;">
                            <i class="fa-solid fa-circle-check" style="margin-right: 4px;"></i> Action Executed
                        </span>
                        <a href="${json.redirect_url}" class="btn btn-sm btn-primary w-100" style="font-size: 12px; text-decoration: none; padding: 4px 8px; color: white !important; display: inline-block; text-align: center; border-radius: 4px; background: #2563eb;">
                            View Created Record
                        </a>
                    </div>
                `;
            }

            botMsgDiv.innerHTML = `
                <div class="message-content">${bodyHTML}</div>
                <span class="message-time">${timeStr}</span>
            `;
            msgsContainer.appendChild(botMsgDiv);
            scrollToBottom();
        })
        .catch(err => {
            if (typing) {
                typing.classList.add('chatbot-hidden');
            }
            const msgsContainer = document.getElementById('chatbot-messages');
            if (msgsContainer) {
                const date = new Date();
                const timeStr = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

                const botMsgDiv = document.createElement('div');
                botMsgDiv.className = 'chat-message bot-message';
                botMsgDiv.innerHTML = `
                    <div class="message-content" style="color: #ef4444;">
                        <i class="fa-solid fa-triangle-exclamation" style="margin-right: 6px;"></i>
                        Failed to connect to SynergyBot services. Please try again.
                    </div>
                    <span class="message-time">${timeStr}</span>
                `;
                msgsContainer.appendChild(botMsgDiv);
                scrollToBottom();
            }
        });
    }

    function scrollToBottom() {
        const container = document.getElementById('chatbot-messages');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }

    function escapeHTML(str) {
        return str.replace(/[&<>'"]/g, 
            tag => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                "'": '&#39;',
                '"': '&quot;'
            }[tag] || tag)
        );
    }
</script>
