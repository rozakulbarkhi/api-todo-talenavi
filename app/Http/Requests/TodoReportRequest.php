<?php

namespace App\Http\Requests;

use App\TodoPriority;
use App\TodoStatus;
use Illuminate\Foundation\Http\FormRequest;

class TodoReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'assignee' => 'nullable|string|max:1000',
            'start' => 'nullable|date_format:Y-m-d',
            'end' => 'nullable|date_format:Y-m-d|after_or_equal:start',
            'min' => 'nullable|numeric|min:0',
            'max' => 'nullable|numeric|min:0|gte:min',
            'status' => 'nullable|in:' . implode(',', array_column(TodoStatus::cases(), 'value')),
            'priority' => 'nullable|string|max:1000',
            'format' => 'nullable|in:excel,json',
        ];
    }

    public function messages(): array
    {
        return [
            'start.date_format' => 'The start date must be in YYYY-MM-DD format.',
            'end.date_format' => 'The end date must be in YYYY-MM-DD format.',
            'end.after_or_equal' => 'The end date must be after or equal to the start date.',
            'min.numeric' => 'The minimum time tracked must be a number.',
            'max.numeric' => 'The maximum time tracked must be a number.',
            'max.gte' => 'The maximum time tracked must be greater than or equal to minimum.',
            'priority.string' => 'The priority must be a string of comma-separated values.',
            'format.in' => 'The format must be either excel or json.',
        ];
    }

    public function getAssignees(): array
    {
        $assignee = $this->validated('assignee');
        return $assignee ? array_map('trim', explode(',', $assignee)) : [];
    }

    public function getStatuses(): array
    {
        $status = $this->validated('status');
        if (!$status) {
            return [];
        }

        $statuses = array_map('trim', explode(',', $status));
        $validStatuses = array_column(TodoStatus::cases(), 'value');

        return array_filter($statuses, function ($status) use ($validStatuses) {
            return in_array($status, $validStatuses);
        });
    }

    public function getPriorities(): array
    {
        $priority = $this->validated('priority');
        if (!$priority) {
            return [];
        }

        $priorities = array_map('trim', explode(',', $priority));
        $validPriorities = array_column(TodoPriority::cases(), 'value');

        return array_filter($priorities, function ($priority) use ($validPriorities) {
            return in_array($priority, $validPriorities);
        });
    }
}
