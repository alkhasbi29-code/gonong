<?php

namespace App\Services;

class SensorAssessmentService
{
    public function assess(float $nilaiGasAdc, float $nilaiGetaranSr): array
    {
        $gasWaspada = (float) config('sensor.asap.warning_adc', 800);
        $gasBahaya = (float) config('sensor.asap.danger_adc', 1500);
        $getaranWaspada = (float) config('sensor.vibration.warning_sr', 1.5);
        $getaranBahaya = (float) config('sensor.vibration.danger_sr', 3);

        $statusAsap = 'Aman';
        if ($nilaiGasAdc >= $gasBahaya) {
            $statusAsap = 'Bahaya';
        } elseif ($nilaiGasAdc >= $gasWaspada) {
            $statusAsap = 'Waspada';
        }

        $nilaiGetaranSr = abs($nilaiGetaranSr);
        $getaranBerbahaya = $nilaiGetaranSr >= $getaranBahaya;
        $getaranWaspada = $nilaiGetaranSr >= $getaranWaspada;

        $statusGetaran = $getaranBerbahaya ? 'Bahaya' : ($getaranWaspada ? 'Waspada' : 'Normal');

        $jenisBahaya = [];
        if ($statusAsap === 'Bahaya') {
            $jenisBahaya[] = 'Asap';
        }
        if ($statusGetaran === 'Bahaya') {
            $jenisBahaya[] = 'Getaran';
        }

        $levelTertinggi = in_array('Bahaya', [$statusAsap, $statusGetaran], true)
            ? 'Bahaya'
            : (in_array('Waspada', [$statusAsap, $statusGetaran], true) ? 'Waspada' : 'Aman');

        return [
            'status_asap' => $statusAsap,
            'status_getaran' => $statusGetaran,
            'level' => $levelTertinggi,
            'bahaya' => $levelTertinggi === 'Bahaya',
            'jenis' => $jenisBahaya,
            'jenis_text' => implode(' & ', $jenisBahaya),
        ];
    }
}
