@props(['disabled' => false])

<select @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-gray-300 bg-white text-gray-900 shadow-sm transition-colors focus:border-blue-500 focus:ring-blue-500 disabled:opacity-60 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:focus:border-blue-500 dark:focus:ring-blue-500 dark:[color-scheme:dark]']) }}>
    {{ $slot }}
</select>
