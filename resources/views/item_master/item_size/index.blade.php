@extends('layouts.main')
@section('title', 'Index Item Size - Inventory Management')
@section('content')
    <main id="main" class="main">


        @include('partials.alert.index')

        @if (session('import_errors'))
            <div class="alert alert-warning mt-3" id="import_errors">
                <strong>Import Errors:</strong>
                <ul class="list-disc pl-5 mt-2 space-y-1">
                    @foreach (session('import_errors') as $error)
                        <li>
                            Row {{ $error['row'] }} –
                            {{ implode(', ', $error['errors']) }}
                            (Data: {{ json_encode($error['data']) }})
                        </li>
                    @endforeach
                </ul>
            </div>
            <script>
                setTimeout(function() {
                    $('#import_errors').fadeOut('slow');
                }, 6000);
            </script>
        @endif





        <div class="dashboard-header pagetitle">
            <h1>Item Size
            </h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Item Size</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">


            <div class="row">

                {{-- <div class="col-lg-12">
                    <div class="card p-4">
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <form action="{{ route('item-size.import') }}" method="POST" enctype="multipart/form-data">
                                    <p class="mb-3 text-muted">
                                        <strong>Instruction:</strong> Don't try to change Serveyor ID, Month column, edit
                                        only the <strong>Target</strong> and
                                        <strong>Remark</strong> values in the exported Excel file.
                                        Do not change the file format or structure. Then re-import the same file.
                                    </p>
                                    <label for="file" class="form-label">File <span class="text-danger">
                                            *</span></label>
                                    @csrf
                                    <input class="form-control" type="file" name="file" accept=".xlsx, .csv" required>
                                    @error('file')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-success">Import</button>
                                        <a href="{{ route('item-size.export') }}" class="btn btn-primary">Export</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <div class="row mt-5">
                                <div class="col-md-6 col-sm-12">
                                    <div class="pd-20">
                                        <h4 class="text-blue h4">Item Size</h4>


                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end ">
                                    <div class="btn-group">
                                        @can('ItemSize-Create')
                                            <a class="btn btn-primary mb-4 mr-3 " href="{{ route('item-size.create') }}">Add
                                                New
                                                Item Size</a>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            <p class="mb-0 text-danger">
                                <b>Note : </b>Every Item should be Categorized.
                            </p>
                            <!-- Table with stripped rows -->
                            <table class="display stripe row-border order-column" id="item_master_table" style="width:100%">

                                <thead>
                                    <tr>
                                        <th class="text__left">S. No</th>
                                        <th>Item Group</th>
                                        <th>Item Name</th>
                                        <th class="text__left">Size</th>
                                        {{-- <th class="text__left">Weight</th> --}}
                                        <th class="text__left">Rate (₹)</th>
                                        <th>Remark</th>
                                        <th>Status</th>
                                        <th>Category Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($masters as $master)
                                        <tr>
                                            <td class="text__left">{{ $loop->iteration }}</td>
                                            <td>{{ $master->item_name->item_group }}</td>
                                            <td>{{ $master->item_name->name }}</td>
                                            <td class="text__left">{{ $master->size ?? 'NA' }}</td>
                                            {{-- <td class="text__left">{{ $master->weight ?? 'NA' }}</td> --}}
                                            <td class="text__left">{{ $master->price ?? 'N/A' }}</td>
                                            <td class="text__left">{{ $master->remark ?? 'N/A' }}</td>
                                            <td>
                                                @if ($master->deleted_at != null)
                                                    InActive
                                                @else
                                                    Active
                                                @endif
                                            </td>
                                            <td>
                                                @if (in_array($master->id, $groups))
                                                    <span class="badge bg-success">Categorized</span>
                                                @else
                                                    <span class="badge bg-secondary">Uncategorized</span>
                                                @endif

                                            </td>
                                            <td>
                                                <!-- 3 dots action menu -->
                                                <div class="dropdown">
                                                    <button class="btn btn-light border-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        @can('ItemSize-View')
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('item-size.show', $master->id) }}">
                                                                    <i class="bi bi-eye me-2"></i> View
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        @if ($master->deleted_at == null)
                                                            @if (in_array($master->id, $groups))
                                                                <li>
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item show-alert">
                                                                        <i class="bi bi-pencil-square me-2"></i> Edit
                                                                    </a>
                                                                </li>
                                                            @else
                                                                @can('ItemSize-Edit')
                                                                    <li>
                                                                        <a class="dropdown-item"
                                                                            href="{{ route('item-size.edit', $master->id) }}">
                                                                            <i class="bi bi-pencil-square me-2"></i> Edit
                                                                        </a>
                                                                    </li>
                                                                @endcan
                                                            @endif
                                                        @endif
                                                        <li>
                                                            @if ($master->deleted_at == null)
                                                                @if (in_array($master->id, $groups))
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item delete-show-alert">
                                                                        <i class="fa-solid fa-power-off"></i> InActive
                                                                    </a>
                                                                @else
                                                                    @can('ItemSize-InActive')
                                                                        <form
                                                                            action="{{ route('item-size.destroy', $master->id) }}"
                                                                            method="POST">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="button"
                                                                                class="dropdown-item inactive-button">
                                                                                <i class="fa-solid fa-power-off"></i> InActive
                                                                            </button>
                                                                        </form>
                                                                    @endcan
                                                                @endif
                                                            @else
                                                                @can('ItemSize-Active')
                                                                    <form
                                                                        action="{{ route('item-size.activate', $master->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button"
                                                                            class="dropdown-item activate-button">
                                                                            <i class="fa-solid fa-rotate-right"></i> Active
                                                                        </button>
                                                                    </form>
                                                                @endcan
                                                            @endif
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- End Table with stripped rows -->

                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main><!-- End #main -->


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.show-alert').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    Swal.fire({
                        icon: 'info',
                        title: 'Cannot Edit',
                        text: 'Category has been created sorry first go and update in Category.',
                        confirmButtonColor: '#3085d6',
                    });
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.delete-show-alert').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    Swal.fire({
                        icon: 'info',
                        title: 'Cannot Inactive',
                        text: 'Category has been created sorry first go and update in Category.',
                        confirmButtonColor: '#3085d6',
                    });
                });
            });
        });
    </script>

@endsection
