<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation for the weekly working hours editor.
 */
class UpdateWorkingHoursRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isWorkspaceOwner() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $rules = [
            'staff' => ['nullable', 'integer'],
            'days' => ['required', 'array', 'size:7'],
            'days.*.is_open' => ['required', 'boolean'],
        ];

        // Only open days carry a validated time window and break range;
        // disabled inputs of closed days submit no times at all.
        foreach (range(0, 6) as $day) {
            if (! (bool) $this->input("days.$day.is_open")) {
                continue;
            }

            $rules["days.$day.start_time"] = ['required', 'date_format:H:i'];
            $rules["days.$day.end_time"] = [
                'required',
                'date_format:H:i',
                'after:days.'.$day.'.start_time',
            ];
            $rules["days.$day.break_start"] = [
                'nullable',
                'required_with:days.'.$day.'.break_end',
                'date_format:H:i',
            ];
            $rules["days.$day.break_end"] = [
                'nullable',
                'required_with:days.'.$day.'.break_start',
                'date_format:H:i',
                'after:days.'.$day.'.break_start',
            ];
        }

        return $rules;
    }

    /**
     * Normalized weekly rows ready for persistence.
     *
     * @return array<int, array{start_time: string, end_time: string, break_start: string|null, break_end: string|null, is_closed: bool}>
     */
    public function days(): array
    {
        $days = [];

        foreach ((array) $this->input('days', []) as $day => $row) {
            // The checkbox expresses "Open"; closed days keep the schema's
            // NOT NULL columns filled with neutral zeros; the slot engine
            // ignores them.
            $isClosed = ! (bool) ($row['is_open'] ?? false);

            $days[(int) $day] = [
                'start_time' => $isClosed ? '00:00' : (string) $row['start_time'],
                'end_time' => $isClosed ? '00:00' : (string) $row['end_time'],
                'break_start' => $isClosed || ! isset($row['break_start']) || $row['break_start'] === '' ? null : (string) $row['break_start'],
                'break_end' => $isClosed || ! isset($row['break_end']) || $row['break_end'] === '' ? null : (string) $row['break_end'],
                'is_closed' => $isClosed,
            ];
        }

        ksort($days);

        return $days;
    }
}
