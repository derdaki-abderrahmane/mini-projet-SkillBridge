<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExchangeRequest;

class ExchangeController extends Controller
{
    public function index()
    {
        $requests = ExchangeRequest::with('requester', 'receiver', 'offeredSkill', 'wantedSkill')->latest()->paginate(15);

        return view('admin.exchanges', compact('requests'));
    }

    public function destroy(ExchangeRequest $exchange)
    {
        $exchange->delete();

        return back()->with('success', 'Demande supprimée.');
    }
}
