<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterWelcomeMail;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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

        if ($subscriber->wasRecentlyCreated) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterWelcomeMail($subscriber));
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return back()->with(
            'newsletter_status',
            $subscriber->wasRecentlyCreated
                ? '¡Ya estás en la lista! Pronto recibirás noticias de nuestra ciudad.'
                : 'Este correo ya está apuntado al boletín. ¡Gracias por leernos!',
        );
    }

    public function unsubscribe(int $subscriber): RedirectResponse
    {
        NewsletterSubscriber::find($subscriber)?->delete();

        return redirect()->route('home')->with(
            'newsletter_status',
            'Tu correo fue dado de baja del boletín. ¡Gracias por habernos leído!',
        );
    }
}
