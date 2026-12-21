<?php

return [
    'tesseract_binary' => env('EBMD_TESSERACT_BINARY', 'tesseract'),
    'pdftoppm_binary' => env('EBMD_PDFTOPPM_BINARY', 'pdftoppm'),
    'language' => env('EBMD_TESSERACT_LANGUAGE', 'ind+eng'),
    'dpi' => env('EBMD_OCR_DPI', 300),
    'max_pages' => env('EBMD_OCR_MAX_PAGES', 10),
    'timeout' => env('EBMD_OCR_TIMEOUT', 120),
];
