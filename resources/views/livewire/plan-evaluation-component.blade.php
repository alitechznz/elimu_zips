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
                <h3>Manage Plan Evaluation</h3>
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


                        <div class="mb-4 col-sm-4 col-md-4 col-lg-4">
                            <label for="searchBy">Plan <span class="text-danger">*</span></label>
                            <select id="searchBy" wire:model.live="selectedPlanId" class="form-control">
                                <option value="">--Select search type--</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                                @endforeach
                            </select>
                          
                        </div>

                 
                       
    
                        <div class="mb-4 col-sm-4 col-md-4 col-lg-4">
                            <label for="selectType">Goal/Priority Area <span class="text-danger">*</span></label>
                            <select wire:model.live="selectedType" id="selectType" class="form-control">
                                <option value="">--Select search type--</option>
                                @foreach($goalPriorityOptions as $option)
                                    <option value="{{ $option->id }}">{{ $option->name }}</option>
                                @endforeach
                            </select>
                           
                        </div>

                        <div class="mb-4 col-sm-4 col-md-4 col-lg-4">
                            <label for="selectedKPI">Indicator(KPI) <span class="text-danger">*</span></label>
                            <select wire:model="selectedKPI" id="selectedKPI" class="form-control">
                                <option value="">--Select KPI--</option>
                                @foreach($kpis as $kpi)
                                    <option value="{{ $kpi->id }}">{{ $kpi->name }}</option>
                                @endforeach
                            </select>
                           
                        </div>

                    </div>
                </div>

                  <div class="row mt-5 mb-3">

                <div class="col-6">
                    <div class="input-group">
                        <input type="search" wire:model.live="search_keyword" class="form-control form-control-sm w-auto"
                               placeholder="Type here to Search...">
                    </div>
                </div>
            
               
            </div>

                <div class="table-responsive custom-scrollbar">
                    <table class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm">
                        <thead class="table-light">
                        <tr class="text-capitalize">
                            <th scope="col">SN </th>
                            <th scope="col">Title </th>
                            <th scope="col">Code </th>
                            <th scope="col">Status </th>
                            <th scope="col">Implementor </th>
                            <th scope="col">Target/Result remained </th>
                            <th scope="col" width="220">Actions</th>
                            
                        </tr>
                        </thead>
                        <tbody x-ref="tbody">
                            <tr>
                                <td>1</td>
                                <td>Title name</td>
                                <td>Code-001</td>
                                <td>Active</td>
                                <td>Developer</td>
                                <td>3 Years</td>
                                 <td style="display: flex; gap:5px;">
                                   
                                    <a href="#" wire:click="" class="btn btn-sm btn-info">
                                        View
                                    </a>                                
                                    <a href="#" class="btn btn-sm btn-success" wire:click=""
                                       data-bs-toggle="modal" data-bs-target="#deleteModalDisbursement">
                                        Download</a>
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
