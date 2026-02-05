<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExamRequest;
use App\Http\Resources\ExamResource;
use App\Models\Exam;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if (! ($user && $user->can('manage exams'))) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $exams = Exam::with(['institute', 'specialty', 'level', 'components'])->paginate(20);
        return ExamResource::collection($exams);
    }

    public function store(StoreExamRequest $request)
    {
        $exam = Exam::create($request->validated());
        return new ExamResource($exam);
    }

    public function show(Exam $exam)
    {
        $user = auth()->user();
        if (! ($user && $user->can('manage exams'))) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $exam->load(['components', 'sessions', 'attempts']);
        return new ExamResource($exam);
    }
}
