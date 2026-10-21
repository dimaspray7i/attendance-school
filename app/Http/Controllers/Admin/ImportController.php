<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DataImportService;
use App\Services\ExcelExportService;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function __construct(
        protected DataImportService $importService,
        protected ExcelExportService $exportService
    ) {}

    /**
     * Show import form and options.
     */
    public function index()
    {
        return view('admin.import.index');
    }

    /**
     * Download sample Excel template (.xlsx with 4 sheets).
     */
    public function template()
    {
        return $this->exportService->generateTemplateXlsx();
    }

    /**
     * Preview uploaded file.
     */
    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx|max:10240', // max 10MB
        ], [
            'file.required' => 'Silakan pilih file yang akan diunggah.',
            'file.mimes'    => 'Format file harus berupa .csv atau .xlsx.',
            'file.max'      => 'Ukuran file maksimal 10MB.',
        ]);

        $file = $request->file('file');
        $result = $this->importService->parseAndValidate($file);

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        // Store parsed rows in session for confirmation
        $previewToken = 'import_' . uniqid();
        session([$previewToken => $result['rows']]);

        return view('admin.import.preview', [
            'result'       => $result,
            'previewToken' => $previewToken,
            'fileName'     => $file->getClientOriginalName(),
        ]);
    }

    /**
     * Execute transactional import or stage into submissions.
     */
    public function execute(Request $request)
    {
        $request->validate([
            'preview_token'   => 'required|string',
            'skip_errors'     => 'nullable|boolean',
            'direct_approve'  => 'nullable|boolean',
        ]);

        $previewToken = $request->preview_token;
        $rows = session($previewToken);

        if (!$rows) {
            return redirect()->route('admin.import.index')
                ->with('error', 'Sesi pratinjau kedaluwarsa. Silakan unggah ulang file Anda.');
        }

        $skipErrors = $request->boolean('skip_errors', true);
        $directApprove = $request->boolean('direct_approve', false);

        if ($directApprove) {
            // Direct import & instant official creation
            $result = $this->importService->executeImport($rows, $skipErrors);
            session()->forget($previewToken);

            if (!$result['success']) {
                return redirect()->route('admin.import.index')->with('error', $result['message']);
            }

            return redirect()->route('admin.students.index')->with('success', $result['message']);
        } else {
            // Workflow mode: Stage into StudentSubmission (Data Pengajuan) for review
            $result = $this->importService->stageAsSubmissions($rows, $skipErrors, $request->user()->id);
            session()->forget($previewToken);

            if (!$result['success']) {
                return redirect()->route('admin.import.index')->with('error', $result['message']);
            }

            return redirect()->route('admin.submissions.index')
                ->with('success', $result['message'] . ' Anda dapat memeriksa dan menyetujuinya di halaman ini.');
        }
    }
}
