<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/** The only class that talks to the public API. */
final class NagerClient
{
    private const BASE_URL = 'https://date.nager.at/api/v3/PublicHolidays';

    public function fetchHolidays(int $year, string $country): array
    {
        $curl = curl_init(sprintf('%s/%d/%s', self::BASE_URL, $year, rawurlencode($country)));
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
        ]);

        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

        if ($body === false || $status !== 200) {
            error_log("Nager.Date request failed with status $status: " . curl_error($curl));
            throw new RuntimeException('The holiday service is not available.');
        }

        $data = json_decode($body, true);

        if (!is_array($data)) {
            throw new RuntimeException('The holiday service sent an invalid answer.');
        }

        return $data;
    }
}
