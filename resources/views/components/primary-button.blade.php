<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-aksen border border-transparent rounded-md font-semibold text-sm text-black hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-aksen focus:ring-offset-2 focus:ring-offset-latar transition']) }}>
    {{ $slot }}
</button>
