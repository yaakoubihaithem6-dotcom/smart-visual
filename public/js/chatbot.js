(function () {
    const root = document.getElementById('sv-chatbot-root');
    if (!root) return;

    const toggle = document.getElementById('sv-chatbot-toggle');
    const panel = document.getElementById('sv-chatbot-panel');
    const closeBtn = document.getElementById('sv-chatbot-close');
    const messages = document.getElementById('sv-chatbot-messages');
    const form = document.getElementById('sv-chatbot-form');
    const input = document.getElementById('sv-chatbot-input');
    const quickActions = root.querySelectorAll('[data-quick-action]');
    const replyUrl = root.dataset.replyUrl;
    const csrf = root.dataset.csrf;

    function addMessage(text, type) {
        const bubble = document.createElement('div');
        bubble.className = `sv-chatbot-bubble ${type}`;
        bubble.textContent = text;
        messages.appendChild(bubble);
        messages.scrollTop = messages.scrollHeight;
    }

    function showTyping() {
        const typing = document.createElement('div');
        typing.className = 'sv-chatbot-typing';
        typing.id = 'sv-chatbot-typing';
        typing.textContent = 'Assistant is typing...';
        messages.appendChild(typing);
        messages.scrollTop = messages.scrollHeight;
    }

    function hideTyping() {
        const typing = document.getElementById('sv-chatbot-typing');
        if (typing) typing.remove();
    }

    async function askBot(text) {
        addMessage(text, 'user');
        showTyping();

        try {
            const response = await fetch(replyUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ message: text }),
            });

            const data = await response.json();
            hideTyping();
            addMessage(data.reply || 'Sorry, I could not answer that right now.', 'bot');
        } catch (error) {
            hideTyping();
            addMessage('Network issue. Please try again in a moment.', 'bot');
        }
    }

    toggle.addEventListener('click', function () {
        panel.classList.toggle('is-open');
        if (panel.classList.contains('is-open') && messages.children.length === 0) {
            addMessage('Hi, I am Smart Visual Assistant. Ask me about products, AI visualisation, cart, prices, or support.', 'bot');
        }
    });

    closeBtn.addEventListener('click', function () {
        panel.classList.remove('is-open');
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const text = input.value.trim();
        if (!text) return;
        input.value = '';
        askBot(text);
    });

    quickActions.forEach(function (button) {
        button.addEventListener('click', function () {
            const action = button.getAttribute('data-quick-action');
            if (action) askBot(action);
        });
    });
})();

