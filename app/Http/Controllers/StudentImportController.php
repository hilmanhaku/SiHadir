<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use ZipArchive;

class StudentImportController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:5120'],
        ]);
        $file = $request->file('file');
        $rows = strtolower($file->getClientOriginalExtension()) === 'xlsx'
            ? $this->readXlsx($file->getRealPath())
            : array_map('str_getcsv', file($file->getRealPath()));
        if (count($rows) < 2) {
            throw ValidationException::withMessages(['file' => 'File tidak memiliki data siswa.']);
        }
        $headers = array_map(fn ($value) => Str::of($value)->lower()->trim()->snake()->toString(), array_shift($rows));
        $required = ['nis', 'name', 'gender', 'classroom'];
        if (array_diff($required, $headers)) {
            throw ValidationException::withMessages(['file' => 'Kolom wajib: nis, name, gender, classroom.']);
        }
        $imported = 0;
        DB::transaction(function () use ($rows, $headers, &$imported) {
            foreach ($rows as $index => $row) {
                if (count(array_filter($row)) === 0) {
                    continue;
                }
                $data = array_combine($headers, array_pad($row, count($headers), null));
                $classroom = Classroom::where('name', trim((string) $data['classroom']))->first();
                if (! $classroom) {
                    throw ValidationException::withMessages(['file' => 'Kelas tidak ditemukan pada baris '.($index + 2).'.']);
                }
                if (! in_array(strtoupper((string) $data['gender']), ['L', 'P'], true)) {
                    throw ValidationException::withMessages(['file' => 'Gender harus L atau P pada baris '.($index + 2).'.']);
                }
                Student::updateOrCreate(['nis' => trim((string) $data['nis'])], [
                    'name' => trim((string) $data['name']),
                    'gender' => strtoupper((string) $data['gender']),
                    'classroom_id' => $classroom->id,
                    'guardian_phone' => $data['guardian_phone'] ?? null,
                    'qr_token' => $data['qr_token'] ?? (string) Str::uuid(),
                ]);
                $imported++;
            }
        });

        return back()->with('success', $imported.' data siswa berhasil diimpor.');
    }

    private function readXlsx(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages(['file' => 'File Excel tidak dapat dibaca.']);
        }
        $shared = [];
        if ($sharedXml = $zip->getFromName('xl/sharedStrings.xml')) {
            $xml = simplexml_load_string($sharedXml);
            foreach ($xml->si as $item) {
                $shared[] = (string) $item->t ?: strip_tags($item->asXML());
            }
        }
        $sheet = simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'));
        $zip->close();
        $rows = [];
        foreach ($sheet->sheetData->row as $row) {
            $values = [];
            foreach ($row->c as $cell) {
                $value = (string) $cell->v;
                $values[] = ((string) $cell['t'] === 's') ? ($shared[(int) $value] ?? '') : $value;
            }
            $rows[] = $values;
        }

        return $rows;
    }
}
