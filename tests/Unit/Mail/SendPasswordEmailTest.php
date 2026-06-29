<?php

namespace Tests\Unit\Mail;

use App\Mail\SendPasswordEmail;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Tests\TestCase;

class SendPasswordEmailTest extends TestCase
{
    public function test_constructor_sets_properties(): void
    {
        $mailable = new SendPasswordEmail('secret123', 'Juan Pérez');

        $this->assertEquals('secret123', $mailable->password);
        $this->assertEquals('Juan Pérez', $mailable->userName);
    }

    public function test_envelope_has_correct_subject(): void
    {
        $mailable = new SendPasswordEmail('secret123', 'Juan');

        $envelope = $mailable->envelope();

        $this->assertInstanceOf(Envelope::class, $envelope);
        $this->assertEquals('Bienvenido al Sistema - Tu Contraseña de Acceso', $envelope->subject);
    }

    public function test_content_uses_correct_view(): void
    {
        $mailable = new SendPasswordEmail('secret123', 'Juan');

        $content = $mailable->content();

        $this->assertInstanceOf(Content::class, $content);
        $this->assertEquals('emails.password', $content->view);
    }

    public function test_attachments_returns_empty_array(): void
    {
        $mailable = new SendPasswordEmail('secret123', 'Juan');

        $this->assertEmpty($mailable->attachments());
    }
}
