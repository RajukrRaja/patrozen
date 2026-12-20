@php
    $sortIsActive = request()->query('sort') === $sortKey && in_array(request()->query('direction', 'asc'), ['asc', 'desc'], true);
    $sortDirection = $sortIsActive ? request()->query('direction', 'asc') : '';
    $sortNext = $sortDirection === 'asc' ? 'desc' : 'asc';
@endphp
<th scope="col" @if($fixed ?? false) data-grid-fixed @endif aria-sort="{{ $sortDirection === 'asc' ? 'ascending' : ($sortDirection === 'desc' ? 'descending' : 'none') }}">
    <a class="crm-data-sort" href="{{ request()->fullUrlWithQuery(['sort' => $sortKey, 'direction' => $sortNext, 'page' => 1]) }}" aria-label="Sort {{ $label }} {{ $sortNext === 'asc' ? 'ascending' : 'descending' }}">{{ $label }}<i class="bi bi-{{ $sortDirection === 'asc' ? 'arrow-up' : ($sortDirection === 'desc' ? 'arrow-down' : 'arrow-down-up') }}" aria-hidden="true"></i></a>
</th>
