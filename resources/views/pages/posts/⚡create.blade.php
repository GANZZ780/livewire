<?php

use Livewire\Component;
use App\Models\Post;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;

new class extends Component {

    use WithFileUploads;

    #[Validate('required|image|max:2048')]
    public $image;

    #[Validate('required')]
    public $title;

    #[Validate('required')]
    public $content;

    public function store()
    {
        $this->validate();

        // simpan file
        $this->image->storeAs('posts', $this->image->hashName(), 'public');

        // ambil nama file
        $imageName = $this->image->hashName();

        // simpan ke database
        Post::create([
            'image' => $imageName,
            'title' => $this->title,
            'content' => $this->content
        ]);

        session()->flash('message', 'Data berhasil masuk');

        return redirect()->route('posts.index');
    }

    public function render()
    {
        return $this->view()
            ->layout('layouts.app')
            ->title('Create Post');
    }
};
?>


<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 rounded shadow-sm">
                <div class="card-body">
                    <form wire:submit.prevent="store" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control" wire:model="image">
                            @error('image')
                              <div class="alert alert-danger mt-2">
                                {{ $message }}
                              </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                                <label class="form-label">title</label>
                            <input type="text" class="form-control" wire:model="title">
                            @error('title')
                              <div class="alert alert-danger mt-2">
                                {{ $message }}
                              </div>
                            @enderror
                        </div>
                              <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea class="form-control" wire:model="content" rows="5"></textarea>
                            @error('content')
                              <div class="alert alert-danger mt-2">
                                {{ $message }}
                              </div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-md btn-primary">simpan</button>
                        <a href="/" wire:navigate class="btn btn-md btn-secondary">kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>