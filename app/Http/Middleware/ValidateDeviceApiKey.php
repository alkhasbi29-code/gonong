<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ValidateDeviceApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $payload = $request->all();
        $deviceId = $payload['id_perangkat']
            ?? $payload['device_id']
            ?? $payload['idDevice']
            ?? $request->route('id_perangkat')
            ?? null;
        $token = $request->header('X-Device-Token');

        if (! is_string($deviceId) || $deviceId === '' || ! is_string($token) || $token === '') {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'X-Device-Token dan id_perangkat wajib dikirim.',
            ], 401);
        }

        $device = DB::table('perangkat_iot')->where('id_perangkat', $deviceId)->first();
        if (! $device || ! $device->api_token_hash) {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Perangkat atau kredensial tidak valid.',
            ], 401);
        }

        $incomingHash = hash('sha256', $token);
        if (! hash_equals((string) $device->api_token_hash, $incomingHash)) {
            return response()->json([
                'status' => 'gagal',
                'pesan' => 'Perangkat atau kredensial tidak valid.',
            ], 401);
        }

        return $next($request);
    }
}
