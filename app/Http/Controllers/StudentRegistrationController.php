<?php

namespace App\Http\Controllers;

use App\Models\StudentRegistration;
use Illuminate\Http\Request;

class StudentRegistrationController extends Controller
{
    public function index()
    {
        $registrations = StudentRegistration::paginate(10);
        return view('registrations.index', compact('registrations'));
    }

    public function create()
    {
        return view('registrations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'gender' => 'required|in:male,female',
            'email' => 'required|email|unique:student_registrations',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'parent_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'grade_apply' => 'required|string',
            'additional_info' => 'nullable|string',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_akta' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('file_ijazah')) {
            $path = $request->file('file_ijazah')->store('registrations/ijazah', 'public');
            $validated['file_ijazah'] = $path;
        }

        if ($request->hasFile('file_akta')) {
            $path = $request->file('file_akta')->store('registrations/akta', 'public');
            $validated['file_akta'] = $path;
        }

        if ($request->hasFile('file_photo')) {
            $path = $request->file('file_photo')->store('registrations/photo', 'public');
            $validated['file_photo'] = $path;
        }

        StudentRegistration::create($validated);

        return redirect()->route('home')->with('success', 'Pendaftaran berhasil dikirim. Kami akan segera menghubungi Anda.');
    }

    public function show(StudentRegistration $registration)
    {
        return view('registrations.show', compact('registration'));
    }

    public function approve(StudentRegistration $registration)
    {
        $this->authorize('update', $registration);
        
        $registration->update([
            'status' => 'approved',
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Pendaftaran disetujui');
    }

    public function reject(StudentRegistration $registration)
    {
        $this->authorize('update', $registration);
        
        $registration->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Pendaftaran ditolak');
    }

    public function destroy(StudentRegistration $registration)
    {
        $this->authorize('delete', $registration);
        $registration->delete();

        return redirect()->route('registrations.index')->with('success', 'Pendaftaran berhasil dihapus');
    }
}
