<?php
namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadCsvController extends Controller
{
    public function exportCsv(Request $request)
    {
        $query = \App\Support\LeadFilters::apply(Lead::query(), $request);
        $columns = [
            'id', 'first_name', 'last_name', 'email', 'phone',
            'alternate_phone', 'job_title', 'company_name', 'company_website',
            'industry', 'company_size', 'address_line_1', 'address_line_2',
            'city', 'state', 'postal_code', 'country', 'status_id',
            'source_id', 'pipeline_id', 'pipeline_stage_id', 'estimated_value',
            'currency', 'score', 'priority', 'assigned_to', 'next_follow_up_at',
            'last_contacted_at', 'description', 'lost_reason', 'email_consent',
            'sms_consent', 'capture_method', 'created_at', 'updated_at',
        ];
        $filename = 'leads-' . now()->format('Y-m-d-His') . '.csv';
        return response()->streamDownload(function () use ($query, $columns) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, $columns, ',', '"', '');
            $query->chunkById(500, function ($leads) use ($output, $columns) {
                foreach ($leads as $lead) {
                    $row = [];
                    foreach ($columns as $column) {
                        $row[] = $column === 'id' ? '' : self::spreadsheetSafe($lead->{$column} ?? '');
                    }
                    fputcsv($output, $row, ',', '"', '');
                }
            });
            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    public function importCsv(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);
        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            return redirect('/admin/leads')
                ->with('error', 'Unable to open the CSV file.');
        }
        $imported = 0;
        $skipped = 0;
        $errors = [];
        $rowNumber = 0;
        try {
            $headers = fgetcsv($handle, 0, ',', '"', '');
            if ($headers === false) {
                return redirect('/admin/leads')
                    ->with('error', 'The CSV file is empty.');
            }
            $headers = array_map(function ($header) {
                $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header);
                return strtolower(trim($header));
            }, $headers);
            if (count($headers) !== count(array_unique($headers))) {
                return redirect('/admin/leads')
                    ->with('error', 'The CSV contains duplicate column headers.');
            }
            if (!in_array('first_name', $headers, true)) {
                return redirect('/admin/leads')
                    ->with('error', 'CSV must contain a first_name column.');
            }
            $defaultStatusId = \App\Models\LeadStatus::query()->value('id');
            if (!$defaultStatusId) {
                return redirect('/admin/leads')
                    ->with('error', 'Please create a lead status before importing leads.');
            }
            while (($values = fgetcsv($handle, 0, ',', '"', '')) !== false) {
                $rowNumber++;
                if ($rowNumber > 10000) {
                    $errors[] = 'Import stopped at 10,000 rows. Split the remaining rows into another CSV file.';
                    break;
                }
                $errors = array_slice($errors, 0, 99);
                if (count(array_filter($values, function ($value) {
                    return trim((string) $value) !== '';
                })) === 0) {
                    continue;
                }
                if (count($values) !== count($headers)) {
                    $skipped++;
                    $errors[] = "CSV row {$rowNumber}: Column count does not match the header.";
                    continue;
                }
                $row = array_combine($headers, $values);
                if ($row === false) {
                    $skipped++;
                    $errors[] = "CSV row {$rowNumber}: Unable to read row.";
                    continue;
                }
                foreach ($row as $key => $value) {
                    $value = trim((string) $value);
                    $row[$key] = $value === '' ? null : $value;
                }
                if (!empty($row['company_website'])) {
                    $website = $row['company_website'];
                    if (!preg_match('#^https?://#i', $website)) {
                        $website = 'https://' . $website;
                    }
                    $row['company_website'] = $website;
                }
                if (empty($row['status_id'])) {
                    $row['status_id'] = $defaultStatusId;
                }
                foreach ([
                    'source_id',
                    'pipeline_id',
                    'pipeline_stage_id',
                    'assigned_to',
                ] as $field) {
                    if (!isset($row[$field]) || $row[$field] === '') {
                        $row[$field] = null;
                    }
                }
                $row['currency'] = strtoupper($row['currency'] ?? 'INR');
                $row['priority'] = strtolower($row['priority'] ?? 'medium');
                if (!isset($row['email_consent']) || $row['email_consent'] === null) {
                    $row['email_consent'] = 0;
                }
                if (!isset($row['sms_consent']) || $row['sms_consent'] === null) {
                    $row['sms_consent'] = 0;
                }
                $validator = \Illuminate\Support\Facades\Validator::make(
                    $row,
                    [
                        'first_name' => ['required', 'string', 'max:100'],
                        'last_name' => ['nullable', 'string', 'max:100'],
                        'email' => ['nullable', 'email', 'max:191'],
                        'phone' => ['nullable', 'string', 'max:30'],
                        'alternate_phone' => ['nullable', 'string', 'max:30'],
                        'job_title' => ['nullable', 'string', 'max:150'],
                        'company_name' => ['nullable', 'string', 'max:191'],
                        'company_website' => ['nullable', 'url', 'max:255'],
                        'industry' => ['nullable', 'string', 'max:100'],
                        'company_size' => ['nullable', 'string', 'max:50'],
                        'address_line_1' => ['nullable', 'string', 'max:255'],
                        'address_line_2' => ['nullable', 'string', 'max:255'],
                        'city' => ['nullable', 'string', 'max:100'],
                        'state' => ['nullable', 'string', 'max:100'],
                        'postal_code' => ['nullable', 'string', 'max:20'],
                        'country' => ['nullable', 'string', 'max:100'],
                        'status_id' => [
                            'required',
                            'integer',
                            \Illuminate\Validation\Rule::exists('lead_statuses', 'id'),
                        ],
                        'source_id' => [
                            'nullable',
                            'integer',
                            \Illuminate\Validation\Rule::exists('lead_sources', 'id'),
                        ],
                        'pipeline_id' => [
                            'nullable',
                            'integer',
                            \Illuminate\Validation\Rule::exists('lead_pipelines', 'id'),
                        ],
                        'pipeline_stage_id' => [
                            'nullable',
                            'integer',
                            \Illuminate\Validation\Rule::exists('lead_pipeline_stages', 'id')->where('pipeline_id', $row['pipeline_id']),
                        ],
                        'estimated_value' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
                        'currency' => ['required', 'string', 'size:3'],
                        'score' => ['nullable', 'integer', 'min:0', 'max:255'],
                        'priority' => [
                            'required',
                            \Illuminate\Validation\Rule::in([
                                'low',
                                'medium',
                                'high',
                                'urgent',
                            ]),
                        ],
                        'assigned_to' => [
                            'nullable',
                            'integer',
                            \Illuminate\Validation\Rule::exists('users', 'id'),
                        ],
                        'next_follow_up_at' => ['nullable', 'date'],
                        'last_contacted_at' => ['nullable', 'date'],
                        'description' => ['nullable', 'string'],
                        'lost_reason' => ['nullable', 'string'],
                        'email_consent' => [
                            'required',
                            \Illuminate\Validation\Rule::in([0, 1, '0', '1']),
                        ],
                        'sms_consent' => [
                            'required',
                            \Illuminate\Validation\Rule::in([0, 1, '0', '1']),
                        ],
                    ]
                );
                if ($validator->fails()) {
                    $skipped++;
                    $errors[] = "CSV row {$rowNumber}: " .
                        implode('; ', $validator->errors()->all());
                    continue;
                }
                $data = $validator->validated();
                if (!empty($data['email'])) {
                    $duplicate = \App\Models\Lead::query()
                        ->where('email', $data['email'])
                        ->exists();
                    if ($duplicate) {
                        $skipped++;
                        $errors[] = "CSV row {$rowNumber}: Email already exists.";
                        continue;
                    }
                }
                try {
                    \Illuminate\Support\Facades\DB::transaction(function () use (
                        $data,
                        &$imported,
                        $rowNumber
                    ) {
                        $userId = auth()->id();
                        $lead = new \App\Models\Lead();
                        $lead->fill($data);
                        $lead->created_by = $userId;
                        $lead->updated_by = $userId;
                        $lead->capture_method = 'manual';
                        $status = \App\Models\LeadStatus::find($data['status_id']);
                        if ($status && $status->is_won) {
                            $lead->converted_at = now();
                            $lead->converted_by = $userId;
                        }
                        $lead->save();

                        \Illuminate\Support\Facades\DB::table('lead_status_histories')
                            ->insert([
                                'lead_id' => $lead->id,
                                'from_status_id' => null,
                                'to_status_id' => $lead->status_id,
                                'changed_by' => $userId,
                                'remarks' => 'Lead created via CSV import',
                                'changed_at' => now(),
                            ]);
                        $imported++;
                    });
                } catch (\Throwable $e) {
                    $skipped++;
                    \Illuminate\Support\Facades\Log::error(
                        'Lead CSV import row failed',
                        [
                            'row' => $rowNumber,
                            'exception' => get_class($e),
                        ]
                    );
                    $errors[] = "CSV row {$rowNumber}: Import failed. Check the application log.";
                }
            }
        } finally {
            if (is_resource($handle)) {
                fclose($handle);
            }
        }
        return redirect('/admin/leads')
            ->with(
                'success',
                "CSV import completed. Imported: {$imported}. Skipped: {$skipped}."
            )
            ->with('csv_import_errors', array_slice($errors, 0, 100));
    }

    public function downloadCsvTemplate()
    {
        $columns = [
            'first_name', 'last_name', 'email', 'phone', 'alternate_phone',
            'job_title', 'company_name', 'company_website', 'industry',
            'company_size', 'address_line_1', 'address_line_2', 'city',
            'state', 'postal_code', 'country', 'status_id', 'source_id',
            'pipeline_id', 'pipeline_stage_id', 'estimated_value', 'currency',
            'score', 'priority', 'assigned_to', 'next_follow_up_at',
            'last_contacted_at', 'description', 'lost_reason', 'email_consent',
            'sms_consent',
        ];
        return response()->streamDownload(function () use ($columns) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, $columns, ',', '"', '');
            fputcsv($output, array_fill(0, count($columns), ''), ',', '"', '');
            fclose($output);
        }, 'lead-import-template.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    private static function spreadsheetSafe(mixed $value): mixed
    {
        if (is_string($value) && preg_match('/^(?:[\s\p{Z}]*[=+@-]|[\t\r\n])/u', $value)) {
            return "'".$value;
        }
        return $value;
    }
}
