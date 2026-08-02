<?php

return [
    'tarif' => (float) env('ONGKIR_TARIF', 5000),
    'gratis_min_item' => (int) env('ONGKIR_GRATIS_MIN_ITEM', 4),
    'gratis_max_jarak_m' => (int) env('ONGKIR_GRATIS_MAX_JARAK_M', 800),
    'jarak_biaya_per_500m' => (float) env('ONGKIR_JARAK_BIAYA_PER_500M', 3000),
];
