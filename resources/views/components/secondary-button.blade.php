<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-beige-200 rounded-xl font-semibold text-sm text-charcoal-900 shadow-sm hover:bg-cream-100 focus:outline-none focus:ring-2 focus:ring-gold-500 focus:ring-offset-2 disabled:opacity-30 transition active:scale-[0.98]']) }}>
    {{ $slot }}
</button>
