<?php

use PHPUnit\Framework\TestCase;

class IncludeValuesTest extends TestCase
{
    private array $felold;
    private array $duplicates;
    private array $unip1ints;
    private array $unip2ints;

    protected function setUp(): void
    {
        // include_values.php sets global variables, so we need to capture them
        include __DIR__ . '/../_includes/include_values.php';

        $this->felold = $felold;
        $this->duplicates = $duplicates;
        $this->unip1ints = $unip1ints;
        $this->unip2ints = $unip2ints;
    }

    public function testFeloldHasExpectedKeys(): void
    {
        $expectedKeys = ['num', 'pathname', 'pathtype', 'pathnum', 'name', 'uni', 'ens', 'inh1', 'non1', 'inh2', 'non2', 'isi', 'kegg', 'reac', 'slk'];

        foreach ($expectedKeys as $key) {
            $this->assertArrayHasKey($key, $this->felold, "Missing key: $key");
        }
    }

    public function testFeloldValuesContainHtml(): void
    {
        foreach ($this->felold as $key => $value) {
            $this->assertStringContainsString('<div', $value, "Key '$key' should contain HTML div");
        }
    }

    public function testDuplicatesAreUniprotIds(): void
    {
        $this->assertCount(3, $this->duplicates);

        foreach ($this->duplicates as $id) {
            // UniProt IDs are 6 or 10 alphanumeric characters
            $this->assertMatchesRegularExpression('/^[A-Z0-9]{6,10}$/', $id);
        }
    }

    public function testUnip1IntsStructure(): void
    {
        $this->assertArrayHasKey('all', $this->unip1ints);
        $this->assertArrayHasKey('inh', $this->unip1ints);
        $this->assertArrayHasKey('non', $this->unip1ints);

        // all should be >= inh and >= non
        $this->assertGreaterThanOrEqual($this->unip1ints['inh'], $this->unip1ints['all']);
        $this->assertGreaterThanOrEqual($this->unip1ints['non'], $this->unip1ints['all']);
    }

    public function testUnip2IntsStructure(): void
    {
        $this->assertArrayHasKey('all', $this->unip2ints);
        $this->assertArrayHasKey('inh', $this->unip2ints);
        $this->assertArrayHasKey('non', $this->unip2ints);
    }

    public function testUnipIntsArePositiveIntegers(): void
    {
        foreach ([$this->unip1ints, $this->unip2ints] as $ints) {
            foreach ($ints as $key => $value) {
                $this->assertIsInt($value);
                $this->assertGreaterThan(0, $value);
            }
        }
    }
}
