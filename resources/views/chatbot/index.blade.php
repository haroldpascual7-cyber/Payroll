@extends('layouts.app')

@section('title', 'Help & Support')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">AI Assistant</h2>
        
        <div id="chatbot-container" class="mb-6">
            <div id="chat-messages" class="bg-gray-50 rounded-lg p-4 h-96 overflow-y-auto mb-4 space-y-4">
                <div class="flex justify-start">
                    <div class="bg-blue-600 text-white rounded-lg px-4 py-2 max-w-md">
                        <p class="text-sm">Hello! I'm your payroll assistant. How can I help you today?</p>
                    </div>
                </div>
            </div>
            
            <form id="chatbot-form" class="flex gap-2">
                @csrf
                <input type="text" id="question-input" name="question" 
                       placeholder="Ask a question about payroll, deductions, attendance, etc..."
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Send
                </button>
            </form>
        </div>

        <div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Frequently Asked Questions</h3>
            <div class="space-y-4">
                @foreach($faqs as $category => $questions)
                <div class="border-b border-gray-200 pb-4">
                    <h4 class="font-medium text-gray-900 mb-2">{{ $category }}</h4>
                    <div class="space-y-2">
                        @foreach($questions as $faq)
                        <div class="bg-gray-50 rounded p-3">
                            <p class="font-medium text-sm text-gray-900 mb-1">{{ $faq->question }}</p>
                            <p class="text-sm text-gray-600">{{ $faq->answer }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('chatbot-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const questionInput = document.getElementById('question-input');
    const question = questionInput.value.trim();
    
    if (!question) return;
    
    const messagesContainer = document.getElementById('chat-messages');
    
    // Add user message
    const userMessage = document.createElement('div');
    userMessage.className = 'flex justify-end';
    userMessage.innerHTML = `
        <div class="bg-gray-200 text-gray-900 rounded-lg px-4 py-2 max-w-md">
            <p class="text-sm">${question}</p>
        </div>
    `;
    messagesContainer.appendChild(userMessage);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
    
    questionInput.value = '';
    
    // Show loading
    const loadingMessage = document.createElement('div');
    loadingMessage.className = 'flex justify-start';
    loadingMessage.innerHTML = `
        <div class="bg-blue-600 text-white rounded-lg px-4 py-2 max-w-md">
            <p class="text-sm">Thinking...</p>
        </div>
    `;
    messagesContainer.appendChild(loadingMessage);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
    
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
            <div class="bg-blue-600 text-white rounded-lg px-4 py-2 max-w-md">
                <p class="text-sm">${data.answer}</p>
            </div>
        `;
        messagesContainer.appendChild(botMessage);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    } catch (error) {
        loadingMessage.remove();
        const errorMessage = document.createElement('div');
        errorMessage.className = 'flex justify-start';
        errorMessage.innerHTML = `
            <div class="bg-red-600 text-white rounded-lg px-4 py-2 max-w-md">
                <p class="text-sm">Sorry, there was an error. Please try again.</p>
            </div>
        `;
        messagesContainer.appendChild(errorMessage);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
});
</script>
@endsection

