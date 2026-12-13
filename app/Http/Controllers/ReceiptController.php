<?php

namespace App\Http\Controllers;

use App\Models\Ballot;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReceiptController extends Controller
{
    /**
     * Public ballot-receipt check. It confirms a ballot was counted in a given election
     * but deliberately does NOT reveal the choice (receipt-freeness: a receipt must not
     * be usable as proof of how someone voted, which would enable vote-buying).
     */
    public function show(Request $request): Response
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $ballot = $code !== '' ? Ballot::with('election:id,title')->where('receipt_code', $code)->first() : null;

        return Inertia::render('Receipt', [
            'code' => $code,
            'result' => $code === '' ? null : ($ballot
                ? ['counted' => true, 'election' => $ballot->election->title, 'cast_on' => $ballot->cast_on->toDateString()]
                : ['counted' => false]),
        ]);
    }
}
