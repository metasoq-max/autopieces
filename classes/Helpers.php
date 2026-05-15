<?php
class Helpers {
    public static function slugify(string $text): string {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $text = preg_replace('/[^a-zA-Z0-9\s-]/', '', $text);
        $text = preg_replace('/\s+/', '-', strtolower(trim($text)));
        return trim($text, '-');
    }
    public static function currency(float $amount): string {
        return number_format($amount, 2, ',', ' ') . ' €';
    }
}
