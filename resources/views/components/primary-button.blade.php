<button {{ $attributes->merge(['type' => 'submit', 'class' => 'qs-shine inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-gold-500 hover:bg-gold-400 border border-gold-600/30 rounded-xl font-bold text-sm text-charcoal-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-gold-500 focus:ring-offset-2 transition active:scale-[0.98]']) }}>
    {{ $slot }}
</button>
