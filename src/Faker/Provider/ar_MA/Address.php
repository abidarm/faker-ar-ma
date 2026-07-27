<?php

namespace Faker\Provider\ar_MA;

class Address extends \Faker\Provider\Address
{
    protected static $streetPrefix = ['شارع', 'زنقة', 'طريق', 'ساحة', 'جادة', 'درب'];

    /**
     * @see https://ar.wikipedia.org/wiki/%D9%82%D8%A7%D8%A6%D9%85%D8%A9_%D9%85%D8%AF%D9%86_%D8%A7%D9%84%D9%85%D8%BA%D8%B1%D8%A8
     */
    protected static $cityName = [
        'الدار البيضاء', 'الرباط', 'فاس', 'مراكش', 'طنجة', 'مكناس', 'أغادير', 'وجدة',
        'القنيطرة', 'تطوان', 'سلا', 'آسفي', 'المحمدية', 'خريبكة', 'الجديدة', 'بني ملال',
        'الناظور', 'تازة', 'سطات', 'العرائش', 'القصر الكبير', 'خنيفرة', 'بركان', 'تارودانت',
        'ورزازات', 'الرشيدية', 'فكيك', 'الصويرة', 'أسفي', 'شفشاون', 'الحسيمة', 'إفران',
        'أزرو', 'ميدلت', 'تنغير', 'كلميم', 'طاطا', 'زاكورة', 'الداخلة', 'العيون',
        'سمارة', 'بوجدور', 'تيزنيت', 'سيدي قاسم', 'سيدي سليمان', 'وزان', 'تاونات',
        'جرسيف', 'تاوريرت', 'جرادة', 'الفقيه بن صالح', 'قلعة السراغنة', 'اليوسفية',
        'ابن جرير', 'برشيد', 'تمارة', 'سلا الجديدة', 'عين حرودة', 'سيدي يحيى الغرب',
    ];

    /**
     * The 12 Moroccan regions (الجهات).
     *
     * @see https://ar.wikipedia.org/wiki/%D8%AC%D9%87%D8%A7%D8%AA_%D8%A7%D9%84%D9%85%D8%BA%D8%B1%D8%A8
     */
    protected static $regions = [
        'جهة طنجة تطوان الحسيمة',
        'جهة الشرق',
        'جهة فاس مكناس',
        'جهة الرباط سلا القنيطرة',
        'جهة بني ملال خنيفرة',
        'جهة الدار البيضاء سطات',
        'جهة مراكش آسفي',
        'جهة درعة تافيلالت',
        'جهة سوس ماسة',
        'جهة كلميم واد نون',
        'جهة العيون الساقية الحمراء',
        'جهة الداخلة وادي الذهب',
    ];

    /**
     * Moroccan prefectures and provinces (عمالات وأقاليم).
     */
    protected static $provinces = [
        'عمالة الدار البيضاء', 'عمالة الرباط', 'عمالة سلا', 'عمالة فاس', 'عمالة مراكش',
        'عمالة طنجة أصيلة', 'عمالة مكناس', 'عمالة أكادير إدا وتنان', 'عمالة وجدة أنكاد',
        'إقليم القنيطرة', 'إقليم تطوان', 'إقليم الجديدة', 'إقليم آسفي', 'إقليم خريبكة',
        'إقليم بني ملال', 'إقليم الناظور', 'إقليم تازة', 'إقليم سطات', 'إقليم العرائش',
        'إقليم بركان', 'إقليم تارودانت', 'إقليم ورزازات', 'إقليم الرشيدية', 'إقليم الصويرة',
        'إقليم شفشاون', 'إقليم الحسيمة', 'إقليم إفران', 'إقليم ميدلت', 'إقليم تنغير',
        'إقليم كلميم', 'إقليم طاطا', 'إقليم زاكورة', 'إقليم العيون', 'إقليم وادي الذهب',
        'إقليم تيزنيت', 'إقليم الخميسات', 'إقليم تاونات', 'إقليم جرسيف', 'إقليم تاوريرت',
        'إقليم الفقيه بن صالح', 'إقليم قلعة السراغنة', 'إقليم برشيد', 'عمالة تمارة الصخيرات',
    ];

    protected static $buildingNumber = ['%###', '%##', '%#'];

    /**
     * Moroccan postal codes are 5 digits.
     */
    protected static $postcode = ['#####'];

    /**
     * @see http://www.nationsonline.org/oneworld/countrynames_arabic.htm
     */
    protected static $country = [
        'المغرب', 'الجزائر', 'تونس', 'ليبيا', 'مصر', 'موريتانيا', 'السنغال', 'مالي',
        'النيجر', 'تشاد', 'السودان', 'المملكة العربية السعودية', 'الإمارات العربية المتحدة',
        'قطر', 'الكويت', 'البحرين', 'عمان', 'اليمن', 'العراق', 'سوريا', 'لبنان', 'الأردن',
        'فلسطين', 'تركيا', 'إيران', 'فرنسا', 'إسبانيا', 'البرتغال', 'إيطاليا', 'ألمانيا',
        'بلجيكا', 'هولندا', 'المملكة المتحدة', 'الولايات المتحدة', 'كندا', 'البرازيل',
        'الأرجنتين', 'المكسيك', 'الصين', 'اليابان', 'الهند', 'باكستان', 'إندونيسيا',
        'ماليزيا', 'روسيا', 'أوكرانيا', 'بولندا', 'السويد', 'النرويج', 'سويسرا', 'النمسا',
        'اليونان', 'رومانيا', 'جنوب أفريقيا', 'نيجيريا', 'غانا', 'كوت ديفوار', 'الكاميرون',
    ];

    protected static $cityFormats = [
        '{{cityName}}',
    ];

    protected static $streetNameFormats = [
        '{{streetPrefix}} {{firstName}} {{lastName}}',
        '{{streetPrefix}} {{lastName}}',
    ];

    protected static $streetAddressFormats = [
        '{{buildingNumber}} {{streetName}}',
        '{{buildingNumber}} {{streetName}} {{secondaryAddress}}',
    ];

    protected static $addressFormats = [
        "{{streetAddress}}\n{{postcode}} {{city}}",
        "{{streetAddress}}\n{{city}}\n{{region}}",
    ];

    protected static $secondaryAddressFormats = ['شقة رقم ##', 'الطابق #', 'عمارة رقم ##', 'رقم المنزل ##'];

    /**
     * @example 'الدار البيضاء'
     */
    public static function cityName()
    {
        return static::randomElement(static::$cityName);
    }

    /**
     * @example 'شارع'
     */
    public static function streetPrefix()
    {
        return static::randomElement(static::$streetPrefix);
    }

    /**
     * @example 'شقة رقم 12'
     */
    public static function secondaryAddress()
    {
        return static::numerify(static::randomElement(static::$secondaryAddressFormats));
    }

    /**
     * @example 'جهة الدار البيضاء سطات'
     */
    public static function region()
    {
        return static::randomElement(static::$regions);
    }

    /**
     * Alias used by some Arabic locales.
     *
     * @example 'جهة الدار البيضاء سطات'
     */
    public static function subdivision()
    {
        return static::region();
    }

    /**
     * @example 'عمالة الدار البيضاء'
     */
    public static function province()
    {
        return static::randomElement(static::$provinces);
    }

    /**
     * Alias used by some Arabic locales.
     *
     * @example 'عمالة الدار البيضاء'
     */
    public static function governorate()
    {
        return static::province();
    }
}
