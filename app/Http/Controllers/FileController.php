<?php

namespace App\Http\Controllers;

use App\Models\FileItem;
use App\Models\FileLog;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FileController extends Controller
{
    public function index()
    {
        $files = FileItem::with('folder')->latest()->get();
        $folders = Folder::latest()->get();

        return view('files.index', compact('files', 'folders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
            'title' => 'required|string|max:255',
            'folder_id' => 'nullable',
            'tags' => 'nullable|string|max:255',
            'access_type' => 'required|string',
        ]);

        $uploadedFile = $request->file('file');

        $safeName = time() . '_' . Str::random(12) . '.' . $uploadedFile->getClientOriginalExtension();

        $path = $uploadedFile->storeAs('uploads', $safeName, 'public');

        $file = FileItem::create([
            'folder_id' => $request->folder_id,
            'title' => $request->title,
            'original_name' => $uploadedFile->getClientOriginalName(),
            'file_name' => $safeName,
            'file_path' => $path,
            'file_type' => $uploadedFile->getClientOriginalExtension(),
            'file_size' => $uploadedFile->getSize(),
            'tags' => $request->tags,
            'version' => 1,
            'access_type' => $request->access_type,
            'share_token' => Str::random(32),
            'is_shared' => false,
        ]);

        FileLog::create([
            'file_item_id' => $file->id,
            'action' => 'Upload',
            'description' => 'Yeni fayl sistemə yükləndi.',
        ]);

        return redirect()->back()->with('success', 'Fayl uğurla yükləndi!');
    }

    public function download($id)
    {
        $file = FileItem::findOrFail($id);

        FileLog::create([
            'file_item_id' => $file->id,
            'action' => 'Download',
            'description' => 'Fayl endirildi.',
        ]);

        return response()->download(storage_path('app/public/' . $file->file_path), $file->original_name);
    }

    public function share($id)
    {
        $file = FileItem::findOrFail($id);

        $file->update([
            'is_shared' => true,
        ]);

        FileLog::create([
            'file_item_id' => $file->id,
            'action' => 'Share',
            'description' => 'Paylaşım linki aktiv edildi.',
        ]);

        return redirect()->back()->with('success', 'Paylaşım linki yaradıldı!');
    }

    public function destroy($id)
    {
        $file = FileItem::findOrFail($id);

        FileLog::create([
            'file_item_id' => $file->id,
            'action' => 'Delete',
            'description' => 'Fayl sistemdən silindi.',
        ]);

        $file->delete();

        return redirect()->back()->with('success', 'Fayl silindi!');
    }
}