<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceController extends Controller
{
    // Exibe a página com a lista de serviços
    public function index()
    {
        $services = Service::latest()->get();
        return Inertia::render('Services/Index', [
            'services' => $services
        ]);
    }

    // Salva um novo serviço no banco
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
        ]);

        Service::create($validated);

        return redirect()->route('services.index');
    }
}
