<?php
namespace App\Services;
class GradeCalculator {
    public function calculate(float $a, float $m, float $f): array {
        $score = round($a * 0.30 + $m * 0.30 + $f * 0.40, 2);
        [$letter,$point] = match (true) {
            $score >= 85 => ['A',4],
            $score >= 70 => ['B',3],
            $score >= 55 => ['C',2],
            $score >= 40 => ['D',1],
            default => ['E',0],
        };
        return ['final_score'=>$score,'letter'=>$letter,'point'=>$point];
    }
}