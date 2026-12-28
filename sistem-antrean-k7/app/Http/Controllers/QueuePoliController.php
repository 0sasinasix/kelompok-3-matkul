<?php

namespace App\Http\Controllers;

use App\Models\QueueTicket;
use App\Models\QueueVisit;
use App\Models\User;
use App\Services\QueuePoliService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueuePoliController extends Controller
{
    public function registrationDashboard(QueuePoliService $queue): View
    {
        return view('dashboard.registration', $queue->registrationDashboard());
    }

    public function doctorDashboard(Request $request, QueuePoliService $queue): View
    {
        return view('dashboard.doctor', $queue->doctorDashboard($this->actorRef($request->user())));
    }

    public function storeVisit(Request $request, QueuePoliService $queue): RedirectResponse
    {
        $this->localSimulationOnly();
        $data = $request->validate([
            'kunjungan_ref' => ['required', 'string', 'max:100'],
            'pasien_ref' => ['nullable', 'string', 'max:100'],
            'nama_pasien' => ['required', 'string', 'min:2', 'max:150'],
            'antrean_session_id' => ['required', 'integer', 'exists:antrean_sessions,id'],
            'jenis_jaminan' => ['required', 'string', 'max:40'],
        ]);

        $queue->createUnnumberedVisit($data, $this->actorRef($request->user()));

        return redirect()->route('dashboard.registration')
            ->with('status', 'Data kunjungan simulasi tercatat. Terbitkan nomor setelah sinyal TTV tersimpan.');
    }

    public function issueNumber(Request $request, string $kunjunganRef, QueuePoliService $queue): RedirectResponse
    {
        $this->localSimulationOnly();
        $visit = $queue->issueNumberAfterTtv($kunjunganRef, $this->actorRef($request->user()));

        return redirect()->route('queue.ticket.show', $visit->ticket)
            ->with('print_receipt', true);
    }

    public function reinsertMissed(Request $request, QueueVisit $visit, QueuePoliService $queue): RedirectResponse
    {
        $data = $request->validate([
            'kunjungan_ref' => ['required', 'string', 'max:100'],
            'nomor_antrean' => ['required', 'string', 'max:20'],
        ]);

        $queue->reinsertMissed(
            $visit,
            $data['kunjungan_ref'],
            $data['nomor_antrean'],
            $this->actorRef($request->user()),
        );

        return redirect()->route('dashboard.registration')
            ->with('status', 'Pasien dimasukkan kembali ke antrean poli.');
    }

    public function showTicket(QueueTicket $ticket): View
    {
        $ticket->loadMissing('visit');

        abort_unless($ticket->visit, 404);

        return view('queue.ticket', compact('ticket'));
    }

    public function printTicket(Request $request, QueueTicket $ticket, QueuePoliService $queue): RedirectResponse
    {
        $queue->recordTicketPrint($ticket, $this->actorRef($request->user()));

        return redirect()->route('queue.ticket.show', $ticket)
            ->with('print_receipt', true);
    }

    public function callNextOrRepeat(Request $request, QueuePoliService $queue): RedirectResponse
    {
        $queue->callNextOrRepeat($this->actorRef($request->user()));

        return redirect()->route('dashboard.doctor')
            ->with('status', 'Panggilan ditambahkan ke antrean audio.');
    }

    public function skipCurrent(Request $request, QueuePoliService $queue): RedirectResponse
    {
        $queue->skipCurrent($this->actorRef($request->user()));

        return redirect()->route('dashboard.doctor')
            ->with('status', 'Pasien ditandai terlewat; nomor tetap dapat dicocokkan petugas registrasi.');
    }

    public function receiveExaminationSignal(Request $request, QueuePoliService $queue): RedirectResponse
    {
        $this->localSimulationOnly();
        $data = $request->validate([
            'rekam_medis_ref' => ['required', 'string', 'max:100'],
            'ada_resep' => ['required', 'boolean'],
            'resep_ref' => ['nullable', 'string', 'max:100', 'required_if:ada_resep,1'],
        ]);

        $queue->receiveExaminationSignal($this->actorRef($request->user()), $data);

        return redirect()->route('dashboard.doctor')
            ->with('status', 'Sinyal rekam pemeriksaan simulasi diterima.');
    }

    public function completeCurrent(Request $request, QueuePoliService $queue): RedirectResponse
    {
        $queue->completeCurrent($this->actorRef($request->user()));

        return redirect()->route('dashboard.doctor')
            ->with('status', 'Pemeriksaan selesai. Kunjungan menunggu sinyal pembayaran.');
    }

    private function actorRef(?Authenticatable $user): string
    {
        if (! $user instanceof User || ! is_string($user->sso_subject) || $user->sso_subject === '') {
            abort(403, 'Identitas integrasi pengguna tidak tersedia.');
        }

        return $user->sso_subject;
    }

    private function localSimulationOnly(): void
    {
        abort_unless(app()->environment('local'), 404);
    }
}
