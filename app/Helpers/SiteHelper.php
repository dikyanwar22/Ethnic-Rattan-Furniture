<?php

use Illuminate\Support\Facades\DB;

if (!function_exists('site_settings')) {
    function site_settings(): array
    {
        static $settings = null;

        if ($settings === null) {
            try {
                $settings = DB::table('settings')->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                $settings = [];
            }
        }

        return $settings;
    }
}

if (!function_exists('site_field_defaults')) {
    function site_field_defaults(): array
    {
        static $defaults = null;

        if ($defaults === null) {
            $defaults = [];
            foreach (config('site.groups', []) as $group) {
                foreach (($group['fields'] ?? []) as $key => $field) {
                    $defaults[$key] = $field['default'] ?? '';
                }
            }
        }

        return $defaults;
    }
}

if (!function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        $settings = site_settings();

        if (array_key_exists($key, $settings) && $settings[$key] !== null) {
            return $settings[$key];
        }

        $defaults = site_field_defaults();

        if (array_key_exists($key, $defaults)) {
            return $defaults[$key];
        }

        return $default;
    }
}

if (!function_exists('site_image')) {
    function site_image(string $key, ?string $default = null): string
    {
        $value = setting($key, $default);

        if (!$value) {
            return asset('template/assets/img/hero.jpg');
        }

        if (preg_match('#^https?://#', $value)) {
            return $value;
        }

        return asset($value);
    }
}

if (!function_exists('wa_number')) {
    function wa_number(): string
    {
        $number = preg_replace('/[^0-9]/', '', (string) setting('contact_whatsapp', '6289514760700'));

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        return $number;
    }
}

if (!function_exists('wa_link')) {
    function wa_link(?string $message = null): string
    {
        $message = $message ?: (string) setting('wa_default_text', 'Halo Ethnic Rattan Furniture, saya ingin bertanya tentang produk rotan.');

        return 'https://wa.me/' . wa_number() . '?text=' . rawurlencode($message);
    }
}

if (!function_exists('maps_url')) {
    function maps_url(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode((string) setting('maps_query'));
    }
}
