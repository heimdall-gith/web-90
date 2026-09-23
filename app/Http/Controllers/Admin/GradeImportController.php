<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StudentGradeSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class GradeImportController extends Controller
{
    public function showForm()
    {
        return view('admin.grades.import');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'],
        ], [
            'excel_file.required' => 'File Excel wajib diunggah.',
            'excel_file.mimes' => 'Format file harus .xlsx atau .xls.',
            'excel_file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        $service = new StudentGradeSyncService();
        $parsed = $service->parse($request->file('excel_file'));

        Session::put('sync_import_data', $parsed);

        return view('admin.grades.import-preview', compact('parsed'));
    }

    public function confirmImport(Request $request)
    {
        $parsed = Session::get('sync_import_data');

        if (!$parsed) {
            return redirect()->route('admin.grades.import.form')
                ->withErrors(['error' => 'Tidak ada data untuk disinkronkan. Silakan upload ulang.']);
        }

        if ($parsed['total_errors'] > 0) {
            return back()->withErrors(['error' => 'Terdapat error pada data. Harap perbaiki file terlebih dahulu.']);
        }

        $service = new StudentGradeSyncService();
        $result = $service->executeSync($parsed);

        Session::forget('sync_import_data');

        return redirect()->route('admin.students.index')
            ->with('success_sync', $result);
    }

    public function downloadTemplate()
    {
        $service = new StudentGradeSyncService();
        $spreadsheet = $service->generateTemplate();

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $tempPath = tempnam(sys_get_temp_dir(), 'template_') . '.xlsx';
        $writer->save($tempPath);

        return response()->download($tempPath, 'template_data_nilai.xlsx')->deleteFileAfterSend(true);
    }
}
