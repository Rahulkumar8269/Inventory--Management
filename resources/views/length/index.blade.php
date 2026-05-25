@extends('layouts.main')
@section('title', 'Item Length Index - Inventory Management')
@section('content')
    <main id="main" class="main">

        <style>
            /* Disable hover effect */
            .no-hover:hover,
            .no-hover:focus,
            .no-hover:active {
                background-color: transparent !important;
                border-color: #0d6efd !important;
                color: #0d6efd !important;
                box-shadow: none !important;
            }
        </style>

        @if ($errors->any())
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-exclamation exclamation update"></i>
                    <div class="message">
                        <span class="text text-1">Validation Error</span>
                        <span class="text text-2">
                            <ul style="padding-left: 20px; margin: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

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




        <div class="dashboard-header pagetitle">
            <h1>Item Length</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Item Length</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">


            <div class="row">

                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <div class="row mt-5 ">
                                <div class="col-md-6 col-sm-12">
                                    <div class="pd-20">
                                        <h4 class="text-blue h4">Item Length</h4>

                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end ">
                                    <div class="btn-group">
                                        {{-- @can('User-create') --}}

                                        {{-- @endcan --}}


                                        <button type="button" class="btn btn-primary mb-4 mr-3" data-bs-toggle="modal"
                                            data-bs-target="#addNewInquerryGroupModal">
                                            Add New Item Length
                                        </button>

                                    </div>
                                </div>
                            </div>
                            <!-- Table with stripped rows -->
                            <table class="display stripe row-border order-column" id="length_table" style="width:100%">

                                <thead>
                                    <tr>
                                        <th class="text__left">S. No</th>
                                        <th class="text__left">Item Length</th>
                                        <th class="text__left">Date</th>
                                        <th>Status</th>
                                        <th>Remark</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($lengths as $length)
                                        <!-- ✏️ Edit Length Modal -->
                                        <div class="modal fade" id="editLengthModal_{{ $length->id }}" tabindex="-1"
                                            aria-labelledby="editLengthModalLabel_{{ $length->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('length.update', $length->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="editLengthModalLabel_{{ $length->id }}">
                                                                Edit Length</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            {{-- Length --}}
                                                            <div class="mb-3">
                                                                <label for="length_{{ $length->id }}"
                                                                    class="form-label">Length <span
                                                                        class="text-danger">*</span></label>
                                                                <input type="text" name="length"
                                                                    id="length_{{ $length->id }}" class="form-control"
                                                                    value="{{ $length->length }}" required>
                                                            </div>

                                                            {{-- Date --}}
                                                            <div class="mb-3">
                                                                <label for="date_{{ $length->id }}"
                                                                    class="form-label">Date</label>
                                                                <input type="date" name="date"
                                                                    id="date_{{ $length->id }}" class="form-control"
                                                                    value="{{ date('Y-m-d', strtotime($length->date ?? 'N/A')) }}">
                                                            </div>

                                                            {{-- Remark --}}
                                                            <div class="mb-3">
                                                                <label for="remark_{{ $length->id }}"
                                                                    class="form-label">Remark</label>
                                                                <textarea name="remark" id="remark_{{ $length->id }}" class="form-control" rows="2"
                                                                    placeholder="Enter remark...">{{ $length->remark }}</textarea>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                        </div>

                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <tr>
                                            <td class="text__left">{{ $loop->iteration }}</td>
                                            <td class="text__left">{{ $length->length }}</td>
                                            <td class="text__left">{{ date('d-M-Y', strtotime($length->date ?? 'N/A')) }}</td>
                                            <td>
                                                @if ($length->deleted_at == null)
                                                    Active
                                                @else
                                                    InActive
                                                @endif
                                            </td>
                                            <td>{{ $length->remark ?? 'N/A' }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-light border-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">




                                                        {{-- 🗑️ Delete Sauda --}}


                                                        @if ($length->deleted_at == null)
                                                            {{-- ✏️ Edit Sauda --}}
                                                            <li>
                                                                <a class="dropdown-item" href="#"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#editLengthModal_{{ $length->id }}">
                                                                    <i class="bi bi-pencil-square me-2"></i> Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <form action="{{ route('length.destroy', $length->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="dropdown-item inactive-button">
                                                                        <i class="fa-solid fa-power-off me-2"></i>
                                                                        InActive
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @else
                                                            <li>
                                                                <form action="{{ route('length.activate', $length->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="dropdown-item activate-button">
                                                                        <i class="fa-solid fa-rotate-right me-2"></i>
                                                                        Active
                                                                    </button>
                                                                </form>

                                                            </li>
                                                        @endif


                                                    </ul>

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

        <!-- Add Item Group Modal -->
        <div class="modal fade" id="addNewInquerryGroupModal" tabindex="-1" aria-labelledby="addNewInquerryGroupLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('length.store') }}" method="post">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addNewInquerryGroupLabel">Add Customer</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            {{-- Length Input --}}
                            <div class="mb-3">
                                <label for="length" class="form-label">Length <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="length" id="length" class="form-control "
                                    placeholder="Enter length" required>

                            </div>

                            {{-- Date Input --}}
                            <div class="mb-3">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" name="date" id="date" class="form-control"
                                    value="{{ date('Y-m-d') }}">


                            </div>

                            {{-- Remark Input --}}
                            <div class="mb-3">
                                <label for="remark" class="form-label">Remark</label>
                                <textarea name="remark" id="remark" class="form-control  " rows="2" placeholder="Enter remark..."> </textarea>

                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


    </main><!-- End #main -->


@endsection
