<div class="space-y-4 py-2">
    @forelse($record->comentarios as $comentario)
        @php $isMeu = $comentario->user_id === auth()->id(); @endphp

        <div class="flex gap-3 {{ $isMeu ? 'flex-row-reverse' : '' }}">
            {{-- Avatar --}}
            <div
                class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold"
                style="background-color: {{ $isMeu ? '#1a56db' : '#6b7280' }}"
            >
                {{ strtoupper(substr($comentario->autor->name, 0, 1)) }}
            </div>

            {{-- Balão --}}
            <div class="max-w-[75%] {{ $isMeu ? 'items-end' : 'items-start' }} flex flex-col gap-1">
                <span class="text-xs text-gray-500 {{ $isMeu ? 'text-right' : '' }}">
                    <span class="font-semibold text-gray-700">{{ $comentario->autor->name }}</span>
                    &middot;
                    {{ $comentario->created_at->format('d/m/Y H:i') }}
                </span>
                <div
                    class="px-4 py-2 rounded-2xl text-sm leading-relaxed whitespace-pre-line
                        {{ $isMeu
                            ? 'bg-primary-600 text-white rounded-tr-none'
                            : 'bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-100 rounded-tl-none'
                        }}"
                >{{ $comentario->conteudo }}</div>
            </div>
        </div>
    @empty
        <p class="text-sm text-gray-400 text-center py-4">Nenhuma interação ainda.</p>
    @endforelse
</div>
