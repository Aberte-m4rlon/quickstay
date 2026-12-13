<dialog id="imagePreviewModal" class="qs-dialog qs-dialog-lg" closedby="any" aria-labelledby="imagePreviewModalTitle">
    <div class="p-4 sm:p-5 space-y-3 bg-white">
        <div class="flex items-center justify-between gap-3">
            <h2 id="imagePreviewModalTitle" data-dialog-title-target class="text-base sm:text-lg font-bold text-charcoal-900 truncate">
                Property Gallery View
            </h2>
            <button type="button" data-close-dialog aria-label="Close photo preview" class="w-9 h-9 rounded-full bg-cream-100 hover:bg-cream-200 text-charcoal-800 border border-beige-200 flex items-center justify-center shrink-0 transition">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>
        <div class="rounded-2xl overflow-hidden bg-cream-100 border border-beige-200 max-h-[72vh] flex items-center justify-center">
            <img data-dialog-image-target src="/images/hero-luxury-stay.png" alt="Property photo enlarged view" class="w-full h-full max-h-[70vh] object-contain">
        </div>
    </div>
</dialog>
