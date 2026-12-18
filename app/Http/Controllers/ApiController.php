<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ApiController extends Controller
{
    private ?int $mjknUserId = null;

    protected function resolveMjknUserId(): ?int
    {
        if ($this->mjknUserId !== null) {
            return $this->mjknUserId;
        }

        $this->mjknUserId = User::where('name', 'Bridging Antrian BPJS')
            ->orWhere('username', 'antrianbpjs')
            ->value('id');

        return $this->mjknUserId;
    }

    protected function logMjknActivity(string $activity, string $description, ?int $userId = null): void
    {
        $causerId = $userId ?? $this->resolveMjknUserId();
        $logger = activity($activity);

        if ($causerId) {
            $logger->causedBy($causerId);
        } else {
            $logger->causedByAnonymous();
        }

        $logger->log(Str::limit($description, 250));
    }

    public function sendAntrian($data, $message)
    {
        $response = [
            'response' => $data,
            'metadata' => [
                'message' => $message,
                'code' => 201,
            ],
        ];

        return new JsonResponse($response);
        // return response($response)
        //     ->header('Content-Type', 'application/json');
    }

    public function sendResponse($data, int $code = 200)
    {
        $response = [
            'response' => $data,
            'metadata' => [
                'message' => 'Ok',
                'code' => $code,
            ],
        ];

        return json_decode(json_encode($response));
    }

    public function sendError($error, $code = 404)
    {
        $code = $code ?? 404;
        $response = [
            'metadata' => [
                'message' => $error,
                'code' => $code,
            ],
        ];

        return json_decode(json_encode($response));
    }
}
