<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class DetailRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'attendance_id' => 'required|integer|exists:attendances,id',
            'clock_in'      => 'nullable|date_format:H:i',
            'clock_out'     => 'nullable|date_format:H:i',
            'break1_start'  => 'nullable|date_format:H:i',
            'break1_end'    => 'nullable|date_format:H:i',
            'break2_start'  => 'nullable|date_format:H:i',
            'break2_end'    => 'nullable|date_format:H:i',
            'note'          => 'required|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'note.required' => '備考を記入してください',
            'clock_in.date_format' => '出勤時間もしくは退勤時間が不適切な値です',
            'clock_out.date_format' => '出勤時間もしくは退勤時間が不適切な値です',
            '*.date_format' => '休憩時間が不適切な値です',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            $clockIn  = $this->clock_in;
            $clockOut = $this->clock_out;

            if ($clockIn && $clockOut && $clockIn > $clockOut) {
                $validator->errors()->add('clock_in', '出勤時間もしくは退勤時間が不適切な値です');
            }

            $restPairs = [
                ['start' => $this->break1_start, 'end' => $this->break1_end],
                ['start' => $this->break2_start, 'end' => $this->break2_end],
            ];

            foreach ($restPairs as $rest) {
                if ($rest['start'] && $clockIn && $rest['start'] < $clockIn) {
                    $validator->errors()->add('break1_start', '休憩時間が不適切な値です');
                }
                if ($rest['end'] && $clockOut && $rest['end'] > $clockOut) {
                    $validator->errors()->add('break1_end', '休憩時間もしくは退勤時間が不適切な値です');
                }
            }
        });
    }
}