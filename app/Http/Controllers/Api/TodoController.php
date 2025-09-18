<?php

namespace App\Http\Controllers\Api;

use App\Exports\TodoReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\TodoReportRequest;
use App\Models\Todo;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Response;

class TodoController extends Controller
{
    public function store(StoreTodoRequest $request)
    {
        $todo = Todo::create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Create todo successfully',
            'data' => $todo
        ], 201);
    }


    public function report(TodoReportRequest $request)
    {
        $query = Todo::query();

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->input('title') . '%');
        }

        $assignees = $request->getAssignees();
        if (!empty($assignees)) {
            $query->where(function ($q) use ($assignees) {
                foreach ($assignees as $assignee) {
                    $q->orWhere('assignee', 'like', '%' . trim($assignee) . '%');
                }
            });
        }

        if ($request->filled('start')) {
            $query->whereDate('due_date', '>=', $request->input('start'));
        }
        if ($request->filled('end')) {
            $query->whereDate('due_date', '<=', $request->input('end'));
        }

        if ($request->filled('min')) {
            $query->where('time_tracked', '>=', $request->input('min'));
        }
        if ($request->filled('max')) {
            $query->where('time_tracked', '<=', $request->input('max'));
        }

        $statuses = $request->getStatuses();
        if (!empty($statuses)) {
            $query->whereIn('status', $statuses);
        }

        $priorities = $request->getPriorities();
        if (!empty($priorities)) {
            $query->whereIn('priority', $priorities);
        }

        $todos = $query->orderBy('due_date', 'asc')
            ->orderBy('priority', 'desc')
            ->get();

        $format = $request->input('format', 'excel');

        if ($format === 'json') {
            $totalCount = $todos->count();
            $totalTimeTracked = $todos->sum('time_tracked');

            return response()->json([
                'success' => true,
                'message' => 'Todo report generated successfully',
                'data' => [
                    'todos' => $todos->map(function ($todo) {
                        return [
                            'title' => $todo->title,
                            'assignee' => $todo->assignee,
                            'due_date' => $todo->due_date->format('Y-m-d'),
                            'time_tracked' => $todo->time_tracked,
                            'status' => $todo->status->value,
                            'priority' => $todo->priority->value,
                        ];
                    }),
                    'summary' => [
                        'total_todos' => $totalCount,
                        'total_time_tracked' => $totalTimeTracked,
                    ],
                ],
                'filters_applied' => $request->validated(),
            ]);
        }

        $filename = 'todo-report-' . now()->format('Y-m-d-H-i-s') . '.xlsx';

        return Excel::download(
            new TodoReportExport($todos),
            $filename,
            \Maatwebsite\Excel\Excel::XLSX
        );
    }
}
