<!-- Floating Chatbot -->
<div id="chatbot-container" class="fixed bottom-6 right-6 z-50" style="display: none;">
    <div class="bg-white rounded-lg shadow-2xl w-96 h-[500px] flex flex-col border border-gray-200">
        <!-- Chatbot Header -->
        <div class="bg-blue-600 text-white p-4 rounded-t-lg flex justify-between items-center">
            <div>
                <h3 class="font-semibold">AI Assistant</h3>
                <p class="text-xs text-blue-100">Payroll Support</p>
            </div>
            <button id="chatbot-close" class="text-white hover:text-gray-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <!-- Chat Messages -->
        <div id="chatbot-messages" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
            <div class="flex justify-start">
                <div class="bg-blue-600 text-white rounded-lg px-4 py-2 max-w-[80%]">
                    <p class="text-sm">Hello! I'm your payroll assistant. How can I help you today?</p>
                </div>
            </div>
        </div>
        
        <!-- Chat Input -->
        <div class="p-4 border-t border-gray-200 bg-white">
            <form id="chatbot-form" class="flex gap-2">
                @csrf
                <input type="text" id="chatbot-input" name="question" 
                       placeholder="Ask a question..."
                       class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    Send
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Floating Chatbot Button -->
<button id="chatbot-toggle" 
        class="fixed bottom-6 right-6 z-40 bg-blue-600 text-white rounded-full p-4 shadow-lg hover:bg-blue-700 transition-all duration-300 hover:scale-110">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
    </svg>
</button>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatbotContainer = document.getElementById('chatbot-container');
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotClose = document.getElementById('chatbot-close');
    const chatbotForm = document.getElementById('chatbot-form');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotMessages = document.getElementById('chatbot-messages');

    // Toggle chatbot
    chatbotToggle.addEventListener('click', function() {
        chatbotContainer.style.display = chatbotContainer.style.display === 'none' ? 'block' : 'none';
        chatbotToggle.style.display = chatbotContainer.style.display === 'none' ? 'block' : 'none';
        if (chatbotContainer.style.display === 'block') {
            chatbotInput.focus();
        }
    });

    // Close chatbot
    chatbotClose.addEventListener('click', function() {
        chatbotContainer.style.display = 'none';
        chatbotToggle.style.display = 'block';
    });

    // Handle form submission
    chatbotForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const question = chatbotInput.value.trim();
        if (!question) return;
        
        // Add user message
        const userMessage = document.createElement('div');
        userMessage.className = 'flex justify-end';
        userMessage.innerHTML = `
            <div class="bg-gray-200 text-gray-900 rounded-lg px-4 py-2 max-w-[80%]">
                <p class="text-sm">${question}</p>
            </div>
        `;
        chatbotMessages.appendChild(userMessage);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        
        chatbotInput.value = '';
        
        // Show loading
        const loadingMessage = document.createElement('div');
        loadingMessage.className = 'flex justify-start';
        loadingMessage.innerHTML = `
            <div class="bg-blue-600 text-white rounded-lg px-4 py-2 max-w-[80%]">
                <p class="text-sm">Thinking...</p>
            </div>
        `;
        chatbotMessages.appendChild(loadingMessage);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        
        try {
            const response = await fetch('{{ route("chatbot.ask") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ question: question })
            });
            
            const data = await response.json();
            
            // Remove loading message
            loadingMessage.remove();
            
            // Add bot response
            const botMessage = document.createElement('div');
            botMessage.className = 'flex justify-start';
            botMessage.innerHTML = `
                <div class="bg-blue-600 text-white rounded-lg px-4 py-2 max-w-[80%]">
                    <p class="text-sm">${data.answer}</p>
                </div>
            `;
            chatbotMessages.appendChild(botMessage);
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        } catch (error) {
            loadingMessage.remove();
            const errorMessage = document.createElement('div');
            errorMessage.className = 'flex justify-start';
            errorMessage.innerHTML = `
                <div class="bg-red-600 text-white rounded-lg px-4 py-2 max-w-[80%]">
                    <p class="text-sm">Sorry, there was an error. Please try again.</p>
                </div>
            `;
            chatbotMessages.appendChild(errorMessage);
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        }
    });
});
</script>

