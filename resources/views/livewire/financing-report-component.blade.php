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
                <h3>Manage Financing Report</h3>
            </div>
            {{-- <div class="col-sm-6 p-0">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">
                        <svg class="stroke-icon">
                            <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a>
                    </li>
                    <li class="breadcrumb-item">Disbursing</li>
                </ol>
            </div> --}}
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

                    <div class="row mb-3">
                        <div class="form-check-size">
                            <div class="form-check form-check-inline radio radio-primary">
                              <input class="form-check-input" id="radioinline1" type="radio" name="radio5" value="option5" checked="">
                              <label class="form-check-label mb-0" for="radioinline1">MAKISIO</label>
                            </div>
                            <div class="form-check form-check-inline radio radio-primary">
                              <input class="form-check-input" id="radioinline2" type="radio" name="radio5" value="option5">
                              <label class="form-check-label mb-0" for="radioinline2">MGAO</label>
                            </div>
                         
                        </div>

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
                                @foreach($typeOptions as $option)
                                    <option value="{{ $option->id }}">{{ $option->name }}</option>
                                @endforeach
                            </select>
                           
                        </div>

                    <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                        <label for="conceptNote">Start Date <span class="text-danger">*</span></label>
                        <input type="date" wire:model="conceptNote" class="form-control @error('conceptNote') is-invalid @enderror" id="conceptNoteId">
                        @error("conceptNote")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                        <label for="conceptNote">End Date <span class="text-danger">*</span></label>
                        <input type="date" wire:model="conceptNote" class="form-control @error('conceptNote') is-invalid @enderror" id="conceptNoteId">
                        @error("conceptNote")
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    </div>
                </div>

                  <div class="row mt-5 mb-3">

                <div class="col-6">
                    <div class="input-group">
                        <input type="search" wire:model.live="search_keyword" class="form-control form-control-sm w-auto"
                               placeholder="Search financing report...">
                    </div>
                </div>
                

                   
                <div class="col-6">


                    <div class="float-end">
                        <a href="" class="btn btn-sm btn-light text-dark active">
                            <i class="fa fa-print"></i> Print Report
                        </a>
                       
                       
                        <a href="" class="btn btn-sm btn-success">
                            <i class="fa fa-download"></i> Export Report
                        </a>
                       

                    </div>
                </div>
               
            </div>

                <div class="table-responsive custom-scrollbar">
                    <table class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm">
                        <thead class="table-light">
                        <tr class="text-capitalize">
                            <th scope="col">SN </th>
                            <th scope="col">Project_Title </th>
                            <th scope="col">Project_Code </th>
                            <th scope="col">Status </th>
                            <th scope="col">Plan_Amount </th>
                            <th scope="col">Government </th>
                            <th scope="col">DP </th>
                            <th scope="col">Total </th>
                            <th scope="col" width="220">Actions</th>
                            
                        </tr>
                        </thead>
                        <tbody x-ref="tbody">
                            <tr>
                                <td>1</td>
                                <td>Title name</td>
                                <td>Code-001</td>
                                <td>Active</td>
                                <td>2,000,000</td>
                                <td>3 Years</td>
                                <td>DP Data</td>
                                <td>2, 000, 000</td>
                                 <td style="display: flex; gap:5px;">
                                   
                                    <a href="#" wire:click="" class="btn btn-sm btn-primary active">
                                        Print
                                    </a>                                
                                    <a href="#" class="btn btn-sm btn-info" wire:click=""
                                       data-bs-toggle="modal" data-bs-target="#deleteModalDisbursement">
                                        View</a>
                                </td>
                            </tr>
                     
                        {{-- @forelse ($financingAgreementDisburbasments as $financingAgreementDisburbasment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $financingAgreementDisburbasment->conceptNote->projectname }}</td>
                                <td>{{ $financingAgreementDisburbasment->financeAgreement->agreement_title }}</td>
                                <td>{{ $financingAgreementDisburbasment->milestone_type }}</td>
                                <td>{{ $financingAgreementDisburbasment->schedule_date ?? 'Not Set' }}</td>
                                <td>{{ $financingAgreementDisburbasment->condition ?? 'Not set' }}</td>
                                <td>{{ $financingAgreementDisburbasment->installment_type }}</td>
                                <td>{{ $financingAgreementDisburbasment->amount }}</td>
                                
                                 <td style="display: flex; gap:5px;">
                                   
                                    <a href="#" wire:click="editDisbursementSchedule({{ $financingAgreementDisburbasment->id }})" class="btn btn-sm btn-success">
                                        Edit
                                    </a>                                
                                    <a href="#" class="btn btn-sm btn-danger" wire:click="deleteConfirmDisbursement({{$financingAgreementDisburbasment->id}})"
                                       data-bs-toggle="modal" data-bs-target="#deleteModalDisbursement">
                                        Delete</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-danger text-center"> No Data Found</td>
                            </tr>
                        @endforelse --}}
                        </tbody>
                    </table>
                    {{-- {{ $financingAgreementDisburbasments->links() }} --}}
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
                            !isNaN(row2)
                                ? row1 - row2
                                : row1.toString().localeCompare(row2);
                        })(
                            this.getCellValue(this.sortAsc ? a : b, index),
                            this.getCellValue(this.sortAsc ? b : a, index)
                        );
                }
            };
        }
    </script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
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
    $(document).ready(function () {
        $('#milestone_type').change(function () {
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
      if (charCode > 31 && (charCode < 48 || charCode > 57) && (charCode < 96 || charCode > 105) && [8, 37, 39, 46, 9, 13].indexOf(charCode) === -1)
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
