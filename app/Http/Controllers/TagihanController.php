<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Services\BillingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TagihanController extends Controller
{
    public function __construct(private readonly BillingService $billingService)
    {
    }

    /**
     * List all tagihan for the authenticated owner's kos portfolio.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $query = Tagihan::with(['penghuni.kamar.kos'])
            ->whereHas('penghuni.kamar.kos', fn ($q) => $q->where('owner_id', $user->id))
            ->latest('bulan');

        // ── Filters ──────────────────────────────────────────────────────────
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('penghuni', fn ($q) => $q->where('nama', 'like', "%{$search}%"));
        }

        if ($request->filled('bulan')) {
            $query->whereDate('bulan', 'like', $request->bulan . '%');
        }

        $tagihan = $query->paginate(15)->withQueryString();

        return Inertia::render('Tagihan/Index', [
            'tagihan'   => $tagihan,
            'filters'   => $request->only(['status', 'search', 'bulan']),
            'statusOptions' => ['lunas', 'belum_bayar', 'telat'],
        ]);
    }

    /**
     * Show detail of one tagihan.
     */
    public function show(Tagihan $tagihan): Response
    {
        $this->authorizeOwnership($tagihan);

        $tagihan->load(['penghuni.kamar.kos', 'pembayaran']);

        return Inertia::render('Tagihan/Show', [
            'tagihan' => $tagihan,
        ]);
    }

    /**
     * Record a payment for a specific tagihan.
     */
    public function bayar(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $this->authorizeOwnership($tagihan);

        $validated = $request->validate([
            'tanggal_bayar'      => ['required', 'date'],
            'nominal'            => ['required', 'numeric', 'min:1'],
            'metode_pembayaran'  => ['required', 'in:tunai,transfer,qris,lainnya'],
            'bukti_transfer'     => ['nullable', 'image', 'max:2048'],
            'catatan'            => ['nullable', 'string', 'max:500'],
        ]);

        // Handle file upload
        if ($request->hasFile('bukti_transfer')) {
            $validated['bukti_transfer'] = $request->file('bukti_transfer')
                ->store('bukti-transfer', 'public');
        }

        $this->billingService->recordPayment($tagihan, $validated);

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    /**
     * Manually trigger billing generation (owner can force-run).
     */
    public function generate(Request $request): RedirectResponse
    {
        $stats        = $this->billingService->generateMonthlyBills();
        $overdueCount = $this->billingService->updateOverdueStatus();

        return back()->with('success',
            "Tagihan dihasilkan: {$stats['generated']}, Ditandai telat: {$overdueCount}."
        );
    }

    // ─── Private Helpers ──────────────────────────────────────────────────────

    /**
     * Ensure the authenticated owner can access this tagihan (multi-tenancy).
     */
    private function authorizeOwnership(Tagihan $tagihan): void
    {
        $ownerId = auth()->id();
        $kosOwnerId = $tagihan->penghuni?->kamar?->kos?->owner_id;

        if ($kosOwnerId !== $ownerId && !auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }
    }
}
