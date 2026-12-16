<div id="{{ $id ?? 'confirmation-modal' }}" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/60 backdrop-blur-xs transition-opacity duration-300">
    <div class="bg-white rounded-2xl max-w-lg w-full mx-4 overflow-hidden shadow-2xl transform transition-all border border-gray-100">
        <div class="p-6">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    @isset($icon)
                        <span class="text-emerald-700">{{ $icon }}</span>
                    @endisset
                    {{ $title ?? 'Konfirmasi Tindakan' }}
                </h3>
                <button type="button" onclick="closeModal('{{ $id ?? 'confirmation-modal' }}')" class="text-gray-400 hover:text-gray-600 rounded-lg p-1.5 transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <div class="mt-4 text-sm text-gray-600 leading-relaxed">
                {{ $slot }}
            </div>
        </div>
        @isset($footer)
            <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t border-gray-100">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>

<script>
    if (typeof openModal === 'undefined') {
        window.openModal = function(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        };
        window.closeModal = function(id) {
            const el = document.getElementById(id);
            if (el) {
                el.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        };
    }
</script>
