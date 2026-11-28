<?php
use PHPUnit\Framework\TestCase;
use App\Stagiairs;

class StagiairsTest extends TestCase {
    public function testAddStagiaire() {
        $stg = new Stagiairs();
        $stg->addStagiaire("Azzeddine");

        $this->assertEquals(1, $stg->countStagiaires());
        $this->assertContains("Azzeddine", $stg->getStagiaires());
    }
}