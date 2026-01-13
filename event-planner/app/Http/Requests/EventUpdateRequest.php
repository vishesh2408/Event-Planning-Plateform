<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventUpdateRequest extends FormRequest
{
    public function authorize()
    {
        // Authorization is handled in controller via policies
        return auth()->check();
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
            'vendor_id' => 'nullable|exists:vendors,id',
            'type' => 'nullable|string|max:100',
            'date' => 'required|date',
            'event_date' => 'nullable|date',
        ];
    }
}
