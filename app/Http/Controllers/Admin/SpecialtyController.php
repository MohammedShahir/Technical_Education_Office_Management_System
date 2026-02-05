<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSpecialtyRequest;
use App\Models\Specialty;
use App\Models\Institute;
use Illuminate\Http\Request;

class SpecialtyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $specialties = Specialty::with('institute')->latest()->paginate(20);
        return view('admin.specialties.index', compact('specialties'));
    }

    public function create()
    {
        $institutes = Institute::all();
        return view('admin.specialties.create', compact('institutes'));
    }

    public function store(StoreSpecialtyRequest $request)
    {
        Specialty::create($request->validated());
        return redirect()->route('specialties.index')->with('success', 'تم إضافة التخصص');
    }

    public function show(Specialty $specialty)
    {
        $specialty->load('institute');
        return view('admin.specialties.show', compact('specialty'));
    }

    public function edit(Specialty $specialty)
    {
        $institutes = Institute::all();
        return view('admin.specialties.edit', compact('specialty', 'institutes'));
    }

    public function update(StoreSpecialtyRequest $request, Specialty $specialty)
    {
        $specialty->update($request->validated());
        return redirect()->route('specialties.index')->with('success', 'تم تعديل التخصص');
    }

    public function destroy(Specialty $specialty)
    {
        $specialty->delete();
        return redirect()->route('specialties.index')->with('success', 'تم حذف التخصص');
    }
}
