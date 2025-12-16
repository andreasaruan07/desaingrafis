document.addEventListener('DOMContentLoaded', function () {
    // Create Chat Widget HTML
    const chatWidget = document.createElement('div');
    chatWidget.innerHTML = `
        <button class="chat-widget-btn" id="chatWidgetBtn">
            <i class="bi bi-chat-dots-fill"></i>
        </button>

        <div class="chat-window" id="chatWindow">
            <div class="chat-header">
                <div class="chat-header-info">
                    <i class="bi bi-robot"></i>
                    <div class="chat-header-title">
                        <h5>Asisten Desain</h5>
                        <span>Online</span>
                    </div>
                </div>
                <button class="chat-close-btn" id="chatCloseBtn">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <div class="chat-messages" id="chatMessages">
                <div class="message bot">
                    Halo! 👋 Saya adalah asisten virtual Desain Grafis. Ada yang bisa saya bantu?
                    <br><br>
                    Anda bisa tanya tentang:
                    <br>• Harga layanan
                    <br>• Rekomendasi desain
                    <br>• Status pesanan
                    <span class="message-time">${getCurrentTime()}</span>
                </div>
            </div>

            <div class="chat-input-area">
                <input type="file" id="chatImageInput" accept="image/*" style="display: none;">
                <button class="chat-image-btn" id="chatImageBtn" title="Upload gambar">
                    <i class="bi bi-paperclip"></i>
                </button>
                <input type="text" class="chat-input" id="chatInput" placeholder="Tulis pesan Anda..." autocomplete="off">
                <button class="chat-send-btn" id="chatSendBtn">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
            <div class="chat-image-preview" id="chatImagePreview" style="display: none;">
                <img id="previewImg" src="" alt="Preview">
                <button class="remove-image-btn" id="removeImageBtn">
                    <i class="bi bi-x-circle-fill"></i>
                </button>
            </div>
        </div>
    `;
    document.body.appendChild(chatWidget);

    // Elements
    const btn = document.getElementById('chatWidgetBtn');
    const window = document.getElementById('chatWindow');
    const closeBtn = document.getElementById('chatCloseBtn');
    const input = document.getElementById('chatInput');
    const sendBtn = document.getElementById('chatSendBtn');
    const messagesContainer = document.getElementById('chatMessages');
    const imageBtn = document.getElementById('chatImageBtn');
    const imageInput = document.getElementById('chatImageInput');
    const imagePreview = document.getElementById('chatImagePreview');
    const previewImg = document.getElementById('previewImg');
    const removeImageBtn = document.getElementById('removeImageBtn');

    // Image upload state
    let selectedImage = null;

    // Toggle Window
    function toggleChat() {
        window.classList.toggle('active');
        if (window.classList.contains('active')) {
            input.focus();
        }
    }

    btn.addEventListener('click', toggleChat);
    closeBtn.addEventListener('click', toggleChat);

    // Image Upload Handlers
    imageBtn.addEventListener('click', () => imageInput.click());

    imageInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file && file.type.startsWith('image/')) {
            selectedImage = file;
            const reader = new FileReader();
            reader.onload = function (event) {
                previewImg.src = event.target.result;
                imagePreview.style.display = 'flex';
            };
            reader.readAsDataURL(file);
        }
    });

    removeImageBtn.addEventListener('click', function () {
        selectedImage = null;
        imageInput.value = '';
        imagePreview.style.display = 'none';
        previewImg.src = '';
    });

    // Send Message
    async function sendMessage() {
        const message = input.value.trim();
        const hasImage = selectedImage !== null;

        if (!message && !hasImage) return;

        // Add User Message
        if (message) {
            addMessage(message, 'user');
        }

        // Add image preview to chat if image selected
        if (hasImage) {
            addImageMessage(previewImg.src, 'user');
        }

        input.value = '';
        sendBtn.disabled = true;

        // Add Loading Indicator
        const loadingId = addLoadingIndicator();
        scrollToBottom();

        try {
            // Prepare request
            let requestBody;
            let headers = {};

            if (hasImage) {
                // Use FormData for image upload
                const formData = new FormData();
                formData.append('message', message || 'Gambar terlampir');
                formData.append('image', selectedImage);
                requestBody = formData;
                // Don't set Content-Type, browser will set it with boundary
            } else {
                // Use JSON for text-only
                headers['Content-Type'] = 'application/json';
                requestBody = JSON.stringify({ message: message });
            }

            // Send to Backend - Use absolute URL injected from PHP
            const response = await fetch(CHAT_API_URL, {
                method: 'POST',
                headers: headers,
                body: requestBody
            });

            if (!response.ok) throw new Error('Network response was not ok');

            const data = await response.json();

            // Remove Loading & Add Bot Response
            removeMessage(loadingId);
            addMessage(data.reply, 'bot');

            // Clear image selection
            if (hasImage) {
                selectedImage = null;
                imageInput.value = '';
                imagePreview.style.display = 'none';
                previewImg.src = '';
            }

        } catch (error) {
            console.error('Error:', error);
            removeMessage(loadingId);
            addMessage('Maaf, terjadi kesalahan koneksi. Silakan coba lagi.', 'bot');
        } finally {
            sendBtn.disabled = false;
            scrollToBottom();
            input.focus();
        }
    }

    // Event Listeners for Sending
    sendBtn.addEventListener('click', sendMessage);
    input.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    // Utilities
    function addMessage(text, type) {
        const div = document.createElement('div');
        div.className = `message ${type}`;
        div.innerHTML = `
            ${text}
            <span class="message-time">${getCurrentTime()}</span>
        `;
        messagesContainer.appendChild(div);
        scrollToBottom();
    }

    function addImageMessage(imageSrc, type) {
        const div = document.createElement('div');
        div.className = `message ${type}`;
        div.innerHTML = `
            <img src="${imageSrc}" alt="Uploaded image" style="max-width: 100%; border-radius: 10px; margin-bottom: 5px;">
            <span class="message-time">${getCurrentTime()}</span>
        `;
        messagesContainer.appendChild(div);
        scrollToBottom();
    }

    function addLoadingIndicator() {
        const id = 'loading-' + Date.now();
        const div = document.createElement('div');
        div.className = 'message bot';
        div.id = id;
        div.innerHTML = `
            <div class="typing-indicator">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        `;
        messagesContainer.appendChild(div);
        return id;
    }

    function removeMessage(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }

    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function getCurrentTime() {
        const now = new Date();
        return now.getHours().toString().padStart(2, '0') + ':' +
            now.getMinutes().toString().padStart(2, '0');
    }
});
