<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'specialty', 'city', 'clinic']);

        return view('doctors.index', [
            'doctors' => Doctor::with(['clinic', 'specialty', 'schedules'])->filter($filters)->latest('id')->get(),
            'specialties' => Specialty::all(),
            'cities' => ClinicController::CITIES,
            'filters' => $filters,
            'hasFilters' => collect($filters)->filter()->isNotEmpty(),
        ]);
    }

    public function create()
    {
        return view('doctors.create', [
            'clinics' => Clinic::orderBy('name')->get(),
            'specialties' => Specialty::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'specialty_id' => ['required', 'exists:specialties,id'],
            'clinic_id' => ['required', 'exists:clinics,id'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'fee' => ['required', 'integer', 'min:0'],
            'bio' => ['required', 'string', 'max:500'],
            'avatar' => ['nullable', 'url', 'max:255'],
        ]);
        $data['avatar'] = $data['avatar'] ?? '';
        $data['available'] = $request->boolean('available');

        $doctor = Doctor::create($data);

        return redirect()->route('doctors.show', $doctor)->with('status', 'Doctor added successfully.');
    }

    public function show(Doctor $doctor)
    {
        return view('doctors.show', ['doctor' => $doctor->load(['clinic', 'specialty', 'schedules'])]);
    }

    // Member C: إذا الـ ID مش موجود، Route Model Binding بيرجّع 404 تلقائياً
    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', [
            'doctor' => $doctor,
            'clinics' => Clinic::orderBy('name')->get(),
            'specialties' => Specialty::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'specialty_id' => ['required', 'exists:specialties,id'],
            'clinic_id' => ['required', 'exists:clinics,id'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'fee' => ['required', 'integer', 'min:0', 'max:500'],
            'bio' => ['required', 'string', 'max:500'],
            'avatar' => ['nullable', 'url', 'max:255'],
        ]);
        $data['avatar'] = $data['avatar'] ?? '';
        $data['available'] = $request->boolean('available');

        $doctor->update($data);

        return redirect()->route('doctors.show', $doctor)->with('status', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()->route('doctors.index')->with('status', 'Doctor deleted successfully.');
    }
}
