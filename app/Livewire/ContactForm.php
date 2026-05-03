<?php

namespace App\Livewire;

use App\Models\ContactMessage;
use Livewire\Component;

class ContactForm extends Component
{
    public $name;
    public $email;
    public $phone;
    public $service_requested;
    public $message;
    public $success = false;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'required',
        'message' => 'required|min:10',
    ];

    public function submit()
    {
        $this->validate();

        ContactMessage::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'service_requested' => $this->service_requested,
            'message' => $this->message,
            'status' => 'new',
        ]);

        $this->reset(['name', 'email', 'phone', 'service_requested', 'message']);
        $this->success = true;

        session()->flash('message', 'تم استلام رسالتك بنجاح. سنتواصل معك قريباً.');
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
