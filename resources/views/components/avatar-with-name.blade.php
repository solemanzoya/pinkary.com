@props(['user'])

<a
    href="{{ route('profile.show', ['username' => $user->username]) }}"
    class="group flex items-center gap-3"
    style="display: flex; text-decoration: none;"
    wire:navigate
>
    <figure class="{{ $user->is_company_verified ? 'rounded-md' : 'rounded-full' }} h-10 w-10 shrink-0 bg-slate-100 transition-opacity group-hover:opacity-90 dark:bg-slate-800" style="width: 2.5rem; height: 2.5rem;">
        <img
            src="{{ $user->avatar_url }}"
            alt="{{ $user->username }}"
            class="{{ $user->is_company_verified ? 'rounded-md' : 'rounded-full' }} h-10 w-10"
            style="width: 2.5rem; height: 2.5rem; border-radius: {{ $user->is_company_verified ? '0.375rem' : '9999px' }};"
        />
    </figure>

    @php
        $colorMap = [
            'blue-500' => '#3b82f6',
            'purple-600' => '#9333ea',
            'teal-700' => '#0f766e',
            'red-500' => '#ef4444',
            'orange-600' => '#ea580c',
            'purple-500' => '#a855f7',
            'pink-500' => '#ec4899',
            'indigo-500' => '#6366f1',
            'lime-700' => '#4d7c0f',
            'yellow-600' => '#ca8a04',
            'blue-600' => '#2563eb',
        ];
        $hexColor = $colorMap[$user->right_color] ?? '#ec4899';
    @endphp

    <div class="min-w-0 flex-wrap text-sm" style="display: flex; align-items: center; gap: 0.25rem 0.5rem;">
        <div style="display: flex; align-items: center; gap: 0.25rem;">
        <p class="truncate font-medium text-slate-950 dark:text-white" style="margin: 0;">
            {{ $user->name }}
        </p>

        @if ($user->is_verified && $user->is_company_verified)
            <x-icons.verified-company
                :color="$user->right_color"
                class="h-3.5 w-3.5"
                style="width: 0.875rem; height: 0.875rem; color: {{ $hexColor }}; fill: {{ $hexColor }}; flex-shrink: 0;"
            />
        @elseif ($user->is_verified)
            <x-icons.verified
                :color="$user->right_color"
                class="h-3.5 w-3.5"
                style="width: 0.875rem; height: 0.875rem; color: {{ $hexColor }}; fill: {{ $hexColor }}; flex-shrink: 0;"
            />
        @endif
        </div>

        <p class="truncate text-slate-500 transition-colors group-hover:text-slate-600 dark:text-slate-400 dark:group-hover:text-slate-300" style="margin: 0;">
            {{ '@'.$user->username }}
        </p>
    </div>
</a>
