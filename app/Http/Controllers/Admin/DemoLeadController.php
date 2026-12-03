<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RemembersListFilters;
use App\Http\Controllers\Controller;
use App\Models\DemoLead;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DemoLeadController extends Controller
{
    use RemembersListFilters;

    /** Filtros del listado que se recuerdan entre visitas. */
    private const FILTER_KEYS = ['status', 'search', 'sort', 'direction'];

    /**
     * Mostrar lista de leads
     */
    public function index(Request $request)
    {
        $filters = $this->rememberedFilters($request, 'demo_leads', self::FILTER_KEYS, [
            'sort' => 'created_at',
            'direction' => 'desc',
        ]);

        $query = DemoLead::query();

        // Filtro por estado
        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        // Búsqueda
        if ($filters['search']) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('instrument', 'like', "%{$search}%")
                    ->orWhere('child_name', 'like', "%{$search}%");
            });
        }

        // Ordenamiento
        $sortField = $filters['sort'];
        $sortDirection = $filters['direction'];
        $query->orderBy($sortField, $sortDirection);

        $leads = $query->paginate(15)->withQueryString();

        // Estadísticas
        $stats = [
            'total' => DemoLead::count(),
            'pending' => DemoLead::pending()->count(),
            'contacted' => DemoLead::contacted()->count(),
            'converted' => DemoLead::converted()->count(),
            'rejected' => DemoLead::rejected()->count(),
        ];

        return Inertia::render('Admin/DemoLeads/Index', [
            'leads' => $leads,
            'stats' => $stats,
            'filters' => $filters,
        ]);
    }

    /**
     * Mostrar detalle de un lead
     */
    public function show(DemoLead $lead)
    {
        return Inertia::render('Admin/DemoLeads/Show', [
            'lead' => $lead,
        ]);
    }

    /**
     * Actualizar estado de un lead
     */
    public function updateStatus(Request $request, DemoLead $lead)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,contacted,converted,rejected',
        ]);

        $oldStatus = $lead->status;
        $lead->update(['status' => $validated['status']]);

        flash_success('Estado actualizado exitosamente de "'.$lead->getStatusLabelAttribute().'" a "'.$lead->fresh()->status_label.'"');

        return redirect()->back();
    }

    /**
     * Actualizar notas de un lead
     */
    public function updateNotes(Request $request, DemoLead $lead)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:5000',
        ], [
            'notes.max' => 'Las notas no pueden exceder 5000 caracteres',
        ]);

        $lead->update(['notes' => $validated['notes']]);

        flash_success('Notas actualizadas exitosamente');

        return redirect()->back();
    }

    /**
     * Actualizar la edad del estudiante (el niño/a si la clase es para un hijo/a)
     */
    public function updateAge(Request $request, DemoLead $lead)
    {
        $validated = $request->validate([
            'student_age' => ['nullable', 'integer', 'between:3,99'],
        ], [
            'student_age.integer' => 'La edad debe ser un número entero',
            'student_age.between' => 'La edad debe estar entre 3 y 99 años',
        ]);

        $lead->update(['student_age' => $validated['student_age'] ?? null]);

        flash_success('Edad actualizada exitosamente');

        return redirect()->back();
    }

    /**
     * Eliminar un lead
     */
    public function destroy(DemoLead $lead)
    {
        $leadName = $lead->name;
        $lead->delete();

        flash_success('Lead "'.$leadName.'" eliminado exitosamente');

        return redirect()->route('admin.demo-leads.index');
    }
}
