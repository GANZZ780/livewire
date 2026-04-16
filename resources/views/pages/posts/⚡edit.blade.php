<?php

use Livewire\Component;
use App\Models\Post;
use Livewire\WithFileUploads;
use livewire\Attribute\Validate;

new class extends Component
{
    use WithFileUploads;

    public post $post;

    #[validate('nullable|image|max:1024')]
    public $image;
    #[validate('required')]
    public $title;
    #[validate('required')]
    public $content;

    public function mount($id)
    {
        $this->post = post::findOrFail($id);
        $this->title = $this->post->title;
        $this->content = $this->post->content;
    }

    public function update()
    {
        $this->validate();
        if ($this->image) {
            storage::disk('public')->delete($this->post->image);
            $this->image->storeAs('posts', $this->image->hashName(), 'public');
            $imagename = $this->image->hashName();
    } else {
        $imagename = $this->post->image;
    }

    $this->post->update([
        'image' => $imagename,
        'title' => $this->title,
        'content' => $this->content,
     ]);

        session()->flash('message', 'Data berhasil diperbarui.');
        return redirect()->route('posts.index');

    public function render(){
        return $this->view()->layout('layouts.app')->title('Edit Post');
    }

};

?>

<div class="container mt-5 mb-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 rounded shadow-sm">
                <div class="card-body">
                    <form wire:submit.prevent="update" enctype="multipart/form-data">
                        <div class="mb-3 text-center">
                        <label class="form-label">image</label> 
                        <br>
                        <img src="{{asset('/storage/post/'.$post->image)}}" alt="" class="rounded mb-3">
                        <input type="file" class="form-control" wire:model="image">
                        @error('image')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                     </div>
                      <div class="mb-3 text-center">
                        <label class="form-label">title</label> 
                        <br>
                        <img src="{{asset('/storage/post/'.$post->image)}}" alt="" class="rounded mb-3">
                        <input type="text" class="form-control" wire:model="title">
                        @error('title')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                     </div> <div class="mb-3 text-center">
                        <label class="form-label">content</label> 
                        <br>
                        <img src="{{asset('/storage/post/'.$post->image)}}" alt="" class="rounded mb-3">
                        <textarea class="form-control" rows="3" wire:model="content"></textarea>
                        @error('content')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                     </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="/" wire:navigate class="btn btn-secondary">Kembali</a>
                     </form>
                </div>
            </div>
        </div>
    </div>
</div>