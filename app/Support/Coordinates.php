<?php

namespace App\Support;

class Coordinates
{
    /**
     * Normalize "lat, lng" into a single "lat,lng" string.
     *
     * @param mixed $value
     * @return string|null
     */
    public static function normalize($value)
    {
        if (is_array($value)) {
            $latitude = isset($value['latitude']) ? $value['latitude'] : (isset($value[0]) ? $value[0] : null);
            $longitude = isset($value['longitude']) ? $value['longitude'] : (isset($value[1]) ? $value[1] : null);
        } else {
            $parts = preg_split('/\s*[,;]\s*/', trim((string) $value));
            if (!is_array($parts) || count($parts) !== 2) {
                return null;
            }
            $latitude = $parts[0];
            $longitude = $parts[1];
        }

        if (!is_numeric($latitude) || !is_numeric($longitude)) {
            return null;
        }

        $latitude = (float) $latitude;
        $longitude = (float) $longitude;

        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            return null;
        }

        return round($latitude, 6).','.round($longitude, 6);
    }
}
