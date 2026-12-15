<?php

if (! function_exists('format_rupiah')) {
    /**
     * Format angka menjadi format mata uang Rupiah Indonesia.
     *
     * @param float|int|string|null $amount
     */
    function format_rupiah($amount): string
    {
        $numeric = (int) round((float) ($amount ?? 0));

        return 'Rp ' . number_format($numeric, 0, ',', '.');
    }
}

if (! function_exists('discount_percent')) {
    /**
     * Hitung persentase diskon dari harga normal ke harga promo.
     *
     * @param float|int|string|null $originalPrice
     * @param float|int|string|null $price
     */
    function discount_percent($originalPrice, $price): int
    {
        $orig = (float) ($originalPrice ?? 0);
        $curr = (float) ($price ?? 0);

        if ($orig <= 0 || $curr <= 0 || $orig <= $curr) {
            return 0;
        }

        return (int) round((($orig - $curr) / $orig) * 100);
    }
}
