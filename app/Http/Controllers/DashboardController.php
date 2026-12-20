<?php
namespace App\Http\Controllers;

use App\Models\{User, Project, Invoice, ProjectTask};
use App\Support\WorkspaceAnalytics;
use App\Support\WorkspaceTableSort;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class DashboardController extends Controller
{
    public function __construct(private WorkspaceAnalytics $analytics)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->status === 'active', 403);

        if ($user->role === 'admin') {
            return view('dashboard.admin', ['user' => $user] + $this->analytics->admin($request->integer('period', 30), $this->queryString($request, 'currency')));
        }

        abort_unless(in_array($user->role, ['staff', 'client', 'user'], true), 403);

        return view($user->role === 'staff' ? 'dashboard.staff' : 'dashboard.client', [
            'user' => $user,
        ] + $this->analytics->portal($user));
    }

    private function queryString(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? $value : '';
    }

    public function reports(Request $request)
    {
        return view('dashboard.reports', $this->analytics->admin(
            $request->integer('period', 30),
            $this->queryString($request, 'currency')
        ));
    }

    public function tasks(Request $request)
    {
        $status = $this->queryString($request, 'status');
        $search = trim(mb_substr($this->queryString($request, 'search'), 0, 150));
        $query = ProjectTask::query()->with(['project', 'assignee'])->whereHas('project');

        if ($status === 'open' || $status === 'overdue') {
            $query->whereNotIn('status', ['completed', 'cancelled']);
            if ($status === 'overdue') {
                $query->whereDate('due_date', '<', today());
            }
        } elseif (in_array($status, ['backlog', 'todo', 'in_progress', 'in_review', 'blocked', 'completed', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(fn ($builder) => $builder->where('title', 'like', '%'.$search.'%')
                ->orWhere('task_code', 'like', '%'.$search.'%')
                ->orWhereHas('project', fn ($project) => $project->where('name', 'like', '%'.$search.'%')));
        }

        if (!WorkspaceTableSort::apply($query, $request, [
            'title' => 'title',
            'status' => 'status',
            'due' => 'due_date',
        ])) {
            $query->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')->orderBy('due_date')->orderBy('id');
        }

        return view('dashboard.tasks', [
            'tasks' => $query->paginate(25)->withQueryString(),
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function projectIndex(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.projects.index');
        }

        $projects = $this->analytics->projects($user);
        $status = $request->query('status');

        if (is_string($status) && in_array($status, ['draft', 'planning', 'active', 'on_hold', 'completed', 'cancelled', 'archived'], true)) {
            $projects->where('status', $status);
        }

        return view('dashboard.projects', [
            'projects' => $projects->latest()->paginate(15)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function invoiceIndex(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.invoices.index');
        }

        abort_unless(in_array($user->role, ['client', 'user'], true), 403);

        $query = $this->analytics->invoices($user);
        $status = $request->query('status');

        if ($status === 'pending') {
            $query->pending();
        } elseif ($status === 'paid') {
            $query->paid();
        }

        return view('dashboard.invoices', [
            'user' => $user,
            'invoices' => $query->latest()->paginate(15)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function project(Request $request, Project $project)
    {
        $user = $request->user();
        if ($user->role === 'admin') return redirect()->route('admin.projects.show',$project);
        abort_unless($this->analytics->projects($user)->whereKey($project->id)->exists(),404);
        $project->load('milestones');
        return view('dashboard.project', compact('project'));
    }

    public function invoice(Request $request, Invoice $invoice)
    {
        $user = $request->user();
        abort_unless(in_array($user->role,['client','user'],true) && $this->analytics->invoices($user)->whereKey($invoice->id)->exists(),404);
        $invoice->load('items');
        return response()->view('public-invoices.show',compact('invoice'))->header('Cache-Control','private, no-store');
    }

    public function account(Request $request) { return view('dashboard.account',['user'=>$request->user()]); }
    public function updateAccount(Request $request)
    {
        $request->user()->update($request->validate(['name'=>'required|string|max:100','phone'=>'nullable|string|max:20','company_name'=>'nullable|string|max:150']));
        return back()->with('success','Profile updated.');
    }
    public function password(Request $request)
    {
        $data = $request->validate(['current_password'=>'required|current_password','password'=>'required|string|min:12|max:72|confirmed']);
        $request->user()->update(['password'=>$data['password']]);
        $request->session()->regenerate();
        return back()->with('success','Password updated.');
    }
    public function sendVerification(Request $request)
    {
        if (!$request->user()->hasVerifiedEmail()) $request->user()->sendEmailVerificationNotification();
        return back()->with('success','Verification link requested. Check your email.');
    }
    public function verifyEmail(EmailVerificationRequest $request)
    {
        $request->fulfill();
        return redirect()->route('account')->with('success','Email verified.');
    }
    public function assignClient(Request $request, Project $project)
    {
        $data=$request->validate(['user_id'=>'required|integer']);
        $client=User::whereIn('role',['client','user'])->where('status','active')->findOrFail($data['user_id']);
        $project->members()->updateOrCreate(['user_id'=>$client->id],['role'=>'viewer','added_by'=>$request->user()->id,'joined_at'=>now(),'left_at'=>null]);
        return back()->with('success','Client project access granted.');
    }
    public function removeClient(Project $project, User $user)
    {
        abort_unless(in_array($user->role,['client','user'],true),404);
        $project->members()->where('user_id',$user->id)->update(['left_at'=>now()]);
        return back()->with('success','Client membership removed.');
    }
}
