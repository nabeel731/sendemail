<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Contact;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContactEmailTest extends TestCase
{
    use RefreshDatabase;

    
    public function it_sends_an_email_and_saves_contact()
    {
        
        Mail::fake();

        $data = [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'subject' => 'test app',
            'message' => 'This is a test message.',
        ];

       
        $response = $this->post('/contactus', $data);

        
        $this->assertDatabaseHas('contacts', [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
              'subject' => 'test app',
            'message' => 'This is a test message.',
        ]);

       
        Mail::assertQueued(ContactMail::class, function ($mail) use ($data) {
            return $mail->contact->name === $data['name']
                && $mail->contact->email === $data['email']
                 && $mail->contact->subject === $data['subject']
                && $mail->contact->message === $data['message'];
        });

       
        $response->assertRedirect();
        $response->assertSessionHas('success', 'Your message has been sent successfully!');
    }

   
    public function it_requires_name_and_message()
    {
        Mail::fake();

        $response = $this->post('/contactus', [
            'name' => '',
            'email' => 'invalid-email',
            'subject'=>'',
            'message' => '',
        ]);

       
        $response->assertSessionHasErrors(['name', 'message', 'email']);
        Mail::assertNothingQueued();
    }
}
