<?php

namespace App\Http\Controllers;

use App\Models\Tpu;
use Illuminate\Http\Request;

class TpuController extends Controller
{
    public function index()
    {
        $tpus = Tpu::all();
        return view('tpu.index', compact('tpus'));
    }

    public function show($id)
    {
        $tpu = Tpu::findOrFail($id);
        return view('tpu.show', compact('tpu'));
    }
}