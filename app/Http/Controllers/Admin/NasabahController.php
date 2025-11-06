<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\ReminderJatuhTempoMail;

class NasabahController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $nasabah = Nasabah::when($q, function ($w) use ($q) {
                $w->where('no_sbg', 'like', "%{$q}%")
                  ->orWhere('nama', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('no_wa', 'like', "%{$q}%");
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.nasabah.index', compact('nasabah', 'q'));
    }

    // === KITA TIDAK PAKAI HALAMAN CREATE/EDIT TERPISAH (MODAL DI INDEX) ===
    public function create() { abort(404); }
    public function edit(Request $request, $id) { abort(404); }

    public function store(Request $request)
    {
        [$data] = $this->validateNasabah($request);

        $tz = config('app.timezone', 'Asia/Jakarta');
        $data['tanggal_kredit']      = Carbon::parse($data['tanggal_kredit'], $tz);
        $data['tanggal_jatuh_tempo'] = Carbon::parse($data['tanggal_jatuh_tempo'], $tz);

        Nasabah::create($data);

        return redirect()->route('admin.nasabah.index')->with('ok', 'Nasabah berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $n = Nasabah::findOrFail($id);

        [$data] = $this->validateNasabah($request, $n->id);

        $tz = config('app.timezone', 'Asia/Jakarta');
        $data['tanggal_kredit']      = Carbon::parse($data['tanggal_kredit'], $tz);
        $data['tanggal_jatuh_tempo'] = Carbon::parse($data['tanggal_jatuh_tempo'], $tz);

        $n->update($data);

        return redirect()->route('admin.nasabah.index')->with('ok', 'Nasabah berhasil diupdate.');
    }

    public function destroy($id)
    {
        $n = Nasabah::findOrFail($id);
        $n->delete();

        return back()->with('ok', 'Nasabah dihapus.');
    }

    // Kirim peringatan manual (via email)
    public function sendReminder($id)
    {
        $n = Nasabah::findOrFail($id);

        if (!$n->email) {
            return back()->withErrors(['reminder' => 'Email nasabah belum diisi.']);
        }

        try {
            Mail::to($n->email)->send(new ReminderJatuhTempoMail($n));
            return back()->with('ok', 'Peringatan berhasil dikirim ke email nasabah.');
        } catch (\Throwable $e) {
            return back()->withErrors(['reminder' => 'Gagal mengirim email: ' . $e->getMessage()]);
        }
    }

    /**
     * Validasi reusable untuk store & update.
     * Tambahkan custom messages + attributes agar tidak muncul "validation.after"
     * dan pesan jadi bahasa Indonesia yang jelas.
     */
    private function validateNasabah(Request $request, $ignoreId = null): array
    {
        $uniqueNoSbg = 'unique:nasabahs,no_sbg';
        if ($ignoreId) {
            $uniqueNoSbg .= ',' . $ignoreId;
        }

        $rules = [
            'no_sbg'               => ['required','string','max:30', $uniqueNoSbg],
            'nama'                 => ['required','string','max:150'],
            'email'                => ['nullable','email','max:150'],
            'no_wa'                => ['nullable','string','max:30'],
            // Input <input type="datetime-local"> mengirim format "YYYY-MM-DDTHH:MM"
            // Rule "date" sudah bisa baca format ini, jadi cukup 'date' + 'after'.
            'tanggal_kredit'       => ['required','date'],
            'tanggal_jatuh_tempo'  => ['required','date','after:tanggal_kredit'],
        ];

        $messages = [
            'required'                  => ':attribute wajib diisi.',
            'string'                    => ':attribute harus berupa teks.',
            'max'                       => ':attribute maksimal :max karakter.',
            'email'                     => 'Format :attribute tidak valid.',
            'unique'                    => ':attribute sudah terdaftar.',
            'date'                      => ':attribute harus berupa tanggal yang valid.',
            'tanggal_jatuh_tempo.after' => 'Tanggal Jatuh Tempo harus setelah Tanggal Kredit.',
        ];

        $attributes = [
            'no_sbg'               => 'No SBG',
            'nama'                 => 'Nama',
            'email'                => 'Email',
            'no_wa'                => 'No WhatsApp',
            'tanggal_kredit'       => 'Tanggal Kredit',
            'tanggal_jatuh_tempo'  => 'Tanggal Jatuh Tempo',
        ];

        $data = $request->validate($rules, $messages, $attributes);

        return [$data];
    }
}
