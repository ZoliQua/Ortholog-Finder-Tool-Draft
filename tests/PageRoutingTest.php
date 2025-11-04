<?php

use PHPUnit\Framework\TestCase;

class PageRoutingTest extends TestCase
{
    /**
     * Tests the page routing logic from main.php without including the full file
     * (which would trigger MySQL connections and output HTML).
     */
    private function resolvePageNumber(?array $post, ?string $getMit): int
    {
        // Replicate the logic from main.php lines 20-29
        $_POST = $post ?? [];
        $_GET = [];
        if ($getMit !== null) {
            $_GET['mit'] = $getMit;
        }

        if ((!isset($_POST) && !isset($_GET["mit"])) || (isset($_GET["mit"]) && $_GET["mit"] == "query")) {
            return 1;
        } elseif (isset($_POST["kuld"])) {
            return 2;
        } else {
            if (!isset($_GET["mit"])) return 1;
            elseif ($_GET["mit"] == "stat") return 3;
            elseif ($_GET["mit"] == "data") return 4;
            elseif ($_GET["mit"] == "source") return 5;
            elseif ($_GET["mit"] == "about") return 6;
            else return 1;
        }
    }

    public function testQueryPageIsDefault(): void
    {
        $this->assertEquals(1, $this->resolvePageNumber(null, null));
    }

    public function testExplicitQueryPage(): void
    {
        $this->assertEquals(1, $this->resolvePageNumber(null, 'query'));
    }

    public function testPostSubmitGoesToAnalysis(): void
    {
        $this->assertEquals(2, $this->resolvePageNumber(['kuld' => true], null));
    }

    public function testStatPage(): void
    {
        $this->assertEquals(3, $this->resolvePageNumber(null, 'stat'));
    }

    public function testDataPage(): void
    {
        $this->assertEquals(4, $this->resolvePageNumber(null, 'data'));
    }

    public function testSourcePage(): void
    {
        $this->assertEquals(5, $this->resolvePageNumber(null, 'source'));
    }

    public function testAboutPage(): void
    {
        $this->assertEquals(6, $this->resolvePageNumber(null, 'about'));
    }

    public function testUnknownPageDefaultsToQuery(): void
    {
        $this->assertEquals(1, $this->resolvePageNumber(null, 'nonexistent'));
    }

    public function testPageArrayMapping(): void
    {
        $this_page_array = [];
        $this_page_array[1] = ["QUERY", "include_1_form.php"];
        $this_page_array[2] = ["QUERY for Ortholog Project", "include_2_analysis.php"];
        $this_page_array[3] = ["Statistics", "include_3_stat.php"];
        $this_page_array[4] = ["Data Methods", "include_4_data.php"];
        $this_page_array[5] = ["References", "include_5_source.php"];
        $this_page_array[6] = ["About us", "include_6_about.php"];
        $this_page_array[7] = ["Interactions", "include_7_ints.php"];

        // Verify all include files exist
        $incDir = __DIR__ . '/../_includes/';
        foreach ($this_page_array as $page) {
            $this->assertFileExists($incDir . $page[1], "Missing include file: {$page[1]}");
        }
    }
}
