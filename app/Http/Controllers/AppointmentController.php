<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Professional; // <-- Importamos o modelo de profissionais
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AppointmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Se for admin, puxa TODOS os agendamentos do sistema com os dados do cliente e do serviço
        if ($user->is_admin) {
            $appointments = Appointment::with(['service', 'user', 'professional'])->latest()->get();
        } else {
            // Se for cliente comum, puxa apenas os dele
            $appointments = Appointment::where('user_id', $user->id)
                ->with(['service', 'professional'])
                ->latest()
                ->get();
        }

        $services = Service::where('is_active', true)->get();

        // Puxa os profissionais ativos para listar no formulário
        $professionals = Professional::where('is_active', true)->get();

        return Inertia::render('Appointments/Index', [
            'appointments' => $appointments,
            'services' => $services,
            'professionals' => $professionals,
            'isAdmin' => (bool) $user->is_admin // Passa o status para o Vue saber o que renderizar
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'professional_id' => 'required|exists:professionals,id', // <-- Validação do profissional
            'date_time' => 'required|date|after:now',
            'notes' => 'nullable|string|max:500',
        ]);

        Appointment::create([
            'user_id' => Auth::id(),
            'service_id' => $validated['service_id'],
            'professional_id' => $validated['professional_id'],
            'date_time' => $validated['date_time'],
            'notes' => $validated['notes'],
            'status' => 'pending',
        ]);

        return redirect()->route('appointments.index');
    }

    // --- NOVO MÉTODO DA SPRINT 4: Alterar Status (Admin Only) ---
    public function updateStatus(Request $request, Appointment $appointment)
    {
        // Segurança extra: impede que clientes comuns tentem burlar a requisição
        if (!Auth::user()->is_admin) {
            abort(403, 'Acesso negado.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled'
        ]);

        $appointment->update(['status' => $validated['status']]);

        return redirect()->route('appointments.index');
    }
}
