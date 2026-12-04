<?php

namespace App\Http\Requests\Admin;

use App\Http\Controllers\Public\UserVerificationController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdminLostReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('report.encode_on_behalf') ?? false;
    }

    public function rules(): array
    {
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
            'barangay_id' => ['nullable', 'integer', 'exists:barangays,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'location_details' => ['nullable', 'string', 'max:255'],
            'handling_organization_id' => ['nullable', 'integer', 'exists:organizations,id'],
            'owner_name' => ['nullable', 'string', 'max:150'],
            'owner_email' => ['nullable', 'email', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'reporter_id_type' => ['required', 'string', 'max:60', Rule::in(UserVerificationController::ID_TYPES)],
            'reporter_id_last4' => ['required', 'string', 'min:3', 'max:12'],
            'reporter_id_verified' => ['required', 'accepted'],
            'reward_offered' => ['sometimes', 'boolean'],
            'reward_details' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'photos' => ['nullable', 'array', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
