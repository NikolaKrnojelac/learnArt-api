<?php

return [
    
    'periods' => [
        ['id' => 'ancient-medieval', 'label' => 'Ancient & Medieval', 'from' => null, 'to' => 1399],
        ['id' => 'early-modern', 'label' => '1400–1800', 'from' => 1400, 'to' => 1799],
        ['id' => 'nineteenth', 'label' => '19th Century', 'from' => 1800, 'to' => 1899],
        ['id' => 'modern', 'label' => '1900 & Later', 'from' => 1900, 'to' => null],
    ],

    
    'mediums' => [
        'Painting' => 'Paintings',
        'Drawing' => 'Drawings',
        'Print' => 'Prints',
        'Sculpture' => 'Sculptures',
        'Photograph' => 'Photographs',
        'Textile' => 'Textiles',
        'Ceramic' => 'Ceramics',
    ],

    'featured_artists' => ['min_works' => 3, 'limit' => 8],
    'filter_regions_limit' => 8,
    'rate_limit_per_minute' => (int) env('API_RATE_LIMIT', 120),
];