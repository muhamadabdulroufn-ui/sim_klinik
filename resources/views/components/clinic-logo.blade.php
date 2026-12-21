@props([
    'iconClass' => 'size-9 text-[#1e7882]',
])

<svg {{ $attributes->merge(['class' => $iconClass]) }} viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    {{-- Medical Cross Outline with gap on right-top for leaf --}}
    <path
        d="M45 14C42.2 14 40 16.2 40 19V40H19C16.2 40 14 42.2 14 45V75C14 77.8 16.2 80 19 80H40V101C40 103.8 42.2 106 45 106H75C77.8 106 80 103.8 80 101V80H101C103.8 80 106 77.8 106 75V54C106 51.2 103.8 49 101 49H97V68H76C73.2 68 71 70.2 71 73V94H49V73C49 70.2 46.8 68 44 68H26V52H44C46.8 52 49 49.8 49 47V26H71V41C74.5 39 78.2 37.5 80 37V19C80 16.2 77.8 14 75 14H45Z"
        fill="currentColor"
    />
    {{-- Leaf Inside Cross --}}
    <path
        d="M57 90C54.5 76 58.5 58 72 47C79.5 41 87.5 38.5 94 38C94.5 49 91 61 81 71C73.5 78.5 64 81.5 59.5 82C59 85 59 87.5 59.5 90.5C58.6 90.5 57.7 90.3 57 90ZM63 75C68 65.5 76 56.5 86 49.5C75 54 66.5 63.5 63 75Z"
        fill="currentColor"
    />
</svg>
