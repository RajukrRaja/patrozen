<?php

namespace App\Http\Controllers;

use App\Models\Lead;

use App\Models\LeadStatus;

use App\Models\LeadSource;

use App\Models\LeadPipeline;

use App\Models\LeadPipelineStage;

use App\Models\User;

use Illuminate\Http\Request;
use App\Support\WorkspaceTableSort;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Log;

use Illuminate\Validation\Rule;

use Illuminate\Support\Facades\Validator;

class LeadController extends Controller

{



    public function index(Request $request)
    {
        $query = Lead::with([
            'status',
            'source',
            'pipeline',
            'pipelineStage',
            'assignee',
        ]);

        \App\Support\LeadFilters::apply($query, $request);

        if (!WorkspaceTableSort::apply($query, $request, [
            'name' => 'first_name',
            'company' => 'company_name',
            'priority' => 'priority',
            'value' => 'estimated_value',
            'followup' => 'next_follow_up_at',
        ])) {
            $query->latest()->orderByDesc('id');
        }

        $requestedPerPage = $request->input('per_page', '25');
        $perPage = $requestedPerPage === 'all' ? 500 : (is_scalar($requestedPerPage) ? (int) $requestedPerPage : 25);
        $perPage = in_array($perPage, [25, 100, 200, 500], true) ? $perPage : 25;

        $leads = $query->paginate($perPage)->withQueryString();

        $statuses = LeadStatus::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $sources = LeadSource::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Populate filter dropdowns from values already stored in leads.
        $cities = Lead::query()->whereNotNull('city')->whereRaw("TRIM(city) <> ''")
            ->select('city')->distinct()->orderBy('city')->pluck('city')->all();
        $states = Lead::query()->whereNotNull('state')->whereRaw("TRIM(state) <> ''")
            ->select('state')->distinct()->orderBy('state')->pluck('state')->all();
        $industries = Lead::query()->whereNotNull('industry')->whereRaw("TRIM(industry) <> ''")
            ->select('industry')->distinct()->orderBy('industry')->pluck('industry')->all();

        return view('admin.leads.index', compact(
            'leads', 'statuses', 'sources', 'cities', 'states', 'industries'
        ));
    }

    public function create()

    {

        $statuses = LeadStatus::where('is_active', true)

            ->orderBy('sort_order')

            ->get();

        $sources = LeadSource::where('is_active', true)

            ->orderBy('name')

            ->get();

        $pipelines = LeadPipeline::where('is_active', true)

            ->orderByDesc('is_default')

            ->orderBy('name')

            ->get();

        $stages = LeadPipelineStage::where('is_active', true)

            ->orderBy('sort_order')

            ->get();

        $users = User::orderBy('name')->get();

        return view('admin.leads.create', compact(

            'statuses',

            'sources',

            'pipelines',

            'stages',

            'users'

        ));

    }



    public function store(Request $request)

    {

        $validated = $this->validateLead($request);

        $userId = $request->user()->id;

        $validated['created_by'] = $userId;

        $validated['updated_by'] = $userId;

        $validated['capture_method'] = 'manual';

        if (!empty($validated['status_id'])) {

            $status = LeadStatus::find($validated['status_id']);

            if ($status && $status->is_won) {

                $validated['converted_at'] = now();

                $validated['converted_by'] = $userId;

            }

        }

        DB::transaction(function () use ($validated, $userId) {

            $lead = Lead::create($validated);

            if ($lead->status_id) {

               DB::table('lead_status_histories')->insert([

    'lead_id'        => $lead->id,

    'from_status_id' => null,

    'to_status_id'   => $lead->status_id,

    'changed_by'     => auth()->id(),

    'remarks'        => 'Lead created manually',

    'changed_at'     => now(),

    'created_at'     => now(),

    'updated_at'     => now(),

]);

            }

        });

        return redirect('/admin/leads')

            ->with('success', 'Lead created successfully.');

    }



    public function show(Lead $lead)

    {

        $lead->load([

            'status',

            'source',

            'pipeline',

            'pipelineStage',

            'assignee',

            'creator',

            'updater',

            'notes',

            'activities',

            'tasks',

            'deals',

            'attachments',

            'statusHistories',

            'tags',

        ]);

        return view('admin.leads.show', compact('lead'));

    }



    public function edit(Lead $lead)

    {

        $statuses = LeadStatus::where('is_active', true)

            ->orderBy('sort_order')

            ->get();

        $sources = LeadSource::where('is_active', true)

            ->orderBy('name')

            ->get();

        $pipelines = LeadPipeline::where('is_active', true)

            ->orderByDesc('is_default')

            ->orderBy('name')

            ->get();

        $stages = LeadPipelineStage::where('is_active', true)

            ->orderBy('sort_order')

            ->get();

        $users = User::orderBy('name')->get();

        return view('admin.leads.edit', compact(

            'lead',

            'statuses',

            'sources',

            'pipelines',

            'stages',

            'users'

        ));

    }



    public function update(Request $request, Lead $lead)

    {

        $validated = $this->validateLead($request);

        $oldStatusId = $lead->status_id;

        $newStatusId = $validated['status_id'] ?? null;

        $userId = $request->user()->id;

        $validated['updated_by'] = $userId;

        DB::transaction(function () use (

            $lead,

            $validated,

            $oldStatusId,

            $newStatusId,

            $userId

        ) {

            if ($newStatusId != $oldStatusId) {

                $status = $newStatusId

                    ? LeadStatus::find($newStatusId)

                    : null;

                if ($status && $status->is_won) {

                    $validated['converted_at'] = $lead->converted_at ?? now();

                    $validated['converted_by'] = $userId;

                } elseif ($oldStatusId) {

                    $oldStatus = LeadStatus::find($oldStatusId);

                    if ($oldStatus && $oldStatus->is_won) {

                        $validated['converted_at'] = null;

                        $validated['converted_by'] = null;

                    }

                }

                if ($newStatusId) {

                    DB::table('lead_status_histories')->insert([

                        'lead_id' => $lead->id,

                        'from_status_id' => $oldStatusId,

                        'to_status_id' => $newStatusId,

                        'changed_by' => $userId,

                        'remarks' => 'Lead status updated',

                        'changed_at' => now(),

                        'created_at' => now(),

                        'updated_at' => now(),

                    ]);

                }

            }

            $lead->update($validated);

        });

        return redirect('/admin/leads/' . $lead->id)

            ->with('success', 'Lead updated successfully.');

    }



    public function destroy(Lead $lead)

    {

        $lead->delete();

        return redirect('/admin/leads')

            ->with('success', 'Lead deleted successfully.');

    }







    /*

     * Feature 1: Bulk assign selected leads to a team member.

     * Route: POST /admin/leads/bulk-assign

     */

    public function bulkAssign(Request $request)

    {

        $validated = $request->validate([

            'lead_ids' => ['required', 'array', 'min:1', 'max:500'],

            'lead_ids.*' => ['required', 'integer', 'distinct', Rule::exists('leads', 'id')],

            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')],

        ]);



        $updated = Lead::whereIn('id', $validated['lead_ids'])->update([

            'assigned_to' => $validated['assigned_to'] ?? null,

            'updated_by' => $request->user()->id,

            'updated_at' => now(),

        ]);



        return back()->with('success', "{$updated} lead(s) assigned successfully.");

    }



    /*

     * Feature 2: Bulk change the status of selected leads and record history.

     * Route: POST /admin/leads/bulk-status

     */

    public function bulkUpdateStatus(Request $request)

    {

        $validated = $request->validate([

            'lead_ids' => ['required', 'array', 'min:1', 'max:500'],

            'lead_ids.*' => ['required', 'integer', 'distinct', Rule::exists('leads', 'id')],

            'status_id' => ['required', 'integer', Rule::exists('lead_statuses', 'id')],

            'remarks' => ['nullable', 'string', 'max:500'],

        ]);



        $userId = $request->user()->id;

        $status = LeadStatus::findOrFail($validated['status_id']);

        $updated = 0;



        DB::transaction(function () use ($validated, $userId, $status, &$updated) {

            $leads = Lead::whereIn('id', $validated['lead_ids'])->get();

            foreach ($leads as $lead) {

                if ((int) $lead->status_id === (int) $status->id) {

                    continue;

                }



                $oldStatusId = $lead->status_id;

                $lead->status_id = $status->id;

                $lead->updated_by = $userId;



                if ($status->is_won) {

                    $lead->converted_at = $lead->converted_at ?? now();

                    $lead->converted_by = $userId;

                } else {

                    $oldStatus = $oldStatusId ? LeadStatus::find($oldStatusId) : null;

                    if ($oldStatus && $oldStatus->is_won) {

                        $lead->converted_at = null;

                        $lead->converted_by = null;

                    }

                }



                $lead->save();

          DB::table('lead_status_histories')->insert([

    'lead_id'       => $lead->id,

    'from_status_id' => $oldStatusId,

    'to_status_id'   => $status->id,

    'changed_by'    => $userId,

    'remarks'       => $validated['remarks'] ?? 'Bulk status update',

    'changed_at'    => now(),

    'created_at'    => now(),

    'updated_at'    => now(),

]);

                $updated++;

            }

        });



        return back()->with('success', "Status updated for {$updated} lead(s).");

    }



    /*

     * Feature 3: Bulk update priority for selected leads.

     * Route: POST /admin/leads/bulk-priority

     */

    public function bulkUpdatePriority(Request $request)

    {

        $validated = $request->validate([

            'lead_ids' => ['required', 'array', 'min:1', 'max:500'],

            'lead_ids.*' => ['required', 'integer', 'distinct', Rule::exists('leads', 'id')],

            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],

        ]);



        $updated = Lead::whereIn('id', $validated['lead_ids'])->update([

            'priority' => $validated['priority'],

            'updated_by' => $request->user()->id,

            'updated_at' => now(),

        ]);



        return back()->with('success', "Priority updated for {$updated} lead(s).");

    }



    /*

     * Feature 4: Bulk soft-delete selected leads.

     * Route: DELETE /admin/leads/bulk-delete

     */

    public function bulkDelete(Request $request)

    {

        $validated = $request->validate([

            'lead_ids' => ['required', 'array', 'min:1', 'max:500'],

            'lead_ids.*' => ['required', 'integer', 'distinct', Rule::exists('leads', 'id')],

        ]);



        $deleted = Lead::whereIn('id', $validated['lead_ids'])->delete();



        return back()->with('success', "{$deleted} lead(s) deleted successfully.");

    }



    /**
     * Browser requests render the duplicate checker. JSON clients retain the
     * original API shape and validation rules.
     */
    public function duplicateCheck(Request $request)
    {
        $input = $request->only(['email', 'phone', 'exclude_id']);

        // Existing links passed the main lead search as "search". Recognize an
        // email or phone, but don't treat arbitrary names as duplicate criteria.
        if (!$request->expectsJson() && !$request->hasAny(['email', 'phone'])) {
            $search = $request->query('search');
            if (is_string($search)) {
                $search = trim($search);
                if (filter_var($search, FILTER_VALIDATE_EMAIL)) {
                    $input['email'] = $search;
                } elseif (preg_match('/^[+0-9().\\s-]+$/D', $search)
                    && strlen(preg_replace('/\\D/', '', $search)) >= 7) {
                    $input['phone'] = $search;
                }
            }
        }

        $lookupErrors = [];
        $criteria = [
            'email' => is_string($input['email'] ?? null) ? $input['email'] : '',
            'phone' => is_string($input['phone'] ?? null) ? $input['phone'] : '',
            'exclude_id' => is_scalar($input['exclude_id'] ?? null) && ctype_digit((string) $input['exclude_id'])
                ? (string) $input['exclude_id'] : '',
        ];
        $results = ['has_duplicates' => false, 'count' => 0, 'leads' => collect()];
        $searched = false;
        $status = 200;

        if ($request->expectsJson() || array_key_exists('email', $input) || array_key_exists('phone', $input)) {
            $validator = Validator::make($input, [
                'email' => ['nullable', 'email', 'max:191', 'required_without:phone'],
                'phone' => ['nullable', 'string', 'max:30', 'required_without:email'],
                'exclude_id' => ['nullable', 'integer', Rule::exists('leads', 'id')],
            ]);

            if ($request->expectsJson()) {
                $validated = $validator->validate();
            } elseif ($validator->fails()) {
                $validated = null;
                $lookupErrors = $validator->errors()->all();
                $status = 422;
            } else {
                $validated = $validator->validated();
            }

            if ($validated !== null) {
                $query = Lead::query()->with(['status', 'source', 'assignee']);
                if (!empty($validated['exclude_id'])) {
                    $query->where('id', '!=', $validated['exclude_id']);
                }

                $email = trim((string) ($validated['email'] ?? ''));
                $phone = trim((string) ($validated['phone'] ?? ''));

                // PHP empty('0') is true; a supplied phone must never turn
                // an exact duplicate lookup into an unfiltered lead query.
                if ($email === '' && $phone === '') {
                    $query->whereRaw('1 = 0');
                } else {
                    $query->where(function ($q) use ($email, $phone) {
                        if ($email !== '') {
                            $q->orWhere('email', $email);
                        }
                        if ($phone !== '') {
                            $q->orWhere('phone', $phone);
                        }
                    });
                }

                $count = (clone $query)->count();
                $results = [
                    'has_duplicates' => $count > 0,
                    'count' => $count,
                    'leads' => $query->orderByDesc('id')->limit(20)->get(),
                ];
                $searched = true;
            }
        }

        return $this->leadPage($request, 'admin.leads.duplicates', compact(
            'criteria', 'results', 'searched', 'lookupErrors'
        ), $results, $status);
    }

    /**
     * GET /admin/leads/stats
     */
    public function stats(Request $request)
    {
        $today = now()->toDateString();
        $stats = [
            'total' => Lead::count(),
            'created_today' => Lead::whereDate('created_at', $today)->count(),
            'high_priority' => Lead::whereIn('priority', ['high', 'urgent'])->count(),
            'unassigned' => Lead::whereNull('assigned_to')->count(),
            'overdue_follow_ups' => Lead::whereNotNull('next_follow_up_at')
                ->where('next_follow_up_at', '<', now())->count(),
            'by_status' => Lead::query()
                ->leftJoin('lead_statuses', 'leads.status_id', '=', 'lead_statuses.id')
                ->selectRaw('leads.status_id, lead_statuses.name as status_name, COUNT(leads.id) as total')
                ->groupBy('leads.status_id', 'lead_statuses.name')
                ->orderByDesc('total')->get(),
            'by_priority' => Lead::selectRaw('priority, COUNT(*) as total')
                ->groupBy('priority')->orderByDesc('total')->get(),
        ];

        return $this->leadPage($request, 'admin.leads.stats', compact('stats'), $stats);
    }

    public function upcomingFollowUps(Request $request)
    {
        return $this->followUpList($request, true);
    }

    public function overdueFollowUps(Request $request)
    {
        return $this->followUpList($request, false);
    }

    private function followUpList(Request $request, bool $upcoming)
    {
        $rules = ['per_page' => ['nullable', 'integer', 'min:1', 'max:100']];
        if ($upcoming) {
            $rules['days'] = ['nullable', 'integer', 'min:1', 'max:90'];
        }

        $validator = Validator::make($request->only(array_keys($rules)), $rules);
        $filterErrors = [];
        $status = 200;

        if ($request->expectsJson()) {
            $validated = $validator->validate();
        } elseif ($validator->fails()) {
            // Keep malformed browser filter requests on the HTML page rather
            // than redirecting to a broken or unrelated URL.
            $validated = [];
            $filterErrors = $validator->errors()->all();
            $status = 422;
        } else {
            $validated = $validator->validated();
        }

        $days = (int) ($validated['days'] ?? 7);
        $perPage = (int) ($validated['per_page'] ?? 20);
        $now = now();
        $query = Lead::with(['status', 'source', 'assignee'])
            ->whereNotNull('next_follow_up_at');

        if ($upcoming) {
            $query->whereBetween('next_follow_up_at', [$now, $now->copy()->addDays($days)->endOfDay()]);
        } else {
            $query->where('next_follow_up_at', '<', $now);
        }

        $leads = $query->orderBy('next_follow_up_at')->orderBy('id')
            ->paginate($perPage)->appends($validated);
        $title = $upcoming ? 'Upcoming follow-ups' : 'Overdue follow-ups';

        return $this->leadPage($request, 'admin.leads.follow-ups', compact(
            'leads', 'upcoming', 'title', 'days', 'perPage', 'filterErrors'
        ), $leads, $status);
    }

    /**
     * These authenticated GET routes serve both browser pages and existing
     * AJAX/API consumers. Explicit JSON requests receive the original data.
     */
    private function leadPage(Request $request, string $view, array $viewData, mixed $jsonData, int $status = 200)
    {
        $response = $request->expectsJson()
            ? response()->json($jsonData, $status)
            : response()->view($view, $viewData, $status);

        $response->setVary(['Accept', 'X-Requested-With'], false);
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }


    /*

     * Feature 9: Mark a lead as contacted and optionally schedule a follow-up.

     * Route: POST /admin/leads/{lead}/mark-contacted

     */

    public function markContacted(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'last_contacted_at' => ['nullable', 'date'],
            'next_follow_up_at' => ['nullable', 'date', 'after_or_equal:last_contacted_at'],
        ]);

        $contactedStatus = LeadStatus::query()
            ->whereRaw('LOWER(name) = ?', ['contacted'])->where('is_active', true)
            ->first();

        if (!$contactedStatus) {
            return back()->with('error', 'Contacted status was not found. Please create it in Lead Status settings.');
        }

        $userId = $request->user()->id;

        DB::transaction(function () use ($lead, $validated, $contactedStatus, $userId) {
            $lead = Lead::query()->lockForUpdate()->findOrFail($lead->id);
            $oldStatusId = $lead->status_id;
            if (!$lead->status?->is_won && !$lead->status?->is_lost) {
                $lead->status_id = $contactedStatus->id;
            }
            $lead->last_contacted_at = $validated['last_contacted_at'] ?? now();
            $lead->updated_by = $userId;

            if (array_key_exists('next_follow_up_at', $validated)) {
                $lead->next_follow_up_at = $validated['next_follow_up_at'];
            }

            $lead->save();

            if ((int) $oldStatusId !== (int) $lead->status_id) {
                DB::table('lead_status_histories')->insert([
                    'lead_id' => $lead->id,
                    'from_status_id' => $oldStatusId,
                    'to_status_id' => $contactedStatus->id,
                    'changed_by' => $userId,
                    'remarks' => 'Manually marked as Contacted after WhatsApp message',
                    'changed_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Lead contact activity recorded.');
    }

public function sendEmail(Request $request, Lead $lead)

{

    $validated = $request->validate([

        'subject' => ['required', 'string', 'max:255'],

        'message' => ['required', 'string', 'max:10000'],

    ]);



    if (

        empty($lead->email) ||

        !filter_var($lead->email, FILTER_VALIDATE_EMAIL)

    ) {

        return back()

            ->withInput()

            ->with('error', 'This lead does not have a valid email address.');

    }



    $leadName = trim(

        ($lead->first_name ?? '') . ' ' .

        ($lead->last_name ?? '')

    );



    if ($leadName === '') {

        $leadName = $lead->company ?? $lead->name ?? 'there';

    }



    $subject = trim($validated['subject']);

    $emailBody = trim($validated['message']);



    try {

        Mail::send(

            'emails.leads.contact',

            [

                'subject'        => $subject,

                'leadName'       => $leadName,

                'emailBody'      => $emailBody,

                'messageHtml'    => nl2br(e($emailBody)),

                'recipient'      => $lead->email,

                'senderName'     => auth()->user()->name

                    ?? 'Panatomics Team',

                'appName'        => config('app.name', 'Panatomics'),

                'companyWebsite' => config('app.url'),

            ],

            function ($mail) use ($lead, $leadName, $subject) {

                $mail->to($lead->email, $leadName);

                $mail->subject($subject);

            }

        );



        $contactedStatus = LeadStatus::query()
            ->whereRaw('LOWER(name) = ?', ['contacted'])->where('is_active', true)
            ->first();

        DB::transaction(function () use ($lead, $contactedStatus, $request) {
            $lead = Lead::query()->lockForUpdate()->findOrFail($lead->id);
            $oldStatusId = $lead->status_id;
            $lead->last_contacted_at = now();
            $lead->updated_by = $request->user()->id;

            if ($contactedStatus && !$lead->status?->is_won && !$lead->status?->is_lost) {
                $lead->status_id = $contactedStatus->id;
            }

            $lead->save();

            if ($contactedStatus && (int) $oldStatusId !== (int) $lead->status_id) {
                DB::table('lead_status_histories')->insert([
                    'lead_id' => $lead->id,
                    'from_status_id' => $oldStatusId,
                    'to_status_id' => $contactedStatus->id,
                    'changed_by' => $request->user()->id,
                    'remarks' => 'Status changed automatically after email sent successfully',
                    'changed_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        if (!$contactedStatus) {
            Log::warning('Contacted lead status not found after email send.', [
                'lead_id' => $lead->id,
            ]);
        }

        return back()->with(
            'success',
            'Email sent successfully to ' . $lead->email .
            '. Contact activity recorded.'
        );

        } catch (\Throwable $e) {

        Log::error('Failed to send lead email.', [

            'lead_id'   => $lead->id,


            'exception' => get_class($e),


        ]);



        return back()

            ->withInput()

            ->with(

                'error',

                'Email could not be sent. Please check the application log.'

            );

    }

}



    private function validateLead(Request $request): array

    {

        return $request->validate([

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

                'nullable',

                'integer',

                Rule::exists('lead_statuses', 'id'),

            ],

            'source_id' => [

                'nullable',

                'integer',

                Rule::exists('lead_sources', 'id'),

            ],

            'pipeline_id' => [

                'nullable',

                'integer',

                Rule::exists('lead_pipelines', 'id'),

            ],

            'pipeline_stage_id' => [

                'nullable',

                'integer',

                Rule::exists('lead_pipeline_stages', 'id')

                    ->where(function ($query) use ($request) {

                        if ($request->filled('pipeline_id')) {

                            $query->where(

                                'pipeline_id',

                                $request->input('pipeline_id')

                            );

                        }

                    }),

            ],

            'estimated_value' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],

            'currency' => ['required', 'string', 'size:3'],

            'score' => ['nullable', 'integer', 'min:0', 'max:255'],

            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],

            'assigned_to' => [

                'nullable',

                'integer',

                Rule::exists('users', 'id'),

            ],

            'next_follow_up_at' => ['nullable', 'date'],

            'last_contacted_at' => ['nullable', 'date'],

            'description' => ['nullable', 'string'],

            'lost_reason' => ['nullable', 'string'],

            'email_consent' => ['nullable', 'boolean'],

            'sms_consent' => ['nullable', 'boolean'],

        ]);

    }

}
