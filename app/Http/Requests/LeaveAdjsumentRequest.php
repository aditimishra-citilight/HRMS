<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeaveAdjsumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'leave_type_id' => 'required',
            'number_of_day' => 'required|numeric',
            'purpose' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'leave_type_id.required' => 'The leave type field is required.',
          
        ];
    }
}
