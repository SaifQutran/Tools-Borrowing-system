<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoanRequest;
use App\Models\Tool;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getFilteredLoansQuery($request);
        $loans = $query->paginate(20)->withQueryString();
        $tools = Tool::select('id', 'name')->orderBy('name')->get();

        return view('admin.loans.index', compact('loans', 'tools'));
    }

    public function getData(Request $request)
    {
        $query = $this->getFilteredLoansQuery($request);
        $loans = $query->paginate(20);

        return response()->json([
            'html' => view('admin.loans.table-rows', compact('loans'))->render(),
            'count' => $loans->total()
        ]);
    }

    private function getFilteredLoansQuery(Request $request)
    {
        $query = LoanRequest::with(['user', 'tool'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('name')) {
            $name = $request->name;
            $query->whereHas('user', function ($q) use ($name) {
                $q->where('name', 'like', "%{$name}%");
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('request_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('request_date', '<=', $request->to_date);
        }

        if ($request->filled('tool_name')) {
            $toolName = $request->tool_name;
            $query->whereHas('tool', function ($q) use ($toolName) {
                $q->where('name', 'like', "%{$toolName}%")
                  ->orWhere('code', 'like', "%{$toolName}%");
            });
        }

        return $query;
    }

    public function approve(Request $request, LoanRequest $loan)
    {
        $loan->update([
            'status' => 'approved',
            'approved_date' => now(),
        ]);

        $loan->tool->update(['status' => 'borrowed']);

        return back()->with('success', 'تم الموافقة على الطلب بنجاح');
    }

    public function reject(Request $request, LoanRequest $loan)
    {
        $loan->update([
            'status' => 'rejected',
            'admin_notes' => $request->notes,
        ]);

        return back()->with('success', 'تم رفض الطلب');
    }

    public function return(LoanRequest $loan)
    {
        $loan->update([
            'status' => 'returned',
            'return_date' => now(),
        ]);

        $loan->tool->update(['status' => 'available']);

        return back()->with('success', 'تم تسجيل إرجاع الأداة بنجاح');
    }

    public function export(Request $request)
    {
        $loans = $this->getFilteredLoansQuery($request)->get();

        $headers = [
            'المستخدم',
            'رقم الهاتف',
            'الرقم الأكاديمي / الوظيفي',
            'نوع المستعير',
            'الأداة',
            'كود الأداة',
            'تاريخ الطلب',
            'تاريخ الموافقة',
            'تاريخ الإرجاع',
            'الحالة',
            'التفاصيل والملاحظات',
        ];

        $dataRows = [];
        foreach ($loans as $loan) {
            $user = $loan->user;
            $tool = $loan->tool;

            $statusText = match ($loan->status) {
                'pending' => 'قيد الانتظار',
                'approved' => 'موافق عليه',
                'rejected' => 'مرفوض',
                'returned' => 'تم الإرجاع',
                default => $loan->status,
            };

            $roleText = $user ? ($user->role === 'student' ? 'طالب' : 'موظف') : '-';
            $idNumber = $user ? ($user->role === 'student' ? $user->academic_number : $user->employee_number) : '-';

            // Format details
            $details = json_decode($loan->admin_notes ?? '', true);
            $detailsText = '';
            if (is_array($details) && count($details) > 0) {
                $formattedDetails = [];
                foreach ($details as $detail) {
                    $k = $detail['key'] ?? '-';
                    $v = $detail['value'] ?? '-';
                    $formattedDetails[] = "{$k}: {$v}";
                }
                $detailsText = implode(' | ', $formattedDetails);
            } elseif ($loan->admin_notes) {
                $detailsText = $loan->admin_notes;
            } else {
                $detailsText = '-';
            }

            $dataRows[] = [
                $user->name ?? '-',
                $user->phone ?? '-',
                $idNumber ?? '-',
                $roleText,
                $tool->name ?? '-',
                $tool->code ?? '-',
                $loan->request_date ? $loan->request_date->format('Y-m-d H:i') : '-',
                $loan->approved_date ? $loan->approved_date->format('Y-m-d H:i') : '-',
                $loan->return_date ? $loan->return_date->format('Y-m-d H:i') : '-',
                $statusText,
                $detailsText,
            ];
        }
        return $this->downloadXlsxFile('تصدير الاستعارة' . date('Y-m-d_H-i') . '.xlsx', $headers, $dataRows);
    }

    private function downloadXlsxFile(string $filename, array $headers, array $dataRows)
    {
        $path = storage_path('app/' . uniqid('loans_export_') . '.xlsx');

        $zip = new \ZipArchive();
        if ($zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create Excel export file.');
        }

        $zip->addFromString('[Content_Types].xml', $this->xlsxContentTypesXml());
        $zip->addFromString('_rels/.rels', $this->xlsxRootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->xlsxWorkbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->xlsxWorkbookRelsXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->xlsxSheetXml($headers, $dataRows));
        $zip->close();

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private function xlsxSheetXml(array $headers, array $dataRows): string
    {
        $xmlRows = [];

        // Row 1: Header row
        $headerCells = [];
        foreach ($headers as $colIdx => $headerText) {
            $colLetter = $this->getExcelColumnName($colIdx + 1);
            $headerCells[] = $this->xlsxInlineCell($colLetter . '1', (string)$headerText);
        }
        $xmlRows[] = '<row r="1">' . implode('', $headerCells) . '</row>';

        // Rows 2..N: Data rows
        foreach ($dataRows as $rowIdx => $rowValues) {
            $rowNum = $rowIdx + 2;
            $rowCells = [];
            foreach ($rowValues as $colIdx => $val) {
                $colLetter = $this->getExcelColumnName($colIdx + 1);
                $rowCells[] = $this->xlsxInlineCell($colLetter . $rowNum, (string)$val);
            }
            $xmlRows[] = '<row r="' . $rowNum . '">' . implode('', $rowCells) . '</row>';
        }

        $totalCols = count($headers);
        $totalRows = count($dataRows) + 1;
        $maxColLetter = $this->getExcelColumnName(max($totalCols, 1));

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' .
            '<dimension ref="A1:' . $maxColLetter . $totalRows . '"/>' .
            '<sheetViews><sheetView workbookViewId="0" rightToLeft="1"/></sheetViews>' .
            '<sheetFormatPr defaultRowHeight="18"/>' .
            '<sheetData>' . implode('', $xmlRows) . '</sheetData>' .
            '</worksheet>';
    }

    private function getExcelColumnName(int $index): string
    {
        $column = '';
        while ($index > 0) {
            $modulo = ($index - 1) % 26;
            $column = chr(65 + $modulo) . $column;
            $index = (int)(($index - $modulo) / 26);
        }
        return $column;
    }

    private function xlsxInlineCell(string $cell, string $value): string
    {
        $cleanValue = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value);
        return '<c r="' . $cell . '" t="inlineStr"><is><t>' . htmlspecialchars($cleanValue, ENT_XML1 | ENT_COMPAT, 'UTF-8') . '</t></is></c>';
    }

    private function xlsxContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' .
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' .
            '<Default Extension="xml" ContentType="application/xml"/>' .
            '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' .
            '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>' .
            '</Types>';
    }

    private function xlsxRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' .
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>' .
            '</Relationships>';
    }

    private function xlsxWorkbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">' .
            '<sheets><sheet name="Loan Requests" sheetId="1" r:id="rId1"/></sheets>' .
            '</workbook>';
    }

    private function xlsxWorkbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' .
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>' .
            '</Relationships>';
    }
}
