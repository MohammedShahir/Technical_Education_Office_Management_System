<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExamResultRequest;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;

class ExamResultController extends Controller
{
    public function store(StoreExamResultRequest $request)
    {
        $attempt = ExamAttempt::create($request->validated());
        return response()->json($attempt, 201);
    }
}
