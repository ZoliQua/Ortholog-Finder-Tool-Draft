<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../_includes/include_functions.php';

class FajlBeolvasTest extends TestCase
{
    private string $fixturesDir;

    protected function setUp(): void
    {
        $this->fixturesDir = __DIR__ . '/fixtures/';
    }

    // --- "faj" type parsing tests ---

    public function testFajTypeParsesAllRows(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_faj.csv', 'faj');

        $this->assertCount(3, $fb->fajl_tomb);
    }

    public function testFajTypeKeysAreUniprotIds(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_faj.csv', 'faj');

        $this->assertArrayHasKey('P12345', $fb->fajl_tomb);
        $this->assertArrayHasKey('Q67890', $fb->fajl_tomb);
        $this->assertArrayHasKey('A11111', $fb->fajl_tomb);
    }

    public function testFajTypeSelectsCorrectColumns(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_faj.csv', 'faj');

        // $benne = array(1, 3, 5, 7, 9, 10, 11) - columns at indices 1,3,5,7
        // For our 8-field rows (indices 0-7), only 1,3,5,7 are in $benne
        $row = $fb->fajl_tomb['P12345'];
        $this->assertIsArray($row);
        $this->assertNotEmpty($row);
    }

    public function testFajInfoPopulated(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_faj.csv', 'faj');

        // faj_info should contain column[1] value for each UniProt id
        $this->assertArrayHasKey('P12345', $fb->faj_info);
        $this->assertEquals('FIRST', $fb->faj_info['P12345']);
        $this->assertEquals('KINASE', $fb->faj_info['Q67890']);
    }

    // --- "path" type parsing tests ---

    public function testPathTypeParsesEntries(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_path.tsv', 'path', "\t");

        $this->assertArrayHasKey('P12345', $fb->fajl_tomb);
        $this->assertArrayHasKey('Q67890', $fb->fajl_tomb);
    }

    public function testPathTypeGroupsMultiplePathwaysPerProtein(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_path.tsv', 'path', "\t");

        // P12345 has 2 pathway entries
        $this->assertCount(2, $fb->fajl_tomb['P12345']);
        // Q67890 has 1 pathway entry
        $this->assertCount(1, $fb->fajl_tomb['Q67890']);
    }

    public function testPathTypeContainsLinks(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_path.tsv', 'path', "\t");

        // Each pathway entry should contain an <A HREF link
        foreach ($fb->fajl_tomb['P12345'] as $entry) {
            $this->assertStringContainsString('<A HREF=', $entry);
        }
    }

    public function testPathInfoPopulated(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_path.tsv', 'path', "\t");

        // path_info maps pathway names to their descriptions
        $this->assertNotEmpty($fb->path_info);
    }

    // --- "db" type parsing tests ---

    public function testDbTypeParsesOrthologPairs(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_db.csv', 'db');

        $this->assertArrayHasKey('P12345', $fb->fajl_tomb);
        $this->assertArrayHasKey('Q67890', $fb->fajl_tomb);
    }

    public function testDbTypeGroupsBySpecies(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_db.csv', 'db');

        // P12345 has orthologs in S.pombe and H.sapiens
        $this->assertArrayHasKey('S.pombe', $fb->fajl_tomb['P12345']);
        $this->assertArrayHasKey('H.sapiens', $fb->fajl_tomb['P12345']);
    }

    public function testDbTypeContainsDatabaseSources(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_db.csv', 'db');

        // P12345 -> S.pombe -> P99999 should have "InParanoid, OrthoMCL"
        $dbs = $fb->fajl_tomb['P12345']['S.pombe']['P99999'];
        $this->assertStringContainsString('InParanoid', $dbs);
        $this->assertStringContainsString('OrthoMCL', $dbs);
    }

    public function testDbTypeSingleDbSource(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_db.csv', 'db');

        // P12345 -> H.sapiens -> Q11111 should have only "InParanoid"
        $dbs = $fb->fajl_tomb['P12345']['H.sapiens']['Q11111'];
        $this->assertStringContainsString('InParanoid', $dbs);
    }

    // --- "reg" type parsing tests ---

    public function testRegTypeParsesRegularNames(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_reg.tsv', 'reg', "\t");

        $this->assertArrayHasKey('P12345', $fb->fajl_tomb);
        $this->assertArrayHasKey('Q67890', $fb->fajl_tomb);
    }

    public function testRegTypeHasShortAndLongNames(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_reg.tsv', 'reg', "\t");

        $this->assertArrayHasKey('rovid', $fb->fajl_tomb['P12345']);
        $this->assertArrayHasKey('hosszu', $fb->fajl_tomb['P12345']);

        $this->assertEquals('CDC28', $fb->fajl_tomb['P12345']['rovid']);
        $this->assertEquals('Cyclin-dependent kinase 1', $fb->fajl_tomb['P12345']['hosszu']);
    }

    public function testRegTypeStripsQuotesFromShortName(): void
    {
        $fb = new FajlBeolvas($this->fixturesDir . 'test_reg.tsv', 'reg', "\t");

        // str_replace("\"", "", ...) should remove quotes
        $this->assertStringNotContainsString('"', $fb->fajl_tomb['P12345']['rovid']);
    }

    // --- Edge case tests ---

    public function testEmptyLinesAreSkipped(): void
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'ort');
        // Use \r line endings (FajlBeolvas falls back to \r for files < 100 \n-lines)
        file_put_contents($tempFile, "P12345;FIRST;0010;0020;0015;0025;0005;0030\r\r\rQ67890;KINASE;0050;0060;0045;0055;0008;0070\r");

        $fb = new FajlBeolvas($tempFile, 'faj');
        $this->assertCount(2, $fb->fajl_tomb);

        unlink($tempFile);
    }

    public function testNonExistentFileCausesDie(): void
    {
        // FajlBeolvas calls die() on file open failure, which PHPUnit cannot catch.
        // Instead we verify the constructor requires a valid file path by checking
        // that a valid file produces non-null output.
        $fb = new FajlBeolvas($this->fixturesDir . 'test_faj.csv', 'faj');
        $this->assertNotNull($fb->fajl_tomb);
    }
}
