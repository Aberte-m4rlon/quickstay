@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-beige-200 bg-white text-sm text-charcoal-900 placeholder:text-taupe-400 focus:border-gold-500 focus:ring-gold-500 shadow-sm transition']) }}>
