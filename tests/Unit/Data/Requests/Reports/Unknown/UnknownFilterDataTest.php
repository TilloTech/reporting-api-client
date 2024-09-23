<?php
declare(strict_types=1);

namespace Unit\Data\Requests\Reports\Unknown;

use DateTime;
use Orchestra\Testbench\TestCase;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Tillo\ReportingApiClient\Data\Requests\Reports\Unknown\UnknownFilterData;
use Tillo\ReportingApiClient\Tests\Helpers\ConfiguresData;

class UnknownFilterDataTest extends TestCase
{
    use ConfiguresData;

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $this->configureData($app);
    }

    /** @test */
    public function it_creates_dto_properties_from_payload(): void
    {
        // Arrange
        $payload = [
            'unknown_property' => 'unknown-value',
            'unknown_property2' => 2,
        ];

        // Act
        $filterData = UnknownFilterData::from($payload);

        // Assert
        $this->assertEquals($filterData->unknown_property, 'unknown-value');
        $this->assertEquals($filterData->unknown_property2, 2);

        $this->assertEquals($payload, $filterData->toArray());
    }

    /** @test */
    public function it_builds_array_from_payload_properties(): void
    {
        // Arrange
        $payload = [
            'unknown_property' => 'unknown-value',
            'unknown_property2' => 2,
        ];

        // Act
        $filterData = UnknownFilterData::from($payload);

        // Assert
        $this->assertEquals($filterData->toArray(), $payload);
    }

    /** @test */
    public function it_returns_start_and_end_datetime_properties_as_date_time_object(): void
    {
        // Arrange
        $payload = [
            'string_property' => 'unknown-value',
            'start_datetime' => '2024-09-01 00:00:00.000000',
            'end_datetime' => '2024-09-10 00:00:00.999999',
        ];

        // Act
        $filterData = UnknownFilterData::from($payload);
        $toArrayData = $filterData->toArray();
        $allData = $filterData->all();

        // Assert
        $this->assertInstanceOf(DateTime::class, $filterData->start_datetime);
        $this->assertInstanceOf(DateTime::class, $filterData->end_datetime);
        $this->assertIsString($filterData->string_property);
    }

    /** @test */
    public function it_returns_start_and_end_datetime_properties_as_date_time_object_when_calling_to_array_method(): void
    {
        // Arrange
        $payload = [
            'start_datetime' => '2024-09-01 00:00:00.000000',
            'end_datetime' => '2024-09-10 00:00:00.999999',
        ];
        $filterData = UnknownFilterData::from($payload);

        // Act
        $toArrayData = $filterData->toArray();

        // Assert
        $this->assertInstanceOf(DateTime::class, $toArrayData['start_datetime']);
        $this->assertInstanceOf(DateTime::class, $toArrayData['end_datetime']);
    }

    /** @test */
    public function it_returns_start_and_end_datetime_properties_as_date_time_object_when_calling_all_method(): void
    {
        // Arrange
        $payload = [
            'start_datetime' => '2024-09-01 00:00:00.000000',
            'end_datetime' => '2024-09-10 00:00:00.999999',
        ];
        $filterData = UnknownFilterData::from($payload);

        // Act
        $allData = $filterData->all();

        // Assert
        $this->assertInstanceOf(DateTime::class, $allData['start_datetime']);
        $this->assertInstanceOf(DateTime::class, $allData['end_datetime']);
    }
}