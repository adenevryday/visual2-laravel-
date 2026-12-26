<?php
namespace Tests\Unit;
use App\Services\GradeCalculator;
use PHPUnit\Framework\TestCase;
class GradeCalculatorTest extends TestCase {
    public function test_weight_and_boundary(): void {
        $c = new GradeCalculator;
        $r = $c->calculate(80,70,90);
        $this->assertSame(81.0,$r['final_score']);
        $this->assertSame('B',$r['letter']);
        $this->assertSame('A',$c->calculate(85,85,85)['letter']);
        $this->assertSame('E',$c->calculate(0,0,0)['letter']);
    }
}