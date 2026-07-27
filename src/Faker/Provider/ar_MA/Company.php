<?php

namespace Faker\Provider\ar_MA;

class Company extends \Faker\Provider\Company
{
    protected static $formats = [
        '{{lastName}} {{companySuffix}}',
        '{{companyPrefix}} {{lastName}} {{companySuffix}}',
        '{{companyPrefix}} {{lastName}}',
        '{{companyPrefix}} {{firstNameMale}} {{lastName}}',
    ];

    protected static $catchPhraseWords = [
        ['الخدمات', 'الحلول', 'الأنظمة', 'التقنيات', 'الاستشارات'],
        [
            'الذهبية', 'الذكية', 'المتطورة', 'المتقدمة', 'الدولية', 'المتخصصة',
            'المتكاملة', 'المثالية', 'الإبداعية', 'المغربية', 'الحديثة',
        ],
    ];

    protected static $companyPrefix = [
        'شركة', 'مؤسسة', 'مجموعة', 'مكتب', 'وكالة', 'معمل', 'مصنع', 'تعاونية',
    ];

    protected static $companySuffix = [
        'ش.م.', 'ش.م.م.', 'ذ.م.م.', 'مساهمة', 'وشركاؤه', 'وأولاده', 'للتجارة', 'للخدمات',
    ];

    /**
     * @example 'مؤسسة'
     */
    public function companyPrefix()
    {
        return static::randomElement(static::$companyPrefix);
    }

    /**
     * @example 'الحلول المتطورة'
     */
    public function catchPhrase()
    {
        $result = [];

        foreach (static::$catchPhraseWords as $word) {
            $result[] = static::randomElement($word);
        }

        return implode(' ', $result);
    }
}
