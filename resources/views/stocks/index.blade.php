@extends('layouts.main')
@section('title', 'Stock Management - Inventory Management')
@section('content')
    <main id="main" class="main">

        @if (session('import_errors'))
            <div class="alert alert-warning mt-3" id="import_errors">
                <strong>Skipped Rows:</strong>
                <ul>
                    @foreach (session('import_errors') as $error)
                        <li>
                            Row {{ $error['row'] }} (Name: {{ $error['name'] }}): {{ $error['error'] }}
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
                        <span class="text text-1">Error</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        @if ($message = Session::get('info'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-exclamation exclamation update"></i>
                    <div class="message">
                        <span class="text text-1">Info</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif




        <div class="dashboard-header pagetitle">
            <h1>Stock Management </h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Stocks</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">


            {{-- <div class="row"> --}}
            {{-- <div class="col-lg-12"> --}}
            {{-- <div class="card p-4"> --}}
            {{-- <div class="row align-items-center"> --}}
            {{-- <div class="col-md-6 mb-3 mb-md-0"> --}}
            {{-- @can('Stock-Import/Export')
                                    <form action="{{ route('stock.import') }}" method="POST" enctype="multipart/form-data"> --}}
            {{-- <p class="mb-3 text-muted">
                                            <strong>Instruction:</strong> Don't try to change Serveyor ID, Month column, edit
                                            only the <strong>Target</strong> and
                                            <strong>Remark</strong> values in the exported Excel file.
                                            Do not change the file format or structure. Then re-import the same file.
                                         </p> --}}


            {{-- <label for="file" class="form-label">File<span class="text-danger"> *</span></label>
                                        @csrf
                                        <input class="form-control" type="file" name="file" accept=".xlsx" required>
                                        @error('file')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                        <div class="mt-2">
                                            <p style="color: red">Note:

                                                Steps :
                                                </br>
                                                1. Click the Export Template button and download the template
                                                </br>
                                                2. Select the file and click the import button
                                                </br>
                                                3.Please ensure the <strong>Excel file</strong> data
                                                is accurate.

                                        </div>
                                        <div class="mt-3">
                                            <button type="submit" class="btn btn-success">Import</button>

                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#exportModal">
                                                Export
                                            </button>
                                        </div>
                                    </form>
                                @endcan --}}
            {{-- </div> --}}
            {{-- </div> --}}
            {{-- </div> --}}
            {{-- </div> --}}

            <div class="col-lg-12 mt-3">

                <div class="card">
                    <div class="card-body">
                        <div class="row mt-5 ">
                            <div class="col-md-6 col-sm-12">
                                <div class="pd-20">
                                    <h4 class="text-blue h4">Stocks</h4>

                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 d-flex justify-content-end ">

                                {{-- <div class="btn-group mx-2">
                                        <button type="button" class="btn btn-success mb-4 mr-3" data-bs-toggle="modal"
                                            data-bs-target="#stockReportModal">
                                            Stock Report
                                        </button>
                                    </div> --}}
                                @can('Stock-Create')
                                    <div class="btn-group">
                                        <a class="btn btn-primary mb-4 mr-3 " href="{{ route('stocks.create') }}">Add New
                                            Stocks</a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                        <!-- Table with stripped rows -->
                        <table class="display stripe row-border order-column" id="stocks_table" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="text__left">S.No</th>
                                    <th>Item Name</th>
                                    <th class="text__left">Item Size (mm)</th>
                                    <th class="text__left">Length</th>
                                    <th class="text__left"> - Inventory Management</th>
                                    <th class="text__left"> - Inventory Management-2</th>
                                    <th class="text__left">Reserved Qty(MT)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stocks as $index => $stock)
                                    <tr>
                                        <td class="text__left">{{ $loop->iteration }}</td>
                                        <td>{{ $stock->itemName->name ?? 'N/A' }}</td>
                                        <td class="text__left">{{ $stock->size->size ?? 'N/A' }} </td>
                                        <td class="text__left">{{ $stock->length ?? 'N/A' }} </td>
                                        <td class="text__left">{{ $stock->sunil_steel ?? '0' }} </td>
                                        <td class="text__left">{{ $stock->sunil_sponge ?? '0' }}</td>
                                        <!-- Button to open modal -->
                                        <td class="text__left">
                                            <button type="button"
                                                class="btn {{ $stock->reserved_qty > 0 ? 'btn-success' : 'btn-info' }} text-white"
                                                data-bs-toggle="modal" data-bs-target="#stockModal{{ $stock->id }}">
                                                {{ $stock->reserved_qty }}
                                            </button>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- End Table with stripped rows -->
                        {{-- -- Saare modals yaha table ke baad --}}
                        @foreach ($stocks as $stock)
                            <div class="modal fade" id="stockModal{{ $stock->id }}" tabindex="-1"
                                aria-labelledby="stockModalLabel{{ $stock->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="stockModalLabel{{ $stock->id }}">
                                                Sales Order Items - {{ $stock->itemName->name ?? '-' }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body overflow-auto" style="max-height: 600px;">
                                            @if ($stock->sauda_items->isNotEmpty())
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>S. No</th>
                                                            <th>Sales Order No</th>
                                                            <th>Item</th>
                                                            <th>Size</th>
                                                            <th>Length</th>
                                                            <th>Quantity (MT)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($stock->sauda_items as $item)
                                                            @if ($item->remaining > 0)
                                                                <tr>
                                                                    <td>{{ $loop->iteration }}</td>
                                                                    <td>
                                                                        <a
                                                                            href="{{ route('sales-order.show', $item->sauda->id) }}">
                                                                            {{ $item->sauda->sauda_number ?? 'N/A' }}
                                                                        </a>
                                                                    </td>
                                                                    <td>{{ $item->item->name ?? 'N/A' }}</td>
                                                                    <td>{{ $item->size->size ?? 'N/A' }}</td>
                                                                    <td>{{ $item->length ?? 'N/A' }}</td>
                                                                    <td>{{ $item->remaining ?? 'N/A' }}</td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            @else
                                                <p>No Sales Order Items Found</p>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
            </div>
        </section>


        <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form id="exportForm" action="{{ route('stocks.template') }}" method="GET"
                    onsubmit="return handleExportSubmit(this)">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exportModalLabel">Export Stock</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="warehouse_id" class="form-label">Select Warehouse<span
                                        class="text-danger">*</span></label>
                                <select name="warehouse_id" id="warehouse_id_input" class="form-control" required>
                                    <option value="" selected disabled>Select Warehouse</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">{{ $warehouse->prefix }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Export</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <script>
            // Handle form submission
            function handleExportSubmit(form) {
                // Check if all required fields are filled
                const isValid = form.checkValidity();

                if (isValid) {
                    // Only proceed if form is valid
                    const modal = bootstrap.Modal.getInstance(document.getElementById('exportModal'));

                    // Hide modal after 5 seconds
                    setTimeout(() => {
                        if (modal) {
                            modal.hide();
                        }
                    }, 1000);

                    return true; // Allow form submission
                }

                // If invalid, let browser show default required messages
                form.reportValidity();
                return false;
            }

            // Reset form when modal is closed
            document.getElementById('exportModal').addEventListener('hidden.bs.modal', function() {
                document.getElementById('exportForm').reset();

                // Reset validation states
                const form = document.getElementById('exportForm');
                form.classList.remove('was-validated');

                // For Bootstrap 5 validation reset
                Array.from(form.elements).forEach(element => {
                    element.classList.remove('is-invalid');
                    element.classList.remove('is-valid');
                });
            });
        </script>

        <!-- Add Dispatch Modal -->
        <div class="modal fade" id="stockReportModal" tabindex="-1" aria-labelledby="stockReportModalLabel"
            aria-hidden="true">
            <div class="modal-dialog "><!-- modal-lg for more space -->
                <form action="{{ route('stock_report_template.download') }}" method="get">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="stockReportModalLabel">Select Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">

                            <!-- Warehouse -->
                            <div class="mb-3">
                                <label for="warehouse_input" class="form-label">Warehouse <span
                                        class="text-danger">*</span></label>
                                <select name="warehouse_id" id="warehouse_input" class="form-select" required>
                                    @foreach ($warehouses as $index => $warehouse)
                                        <option value="{{ $warehouse->id }}" {{ $index == 0 ? 'selected' : '' }}>
                                            {{ $warehouse->prefix }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Group -->
                            {{-- <div class="mb-3">
                                <label for="group_input" class="form-label">Group <span
                                        class="text-danger">*</span></label>
                                <select name="group_name" id="group_input" class="form-select" required>
                                    <option value="All">All </option>
                                    <option value="FSR">FSR </option>
                                    <option value="Light Channel">Light Channel</option>
                                    <option value="Heavy Channel">Heavy Channel</option>
                                    <option value="Beam">Beam</option>
                                </select>
                            </div> --}}

                            <input type="hidden" name="group_name" value="All">

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Download Report</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


    </main><!-- End #main -->

    <script>
        document.querySelector('#stockReportModal form').addEventListener('submit', function() {
            let modal = bootstrap.Modal.getInstance(document.getElementById('stockReportModal'));
            modal.hide();
        });

        $(document).ready(function() {

            $('#exportModal').on('shown.bs.modal', function() {
                $('#user_id_input').select2({
                    dropdownParent: $('#exportModal')
                });
                $('#warehouse_id_input').select2({
                    dropdownParent: $('#exportModal')
                });
            });

            $(document).on('select2:open', () => {
                document.querySelector('.select2-search__field').focus();
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            // Initialize Select2 when stockReportModal is shown
            $('#stockReportModal').on('shown.bs.modal', function() {
                $('#warehouse_input').select2({
                    dropdownParent: $('#stockReportModal'),
                    placeholder: "Select Warehouse",
                    width: '100%' // ensures full width
                });
            });

            // Auto-focus search field when Select2 opens
            $(document).on('select2:open', () => {
                document.querySelector('.select2-search__field').focus();
            });
        });
    </script>

@endsection
