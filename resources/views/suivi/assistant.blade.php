<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Assistant d’orientation - Orientabac</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    @include('partials.navigation')
    <div class="mx-auto max-w-7xl px-4 py-6 lg:flex lg:items-start lg:gap-6">
        @include('suivi.partials.sidebar')
        <main class="min-w-0 flex-1 py-2 lg:py-4">
        <a href="{{ route('student-followup.space') }}" class="text-sm text-emerald-300 hover:underline">← Mon espace étudiant</a>
        <header class="mt-5"><p class="text-sm font-semibold uppercase tracking-wide text-emerald-400">Assistant d’orientation</p><h1 class="mt-2 text-3xl font-bold">Pose ta question</h1><p class="mt-2 text-slate-300">Le prototype s’appuie sur tes filières enregistrées et les informations d’Orientabac. Il n’utilise pas d’API d’IA.</p></header>

        <section class="mt-7 overflow-hidden rounded-2xl border border-slate-700 bg-slate-900">
            <div id="chat-history" class="max-h-[55vh] min-h-64 space-y-4 overflow-y-auto p-5" aria-live="polite">
                <div class="max-w-3xl rounded-2xl rounded-tl-sm bg-slate-800 p-4 text-sm leading-6 text-slate-200">Bonjour {{ auth()->user()->name }} ! Je peux t’aider à consulter tes filières, les statuts que tu as saisis, les opportunités disponibles et ta checklist. Que veux-tu savoir ?</div>
            </div>
            <form id="chat-form" class="border-t border-slate-700 p-4 sm:p-5">
                @csrf
                <label for="question" class="sr-only">Ta question</label>
                <div class="flex gap-2"><input id="question" maxlength="1000" required class="min-w-0 flex-1 rounded-xl border border-slate-600 bg-slate-800 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-emerald-500 focus:outline-none" placeholder="Ex. Quel est le statut de mes filières ?"><button id="chat-submit" class="rounded-xl bg-emerald-500 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-emerald-400">Envoyer</button></div>
                <p id="chat-error" class="mt-2 hidden text-sm text-red-300"></p>
            </form>
        </section>

        <div class="mt-4 flex flex-wrap gap-2">
            @foreach (['Quelles filières ai-je enregistrées ?', 'Quelles sont mes opportunités ?', 'Quelles démarches me restent-il ?'] as $example)
                <button type="button" data-example="{{ $example }}" class="rounded-full border border-slate-700 px-3 py-2 text-xs text-slate-300 hover:border-emerald-500 hover:text-emerald-300">{{ $example }}</button>
            @endforeach
        </div>
        <p class="mt-5 text-xs leading-5 text-slate-500">Les réponses sont guidées par des règles simples et tes données Orientabac. Elles ne remplacent pas les informations officielles d’ApresMonBac ou des établissements.</p>
        </main>
    </div>
    <script>
        const chatForm = document.getElementById('chat-form');
        const chatInput = document.getElementById('question');
        const chatHistory = document.getElementById('chat-history');
        const chatError = document.getElementById('chat-error');
        const sendButton = document.getElementById('chat-submit');

        function addBubble(message, isUser) {
            const bubble = document.createElement('div');
            bubble.className = isUser
                ? 'ml-auto max-w-3xl rounded-2xl rounded-tr-sm bg-emerald-900/70 p-4 text-sm leading-6 text-emerald-50 whitespace-pre-line'
                : 'max-w-3xl rounded-2xl rounded-tl-sm bg-slate-800 p-4 text-sm leading-6 text-slate-200 whitespace-pre-line';
            bubble.textContent = message;
            chatHistory.appendChild(bubble);
            chatHistory.scrollTop = chatHistory.scrollHeight;
        }

        chatForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const question = chatInput.value.trim();
            if (!question) return;
            chatError.classList.add('hidden');
            addBubble(question, true);
            chatInput.value = '';
            sendButton.disabled = true;
            sendButton.textContent = '…';

            try {
                const response = await fetch(@json(route('student-assistant.reply')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ question }),
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Une erreur s’est produite. Réessaie.');
                addBubble(data.answer, false);
            } catch (error) {
                chatError.textContent = error.message;
                chatError.classList.remove('hidden');
            } finally {
                sendButton.disabled = false;
                sendButton.textContent = 'Envoyer';
                chatInput.focus();
            }
        });

        document.querySelectorAll('[data-example]').forEach((button) => {
            button.addEventListener('click', () => {
                chatInput.value = button.dataset.example;
                chatInput.focus();
            });
        });
    </script>
</body>
</html>
