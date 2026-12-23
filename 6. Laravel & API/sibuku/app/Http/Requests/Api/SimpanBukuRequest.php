<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\SimpanBukuRequest as WebSimpanBukuRequest;

class SimpanBukuRequest extends WebSimpanBukuRequest
{
    public function rules(): array
    {
        // Memakai validasi serta normalisasi kode dari Modul 7.
        $rules = parent::rules();

        if ($this->isMethod('patch')) {
            foreach ($rules as $field => $daftar) {
                $rules[$field] = array_map(
                    fn ($aturan) => $aturan === 'required' ? 'sometimes' : $aturan, $daftar
                );
            }
        }

        return $rules;
    }
}