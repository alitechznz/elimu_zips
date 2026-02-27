<div>
    <form wire:submit.prevent="saveProjectProposalIndicatorTarget" class="mb-4">
        <div class="row">
            <!-- Activity ID Dropdown -->
            <div class="col-md-6 mb-2">
                <div class="form-group">
                    <label for="activity_id">Indicator :</label>
                    <select wire:model="project_proposal_indicator" class="form-control @error('project_proposal_indicator') is_invalid @enderror">
                        <option value="">--- choose ---</option>
                        @foreach($project_proposal_indicators as $project_proposal_indicator)
                            <option value="{{ $project_proposal_indicator['id'] }}">{{ $project_proposal_indicator['indicator_name'] }}</option>
                        @endforeach
                    </select>
                    @error('project_proposal_indicator')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <!-- Target Value Input -->
            <div class="col-md-3 mb-2">
                <div class="form-group">
                    <label>Target Value :</label>
                    <input wire:model="target_value" type="text" class="form-control @error('target_value') is_invalid @enderror" placeholder="Target Value">
                    @error('target_value') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <!-- Target Unit Input -->
            <div class="col-md-3 mb-2">
                <div class="form-group">
                    <label>Target Unit :</label>
                    <select wire:model="target_unit" class="form-select @error('target_unit') is_invalid @enderror">
                        <option value="">--- Select ---</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->unit_name }}">{{ $unit->unit_name }}</option>
                        @endforeach
                    </select>
                    @error('target_unit') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="col-md-6 mb-2">
                <div class="form-group">
                    <label>Target Year :</label>
                    <input wire:model="target_year" type="text" class="form-control @error('target_year') is_invalid @enderror" placeholder="Target Year">
                    @error('target_year') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="col-md-6 mb-2">
                <div class="form-group">
                    <label for="indicator_id">Data Source :</label>
                    <select wire:model="data_source" class="form-control @error('data_source') is_invalid @enderror">
                        <option value="">--- choose ---</option>
                        <option value="Routine data">Routine data</option>
                        <option value="Survey">Survey</option>
                        <option value="Census">Census</option>
                        <option value="Research">Research</option>
                        <option value="Other">Other</option>
                    </select>
                    @error('data_source') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <!-- Indicator Name Input -->
            <div class="col-md-6 mb-2">
                <div class="form-group">
                    <label>Frequency of Data Collection :</label>
                    <select wire:model="frequency_data_collection" class="form-control @error('frequency_data_collection') is_invalid @enderror">
                        <option value="">--- choose ---</option>
                        <option value="Monthly">Monthly</option>
                        <option value="Quartely">Quartely</option>
                        <option value="Semesterly">Semesterly</option>
                        <option value="Semiannually">Semiannually</option>
                        <option value="Annually">Annually</option>
                        <option value="2 years">2 years</option>
                        <option value="3 years">3 years</option>
                        <option value="4 years">4 years</option>
                        <option value="5 years">5 years</option>
                        <option value="10 years">10 years</option>
                        <option value="Other">Other</option>
                    </select>
                    @error('frequency_data_collection') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <!-- KPI Definition Input -->
            <div class="col-md-6 mb-2">
                <div class="form-group">
                    <label> Data Collection Method|Instrument :</label>
                    <input wire:model="data_collection_method" type="text" class="form-control @error('data_collection_method') is_invalid @enderror" placeholder="Data Collection Method|Instrument">
                    @error('data_collection_method') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <!-- Means of Verification Textarea -->
            <div class="col-md-12">
                <div class="form-group">
                    <label>Means of Verification:</label>
                    <textarea wire:model="means_verification" class="form-control @error('means_verification') is_invalid @enderror" placeholder="Describe how this will be measured"></textarea>
                    @error('means_verification') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <!-- Assumptions and Risks Textarea -->
            <div class="col-md-12">
                <div class="form-group">
                    <label>Assumptions and Risks:</label>
                    <textarea wire:model="assumption_risk" class="form-control @error('assumption_risk') is_invalid @enderror" placeholder="List any assumptions or risks"></textarea>
                    @error('assumption_risk') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
             <!-- Priority Area ID Dropdown -->
             <div class="col-md-6 mb-2">
                <div class="form-group">
                    <label for="priority_area_id">Frequency of Reporting :</label>
                    <select wire:model="frequency_reporting" class="form-control @error('frequency_reporting') is_invalid @enderror">
                        <option value="">--- choose ---</option>
                        <option value="Monthly">Monthly</option>
                        <option value="Quartely">Quartely</option>
                        <option value="Semesterly">Semesterly</option>
                        <option value="Semiannually">Semiannually</option>
                        <option value="Annually">Annually</option>
                        <option value="2 years">2 years</option>
                        <option value="3 years">3 years</option>
                        <option value="4 years">4 years</option>
                        <option value="5 years">5 years</option>
                        <option value="10 years">10 years</option>
                        <option value="Other">Other</option>
                    </select>
                    @error('frequency_reporting') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <!-- Indicator ID Dropdown -->
            <div class="col-md-6 mb-2">
                <div class="form-group">
                    <label for="priority_area_id">Responsible Organization Level :</label>
                    <select wire:model="responsible_level" class="form-control @error('responsible_level') is_invalid @enderror">
                        <option value="">--- choose ---</option>
                        <option value="Ministry">Ministry</option>
                        <option value="Institution">Institution</option>
                        <option value="LGAs">LGAs</option>
                    </select>
                    @error('responsible_level') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="col-md-6 mb-2">
                <div class="form-group">
                    <label for="priority_area_id">Responsible Organization:</label>
                    <select wire:model="responsible_level" class="form-control @error('responsible_level') is_invalid @enderror">
                        <option value="">--- choose ---</option>
                    </select>
                    @error('responsible_level') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <!-- Submit Button -->
            <div class="col-md-12 text-end mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save"></i> Save
                </button>
            </div>
        </div>
    </form>

    <div class="table-responsive custom-scrollbar">
        <table class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Indicator</th>
                <th scope="col">Data<small class="text-white">_</small>Source<small class="text-white">_</small>Area</th>
                <th scope="col">Target<small class="text-white">_</small>Value<small class="text-white">_</small>Indicator</th>
                <th scope="col">Target<small class="text-white">_</small>Unit<small class="text-white">_</small>Name</th>
                <th scope="col">Target<small class="text-white">_</small>Year<small class="text-white">_</small>Definition</th>
                <th scope="col">Reporting<small class="text-white">_</small>Frequency</th>
                <th scope="col">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($project_proposal_indicator_targets as $indicator)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td class="text-nowrap" title="{{ $indicator->projectProposalIndicator?->indicator_name }}">{{ Str::limit($indicator->projectProposalIndicator?->indicator_name, 100, '...') }}</td>
                    <td class="text-nowrap" >{{ $indicator->data_source }}</td>
                    <td class="text-nowrap" title="{{ $indicator->target_value }}">{{ $indicator->target_value }}</td>
                    <td class="text-nowrap" title="{{ $indicator->target_unit }}">{{ $indicator->target_unit }}</td>
                    <td class="text-nowrap" title="{{ $indicator->target_year }}">{{ $indicator->target_year }}</td>
                    <td>{{ $indicator->frequency_reporting }}</td>

                    <td>
                        <button wire:confirm="Are you sure you want to delete indicator" wire:click="deleteProjectProposalIndicator({{ $indicator->id }})" class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
