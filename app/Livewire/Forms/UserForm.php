<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\User;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Hash;

class UserForm extends Form
{
    public ?int $id = null;
    public string $name = '';
    public string $email = '';
    public ?string $kelas = '-';
    public ?int $role_id = null;
    public ?string $password = '';
    public ?string $password_confirmation = '';

    protected function rules()
    {
        $rules = [
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,'. $this->id,
            'role_id' => 'required|exists:roles,id',
            'kelas' => 'required|string',
        ];
        
        if ($this->id) {
        $rules['password'] = 'nullable|min:8|confirmed';
        } else {
            $rules['password'] = 'required|min:8|confirmed';
        }
    
        return $rules;
    }

    protected function validationAttributes() 
    {
        return [
            'name' => 'Nama',
            'email' => 'Email',
            'role_id' => 'Role',
            'password' => 'Password',
            'kelas' => 'Kelas',
        ];
    }

     protected function messages()
    {
        return [
            'name.required' => ':attribute wajib diisi',
            'email.required' => ':attribute wajib diisi',
            'role_id.required' => 'Silahkan pilih :attribute ',
            'email.unique' => ':attribute sudah terdaftar',
            'password.required' => ':attribute wajib diisi',
            'password.confirmed' => ':attribute tidak cocok',
            'password.min' => ':attribute minimal :min karakter',
            'kelas.required' => ':attribute wajib diisi',
        ];
    }

    public function store()
    {
        $this->validate();

            User::create([
            'name' => $this->name,
            'email' => $this->email,
            'role_id' => $this->role_id,
            'password' => Hash::make($this->password),
            'kelas' => $this->kelas,
            
        ]);

        $this->reset();
    }

    public function setData(User $user)
    {
        $this->id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role_id = $user->role_id;
        $this->kelas = $user->kelas;
    }

    public function update()
    {
        $this->validate();
        $user = User::FindOrFail($this->id);
        
        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role_id' => $this->role_id,
            'kelas' => $this->kelas,
        ];

        if (!empty($this->password)) {
        $data['password'] = Hash::make($this->password);
        }

        $user->update($data);
        
        $this->reset();
    }

}
