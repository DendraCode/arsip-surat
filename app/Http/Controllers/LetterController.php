<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LetterController extends Controller
{
    public function dashboard()
    {
        $months = collect(range(5, 0))->map(function ($i) {
            $m = now()->startOfMonth()->subMonths($i);

            return [
                'label' => $m->translatedFormat('M'),
                'total' => Letter::whereYear('date', $m->year)->whereMonth('date', $m->month)->count(),
            ];
        });

        return view('dashboard', [
            'masuk' => Letter::where('type', 'masuk')->count(),
            'keluar' => Letter::where('type', 'keluar')->count(),
            'months' => $months,
            'latest' => Letter::latest()->take(5)->get(),
        ]);
    }

    private function filtered(Request $r)
    {
        return Letter::query()
            ->when($r->q, fn ($query, $q) => $query->where(fn ($w) => $w
                ->where('number', 'like', "%$q%")
                ->orWhere('subject', 'like', "%$q%")
                ->orWhere('party', 'like', "%$q%")))
            ->when($r->type, fn ($query, $t) => $query->where('type', $t))
            ->when($r->from, fn ($query, $d) => $query->whereDate('date', '>=', $d))
            ->when($r->to, fn ($query, $d) => $query->whereDate('date', '<=', $d))
            ->orderByDesc('date');
    }

    public function index(Request $r)
    {
        return view('letters.index', ['letters' => $this->filtered($r)->get()]);
    }

    public function export(Request $r)
    {
        $rows = $this->filtered($r)->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Jenis', 'Nomor', 'Tanggal', 'Perihal', 'Pengirim/Penerima', 'Kategori'], ',', '"', '');
            foreach ($rows as $l) {
                $row = [$l->type, $l->number, $l->date->format('d-m-Y'), $l->subject, $l->party, $l->category];
                // cegah teks dibaca sebagai rumus di Excel
                $row = array_map(fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'".$v : $v, $row);
                fputcsv($out, $row, ',', '"', '');
            }
            fclose($out);
        }, 'arsip-surat.csv');
    }

    public function create()
    {
        return view('letters.form', ['letter' => new Letter]);
    }

    public function store(Request $r)
    {
        Letter::create($this->data($r));

        return redirect()->route('letters.index')->with('ok', 'Surat diarsipkan.');
    }

    public function edit(Letter $letter)
    {
        return view('letters.form', compact('letter'));
    }

    public function update(Request $r, Letter $letter)
    {
        $data = $this->data($r, $letter);
        $old = $letter->file;
        $letter->update($data);

        if (isset($data['file']) && $old) {
            Storage::disk('local')->delete($old);
        }

        return redirect()->route('letters.index')->with('ok', 'Surat diperbarui.');
    }

    public function destroy(Letter $letter)
    {
        if ($letter->file) {
            Storage::disk('local')->delete($letter->file);
        }
        $letter->delete();

        return back()->with('ok', 'Surat dihapus.');
    }

    public function download(Letter $letter)
    {
        abort_unless($letter->file && Storage::disk('local')->exists($letter->file), 404);

        return Storage::disk('local')->download($letter->file);
    }

    private function data(Request $r, ?Letter $letter = null): array
    {
        $data = $r->validate([
            'type' => 'required|in:masuk,keluar',
            'number' => 'required|max:100|unique:letters,number,'.($letter?->id ?? 'NULL'),
            'date' => 'required|date',
            'subject' => 'required|max:200',
            'party' => 'required|max:150',
            'category' => 'required|in:Undangan,Permohonan,Pemberitahuan,Keputusan,Lainnya',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
        ]);

        if ($r->hasFile('file')) {
            $data['file'] = $r->file('file')->store('surat', 'local');
        } else {
            unset($data['file']);
        }

        return $data;
    }
}
