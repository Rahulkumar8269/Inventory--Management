@php
    $count = $sauda_groups->count();

    if ($count <= 2) {
        $col = 'col-lg-4';
    } else {
        $col = 'col-lg-4';
    }
@endphp

@if ($sauda_groups->isNotEmpty())


    <div class="row">
        @foreach ($sauda_groups as $group)
            <div class="{{ $col }} card p-2 mb-2">
                <div class="py-4">
                    <div class="card-body" style="max-height: 600px; overflow-y: auto;">
                        <h6 class="mb-4">
                            Basic Price Details -
                            <b>{{ $group->sauda_number }} ({{ date('d-M-Y', strtotime($group->date)) }})</b>
                        </h6>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Group Name</th>
                                    <th>Basic Price</th>
                                    <th>Agreed Sales <br> Order Basic Price</th>
                                    <th>Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($group->groups as $sauda_group)
                                    <tr>
                                        <td>{{ $sauda_group->sauda_group ?? 'N/A' }}</td>
                                        <td>{{ $sauda_group->sauda_basic_price ?? 'N/A' }}</td>
                                        <td>{{ $sauda_group->agreed_basic_price ?? 'N/A' }}</td>
                                        <td>{{ $sauda_group->sauda_remark ?? 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="17" class="text-center">No data found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endif
