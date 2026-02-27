<div x-data="data()" class="m-2">
    <style>
        .compact .btn {
            padding-bottom: 1.3pt;
            padding-top: 1.3pt;
        }

        .compact td {
            padding-bottom: 1.3pt;
            padding-top: 1.3pt;
        }

        .card-footer.bg-white {
            border-top: 1px solid #dee2e6;
            background-color: #fff;
            padding: 1rem;
        }
    </style>

    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6 p-0">
                    <h3>Manage Project Evaluation</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid default-dashboard">
        <div class="card">
            <div class="card-body">
                <div class="container-fluid">
                    <div class="page-title">
                        {{-- <div class="row">
                                <div class="col-sm-6 p-0">
                                    <h3>Financing Agreement Disbursement</h3>
                                </div>
                            </div> --}}
                    </div>

                    <div class="row">
                        <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label for="searchBy">Select By <span class="text-danger">*</span></label>
                            <select wire:model.live="searchType" id="searchBy" class="form-control">
                                <option value="">--Select search type--</option>
                                <option value="Ministry">Ministry</option>
                                <option value="Sponsor">Sponsor</option>
                                <option value="Sector">Sector</option>
                                <option value="KPI">KPI</option>
                                {{-- <option value="Sector">Institution</option> --}}
                                {{-- <option value="Budget term">Budget year</option> --}}
                            </select>
                        </div>

                        <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label for="selectType">Select type <span class="text-danger">*</span></label>
                            <select wire:model="selectedType" id="selectType" class="form-control">
                                <option value="">--Select search type--</option>
                                @foreach ($typeOptions as $option)
                                    <option value="{{ $option->id }}">{{ $option->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-4 col-md-4 col-lg-4">
                            <!-- Search Button -->
                            <button type="button" wire:click.prevent="" class="btn btn-success">Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-5">
            <div class="card-body">
                <div class="container-fluid">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-sm-6 p-0">
                                <h3>Project Details</h3>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-6">
                            {{-- <label for="conceptNote">Start Date <span class="text-danger">*</span></label> --}}
                            <textarea class="form-control" id="" wire:model.defer="initiateComment" rows="5"></textarea>
                            @error('conceptNote')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="page-title">
                                <div class="row">
                                    <div class="col-sm-6 p-0">
                                        <h3>Documentations</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6 p-0">
                                    <p>Concept Note pdf</p>
                                    <p>Proposal pdf</p>
                                    <p>Screening report pdf</p>
                                    <p>Appraisal pdf</p>
                                    <p>Other Attachments</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-6">
                            <div class="card o-hidden">
                                <div class="card-header">
                                    <h4>National Plan</h4>
                                    <div class="card-header-center-icon" style="margin-left:0%;">
                                        <div class="dropdown">
                                            <button class="btn dropdown-toggle" id="dropdownMenuButton" type="button"
                                                data-bs-toggle="dropdown">Budget Year</button>
                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" href="#">2024/25</a>
                                                <a class="dropdown-item"href="#">2023/24</a>
                                                <a class="dropdown-item" href="#">2022/23</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bar-chart-widget">
                                    <div class="bottom-content card-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <div id="chart-widget4"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card o-hidden">
                                <div class="card-header">
                                    <h4>Project Progress Status</h4>
                                    <div class="card-header-center-icon" style="margin-left:0%;">
                                        <div class="dropdown">
                                            <button class="btn dropdown-toggle" id="dropdownMenuButton" type="button"
                                                data-bs-toggle="dropdown">Budget Year</button>
                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" href="#">2024/25</a>
                                                <a class="dropdown-item" href="#">2023/24</a>
                                                <a class="dropdown-item" href="#">2022/23</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    function data() {
        return {
            sortBy: "",
            sortAsc: false,
            sortByColumn($event) {
                if (this.sortBy === $event.target.innerText) {
                    if (this.sortAsc) {
                        this.sortBy = "";
                        this.sortAsc = false;
                    } else {
                        this.sortAsc = !this.sortAsc;
                    }
                } else {
                    this.sortBy = $event.target.innerText;
                }

                this.getTableRows()
                    .sort(
                        this.sortCallback(
                            Array.from($event.target.parentNode.children).indexOf(
                                $event.target
                            )
                        )
                    )
                    .forEach((tr) => {
                        this.$refs.tbody.appendChild(tr);
                    });
            },
            getTableRows() {
                return Array.from(this.$refs.tbody.querySelectorAll("tr"));
            },
            getCellValue(row, index) {
                return row.children[index].innerText;
            },
            sortCallback(index) {
                return (a, b) =>
                    ((row1, row2) => {
                        return row1 !== "" &&
                            row2 !== "" &&
                            !isNaN(row1) &&
                            !isNaN(row2) ?
                            row1 - row2 :
                            row1.toString().localeCompare(row2);
                    })(
                        this.getCellValue(this.sortAsc ? a : b, index),
                        this.getCellValue(this.sortAsc ? b : a, index)
                    );
            }
        };
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var yesCheckbox = document.getElementById('yesAvailable');
        var noCheckbox = document.getElementById('noAvailable');

        yesCheckbox.addEventListener('change', function() {
            if (this.checked) {
                noCheckbox.checked = false;
            }
        });

        noCheckbox.addEventListener('change', function() {
            if (this.checked) {
                yesCheckbox.checked = false;
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#milestone_type').change(function() {
            var selectedType = $(this).val();
            // Hide all fields initially
            $('#scheduled_date_container').hide();
            $('#condition_container').hide();

            // Show the appropriate field based on the selection
            if (selectedType === 'time') {
                $('#scheduled_date_container').show();
            } else if (selectedType === 'condition') {
                $('#condition_container').show();
            }
        });
    });
</script>



<script>
    function isNumberKey(evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        // Allow only numeric keys and backspace, delete, left & right arrows, enter and tab
        if (charCode > 31 && (charCode < 48 || charCode > 57) && (charCode < 96 || charCode > 105) && [8, 37, 39, 46, 9,
                13
            ].indexOf(charCode) === -1)
            return false;
        return true;
    }

    function formatNumber(input) {
        let value = input.value.replace(/,/g, '');
        let formatted = Number(value).toLocaleString();
        if (!isNaN(parseFloat(value)) && isFinite(value)) {
            input.value = formatted;
        }
    }
</script>

@push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.on('closeModal', (event) => {
                $('#modal-resourcetracking').modal('hide')
            });
        });
    </script>
@endpush
</div>
