<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    public function list()
    {
        $notes = Note::with(['users'])
            ->when(isset(request()->search), function($q) {
                $q->where('title', 'like', '%'.request()->search.'%');
            })
            ->orderByDesc('updated_at')
            ->paginate(); 

        return respondWithData($notes);
    }

    public function store()
    {
        $validated = request()->validate([
            'title' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'file', 'max:2048'],
            'reminder_time' => ['nullable', 'date'],
        ]);

        try {
            DB::beginTransaction();

            if (isset($validated['image'])) {
                $validated['image'] = $validated['image']->store('notes', 'public');
            }

            $note = Note::create($validated);
            $note->users()->attach([1]);

            DB::commit();
            return respondWithData($note, 'Create note success');
        } catch (Exception $e) {
            DB::rollBack();
            return respondError('Create note failed: '. $e->getMessage());
        }
    }

    public function update(Note $note)
    {
        $validated = request()->validate([
            'title' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'file', 'max:2048'],
            'reminder_time' => ['nullable', 'date'],
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['required', 'numeric', 'exists:users,id'],
        ]);

        try {
            DB::beginTransaction();

            if (isset($validated['image'])) {
                if (isset($note->image)) Storage::delete($note->image);
                $validated['image'] = $validated['image']->store('notes', 'public');
            }

            $note->update($validated);

            if (isset($validated['user_ids'])) {
                $note->users()->sync($validated['user_ids']);
            }

            DB::commit();
            return respondWithData($note, 'Update note success');
        } catch (Exception $e) {
            DB::rollBack();
            return respondError('Update note failed: '. $e->getMessage());
        }
    }

    public function delete(Note $note)
    {
        try {
            DB::beginTransaction();

            if (isset($note)) Storage::path($note->image);
            $note->delete();

            DB::commit();
            return respondWithMessage('Delete note success');
        } catch (Exception $e) {
            DB::rollBack();
            return respondError('Delete note failed: '. $e->getMessage());
        }
    }
}
