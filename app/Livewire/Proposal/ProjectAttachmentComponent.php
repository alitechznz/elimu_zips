<?php

namespace App\Livewire\Proposal;

use App\Models\ConceptNote;
use App\Models\ProjectProposalAttachment;
use App\Models\User;
use App\Notifications\ConceptNoteNotification;
use App\Models\ConceptNoteFinanceArrangement;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProjectAttachmentComponent extends Component
{
    use WithFileUploads;
    public $project_proposal_attachments = [];
    public $proposal_attachment_name, $proposal_attachment_type, $proposal_attachment_file, $project_proposal_outputs;
    public $concept_note_id, $type = null;
    protected $listeners = ['outputSaved' => 'updateOutput'];
    public $rowss;

    public function mount($concept_note_id, $type){
        $this->concept_note_id = $concept_note_id;
        $this->type = $type;

        $this->project_proposal_attachments = ProjectProposalAttachment::where('concept_note_id', $concept_note_id)->get();
    }

    public function updateOutput($outputs){
        $this->project_proposal_outputs = $outputs;
    }
    public function saveProjectProposalAttachment()
    {
       $this->validate([
            'proposal_attachment_name' => 'required|string|max:1000',
            'proposal_attachment_type' => 'required|string|max:1000',
            'proposal_attachment_file' => 'required|file|mimes:pdf', // 10MB
        ]);

        if (!$this->proposal_attachment_file) {
            $this->dispatch('swal:error', title: 'Please choose a file first!');
            return;
        }
        //dd($this->proposal_attachment_file);

        $file_path = $this->proposal_attachment_file->store('proposal_attachments', 'public');

        ProjectProposalAttachment::create([
            'concept_note_id' => $this->concept_note_id,
            'attachment_name' => $this->proposal_attachment_name,
            'type' => $this->proposal_attachment_type,
            'file_path' => $file_path,
        ]);

        $this->dispatch('isFinished', 'step 11');
        $this->dispatch('swal:info', title: 'Attachment Saved Successfully!');
        $this->resetProposalAttachmentInputFields();
        $this->project_proposal_attachments = ProjectProposalAttachment::where('concept_note_id', $this->concept_note_id)->get();
    }

    public function deleteAttachment(ProjectProposalAttachment $attachment)
    {
        $attachment->delete();
        $this->dispatch('swal:info', title: 'Attachment Deleted Successfully!');
        $this->project_proposal_attachments = ProjectProposalAttachment::where('concept_note_id', $this->concept_note_id)->get();
    }

    private function resetProposalAttachmentInputFields()
    {
        $this->proposal_attachment_name = $this->proposal_attachment_type = $this->proposal_attachment_file = '';
        $this->proposal_attachment_file = null; // ✅ not ''
    }

    public function proposalFinish()
    {
        $concept_note = ConceptNote::find($this->concept_note_id);
        $rowss = ConceptNoteFinanceArrangement::where('concept_note_id', $this->concept_note_id)->get();
        if ($concept_note) {
            if ($concept_note?->projectLocations->count() < 0) {
                $this->dispatch('swal:error', title: 'Location Not Entered');
            } elseif(!$concept_note?->explaination()->whereNotNull('justification')->exists()){
                $this->dispatch('swal:error', title: 'Project Details Not Entered');
            } elseif(!$concept_note?->explaination()->whereNotNull('outputs')->exists()){
                $this->dispatch('swal:error', title: 'Project Outcome Not Entered');
            } elseif(!$rowss){
                $this->dispatch('swal:error', title: 'Financial Not Entered');
            } elseif($concept_note?->projectPrograms->count() < 0 and $concept_note->class == "Program") {
                $this->dispatch('swal:error', title: 'Program Project Not Entered');
            }elseif($concept_note?->projectProposalOutcomes->count() < 0){
                $this->dispatch('swal:error', title: 'Proposal Outcome Not Entered');
            } elseif($concept_note?->projectProposalOutputs->count() < 0){
                $this->dispatch('swal:error', title: 'Proposal Output Not Entered');
            } elseif($concept_note?->projectProposalActivities->count() < 0){
                $this->dispatch('swal:error', title: 'Activity Not Entered');
            } elseif ($concept_note?->projectProposalIndicators->count() < 0){
                $this->dispatch('swal:error', title: 'Indicator Not Entered');
            } elseif ($concept_note?->projectProposalIndicatorTargets->count() < 0){
                $this->dispatch('swal:error', title: 'Indicator Target Not Entered');
            } elseif ($concept_note?->projectProposalAttachments->count() < 0){
                $this->dispatch('swal:error', title: 'Attachment Not Entered');
            } else {
                // dd("ali");
                $concept_note->process_status = 0;
                //$concept_note->type = "Proposal";
                $concept_note->save();

                $this->dispatch('swal:info', title: 'Process Finished');
                return redirect()->route('proposal-list');
            }
        } else {
            $this->dispatch('swal:error', title: 'Process Not Finished');

        }
    }
    public function render()
    {
        return view('livewire.proposal.project-attachment-component');
    }
}
