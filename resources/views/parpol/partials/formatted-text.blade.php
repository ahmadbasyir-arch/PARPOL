@php
    $rawLines = preg_split('/\r\n|\r|\n/', trim((string) ($text ?? '')));
    $blocks = [];
    $lineCount = count($rawLines);

    for ($i = 0; $i < $lineCount; $i++) {
        $line = trim($rawLines[$i]);
        if ($line === '') {
            continue;
        }

        // Baris diawali angka: "1. ...", "2. ...", dst.
        if (preg_match('/^(\d+)\.\s*(.+)$/u', $line, $m)) {
            $num = (int) $m[1];
            $itemText = trim($m[2]);
            $subLines = [];

            // Jika judul poin berakhir ":" dan baris berikutnya teks lanjutan biasa (contoh PKN)
            if (str_ends_with($itemText, ':')) {
                $nextIdx = $i + 1;
                while ($nextIdx < $lineCount && trim($rawLines[$nextIdx]) === '') {
                    $nextIdx++;
                }
                if ($nextIdx < $lineCount) {
                    $nextLine = trim($rawLines[$nextIdx]);
                    if (!preg_match('/^(?:\d+\.|•|\*|-)\s*/u', $nextLine)) {
                        $subLines[] = $nextLine;
                        $i = $nextIdx;
                    }
                }
            }

            $item = [
                'num' => $num,
                'text' => $itemText,
                'subLines' => $subLines,
            ];

            $lastIndex = count($blocks) - 1;
            if ($lastIndex >= 0 && $blocks[$lastIndex]['type'] === 'ol') {
                $blocks[$lastIndex]['items'][] = $item;
            } else {
                $blocks[] = [
                    'type' => 'ol',
                    'items' => [$item],
                ];
            }
            continue;
        }

        // Baris bullet: "• ..." atau "- ..."
        if (preg_match('/^(?:•|\*|-)\s+(.+)$/u', $line, $m)) {
            $bulletText = trim($m[1]);

            // Jika sub-judul seperti "• Pasal 7 (Tujuan Umum):"
            if (str_ends_with($bulletText, ':') && mb_strlen($bulletText) <= 80) {
                $blocks[] = [
                    'type' => 'subheading',
                    'text' => $bulletText,
                    'bullet' => true,
                ];
            } else {
                $lastIndex = count($blocks) - 1;
                if ($lastIndex >= 0 && $blocks[$lastIndex]['type'] === 'ul') {
                    $blocks[$lastIndex]['items'][] = $bulletText;
                } else {
                    $blocks[] = [
                        'type' => 'ul',
                        'items' => [$bulletText],
                    ];
                }
            }
            continue;
        }

        // Paragraf biasa atau sub-judul tanpa bullet
        $blocks[] = [
            'type' => 'paragraph',
            'text' => $line,
            'isLeadHeading' => str_ends_with($line, ':') && mb_strlen($line) <= 75,
        ];
    }
@endphp

<div class="vm-formatted-content">
    @foreach ($blocks as $block)
        @if ($block['type'] === 'ol')
            <ol class="vm-list vm-ol">
                @foreach ($block['items'] as $item)
                    <li class="vm-list-item">
                        <span class="vm-marker vm-marker-num">{{ $item['num'] }}.</span>
                        <div class="vm-item-text">
                            @if (!empty($item['subLines']))
                                <strong class="d-block text-dark mb-1">{{ $item['text'] }}</strong>
                                @foreach ($item['subLines'] as $sub)
                                    <span class="d-block">{{ $sub }}</span>
                                @endforeach
                            @else
                                {{ $item['text'] }}
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @elseif ($block['type'] === 'ul')
            <ul class="vm-list vm-ul">
                @foreach ($block['items'] as $bulletText)
                    <li class="vm-list-item">
                        <span class="vm-marker vm-marker-bullet" aria-hidden="true">&bull;</span>
                        <div class="vm-item-text">{{ $bulletText }}</div>
                    </li>
                @endforeach
            </ul>
        @elseif ($block['type'] === 'subheading')
            <div class="vm-subheading">
                @if (!empty($block['bullet']))
                    <span class="vm-subheading-dot" aria-hidden="true">&bull;</span>
                @endif
                <span>{{ $block['text'] }}</span>
            </div>
        @else
            <p class="{{ !empty($block['isLeadHeading']) ? 'vm-lead-heading' : 'vm-paragraph' }}">{{ $block['text'] }}</p>
        @endif
    @endforeach
</div>
