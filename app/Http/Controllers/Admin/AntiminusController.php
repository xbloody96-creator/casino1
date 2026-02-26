<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Profit;
use Illuminate\Http\Request;

class AntiminusController extends Controller
{
    public function index()
    {
        $profit = Profit::find(1);
        return view('admin.antiminus', compact('profit'));
    }

    public function save(Request $request)
    {
        $profit = Profit::find(1);
        
        $profit->update([
            'bank_dice' => $request->bank_dice ?? 0,
            'bank_mines' => $request->bank_mines ?? 0,
            'bank_bubbles' => $request->bank_bubbles ?? 0,
            'bank_wheel' => $request->bank_wheel ?? 0,
            'comission' => $request->comission ?? 0,
        ]);

        return redirect()->back()->with('success', 'Настройки антиминуса сохранены!');
    }
}
