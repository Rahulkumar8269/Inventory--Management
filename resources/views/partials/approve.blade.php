@if(!empty($status) && strtolower(trim($status)) === 'pending')
    <form action="{{ route($routeName, $recordId) }}" method="POST" style="display:inline-block;">
        @csrf
        @method('POST')
        <button type="button" class="btn btn-success Approve-button">
            <i class="fa-solid fa-check"></i> Approve
        </button>
    </form>
@endif
