<?php

return [
    'asap' => [
        'warning_adc' => (float) env('SENSOR_ASAP_WARNING_ADC', 800),
        'danger_adc' => (float) env('SENSOR_ASAP_DANGER_ADC', 1500),
    ],
    'vibration' => [
        'warning_sr' => (float) env('SENSOR_VIBRATION_WARNING_SR', 1.5),
        'danger_sr' => (float) env('SENSOR_VIBRATION_DANGER_SR', 3),
    ],
    'notification_cooldown_minutes' => (int) env('NOTIFICATION_COOLDOWN_MINUTES', 15),
];
