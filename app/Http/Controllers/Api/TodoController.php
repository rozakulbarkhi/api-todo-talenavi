<?php

namespace App\Http\Controllers\Api;

use App\Exports\TodoReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\TodoReportRequest;
use App\Models\Todo;
use App\TodoStatus;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Response;

class TodoController extends Controller
{
    public function store(StoreTodoRequest $request)
    {
        $todo = Todo::create($request->validated());

        $todo->status = $todo->status ?? TodoStatus::PENDING->value;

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

        $filename = 'todo-report-' . now()->format('Y-m-d-H-i-s') . '.xlsx';

        return Excel::download(
            new TodoReportExport($todos),
            $filename,
            \Maatwebsite\Excel\Excel::XLSX
        );
    }

    public function chart()
    {
        $type = request('type');

        if (!$type) {
            return response()->json([
                'success' => false,
                'message' => 'Type parameter is required. Must be one of: status, priority, assignee',
            ], 400);
        }

        if (!in_array($type, ['status', 'priority', 'assignee'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid chart type. Must be one of: status, priority, assignee'
            ], 400);
        }

        switch ($type) {
            case 'status':
                return $this->getStatusSummary();
            case 'priority':
                return $this->getPrioritySummary();
            case 'assignee':
                return $this->getAssigneeSummary();
        }
    }

    private function getStatusSummary()
    {
        $statusCounts = Todo::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $statusSummary = [
            'pending' => $statusCounts['pending'] ?? 0,
            'open' => $statusCounts['open'] ?? 0,
            'in_progress' => $statusCounts['in_progress'] ?? 0,
            'completed' => $statusCounts['completed'] ?? 0,
        ];

        return response()->json([
            'success' => true,
            'message' => 'Status summary generated successfully',
            'data' => [
                'status_summary' => $statusSummary,
            ],
        ]);
    }

    private function getPrioritySummary()
    {
        $priorityCounts = Todo::selectRaw('priority, COUNT(*) as count')
            ->groupBy('priority')
            ->pluck('count', 'priority')
            ->toArray();

        $prioritySummary = [
            'low' => $priorityCounts['low'] ?? 0,
            'medium' => $priorityCounts['medium'] ?? 0,
            'high' => $priorityCounts['high'] ?? 0,
        ];

        return response()->json([
            'success' => true,
            'message' => 'Priority summary generated successfully',
            'data' => [
                'priority_summary' => $prioritySummary,
            ],
        ]);
    }

    private function getAssigneeSummary()
    {
        $assignees = Todo::select('assignee')
            ->distinct()
            ->whereNotNull('assignee')
            ->pluck('assignee');

        $assigneeSummary = [];

        foreach ($assignees as $assignee) {
            $totalTodos = Todo::where('assignee', $assignee)->count();
            $totalPendingTodos = Todo::where('assignee', $assignee)
                ->where('status', 'pending')
                ->count();
            $totalTimeTrackedCompletedTodos = Todo::where('assignee', $assignee)
                ->where('status', 'completed')
                ->sum('time_tracked');

            $assigneeSummary[$assignee] = [
                'total_todos' => $totalTodos,
                'total_pending_todos' => $totalPendingTodos,
                'total_timetracked_completed_todos' => $totalTimeTrackedCompletedTodos
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Assignee summary generated successfully',
            'data' => $assigneeSummary
        ]);
    }
}
