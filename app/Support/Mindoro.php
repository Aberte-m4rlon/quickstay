<?php

namespace App\Support;

class Mindoro
{
    public static function provinces(): array
    {
        return config('mindoro.provinces', []);
    }

    public static function provinceNames(): array
    {
        return array_keys(self::provinces());
    }

    /**
     * Flat map of Municipality => ['province' => ..., 'lat' => ..., 'lng' => ..., 'type' => ..., 'barangays' => [...]]
     */
    public static function municipalities(?string $province = null): array
    {
        $out = [];
        foreach (self::provinces() as $provName => $provData) {
            if ($province && strcasecmp($province, $provName) !== 0) {
                continue;
            }
            foreach ($provData['municipalities'] ?? [] as $muni => $info) {
                $out[$muni] = array_merge($info, ['province' => $provName]);
            }
        }

        return $out;
    }

    public static function findMunicipality(?string $name): ?array
    {
        if (!$name) {
            return null;
        }
        foreach (self::municipalities() as $muni => $info) {
            if (strcasecmp($muni, trim($name)) === 0) {
                return array_merge($info, ['name' => $muni]);
            }
        }
        return null;
    }

    public static function barangaysFor(?string $municipality): array
    {
        $found = self::findMunicipality($municipality);
        return $found['barangays'] ?? [];
    }

    public static function provinceForMunicipality(?string $municipality): string
    {
        $found = self::findMunicipality($municipality);
        return $found['province'] ?? 'Oriental Mindoro';
    }

    public static function amenitiesCatalog(): array
    {
        return config('mindoro.amenities_catalog', []);
    }

    public static function roomTypes(): array
    {
        return config('mindoro.room_types', []);
    }

    public static function genderPolicies(): array
    {
        return config('mindoro.gender_policies', []);
    }
}
