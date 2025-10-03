<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployerRequest extends FormRequest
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
            'departement_id'=> 'required',
            'nom'=>'required|string',
            'prenom'=>'required|string',
            'email'=>'required|',
            'contact'=>'required',
            'montant_jounalier'=>'required'
        ];
    }

    public function messages()
    {
        return[
              'email.required'=>'Le mail est requis',
              'email.unique'=>'Le mail est déjà pirs',
              'phone.required'=>'Le numero de téléphone est requis',
              'phone.unique'=>'Le numero de telephone est déjà pris',
        ];
    }
}
