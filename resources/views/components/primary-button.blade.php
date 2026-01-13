<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => '
        inline-flex items-center px-4 py-2 
        bg-gradient-to-r from-pink-500 to-rose-500 
        hover:from-pink-600 hover:to-rose-600
        border border-transparent rounded-lg 
        font-semibold text-xs text-white uppercase 
        tracking-widest focus:outline-none 
        focus:ring-2 focus:ring-pink-400 
        focus:ring-offset-2 transition'
]) }}>
    {{ $slot }}
</button>
