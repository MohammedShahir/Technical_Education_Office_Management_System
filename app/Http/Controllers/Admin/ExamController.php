<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExamRequest;
use App\Models\Exam;
use App\Models\Institute;
use App\Models\Level;
use App\Models\Specialty;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $this->authorize('viewAny', Exam::class);
        $exams = Exam::with(['institute', 'specialty', 'level'])->latest()->paginate(15);
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $this->authorize('create', Exam::class);
        $institutes = Institute::all();
        $specialties = Specialty::all();
        $levels = Level::all();
        return view('admin.exams.create', compact('institutes', 'specialties', 'levels'));
    }

    public function store(StoreExamRequest $request)
    {
        $exam = Exam::create($request->validated());
        return redirect()->route('exams.index')->with('success', 'تم إنشاء الاختبار بنجاح');
    }

    public function show(Exam $exam)
    {
        $this->authorize('view', $exam);
        $exam->load(['components', 'sessions', 'institute', 'specialty', 'level']);
        return view('admin.exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $this->authorize('update', $exam);
        $institutes = Institute::all();
        $specialties = Specialty::all();
        $levels = Level::all();
        return view('admin.exams.edit', compact('exam', 'institutes', 'specialties', 'levels'));
    }

    public function update(StoreExamRequest $request, Exam $exam)
    {
        $exam->update($request->validated());
        return redirect()->route('exams.index')->with('success', 'تم تعديل الاختبار');
    }

    public function destroy(Exam $exam)
    {
        $this->authorize('delete', $exam);
        $exam->delete();
        return redirect()->route('exams.index')->with('success', 'تم حذف الاختبار');
    }
}
