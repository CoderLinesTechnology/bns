/**
 * BNS Consultancy — AI Search Assistant Widget
 * Dynamic UI Injection, Toggle & API handler
 */

document.addEventListener('DOMContentLoaded', () => {
  // Inject HTML Elements into Body
  const fab = document.createElement('button');
  fab.className = 'ai-chat-fab';
  fab.setAttribute('aria-label', 'Open AI Assistant');
  fab.innerHTML = '<i class="fas fa-robot"></i>';
  document.body.appendChild(fab);

  const windowDiv = document.createElement('div');
  windowDiv.className = 'ai-chat-window';
  windowDiv.innerHTML = `
    <div class="ai-chat-header">
      <div class="ai-chat-brand">
        <div class="ai-chat-avatar-main">
          <i class="fas fa-robot"></i>
        </div>
        <div class="ai-chat-title-info">
          <h4>BNS AI Travel Assistant</h4>
          <span>Online &amp; ready to help</span>
        </div>
      </div>
      <button class="ai-chat-close" aria-label="Close chat"><i class="fas fa-times"></i></button>
    </div>
    <div class="ai-chat-messages" id="aiChatMessages"></div>
    <div class="ai-chat-footer">
      <form class="ai-chat-form" id="aiChatForm">
        <input type="text" class="ai-chat-input" id="aiChatInput" placeholder="Ask me about visas, car rentals, recruitment..." required autocomplete="off">
        <button type="submit" class="ai-chat-send" aria-label="Send message"><i class="fas fa-paper-plane"></i></button>
      </form>
    </div>
  `;
  document.body.appendChild(windowDiv);

  const messagesContainer = document.getElementById('aiChatMessages');
  const chatForm = document.getElementById('aiChatForm');
  const chatInput = document.getElementById('aiChatInput');
  const closeBtn = windowDiv.querySelector('.ai-chat-close');

  let hasOpened = false;

  // Toggle open state
  function toggleChat() {
    windowDiv.classList.toggle('open');
    fab.classList.toggle('open');
    
    if (windowDiv.classList.contains('open')) {
      chatInput.focus();
      scrollToBottom();
      
      // Inject welcome message on first open
      if (!hasOpened) {
        appendMessage('assistant', 'Hello! I am your BNS AI Assistant. I can help you with visa assistance, car rentals, hotel bookings, airport pickups, job recruitment, and our business trips to China or Dubai. Ask me anything!');
        hasOpened = true;
      }
    }
  }

  fab.addEventListener('click', toggleChat);
  closeBtn.addEventListener('click', toggleChat);

  // Scroll messages container to bottom
  function scrollToBottom() {
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
  }

  // Formatting response text (converting relative page links to CTAs and adding bold/linebreaks)
  function formatResponseText(text) {
    // Escape HTML first to prevent XSS
    let clean = text
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;");

    // Replace Markdown-like bolding: **text** -> <strong>text</strong>
    clean = clean.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

    // Replace relative paths in parenthesis: (/visa.php) -> CTA Button
    clean = clean.replace(/\((\/[a-z0-9_-]+\.php)\)/g, (match, url) => {
      let pageLabel = 'Learn More';
      if (url.includes('visa')) pageLabel = 'Visa Services';
      else if (url.includes('rental')) pageLabel = 'Car Rentals';
      else if (url.includes('pickup')) pageLabel = 'Airport Pickup';
      else if (url.includes('hotel')) pageLabel = 'Hotel Booking';
      else if (url.includes('recruitment')) pageLabel = 'Recruitment Info';
      else if (url.includes('dubai')) pageLabel = 'Dubai Package';
      else if (url.includes('business')) pageLabel = 'Business Trips';
      else if (url.includes('tourism')) pageLabel = 'Tourism Packages';
      else if (url.includes('contact')) pageLabel = 'Get in Touch';
      
      return `<br><a href="${url}" class="ai-btn-link">${pageLabel} <i class="fas fa-arrow-right" style="font-size:.65rem;"></i></a>`;
    });

    // Replace newlines with <br>
    clean = clean.replace(/\n/g, '<br>');

    return clean;
  }

  // Append Message Bubble
  function appendMessage(sender, text) {
    const bubble = document.createElement('div');
    bubble.className = `ai-message ${sender}`;
    
    if (sender === 'assistant') {
      bubble.innerHTML = formatResponseText(text);
    } else {
      bubble.textContent = text;
    }
    
    messagesContainer.appendChild(bubble);
    scrollToBottom();
  }

  // Append Loading Typing Indicator
  function showLoadingIndicator() {
    const loader = document.createElement('div');
    loader.className = 'ai-message assistant loading-indicator-bubble';
    loader.id = 'aiChatLoader';
    loader.innerHTML = `
      <div class="ai-typing-indicator">
        <span></span>
        <span></span>
        <span></span>
      </div>
    `;
    messagesContainer.appendChild(loader);
    scrollToBottom();
  }

  function removeLoadingIndicator() {
    const loader = document.getElementById('aiChatLoader');
    if (loader) {
      loader.remove();
    }
  }

  // Form submission handler
  chatForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const query = chatInput.value.trim();
    if (!query) return;

    // Display user's message
    appendMessage('user', query);
    chatInput.value = '';

    // Show loading
    showLoadingIndicator();

    try {
      const response = await fetch('/api/ai-search.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ query: query })
      });

      removeLoadingIndicator();

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const data = await response.json();
      if (data.error) {
        appendMessage('assistant', `I'm sorry, I encountered an issue: ${data.details || data.error}`);
      } else {
        appendMessage('assistant', data.response || 'I apologize, I did not understand that. Could you rephrase?');
      }

    } catch (error) {
      removeLoadingIndicator();
      console.error('AI Search request failed:', error);
      appendMessage('assistant', "I'm sorry, I had trouble connecting to the travel assistant service. Please check your internet connection or try again later.");
    }
  });
});
