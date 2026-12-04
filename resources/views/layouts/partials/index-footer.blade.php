<div class="index-page-footer">
    <span>
        Exibindo {{ $records->firstItem() }}–{{ $records->lastItem() }} de {{ $records->total() }} {{ $label }}
    </span>
    @if ($records->hasPages())
        {{ $records->links('tasks.partials.pagination') }}
    @endif
</div>
