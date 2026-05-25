@extends('layouts.main')
@section('title', 'Index Item Name - Inventory Management')
@section('content')
    <main id="main" class="main">

        @if (session('import_errors'))
            <div class="alert alert-warning mt-3" id="import_errors">
                <strong>Skipped Rows:</strong>
                <ul>
                    @foreach (session('import_errors') as $error)
                        <li>
                            Row {{ $error['row'] }} (Group: {{ $error['group'] }}): {{ $error['error'] }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <script>
                setTimeout(function() {
                    document.getElementById('import_errors').style.display = 'none';
                }, 6000);
            </script>
        @endif




        @if (Session::has('success'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: '{{ Session::get('success') }}',
                        showConfirmButton: true,
                        timer: 5000
                    });
                });
            </script>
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
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: '{{ $message }}',
                    confirmButtonColor: '#d33'
                });
            </script>
        @endif



        <div class="dashboard-header pagetitle">
            <h1>Item Name</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Item Name</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">


            <div class="row">



                <div class="col-lg-12 mt-3">

                    <div class="card">
                        <div class="card-body mt-3">
                            @php
                                $activeTab = session()->has('active_tab') ? session('active_tab') : 'all-items';
                                // dd($activeTab);
                            @endphp
                            <!-- Bootstrap Nav Tabs -->

                            <div class="tab-content" id="itemNameTabsContent">
                                <!-- All Items Tab -->
                                <div class="tab-pane fade {{ $activeTab === 'all-items' ? 'show active' : '' }}"
                                    id="all-items" role="tabpanel" aria-labelledby="all-items-tab">
                                    <div class="row ">
                                        <div class="col-md-6 col-sm-12">
                                            <div class="pd-20">
                                                <h4 class="text-blue h4">Item Name</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 d-flex justify-content-end ">
                                            {{-- <div class="btn-group">
                                                @can('ItemName-Create')
                                                    <a class="btn btn-primary mb-4 mr-3 "
                                                        href="{{ route('item-name.create') }}">Add
                                                        New
                                                        Item Name</a>
                                                @endcan
                                            </div> --}}
                                        </div>
                                    </div>
                                    <!-- Table with stripped rows -->
                                    <table class="display stripe row-border order-column" id="item_name_table"
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th class="text__left">S. No</th>
                                                <th>Item Name</th>
                                                <th>Item Group</th>
                                                <th class="text__left">Basic Price</th>
                                                <th>Date</th>
                                                {{-- <th>Status</th> --}}
                                                <th class="text__left">Remark</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                <tr>
                                                    <td class="text__left">{{ $loop->iteration }}</td>
                                                    <td>{{ $item->name }}</td>
                                                    <td>{{ $item->item_group ?? '' }}</td>
                                                    <td class="text__left">{{ $item->price ?? 'N/A' }}</td>
                                                    <td>{{ date('Y-M-d h:i A', strtotime($item->updated_at)) ?? 'N/A' }}
                                                    </td>
                                                    {{-- <td>
                                                        @if ($item->deleted_at == null)
                                                            Active
                                                        @else
                                                            InActive
                                                        @endif
                                                    </td> --}}

                                                    <td class="text__left">{{ $item->remark ?? 'N/A' }}</td>

                                                    <td>
                                                        <!-- 3 dots action menu -->
                                                        <div class="dropdown">
                                                            <button class="btn btn-light border-0" type="button"
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="bi bi-three-dots-vertical"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                @can('ItemName-View')
                                                                    <li>
                                                                        <a class="dropdown-item"
                                                                            href="{{ route('item-name.show', $item->id) }}">
                                                                            <i class="bi bi-eye me-2"></i> View
                                                                        </a>
                                                                    </li>
                                                                @endcan
                                                                @if ($item->deleted_at == null)
                                                                    @can('ItemName-Edit')
                                                                        <li>
                                                                            <a class="dropdown-item"
                                                                                href="{{ route('item-name.edit', $item->id) }}">
                                                                                <i class="bi bi-pencil-square me-2"></i> Edit
                                                                            </a>
                                                                        </li>
                                                                    @endcan
                                                                @endif
                                                                {{-- <li>
                                                                    @if ($item->deleted_at == null)
                                                                        @can('ItemName-InActive')
                                                                            <form
                                                                                action="{{ route('item-name.destroy', $item->id) }}"
                                                                                method="POST">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="dropdown-item">
                                                                                    <i class="fa-solid fa-power-off me-2"></i>
                                                                                    InActive
                                                                                </button>
                                                                            </form>
                                                                        @endcan
                                                                    @else
                                                                        @can('ItemName-Active')
                                                                            <form
                                                                                action="{{ route('item-name.activate', $item->id) }}"
                                                                                method="POST">
                                                                                @csrf
                                                                                @method('PATCH')
                                                                                <button type="submit" class="dropdown-item">
                                                                                    <i
                                                                                        class="fa-solid fa-rotate-right me-2"></i>
                                                                                    Active
                                                                                </button>
                                                                            </form>
                                                                        @endcan
                                                                    @endif
                                                                </li> --}}
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <!-- End Table with stripped rows -->
                                </div>
                                <!-- Items Price Tab -->
                                <div class="tab-pane fade  {{ $activeTab === 'item-price' ? 'show active' : '' }}"
                                    id="item-price" role="tabpanel" aria-labelledby="item-price-tab">

                                    <div class="row">
                                        <div class="col-md-6 col-sm-12">
                                            <div class="pd-20">
                                                <h4 class="text-blue h4">Item Basic Price</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 d-flex justify-content-end ">
                                            @can('ItemBasicPrice-ApproveAll')
                                                <form action="{{ route('approve.all.prices') }}" method="POST">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="button" class="btn btn-success me-3 Approve-button">
                                                        Approve All Prices
                                                    </button>
                                                </form>
                                            @endcan
                                            @can('ItemBasicPrice-Create')
                                                <button type="button" class="btn btn-primary mb-4 mr-3" data-bs-toggle="modal"
                                                    data-bs-target="#addItemGroupModal">
                                                    Add Item Basic Price
                                                </button>
                                            @endcan

                                            <!-- Add Item Group Modal -->
                                            <div class="modal fade" id="addItemGroupModal" tabindex="-1"
                                                aria-labelledby="addItemGroupModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <form action="{{ route('item-price.create') }}" method="get">
                                                        @csrf
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="addItemGroupModalLabel">Add
                                                                    Item
                                                                    Price</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label for="item_name_id" class="form-label">Item
                                                                        Name <span class="text-danger">*</span></label>
                                                                    <select class="form-select" id="item_name_id"
                                                                        name="item_name_id" required>
                                                                        <option value="" selected disabled>Select
                                                                            Item
                                                                            Name</option>
                                                                        @foreach ($itemNames as $item)
                                                                            <option value="{{ $item->id }}">
                                                                                {{ $item->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <button type="submit"
                                                                    class="btn btn-primary">Next</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <table class="display stripe row-border order-column" style="width:100%"
                                        id="item_name_price_table">
                                        <thead>
                                            <tr>
                                                <th class="text__left">S. No</th>
                                                <th>Item Name</th>
                                                <th class="text__left">Basic Price</th>
                                                <th>Date</th>
                                                <th>Remark</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($prices as $price)
                                                <tr>
                                                    <td class="text__left">{{ $loop->iteration }}</td>
                                                    <td>{{ $price->itemName->name }}</td>
                                                    <td class="text__left">{{ $price->new_price ?? 'N/A' }}</td>
                                                    <td>{{ date('d-M-Y h:i A', strtotime($price->updated_at)) ?? 'N/A' }}
                                                    </td>
                                                    <td>{{ $price->remark ?? 'N/A' }}</td>
                                                    <td>{{ ucfirst($price->status ?? 'N/A') }}</td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-light border-0" type="button"
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="bi bi-three-dots-vertical"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                @can('ItemBasicPrice-View')
                                                                    <li>
                                                                        <a class="dropdown-item"
                                                                            href="{{ route('item-price.show', $price->id) }}">
                                                                            <i class="bi bi-eye me-2"></i> View
                                                                        </a>
                                                                    </li>
                                                                @endcan
                                                                @if ($price->status == 'pending')
                                                                    @can('ItemBasicPrice-Edit')
                                                                        <li>
                                                                            <a class="dropdown-item"
                                                                                href="{{ route('item-price.edit', $price->id) }}">
                                                                                <i class="bi bi-pencil-square me-2"></i> Edit
                                                                            </a>
                                                                        </li>
                                                                    @endcan
                                                                @endif
                                                                @if ($price->status == 'pending')
                                                                    @can('ItemBasicPrice-Delete')
                                                                        <li>
                                                                            <form
                                                                                action="{{ route('item-price.destroy', $price->id) }}"
                                                                                method="POST">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="button"
                                                                                    class="dropdown-item delete-button">
                                                                                    <i class="bi bi-trash me-2"></i> Delete
                                                                                </button>
                                                                            </form>
                                                                        </li>
                                                                    @endcan
                                                                    @can('ItemBasicPrice-Approve')
                                                                        <li>
                                                                            <form
                                                                                action="{{ route('item-price.approve', $price->id) }}"
                                                                                method="POST">
                                                                                @csrf
                                                                                @method('POST')
                                                                                <button type="button"
                                                                                    class="dropdown-item Approve-button">
                                                                                    <i class="fa-solid fa-check"></i> Approve
                                                                                </button>
                                                                            </form>
                                                                        </li>
                                                                    @endcan
                                                                @endif

                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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

        // for datatale column resize after toggle button clicked
        $(document).ready(function() {
            $("#all-items-tab").on("click", function() {
                setTimeout(function() {
                    $.fn.dataTable.tables({
                        api: true
                    }).columns.adjust();
                }, 200);
            });
            $("#item-price-tab").on("click", function() {
                setTimeout(function() {
                    $.fn.dataTable.tables({
                        api: true
                    }).columns.adjust();
                }, 200);
            });
        });
    </script>

@endsection
