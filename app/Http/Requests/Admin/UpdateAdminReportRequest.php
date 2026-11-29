<?php

namespace App\Http\Requests\Admin;

use App\Models\ItemReport;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        $report = $this->route('report');

        return $report instanceof ItemReport
            && ($this->user()?->can('updateInstitutional', $report) ?? false);
    }

    public function rules(): array
    {
        $canToggleConfidential = ($this->user()?->isPlatformSuperAdmin() ?? false)
            || ($this->user()?->hasPermission('report.verify') ?? false);

        return [
            'item_name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:60'],
            'distinguishing_features' => ['nullable', 'string', 'max:1000'],
            'occurred_date' => ['required', 'date', 'before_or_equal:today'],
            'occurred_time' => ['nullable', 'date_format:H:i'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'location_details' => ['nullable', 'string', 'max:255'],
            'finder_name' => ['nullable', 'string', 'max:150'],
            'booth_location' => ['nullable', 'string', 'max:180'],
            'reward_offered' => ['sometimes', 'boolean'],
            'reward_details' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'is_confidential' => $canToggleConfidential ? ['sometimes', 'boolean'] : ['prohibited'],
            'audit_reason' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }
}
