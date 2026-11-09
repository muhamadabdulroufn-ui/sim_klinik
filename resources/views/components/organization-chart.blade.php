@props(['nodes', 'nested' => false])

<ul @class([$nested ? 'organization-chart-children' : 'organization-chart-root'])>
    @foreach ($nodes as $node)
        <li>
            <article class="w-56 rounded-xl border border-teal-200 bg-white px-4 py-3 text-center shadow-sm dark:border-teal-900 dark:bg-slate-800">
                <h3 class="font-extrabold leading-snug text-[#0f766e] dark:text-teal-300">{{ $node['role'] }}</h3>
                @if ($node['name'] !== '')
                    <p class="mt-1 whitespace-pre-line text-sm leading-5 text-slate-700 dark:text-slate-200">{{ $node['name'] }}</p>
                @endif
            </article>
            @if ($node['children'] !== [])
                <x-organization-chart :nodes="$node['children']" :nested="true" />
            @endif
        </li>
    @endforeach
</ul>
