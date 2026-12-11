<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:254'],
            'consent' => ['accepted'],
        ], [
            'email.required' => 'Escribe tu correo para apuntarte.',
            'email.email' => 'Escribe un correo electrónico válido.',
            'consent.accepted' => 'Confirma que quieres recibir el boletín.',
        ]);

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => mb_strtolower($validated['email'])],
            ['consented_at' => now(), 'subscribed_at' => now()],
        );

        return back()->with(
            'newsletter_status',
            $subscriber->wasRecentlyCreated
                ? '¡Ya estás en la lista! Pronto recibirás noticias de nuestra ciudad.'
                : 'Este correo ya está apuntado al boletín. ¡Gracias por leernos!',
        );
    }
}
