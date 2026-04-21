@props(['active', 'href'])

<a href="{{ $href }}"
    class="flex items-center px-4 py-3 text-sm font-medium transition-all duration-200 rounded-xl {{ $active ? 'sidebar-active shadow-sm' : 'text-gray-500 hover:bg-blue-50 hover:text-blue-600' }}">
    {{ $slot }}
</a>