<?php

namespace Faker\Provider\ar_MA;

class PhoneNumber extends \Faker\Provider\PhoneNumber
{
    /**
     * Moroccan phone number formats (country code +212).
     *
     * Mobile prefixes commonly start with 6 or 7.
     * Landline prefixes commonly start with 5.
     */
    protected static $formats = [
        '05########',
        '06########',
        '07########',
        '05 ## ## ## ##',
        '06 ## ## ## ##',
        '07 ## ## ## ##',
        '+2125########',
        '+2126########',
        '+2127########',
        '+212 5 ## ## ## ##',
        '+212 6 ## ## ## ##',
        '+212 7 ## ## ## ##',
        '002125########',
        '002126########',
        '002127########',
        '00212 5 ## ## ## ##',
        '00212 6 ## ## ## ##',
        '00212 7 ## ## ## ##',
    ];

    protected static $mobileFormats = [
        '06########',
        '07########',
        '06 ## ## ## ##',
        '07 ## ## ## ##',
        '+2126########',
        '+2127########',
        '+212 6 ## ## ## ##',
        '+212 7 ## ## ## ##',
        '002126########',
        '002127########',
    ];

    protected static $e164Formats = [
        '+2125########',
        '+2126########',
        '+2127########',
    ];

    /**
     * @example '0612345678'
     */
    public function mobileNumber()
    {
        return static::numerify(static::randomElement(static::$mobileFormats));
    }
}
