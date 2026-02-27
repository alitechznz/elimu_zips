<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Slide;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SlideImageUploader extends Component
{
    use WithFileUploads;

    public $delete_id;
    public $slide_image, $status, $search_keyword;

    protected $rules = [
        'slide_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
        'status' => 'required',
    ];

    public function uploadfn()
    {
       // dd($this->slide_image);
        $this->validate();

        $path = $this->slide_image->store('slides', 'public');

        Slide::create([
            'image_path' => $path,
            'status' => $this->status,
            'uploaded_by' => Auth::user()->name,
        ]);

        // reset fields after upload
        $this->reset(['slide_image', 'status']);

        $this->dispatch('swal:info', title: 'Successfully Added');
    }

    public function confirmDelete($id)
    {
        $this->delete_id = $id;
    }

    public function destroy($id = null)
    {
        $slide = Slide::find($id ?? $this->delete_id);
        if ($slide) {
            Storage::disk('public')->delete($slide->image_path);
            $slide->delete();
        }
        $this->delete_id = null;
    }

    public function render()
    {
        $slides = Slide::when($this->search_keyword, function ($query) {
            $query->where('uploaded_by', 'like', '%' . $this->search_keyword . '%');
        })->latest()->get();

        return view('livewire.slide-image-uploader', compact('slides'))->layout('layouts.app');
    }
}
