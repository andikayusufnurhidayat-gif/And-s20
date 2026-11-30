@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-latar border-garis text-gray-100 placeholder-gray-500 focus:border-aksen focus:ring-aksen rounded-lg']) }}>
