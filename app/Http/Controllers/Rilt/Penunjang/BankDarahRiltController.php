<?php

declare(strict_types=1);

namespace App\Http\Controllers\Rilt\Penunjang;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class BankDarahRiltController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('penunjang/BankDarahIndex');
    }
}
