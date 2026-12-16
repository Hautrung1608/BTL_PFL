@php([$text, $color] = $borrowing->statusBadge())
<span class="badge text-bg-{{ $color }}">{{ $text }}</span>
