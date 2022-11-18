<?php
declare(strict_types=1);


namespace Tillo\ReportingApiClient\Tests\Helpers;


trait ProvidesEnums
{
    /**
     * @return array [
     *      ['value', 'label'],
     *  ]
     */
    public function enumValueLabelProvider(): array
    {
        $combined = [];
        $labels = array_values($this->enumLabelProvider());
        foreach (array_values($this->enumValueProvider()) as $key => $params) {
            $combined[] = [$params[0], $labels[$key][0]];
        }
        return $combined;
    }

    abstract public function enumValueProvider(): array;

    public function enumLabelProvider(): array
    {
        return $this->enumValueProvider();
    }

    public function enumValuesProvider(): array
    {
        $expected = [];
        foreach ($this->enumValueProvider() as $dataSet) {
            $expected[] = $dataSet[0];
        }
        return [
            [$expected]
        ];
    }

    public function enumLabelsProvider(): array
    {
        $expected = [];
        foreach ($this->enumLabelProvider() as $dataSet) {
            $expected[] = $dataSet[0];
        }
        return [
            [$expected]
        ];
    }

}