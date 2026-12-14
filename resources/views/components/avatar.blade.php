@collapsewhitespace
    <span {{
        $attributes->class([
            'avatar',
            $type,
            'border' => $showBorder
        ])->merge([
            'title' => $user->name,
            'data-user-id' => $user->id,
            'data-avatar-file' => $user->avatar_file,
            'data-avatar-custom' => (int) $user->avatar_custom
        ])
    }}>
        @if ($link)
            <a href="{{ act('user', 'view', $user->id) }}">
        @endif
        @if ($type != 'text' && $showImage)
            <img src="{{ $user->getAvatarUrl($type) }}" alt="{{ $user->name }}"/>
        @endif
        @if ($showName)
            <span class="name">{{ $user->name }}</span>
        @endif
        @if ($link)
            </a>
        @endif
        @if ($type == 'full' && $showTitle && $user->title_custom)
            <span class="title">{{ $user->title_text }}</span>
        @endif
    </span>
@endcollapsewhitespace
