<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProxyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ip' => 'required|ip',
            'port' => 'required|integer|min:1|max:65535',
            'protocol' => 'required|in:http,https,socks4,socks5',
            'country' => 'nullable|string|max:2',
            'speed' => 'nullable|numeric|min:0'
        ];
    }
}
