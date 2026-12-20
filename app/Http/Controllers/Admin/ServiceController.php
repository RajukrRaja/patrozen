<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Service;

use App\Models\ServiceCategory;

use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

use Illuminate\Validation\Rule;

use Illuminate\View\View;

class ServiceController extends Controller

{

    public function index(Request $request): View

    {

        $services = Service::query()

            ->with('category')

            ->withCount(['pricingPlans', 'packageItems'])

            ->when($request->filled('search'), function ($query) use ($request) {

                $search = $request->string('search')->toString();

                $query->where(function ($subQuery) use ($search) {

                    $subQuery->where('name', 'like', "%{$search}%")

                        ->orWhere('slug', 'like', "%{$search}%");

                });

            })

            ->when(

                $request->filled('category_id'),

                fn ($query) => $query->where(

                    'category_id',

                    $request->integer('category_id')

                )

            )

            ->when(

                $request->filled('status'),

                fn ($query) => $query->where(

                    'is_active',

                    $request->boolean('status')

                )

            )

            ->orderByDesc('id')

            ->paginate(15)

            ->withQueryString();

        $categories = ServiceCategory::query()

            ->orderBy('name')

            ->get();

        return view('admin.services.index', compact('services', 'categories'));

    }

    public function create(): View

    {

        $categories = ServiceCategory::query()

            ->orderBy('name')

            ->get();

        return view('admin.services.create', compact('categories'));

    }

    public function welcome(): View
    {
        return view('welcome', [
            'services' => \App\Support\HomepageCatalog::services(),
        ]);
    }

    public function store(Request $request): RedirectResponse

    {

        $data = $this->validatedData($request);

        $data['highlights'] = $this->normalizeList($data['highlights'] ?? []);

        $data['deliverables'] = $this->normalizeList($data['deliverables'] ?? []);

        $data['technologies'] = $this->normalizeList($data['technologies'] ?? []);

        $data['is_featured'] = $request->boolean('is_featured');

        $data['is_active'] = $request->boolean('is_active');

        $data['sort_order'] = $data['sort_order'] ?? 0;

        $data['currency'] = strtoupper($data['currency']);

        if ($request->hasFile('thumbnail')) {

            $data['thumbnail'] = $request->file('thumbnail')->store('services', 'public');

        }

        Service::create($data);

        return redirect()

            ->route('admin.services.index')

            ->with('success', 'Service created successfully.');

    }

    public function show(Service $service): View

    {

        $service->load([

            'category',

            'pricingPlans',

            'packageItems.package',

        ]);

        return view('admin.services.show', compact('service'));

    }

    public function edit(Service $service): View

    {

        $categories = ServiceCategory::query()

            ->orderBy('name')

            ->get();

        return view('admin.services.edit', compact('service', 'categories'));

    }

    public function update(Request $request, Service $service): RedirectResponse

    {

        $data = $this->validatedData($request, $service);

        $data['highlights'] = $this->normalizeList($data['highlights'] ?? []);

        $data['deliverables'] = $this->normalizeList($data['deliverables'] ?? []);

        $data['technologies'] = $this->normalizeList($data['technologies'] ?? []);

        $data['is_featured'] = $request->boolean('is_featured');

        $data['is_active'] = $request->boolean('is_active');

        $data['sort_order'] = $data['sort_order'] ?? 0;

        $data['currency'] = strtoupper($data['currency']);

        if ($request->hasFile('thumbnail')) {

            $newThumbnail = $request->file('thumbnail')->store('services', 'public');

            if (!$newThumbnail) {

                return back()

                    ->withInput($request->except('thumbnail'))

                    ->with('error', 'Thumbnail upload failed. Please try again.');

            }

            $oldThumbnail = $service->thumbnail;

            $data['thumbnail'] = $newThumbnail;

            $service->update($data);

            if ($oldThumbnail && !filter_var($oldThumbnail, FILTER_VALIDATE_URL)) {

                $oldPath = ltrim($oldThumbnail, '/');

                if (str_starts_with($oldPath, 'storage/')) {

                    $oldPath = substr($oldPath, strlen('storage/'));

                }

                if (Storage::disk('public')->exists($oldPath)) {

                    Storage::disk('public')->delete($oldPath);

                }

            }

        } else {

            unset($data['thumbnail']);

            $service->update($data);

        }

        return redirect()

            ->route('admin.services.show', $service)

            ->with('success', 'Service updated successfully.');

    }

    public function destroy(Service $service): RedirectResponse

    {

        if ($service->packageItems()->exists()) {

            return back()->with(

                'error',

                'Remove this service from packages before deleting it.'

            );

        }

        $thumbnail = $service->thumbnail;

        $service->delete();

        if ($thumbnail && !filter_var($thumbnail, FILTER_VALIDATE_URL)) {

            $path = ltrim($thumbnail, '/');

            if (str_starts_with($path, 'storage/')) {

                $path = substr($path, strlen('storage/'));

            }

            if (Storage::disk('public')->exists($path)) {

                Storage::disk('public')->delete($path);

            }

        }

        return redirect()

            ->route('admin.services.index')

            ->with('success', 'Service deleted successfully.');

    }

    private function validatedData(

        Request $request,

        ?Service $service = null

    ): array {

        return $request->validate([

            'category_id' => [

                'nullable',

                'integer',

                'exists:service_categories,id',

            ],

            'name' => [

                'required',

                'string',

                'max:180',

            ],

            'slug' => [

                'required',

                'string',

                'max:200',

                'alpha_dash',

                Rule::unique('services', 'slug')->ignore($service?->id),

            ],

            'tagline' => [

                'nullable',

                'string',

                'max:255',

            ],

            'icon' => [

                'nullable',

                'string',

                'max:100',

            ],

            'thumbnail' => [

                'nullable',

                'image',

                'mimes:jpg,jpeg,png,webp,gif',

                'max:2048',

            ],

            'description' => [

                'nullable',

                'string',

            ],

            'highlights' => [

                'nullable',

                'array',

            ],

            'highlights.\*' => [

                'nullable',

                'string',

                'max:500',

            ],

            'deliverables' => [

                'nullable',

                'array',

            ],

            'deliverables.\*' => [

                'nullable',

                'string',

                'max:500',

            ],

            'technologies' => [

                'nullable',

                'array',

            ],

            'technologies.\*' => [

                'nullable',

                'string',

                'max:5000',

            ],

            'starting_price' => [

                'nullable',

                'numeric',

                'min:0',

                'max:9999999999.99',

            ],

            'currency' => [

                'required',

                'string',

                'size:3',

            ],

            'estimated_days' => [

                'nullable',

                'integer',

                'min:1',

                'max:65535',

            ],

            'is_featured' => [

                'sometimes',

                'boolean',

            ],

            'is_active' => [

                'sometimes',

                'boolean',

            ],

            'sort_order' => [

                'nullable',

                'integer',

                'min:0',

            ],

            'meta_title' => [

                'nullable',

                'string',

                'max:180',

            ],

            'meta_description' => [

                'nullable',

                'string',

                'max:320',

            ],

        ]);

    }

    private function normalizeList(array $items): array

    {

        return collect($items)

            ->flatMap(function ($item) {

                if (!is_string($item)) {

                    return [];

                }

                return preg_split('/\r\n|\r|\n/', $item);

            })

            ->map(fn ($item) => trim($item))

            ->filter(fn ($item) => $item !== '')

            ->values()

            ->all();

    }

}
