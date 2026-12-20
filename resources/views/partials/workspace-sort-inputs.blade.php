@if(is_string(request()->query('sort')) && in_array(request()->query('direction', 'asc'), ['asc', 'desc'], true))
    <input type="hidden" name="sort" value="{{ request()->query('sort') }}">
    <input type="hidden" name="direction" value="{{ request()->query('direction', 'asc') }}">
@endif
