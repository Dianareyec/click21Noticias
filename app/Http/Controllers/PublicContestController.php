<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\ContestEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicContestController extends Controller
{
    public function index(): View
    {
        $contests = Contest::query()
            ->visible()
            ->whereNull('winner_entry_id')
            ->where(function ($query): void {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            })
            ->withCount('entries')
            ->with('winner')
            ->latest('created_at')
            ->paginate(6);

        $finishedContests = Contest::query()
            ->where(function ($query): void {
                $query->where('is_closed', true)
                    ->orWhereNotNull('winner_entry_id')
                    ->orWhere(function ($query): void {
                        $query->whereNotNull('ends_at')
                            ->where('ends_at', '<=', now());
                    });
            })
            ->where(function ($query): void {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->withCount('entries')
            ->with('winner')
            ->orderByDesc('closed_at')
            ->orderByDesc('ends_at')
            ->orderByDesc('created_at')
            ->paginate(5, ['*'], 'archive_page');

        return view('news.contests.index', compact('contests', 'finishedContests'));
    }

    public function show(string $slug): View
    {
        $contest = Contest::query()
            ->where('slug', $slug)
            ->withCount('entries')
            ->with('winner')
            ->firstOrFail();

        return view('news.contests.show', compact('contest'));
    }

    public function register(Request $request, string $slug): RedirectResponse
    {
        $validated = $request->validate([
            'participant_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'phone' => ['nullable', 'string', 'max:30'],
            'facebook_handle' => ['nullable', 'string', 'max:120'],
            'terms' => ['accepted'],
        ], [
            'participant_name.required' => 'Escribe tu nombre completo.',
            'email.required' => 'Escribe tu correo electrónico.',
            'email.email' => 'Escribe un correo electrónico válido.',
            'terms.accepted' => 'Acepta las bases de participación para continuar.',
        ]);

        $email = mb_strtolower(trim($validated['email']));

        $result = DB::transaction(function () use ($slug, $validated, $email): array {
            $contest = Contest::query()
                ->where('slug', $slug)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $contest->isOpenForRegistration()) {
                return ['error' => 'Esta dinámica ya cerró su registro o alcanzó su límite de participantes.'];
            }

            $existing = $contest->entries()->where('email', $email)->first();
            if ($existing) {
                return [
                    'already' => true,
                    'ticket' => $existing->ticket_code,
                ];
            }

            do {
                $ticketCode = 'C21-'.strtoupper(Str::random(5));
            } while ($contest->entries()->where('ticket_code', $ticketCode)->exists());

            ContestEntry::create([
                'contest_id' => $contest->id,
                'participant_name' => trim($validated['participant_name']),
                'email' => $email,
                'phone' => $validated['phone'] ? trim($validated['phone']) : null,
                'facebook_handle' => $validated['facebook_handle'] ? trim($validated['facebook_handle']) : null,
                'ticket_code' => $ticketCode,
            ]);

            return [
                'already' => false,
                'ticket' => $ticketCode,
            ];
        });

        if (! empty($result['error'])) {
            return back()->withErrors(['contest' => $result['error']]);
        }

        return back()->with('contest_ticket', [
            'code' => $result['ticket'],
            'already' => $result['already'],
        ]);
    }
}
