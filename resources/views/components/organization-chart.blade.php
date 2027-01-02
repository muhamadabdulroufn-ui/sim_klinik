@props(['nodes', 'nested' => false])

<ul @class([$nested ? 'organization-chart-children' : 'organization-chart-root'])>
    @foreach ($nodes as $node)
        <li>
            <article @class(['organization-node', 'organization-node--root' => ! $nested])>
                @if (! empty($node['photo']))
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($node['photo']) }}"
                        alt="Foto {{ $node['name'] ?: $node['role'] }}"
                        class="organization-node__photo"
                        loading="lazy"
                        decoding="async"
                    >
                @else
                    <span class="organization-node__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($node['name'] ?: $node['role'], 0, 1)) }}</span>
                @endif
                <div class="organization-node__content">
                    <p class="organization-node__role">{{ $node['role'] }}</p>
                    @if ($node['name'] !== '')
                        <h3 class="organization-node__name">{{ $node['name'] }}</h3>
                    @endif
                </div>
            </article>
            @if ($node['children'] !== [])
                <x-organization-chart :nodes="$node['children']" :nested="true" />
            @endif
        </li>
    @endforeach
</ul>
