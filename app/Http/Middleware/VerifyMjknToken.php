<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class VerifyMjknToken
{
    /**
     * Validasi header x-token dan x-username sesuai spesifikasi Web Service Antrean RS BPJS.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('x-token');
        $username = $request->header('x-username');

        if (blank($token) || blank($username)) {
            $this->logAuthFailure(
                "Akses ditolak: header x-token atau x-username kosong (Endpoint: {$request->path()})"
            );

            return $this->errorResponse('Unauthorized (Header x-token dan x-username wajib diisi)');
        }

        $accessToken = PersonalAccessToken::findToken($token);

        if (! $accessToken || ! $accessToken->tokenable instanceof User) {
            $this->logAuthFailure(
                "Akses ditolak: x-token tidak valid untuk username: {$username} (Endpoint: {$request->path()})"
            );

            return $this->errorResponse('Unauthorized (Token Tidak Valid)');
        }

        if ($accessToken->expires_at && $accessToken->expires_at->isPast()) {
            $this->logAuthFailure(
                "Akses ditolak: x-token kedaluwarsa untuk username: {$username} (Endpoint: {$request->path()})"
            );

            return $this->errorResponse('Unauthorized (Token Kedaluwarsa)');
        }

        /** @var User $user */
        $user = $accessToken->tokenable;

        if ($user->username !== $username) {
            $this->logAuthFailure(
                "Akses ditolak: x-username ({$username}) tidak sesuai dengan pemilik token (Endpoint: {$request->path()})"
            );

            return $this->errorResponse('Unauthorized (Username dan Token Tidak Sesuai)');
        }

        $accessToken->forceFill(['last_used_at' => now()])->save();
        Auth::setUser($user);

        return $next($request);
    }

    private function logAuthFailure(string $description): void
    {
        $userId = User::where('name', 'Bridging Antrian BPJS')
            ->orWhere('username', 'antrianbpjs')
            ->value('id');

        $logger = activity('MJKN - Auth Token');
        if ($userId) {
            $logger->causedBy($userId);
        } else {
            $logger->causedByAnonymous();
        }
        $logger->log(Str::limit($description, 250));
    }

    private function errorResponse(string $message): Response
    {
        return response()->json([
            'metadata' => [
                'message' => $message,
                'code' => 201,
            ],
        ], 200);
    }
}
