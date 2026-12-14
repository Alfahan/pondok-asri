<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintAttachment;
use App\Models\ComplaintLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $isWarga = $user->hasRole('warga');

        $complaints = Complaint::query()
            ->with(['unit', 'user:id,name'])
            ->when($isWarga, fn ($query) => $query->where('user_id', $user->id))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->q, function ($query, $value) {
                $query->where(function ($sub) use ($value) {
                    $sub->where('ticket_number', 'like', "%{$value}%")
                        ->orWhere('title', 'like', "%{$value}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Apps/Complaints/Index', [
            'complaints' => $complaints,
            'statuses' => config('perumahan.complaint_status'),
            'filters' => [
                'q' => $request->q,
                'status' => $request->status,
            ],
            'isWarga' => $isWarga,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $user = $request->user();

        if (! $user->unit_id) {
            return redirect()->route('apps.complaints.index')
                ->with('error', 'Hanya warga yang terhubung dengan unit dapat membuat keluhan.');
        }

        return Inertia::render('Apps/Complaints/Create', [
            'unit' => $user->unit,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (! $user->unit_id) {
            return redirect()->route('apps.complaints.index')
                ->with('error', 'Hanya warga yang terhubung dengan unit dapat membuat keluhan.');
        }

        $this->validate($request, [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $complaint = Complaint::create([
            'ticket_number' => $this->generateTicketNumber(),
            'unit_id' => $user->unit_id,
            'user_id' => $user->id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                ComplaintAttachment::create([
                    'complaint_id' => $complaint->id,
                    'file_path' => $file->store('complaints', 'public'),
                ]);
            }
        }

        ComplaintLog::create([
            'complaint_id' => $complaint->id,
            'user_id' => $user->id,
            'old_status' => null,
            'new_status' => 'pending',
            'note' => 'Keluhan dibuat oleh warga.',
        ]);

        return redirect()->route('apps.complaints.index')
            ->with('success', 'Keluhan berhasil dikirim dengan nomor tiket ' . $complaint->ticket_number . '.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Complaint  $complaint
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Complaint $complaint)
    {
        $user = $request->user();

        if ($user->hasRole('warga') && $complaint->user_id !== $user->id) {
            abort(403);
        }

        $complaint->load([
            'unit',
            'user:id,name',
            'attachments',
            'logs' => fn ($query) => $query->latest(),
            'logs.user:id,name',
        ]);

        return Inertia::render('Apps/Complaints/Show', [
            'complaint' => $complaint,
            'statuses' => config('perumahan.complaint_status'),
        ]);
    }

    /**
     * Update status keluhan (pengurus).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Complaint  $complaint
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request, Complaint $complaint)
    {
        $this->validate($request, [
            'status' => ['required', Rule::in(array_keys(config('perumahan.complaint_status')))],
            'note' => 'nullable|string',
        ]);

        $oldStatus = $complaint->status;

        $complaint->update([
            'status' => $request->status,
            'closed_at' => $request->status === 'solved' ? now() : null,
        ]);

        ComplaintLog::create([
            'complaint_id' => $complaint->id,
            'user_id' => $request->user()->id,
            'old_status' => $oldStatus,
            'new_status' => $request->status,
            'note' => $request->note,
        ]);

        return back()->with('success', 'Status keluhan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Complaint  $complaint
     * @return \Illuminate\Http\Response
     */
    public function destroy(Complaint $complaint)
    {
        $complaint->delete();

        return redirect()->route('apps.complaints.index')->with('success', 'Keluhan berhasil dihapus.');
    }

    /**
     * Buat nomor tiket unik.
     */
    private function generateTicketNumber(): string
    {
        $prefix = 'TKT-' . now()->format('Ym') . '-';
        $sequence = Complaint::where('ticket_number', 'like', $prefix . '%')->count() + 1;

        do {
            $ticket = $prefix . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $exists = Complaint::where('ticket_number', $ticket)->exists();
            $sequence++;
        } while ($exists);

        return $ticket;
    }
}
