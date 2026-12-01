<?php

namespace Tests\Unit;

use App\Services\SensorAssessmentService;
use Tests\TestCase;

class SensorAssessmentServiceTest extends TestCase
{
    public function test_assessment_returns_three_levels(): void
    {
        $service = new SensorAssessmentService;

        $aman = $service->assess(799, 1.49);
        $waspada = $service->assess(800, 0);
        $bahaya = $service->assess(1500, 0);

        $this->assertSame('Aman', $aman['level']);
        $this->assertSame('Waspada', $waspada['level']);
        $this->assertSame('Bahaya', $bahaya['level']);
    }

    public function test_warning_and_danger_boundaries_follow_the_sensor_table(): void
    {
        $service = new SensorAssessmentService;

        $atGasUpperWarning = $service->assess(1499, 0);
        $atVibrationWarning = $service->assess(0, 1.5);
        $atVibrationDanger = $service->assess(0, 3);
        $atGasDanger = $service->assess(1500, 0.2);

        $this->assertSame('Waspada', $atGasUpperWarning['level']);
        $this->assertSame('Waspada', $atVibrationWarning['level']);
        $this->assertSame('Bahaya', $atVibrationDanger['level']);
        $this->assertSame('Bahaya', $atGasDanger['level']);
    }
}
