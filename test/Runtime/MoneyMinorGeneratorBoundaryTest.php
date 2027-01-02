<?php

declare(strict_types=1);

namespace RevKeen\Test\Runtime;

use PHPUnit\Framework\TestCase;
use RevKeen\Model\CreateTerminalPaymentRequest;
use RevKeen\Model\Pagination;
use RevKeen\ObjectSerializer;
use RevKeen\Runtime\MoneyMinor;

final class MoneyMinorGeneratorBoundaryTest extends TestCase
{
    /** @dataProvider rawMoneyValues */
    public function testModelConstructorRejectsRawMoneyValues(mixed $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new CreateTerminalPaymentRequest(['amount_minor' => $value]);
    }

    /** @dataProvider rawMoneyValues */
    public function testModelSetterRejectsRawMoneyValues(mixed $value): void
    {
        $model = new CreateTerminalPaymentRequest();

        $this->expectException(\InvalidArgumentException::class);
        $model->setAmountMinor($value);
    }

    /** @dataProvider rawMoneyValues */
    public function testArrayAccessRejectsRawMoneyValues(mixed $value): void
    {
        $model = new CreateTerminalPaymentRequest();

        $this->expectException(\InvalidArgumentException::class);
        $model['amount_minor'] = $value;
    }

    /** @dataProvider rawMoneyValues */
    public function testSerializerRejectsRawMoneyValues(mixed $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ObjectSerializer::sanitizeForSerialization($value, MoneyMinor::class, 'int64');
    }

    public function testMoneySerializesAsAnIntegerAndDeserializesAsMoneyMinor(): void
    {
        $model = new CreateTerminalPaymentRequest([
            'amount_minor' => new MoneyMinor(2500),
        ]);

        self::assertSame('MoneyMinor', CreateTerminalPaymentRequest::openAPITypes()['amount_minor']);
        $wireName = CreateTerminalPaymentRequest::attributeMap()['amount_minor'];
        self::assertSame(2500, ObjectSerializer::sanitizeForSerialization($model)->{$wireName});

        $deserialized = ObjectSerializer::deserialize(
            (object) [$wireName => 2500],
            CreateTerminalPaymentRequest::class
        );
        self::assertInstanceOf(MoneyMinor::class, $deserialized->getAmountMinor());
        self::assertSame(2500, $deserialized->getAmountMinor()->value());
    }

    public function testMoneyValidationUsesTheWrappedInteger(): void
    {
        $model = new CreateTerminalPaymentRequest();

        $this->expectException(\InvalidArgumentException::class);
        $model->setAmountMinor(new MoneyMinor(0));
    }

    public function testOrdinaryIntegersRemainIntegers(): void
    {
        self::assertSame('int', Pagination::openAPITypes()['total']);
    }

    public function testMoneyQueryParametersSerializeAsIntegerValues(): void
    {
        // No public operation carries a minor-unit money query parameter since
        // customers_preferred_rails_get became x-internal (#5702), so this asserts against
        // ObjectSerializer, where the rule is enforced. scripts/generate-sdks.sh keeps the
        // equivalent TypeScript contract honest with a synthetic fixture operation instead.
        self::assertSame(
            ['amount' => 0],
            ObjectSerializer::toQueryValue(new MoneyMinor(0), 'amount', MoneyMinor::class)
        );
        self::assertSame(
            ['amount_minor' => 2500],
            ObjectSerializer::toQueryValue(new MoneyMinor(2500), 'amount_minor', MoneyMinor::class)
        );
    }

    /** @dataProvider rawMoneyValues */
    public function testMoneyQueryParametersRejectRawValues(mixed $value): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ObjectSerializer::toQueryValue($value, 'amount_minor', MoneyMinor::class);
    }

    /** @return iterable<string, array{mixed}> */
    public function rawMoneyValues(): iterable
    {
        yield 'integer bypass' => [2500];
        yield 'fractional float bypass' => [25.5];
        yield 'whole-looking float bypass' => [2500.0];
    }
}
