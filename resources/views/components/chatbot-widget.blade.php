<link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">

<div id="sv-chatbot-root" data-reply-url="{{ route('chatbot.reply') }}" data-csrf="{{ csrf_token() }}">
    <button id="sv-chatbot-toggle" class="sv-chatbot-toggle" type="button" aria-label="Open chatbot">
        💬
    </button>

    <section id="sv-chatbot-panel" class="sv-chatbot-panel" aria-live="polite">
        <header class="sv-chatbot-header">
            <div>
                <strong>Smart Visual Assistant</strong>
                <small>Aide catalogue, IA, panier, support</small>
            </div>
            <button id="sv-chatbot-close" type="button" aria-label="Close chatbot">✕</button>
        </header>

        <div id="sv-chatbot-messages" class="sv-chatbot-messages"></div>

        <div class="sv-chatbot-quick-actions">
            <button type="button" data-quick-action="How to use AI visualisation?">How to use AI visualisation?</button>
            <button type="button" data-quick-action="Add to cart">Add to cart</button>
            <button type="button" data-quick-action="View products">View products</button>
            <button type="button" data-quick-action="Contact support">Contact support</button>
        </div>

        <form id="sv-chatbot-form" class="sv-chatbot-form">
            <input id="sv-chatbot-input" type="text" maxlength="500" placeholder="Type your message..." required>
            <button type="submit">Send</button>
        </form>
    </section>
</div>

<script src="{{ asset('js/chatbot.js') }}" defer></script>

