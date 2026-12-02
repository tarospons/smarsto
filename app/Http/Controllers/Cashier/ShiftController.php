<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShiftController extends Controller
{
    /**
     * Display the list of cashier shifts and open-shift form.
     */
    public function index(Request $request): View
    {
        CashierShift::closeExpiredShifts();

        $myActiveShift = CashierShift::openOrScheduledForCashier($request->user()->id);
        $allActiveShifts = CashierShift::activeShiftsForResto();

        $shifts = CashierShift::query()
            ->with('cashier')
            ->orderByDesc('start_time')
            ->paginate(10);

        return view('pages.cashier.shifts.index', [
            'activeShift' => $myActiveShift,
            'allActiveShifts' => $allActiveShifts,
            'shifts' => $shifts,
        ]);
    }

    /**
     * Open a new cashier shift with scheduled start/end time and initial cash drawer balance.
     */
    public function open(Request $request): RedirectResponse
    {
        $existingMine = CashierShift::openOrScheduledForCashier($request->user()->id);

        if ($existingMine !== null) {
            return redirect()->route('pos.shifts.show', $existingMine)
                ->with('warning', 'Anda masih memiliki shift yang sedang aktif. Tutup shift Anda terlebih dahulu.');
        }

        $validated = $request->validate([
            'shift_name' => ['required', 'string', 'max:50'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'initial_cash' => ['required', 'numeric', 'min:0'],
        ], [
            'shift_name.required' => 'Nama shift wajib diisi.',
            'start_time.required' => 'Jam mulai shift wajib diisi.',
            'end_time.required' => 'Jam selesai shift wajib diisi.',
            'end_time.after' => 'Jam selesai shift harus lebih akhir dari jam mulai.',
            'initial_cash.required' => 'Modal awal kas wajib diisi.',
        ]);

        $startTime = today()->setTimeFromTimeString($validated['start_time']);
        $endTime = today()->setTimeFromTimeString($validated['end_time']);

        if ($endTime->lte(now())) {
            return back()
                ->withInput()
                ->withErrors([
                    'end_time' => 'Jam selesai shift harus lebih besar dari waktu saat ini (' . now()->format('H:i') . ' WIB).',
                ]);
        }

        $shift = CashierShift::create([
            'cashier_user_id' => $request->user()->id,
            'shift_name' => trim($validated['shift_name']),
            'start_time' => $startTime,
            'end_time' => $endTime,
            'initial_cash' => $validated['initial_cash'],
            'total_cash_sales' => 0,
            'total_qris_sales' => 0,
            'status' => CashierShift::STATUS_ACTIVE,
        ]);

        return redirect()->route('pos.shifts.show', $shift)
            ->with('success', "Shift {$shift->shift_name} ({$startTime->format('H:i')} – {$endTime->format('H:i')} WIB) berhasil dibuka.");
    }

    /**
     * Display details and reconciliation summary of a single cashier shift.
     */
    public function show(CashierShift $shift): View
    {
        CashierShift::closeExpiredShifts();
        $shift->refresh()->load('cashier');

        return view('pages.cashier.shifts.show', [
            'shift' => $shift,
        ]);
    }

    /**
     * Close an active cashier shift (or record cash reconciliation for an auto-closed shift).
     */
    public function close(Request $request, CashierShift $shift): RedirectResponse
    {
        CashierShift::closeExpiredShifts();
        $shift->refresh();

        if ($shift->cashier_user_id !== $request->user()->id) {
            return redirect()->route('pos.shifts.show', $shift)
                ->with('error', 'Anda hanya dapat menutup atau merekonsiliasi shift milik Anda sendiri.');
        }

        if (! $shift->isActive() && $shift->actual_cash_end !== null) {
            return redirect()->route('pos.shifts.show', $shift)
                ->with('warning', 'Shift ini sudah ditutup dan direkonsiliasi.');
        }

        $validated = $request->validate([
            'actual_cash_end' => ['required', 'numeric', 'min:0'],
        ], [
            'actual_cash_end.required' => 'Nominal kas fisik akhir wajib diisi.',
        ]);

        $shift->update([
            'end_time' => $shift->isActive() ? now() : $shift->end_time,
            'actual_cash_end' => $validated['actual_cash_end'],
            'status' => CashierShift::STATUS_CLOSED,
        ]);

        return redirect()->route('pos.shifts.show', $shift)
            ->with('success', "Shift {$shift->shift_name} berhasil ditutup dan direkonsiliasi.");
    }
}
