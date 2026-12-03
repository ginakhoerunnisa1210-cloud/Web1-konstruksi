<div class="fixed bottom-6 right-6 z-40 flex flex-col gap-3 items-end">
    @if ($companyProfile?->whatsapp)
        <a aria-label="Hubungi via WhatsApp" class="flex h-13 w-13 items-center justify-center rounded-full bg-secondary p-3.5 text-on-secondary shadow-lg transition-all duration-300 hover:scale-105 hover:bg-secondary-container hover:text-on-secondary-container" href="https://wa.me/{{ preg_replace('/\D+/', '', $companyProfile->whatsapp) }}" rel="noopener noreferrer" target="_blank">
            <span class="material-symbols-outlined text-[26px]">chat</span>
        </a>
    @endif
    <button aria-label="Kembali ke atas" class="flex h-11 w-11 items-center justify-center rounded-full bg-surface-container-lowest text-on-surface shadow-[0_2px_8px_rgba(0,0,0,0.12)] transition-all duration-300 hover:bg-surface-container-high" onclick="window.scrollTo({top:0,behavior:'smooth'})">
        <span class="material-symbols-outlined text-[22px]">arrow_upward</span>
    </button>
</div>
