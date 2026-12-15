#!/usr/bin/env python3
"""
Design audit for the generated demo.

Three checks, no WordPress and no browser:

1. Contrast. Every palette must hold at least
     7.0  body text on background and on surface
     5.0  soft text on background
     4.5  muted text on background and on surface
     4.5  button text on the accent
     3.0  accent (eyebrow, links) on background
2. Theme isolation. No rule that targets `.b4u-site` may read the plugin
   chrome or host theme tokens (`--d-*`, `--glass`, `--bg`, `--accent`,
   `--radius-lg`, …). The demo must be a stranger's website, so the only
   colour it may use is its own `--p-*` / `--s-*` set.
3. Hidden guard. Any shell element that ships with `hidden` in the markup
   and gets a `display:` rule in the stylesheet needs a `[hidden]` guard,
   because an author `display` beats the browser's own `[hidden]` rule.
   This is exactly the bug that shipped in an earlier release: the thanks card had
   `display: flex` and no guard, so it covered the preview from the start.

Usage:  python3 tools/check-design.py [path/to/demo-next.css]
Exit code 0 = clean, 1 = something to fix.
"""

import re
import sys
import pathlib

THRESHOLDS = (
    ('text', 'bg', 7.0),
    ('text', 'surface', 7.0),
    ('soft', 'bg', 5.0),
    ('muted', 'bg', 4.5),
    ('muted', 'surface', 4.5),
    ('on-accent', 'accent', 4.5),
    ('accent', 'bg', 3.0),
)

REQUIRED = (
    '--p-bg', '--p-surface', '--p-surface-2', '--p-card', '--p-line',
    '--p-text', '--p-soft', '--p-muted', '--p-accent', '--p-accent-text',
    '--p-on-accent', '--p-tint', '--p-tint-strong', '--p-shadow',
)

LEAK = re.compile(
    r'var\(--(?:d-[a-z0-9-]+|glass|bg|surface|surface-2|card-bg|line|text|text-soft'
    r'|muted|accent|accent-text|on-accent|radius[a-z-]*|font[a-z-]*|shadow-card'
    r'|glow|ease|track)\b'
)


def luminance(hex_colour):
    value = hex_colour.lstrip('#')
    if len(value) == 3:
        value = ''.join(ch * 2 for ch in value)
    channels = [int(value[i:i + 2], 16) / 255 for i in (0, 2, 4)]

    def linear(c):
        return c / 12.92 if c <= 0.03928 else ((c + 0.055) / 1.055) ** 2.4

    r, g, b = (linear(c) for c in channels)
    return 0.2126 * r + 0.7152 * g + 0.0722 * b


def contrast(a, b):
    la, lb = luminance(a), luminance(b)
    high, low = max(la, lb), min(la, lb)
    return (high + 0.05) / (low + 0.05)


def main():
    root = pathlib.Path(__file__).resolve().parent.parent
    css_path = pathlib.Path(sys.argv[1]) if len(sys.argv) > 1 else root / 'assets' / 'demo-next.css'
    css = css_path.read_text(encoding='utf-8')

    failures = []

    palettes = re.findall(r'\.b4u-site\[data-palette="([a-z_]+)"\]\s*\{([^}]*)\}', css)
    for palette, body in palettes:
        tokens = dict(re.findall(r'(--p-[a-z0-9-]+):\s*([^;]+);', body))
        missing = [token for token in REQUIRED if token not in tokens]
        if missing:
            failures.append('%s: missing %s' % (palette, ', '.join(missing)))
            continue
        for foreground, background, need in THRESHOLDS:
            value = contrast(tokens['--p-' + foreground], tokens['--p-' + background])
            if value < need:
                failures.append(
                    '%s: %s on %s is %.2f:1, needs %.1f:1'
                    % (palette, foreground, background, value, need)
                )

    leaks = []
    for selector, body in re.findall(r'([^{}]+)\{([^{}]*)\}', css):
        if '.b4u-site' not in selector or '[data-palette' in selector:
            continue
        for match in LEAK.finditer(body):
            leaks.append('%s -> %s' % (' '.join(selector.split())[:60], match.group(0)))

    # 3. hidden guard
    shell = (root / 'build4u-demo-next.php').read_text(encoding='utf-8')
    hidden_classes = set()
    for tag in re.findall(r'<[a-z][^>]*\shidden(?=[\s>=/])[^>]*>', shell, re.I):
        for cls in re.findall(r'class="([^"]+)"', tag):
            hidden_classes.update(cls.split())
    display_classes = set()
    for selector, body in re.findall(r'([^{}]+)\{([^{}]*)\}', css):
        if not re.search(r'display:\s*(?!none)[a-z-]+', body):
            continue
        for cls in re.findall(r'\.(b4u-demo[a-z0-9-]*)', selector):
            display_classes.add(cls)
    guarded = re.findall(r'([^{}]*\[hidden\][^{}]*)\{([^{}]*)\}', css)
    guarded = [sel for sel, body in guarded if re.search(r'display:\s*none', body)]
    guard_covers = lambda cls: any(
        ('.' + cls + '[hidden]') in sel or (' .b4u-demo [hidden]' in sel) or ('.b4u-demo [hidden]' in sel)
        for sel in guarded
    )
    unguarded = sorted(cls for cls in (hidden_classes & display_classes) if not guard_covers(cls))
    for cls in unguarded:
        failures.append('hidden: %s ships hidden but a display rule wins — add a [hidden] guard' % cls)

    headings = re.findall(r'\.b4u-site\[data-heading="([a-z]+)"\]', css)
    heroes = sorted(set(re.findall(r'\.b4u-site-hero\[data-hero="(\d)"\]', css)))
    if heroes and '1' not in heroes:
        # hero 1 is the default arrangement and carries no attribute rule
        heroes = ['1'] + heroes

    print('palettes:            %d' % len(palettes))
    print('heading treatments:  %d (%s)' % (len(headings), ', '.join(headings) or 'none'))
    print('hero variants:       %d (%s)' % (len(heroes), ', '.join(heroes) or 'none'))
    contrast_failures = [f for f in failures if not f.startswith('hidden: ') and 'missing' not in f]
    print('contrast failures:   %d' % len(contrast_failures))
    print('theme token leaks:   %d' % len(leaks))
    print('hidden guard:        %d guarded, %d unguarded' % (len(hidden_classes & display_classes) - len(unguarded), len(unguarded)))

    for failure in failures:
        print('  FAIL  ' + failure)
    for leak in leaks:
        print('  LEAK  ' + leak)

    if failures or leaks:
        print('\nFAILED')
        return 1

    print('\nOK — every palette is readable and the demo never borrows the theme.')
    return 0


if __name__ == '__main__':
    sys.exit(main())
