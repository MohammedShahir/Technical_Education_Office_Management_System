<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInstituteRequest;
use App\Models\Institute;
use App\Models\Specialty;
use Illuminate\Http\Request;

class InstituteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $institutes = Institute::latest()->paginate(20);
        return view('admin.institutes.index', compact('institutes'));
    }

    public function create()
    {
        return view('admin.institutes.create');
    }

    public function store(StoreInstituteRequest $request)
    {
        $data = $request->validated();
        $specialties = $data['specialties'] ?? null;
        unset($data['specialties']);

        $institute = Institute::create($data);

        if (!empty($specialties) && is_array($specialties)) {
            foreach ($specialties as $spec) {
                if (!empty($spec['name'])) {
                    Specialty::create([
                        'name' => $spec['name'],
                        'code' => $spec['code'] ?? null,
                        'institute_id' => $institute->id,
                    ]);
                }
            }
        }
        return redirect()->route('institutes.index')->with('success', 'تم إضافة المعهد');
    }

    public function show(Institute $institute)
    {
        $institute->load('specialties');
        return view('admin.institutes.show', compact('institute'));
    }

    public function edit(Institute $institute)
    {
        $institute->load('specialties');
        return view('admin.institutes.edit', compact('institute'));
    }

    public function update(StoreInstituteRequest $request, Institute $institute)
    {
        $data = $request->validated();
        $specialties = $data['specialties'] ?? null;
        unset($data['specialties']);

        $institute->update($data);

        if (is_array($specialties)) {
            // Simple approach: remove existing specialties and recreate from submitted list
            Specialty::where('institute_id', $institute->id)->delete();
            foreach ($specialties as $spec) {
                if (!empty($spec['name'])) {
                    Specialty::create([
                        'name' => $spec['name'],
                        'code' => $spec['code'] ?? null,
                        'institute_id' => $institute->id,
                    ]);
                }
            }
        }

        return redirect()->route('institutes.index')->with('success', 'تم تعديل المعهد');
    }

    public function destroy(Institute $institute)
    {
        $institute->delete();
        return redirect()->route('institutes.index')->with('success', 'تم حذف المعهد');
    }
}
