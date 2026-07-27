<?php

declare(strict_types=1);

namespace Abidarm\FakerArMa\Tests;

use Faker\Factory;
use Faker\Generator;
use PHPUnit\Framework\TestCase;

final class ArMaLocaleTest extends TestCase
{
    private Generator $faker;

    protected function setUp(): void
    {
        $this->faker = Factory::create('ar_MA');
    }

    public function testFactoryLoadsArMaProviders(): void
    {
        self::assertInstanceOf(\Faker\Provider\ar_MA\Person::class, $this->findProvider(\Faker\Provider\ar_MA\Person::class));
        self::assertInstanceOf(\Faker\Provider\ar_MA\Address::class, $this->findProvider(\Faker\Provider\ar_MA\Address::class));
        self::assertInstanceOf(\Faker\Provider\ar_MA\PhoneNumber::class, $this->findProvider(\Faker\Provider\ar_MA\PhoneNumber::class));
        self::assertInstanceOf(\Faker\Provider\ar_MA\Company::class, $this->findProvider(\Faker\Provider\ar_MA\Company::class));
        self::assertInstanceOf(\Faker\Provider\ar_MA\Internet::class, $this->findProvider(\Faker\Provider\ar_MA\Internet::class));
        self::assertInstanceOf(\Faker\Provider\ar_MA\Payment::class, $this->findProvider(\Faker\Provider\ar_MA\Payment::class));
        self::assertInstanceOf(\Faker\Provider\ar_MA\Color::class, $this->findProvider(\Faker\Provider\ar_MA\Color::class));
        self::assertInstanceOf(\Faker\Provider\ar_MA\Text::class, $this->findProvider(\Faker\Provider\ar_MA\Text::class));
    }

    public function testPersonFormatters(): void
    {
        self::assertNotSame('', $this->faker->name());
        self::assertNotSame('', $this->faker->firstNameMale());
        self::assertNotSame('', $this->faker->firstNameFemale());
        self::assertNotSame('', $this->faker->lastName());
        self::assertMatchesRegularExpression('/^[A-Z]{1,2}\d{5,7}$/', $this->faker->cin());
        self::assertMatchesRegularExpression('/^[A-Z]{1,2}\d{5,7}$/', $this->faker->nationalIdNumber());
    }

    public function testAddressFormatters(): void
    {
        self::assertNotSame('', $this->faker->city());
        self::assertNotSame('', $this->faker->cityName());
        self::assertNotSame('', $this->faker->streetAddress());
        self::assertNotSame('', $this->faker->address());
        self::assertMatchesRegularExpression('/^\d{5}$/', $this->faker->postcode());
        self::assertStringContainsString('جهة', $this->faker->region());
        self::assertNotSame('', $this->faker->province());
        self::assertNotSame('', $this->faker->subdivision());
        self::assertNotSame('', $this->faker->governorate());
    }

    public function testPhoneNumberFormatters(): void
    {
        $phone = $this->faker->phoneNumber();
        self::assertNotSame('', $phone);

        $mobile = $this->faker->mobileNumber();
        self::assertMatchesRegularExpression('/^(0|\+212|00212)/', preg_replace('/\s+/', '', $mobile) ?? $mobile);
    }

    public function testCompanyInternetPaymentAndColor(): void
    {
        self::assertNotSame('', $this->faker->company());
        self::assertNotSame('', $this->faker->catchPhrase());
        self::assertNotSame('', $this->faker->companyPrefix());

        self::assertNotSame('', $this->faker->userName());
        self::assertNotSame('', $this->faker->domainName());
        self::assertNotSame('', $this->faker->email());

        self::assertStringStartsWith('MA', $this->faker->bankAccountNumber());
        self::assertNotSame('', $this->faker->colorName());
        self::assertNotSame('', $this->faker->safeColorName());
    }

    public function testRealTextReturnsArabic(): void
    {
        $text = $this->faker->realText(120);
        self::assertGreaterThanOrEqual(10, mb_strlen($text));
        self::assertMatchesRegularExpression('/\p{Arabic}/u', $text);
    }

    /**
     * @param class-string $class
     */
    private function findProvider(string $class): ?object
    {
        foreach ($this->faker->getProviders() as $provider) {
            if ($provider instanceof $class) {
                return $provider;
            }
        }

        return null;
    }
}
