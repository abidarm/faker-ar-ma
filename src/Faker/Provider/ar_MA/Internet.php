<?php

namespace Faker\Provider\ar_MA;

class Internet extends \Faker\Provider\Internet
{
    protected static $userNameFormats = [
        '{{lastNameAscii}}.{{firstNameAscii}}',
        '{{firstNameAscii}}.{{lastNameAscii}}',
        '{{firstNameAscii}}##',
        '?{{lastNameAscii}}',
    ];

    protected static $safeEmailTld = [
        'com', 'ma', 'net', 'org',
    ];

    protected static $freeEmailDomain = [
        'gmail.com', 'hotmail.com', 'outlook.com', 'yahoo.com', 'menara.ma', 'iam.ma',
    ];

    protected static $tld = [
        'ma', 'com', 'net', 'org', 'info', 'biz',
    ];

    protected static $lastNameAscii = [
        'alami', 'alaoui', 'idrissi', 'fassi', 'tazi', 'benjelloun', 'bennani',
        'cherkaoui', 'amrani', 'ouazzani', 'kadiri', 'kettani', 'sebti', 'sqalli',
        'tahiri', 'elmi', 'ghazawi', 'filali', 'mansouri', 'yahyaoui', 'ziani',
        'soussi', 'rifai', 'hamdaoui', 'bouzidi', 'wadghiri',
    ];

    protected static $firstNameAscii = [
        'ahmed', 'mohamed', 'youssef', 'omar', 'hassan', 'karim', 'rachid', 'said',
        'amine', 'adil', 'hamza', 'mehdi', 'anass', 'younes', 'bilal', 'imad',
        'fatima', 'sara', 'salma', 'maryam', 'nadia', 'hanae', 'imane', 'khadija',
        'aicha', 'zineb', 'souad', 'latifa', 'nawal', 'asmae',
    ];

    public static function lastNameAscii()
    {
        return static::randomElement(static::$lastNameAscii);
    }

    public static function firstNameAscii()
    {
        return static::randomElement(static::$firstNameAscii);
    }

    /**
     * @example 'ahmed.alami'
     */
    public function userName()
    {
        $format = static::randomElement(static::$userNameFormats);

        return static::bothify($this->generator->parse($format));
    }

    /**
     * @example 'alami.ma'
     */
    public function domainName()
    {
        return static::randomElement(static::$lastNameAscii) . '.' . $this->tld();
    }
}
