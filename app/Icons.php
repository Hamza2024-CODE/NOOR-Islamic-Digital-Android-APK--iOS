<?php
declare(strict_types=1);

namespace Noor;

class Icons
{
    public static function svg(string $name, string $cls = 'w-5 h-5'): string
    {
        $attrs = 'class="' . htmlspecialchars($cls) . ' shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"';

        return match ($name) {
            'home' => "<svg {$attrs}><path d=\"M3 10.5L12 3l9 7.5\"/><path d=\"M5 9.5V19a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V9.5\"/><path d=\"M10 21v-5a2 2 0 0 1 4 0v5\"/></svg>",
            'mushaf' => "<svg {$attrs}><path d=\"M2 6.5C5 5 8.5 5.5 12 7.5C15.5 5.5 19 5 22 6.5V18.5C19 17 15.5 17.5 12 19.5C8.5 17.5 5 17 2 18.5V6.5Z\"/><path d=\"M12 7.5V19.5\"/><path d=\"M5.5 10h3\"/><path d=\"M15.5 10h3\"/></svg>",
            'quran' => "<svg {$attrs}><path d=\"M4 19.5A2.5 2.5 0 0 1 6.5 17H20\"/><path d=\"M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z\"/><path d=\"M12 7a2.5 2.5 0 1 0 2 4 2 2 0 1 1-2-4Z\"/></svg>",
            'prayer' => "<svg {$attrs}><path d=\"M12 3c-2.5 2.5-4 4.8-4 7h8c0-2.2-1.5-4.5-4-7Z\"/><path d=\"M6 10v10h12V10\"/><path d=\"M3 20h18\"/><path d=\"M10 20v-4a2 2 0 0 1 4 0v4\"/><path d=\"M12 2v1\"/></svg>",
            'azkar' => "<svg {$attrs}><path d=\"M14.5 4.5a6.5 6.5 0 1 0 5 10.5 5.5 5.5 0 1 1-5-10.5Z\"/><path d=\"M17.5 5.5v2M16.5 6.5h2\"/></svg>",
            'seerah' => "<svg {$attrs}><path d=\"M12 2l2.2 4.5L19 7.3l-3.5 3.4.8 4.8L12 13.2 7.7 15.5l.8-4.8L5 7.3l4.8-.8L12 2Z\"/><path d=\"M4 20h16\"/></svg>",
            'library' => "<svg {$attrs}><path d=\"M4 4h4v16H4z\"/><path d=\"M10 4h4v16h-4z\"/><path d=\"M16 5l4 1-2.5 14-4-1z\"/></svg>",
            'audio' => "<svg {$attrs}><path d=\"M3 14v-2a9 9 0 0 1 18 0v2\"/><rect x=\"3\" y=\"13\" width=\"4\" height=\"6\" rx=\"1.5\"/><rect x=\"17\" y=\"13\" width=\"4\" height=\"6\" rx=\"1.5\"/></svg>",
            'settings' => "<svg {$attrs}><circle cx=\"12\" cy=\"12\" r=\"3\"/><path d=\"M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z\"/></svg>",
            'more' => "<svg {$attrs}><circle cx=\"12\" cy=\"12\" r=\"9\"/><circle cx=\"8.5\" cy=\"12\" r=\"0.7\" fill=\"currentColor\"/><circle cx=\"12\" cy=\"12\" r=\"0.7\" fill=\"currentColor\"/><circle cx=\"15.5\" cy=\"12\" r=\"0.7\" fill=\"currentColor\"/></svg>",
            default => "<svg {$attrs}><circle cx=\"12\" cy=\"12\" r=\"9\"/></svg>",
        };
    }
}
