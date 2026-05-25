@extends('layouts.main')
@section('title', 'Index Item Category - Inventory Management')
@section('content')
    <main id="main" class="main">

        @if ($message = Session::get('success'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Success</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        @if ($message = Session::get('update'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Update</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        @if ($message = Session::get('delete'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-exclamation exclamation update"></i>
                    <div class="message">
                        <span class="text text-1">Delete</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif
        @if ($message = Session::get('error'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-exclamation exclamation update"></i>
                    <div class="message">
                        <span class="text text-1">Opps!</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif



        <div class="dashboard-header pagetitle">
            <h1>Item Category
            </h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Item Category</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">


            <div class="row">

                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <div class="row mt-5">
                                <div class="col-md-6 col-sm-12">
                                    <div class="pd-20">
                                        <h4 class="text-blue h4">Item Category</h4>

                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end ">
                                    <div class="btn-group">
                                        @can('ItemCategory-Create')
                                            <!-- Add New Item Group Button trigger modal -->
                                            <button type="button" class="btn btn-primary mb-4 mr-3" data-bs-toggle="modal"
                                                data-bs-target="#addItemGroupModal">
                                                Add New Item Category
                                            </button>
                                        @endcan

                                        <!-- Add Item Group Modal -->
                                        <div class="modal fade" id="addItemGroupModal" tabindex="-1"
                                            aria-labelledby="addItemGroupModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('item-group.create') }}" method="get">
                                                    @csrf
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="addItemGroupModalLabel">Add Item
                                                                Category</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label for="item_name_id" class="form-label">Item
                                                                    Name <span class="text-danger">*</span></label>
                                                                <select class="form-select" id="item_name_id"
                                                                    name="item_name_id" required>
                                                                    <option value="" selected disabled>Select Item
                                                                        Name</option>
                                                                    @foreach ($itemNames as $item)
                                                                        <option value="{{ $item->id }}">
                                                                            {{ $item->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            {{-- <div class="mb-3">
                                                                <label for="group_name" class="form-label">Item Group
                                                                    Name <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="group_name"
                                                                    placeholder="Enter Item Group Name" name="group_name"
                                                                    required>
                                                            </div> --}}
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save Item
                                                                Category</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        {{-- @endcan --}}
                                    </div>
                                </div>
                            </div>
                            <!-- Table with stripped rows -->
                            <table class="display stripe row-border order-column" id="item_gruop_table" style="width:100%">

                                <thead>
                                    <tr>
                                        <th class="text__left">S. No</th>
                                        <th>Category Name</th>
                                        <th>Item Name</th>
                                        <th class="text__left">Item Size</th>
                                        <th class="text__left">Basic Price (₹)</th>
                                        <th class="text__left">Rate (₹)</th>
                                        {{-- <th>Status </th> --}}
                                        <th>Remark</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($groups as $group)
                                        <tr>
                                            <td class="text__left">{{ $loop->iteration }}</td>
                                            <td>{{ $group->name }}</td>
                                            <td>{{ $group->item_name->name }}</td>
                                            <td class="text__left">
                                                {{ is_array($group->size) ? implode(', ', $group->size) : $group->size ?? 'N/A' }}
                                            </td>
                                            <td class="text__left">{{ $group->price ?? 'N/A' }}</td>
                                            <td class="text__left">{{ $group->rate ?? 'N/A' }}</td>
                                            {{-- <td>
                                                @if ($group->deleted_at != null)
                                                    InActive
                                                @else
                                                    Active
                                                @endif
                                            </td> --}}
                                            <td>{{ $group->remark ?? 'N/A' }}</td>

                                            <td>
                                                <!-- 3 dots action menu -->
                                                <div class="dropdown">
                                                    <button class="btn btn-light border-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        @can('ItemCategory-View')
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('item-group.show', $group->id) }}">
                                                                    <i class="bi bi-eye me-2"></i> View
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        @if ($group->deleted_at == null)
                                                            @can('ItemCategory-Edit')
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('item-group.edit', $group->id) }}">
                                                                        <i class="bi bi-pencil-square me-2"></i> Edit
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                        @endif
                                                        <li>
                                                            @can('ItemCategory-Delete')
                                                                <form action="{{ route('item-group.destroy', $group->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="dropdown-item delete-button">
                                                                        <i class="fa-solid fa-trash me-2"></i> Delete
                                                                    </button>
                                                                </form>
                                                            @endcan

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
        $(document).ready(function() {

            $('#addItemGroupModal').on('shown.bs.modal', function() {
                $('#item_name_id').select2({
                    dropdownParent: $('#addItemGroupModal')
                });
            });

            $(document).on('select2:open', () => {
                document.querySelector('.select2-search__field').focus();
            });

        });
    </script>

@endsection
