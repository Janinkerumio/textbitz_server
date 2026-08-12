<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blast;
use App\Models\Recipients;

class BlastController extends Controller
{
    public function pushToClient(Request $request, Blast $blast)
    {
        abort_unless($blast->user->id === $request->user()->id, 403);

        return response()->json(['status' => $blast->status]);
    }
}
