<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-danger-600 hover:bg-danger-700 border border-transparent rounded-xl font-semibold text-sm text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-danger-600 focus:ring-offset-2 transition active:scale-[0.98]']) }}>
    {{ $slot }}
</button>
