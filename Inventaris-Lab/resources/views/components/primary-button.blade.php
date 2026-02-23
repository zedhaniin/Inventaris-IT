<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-lany-blue to-lany-blue-accent border border-transparent rounded-lg font-semibold text-sm text-white tracking-wide hover:shadow-lg hover:shadow-lany-blue/25 focus:outline-none focus:ring-2 focus:ring-lany-blue focus:ring-offset-2 focus:ring-offset-lany-black active:from-lany-blue active:to-lany-blue transition-all ease-in-out duration-200']) }}>
    {{ $slot }}
</button>
