<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /** Files arrive in small pieces, so PHP's upload limits never apply to the whole file. */
    public function chunk(Request $request)
    {
        $max = config('media.max_mb') * 1024 * 1024;
        $data = $request->validate([
            'upload' => 'required|uuid',
            'name' => 'required|string|max:200',
            'size' => "required|integer|min:1|max:$max",
            'offset' => 'required|integer|min:0',
            'chunk' => 'required|file|max:1100',
        ], ['size.max' => 'Files can be up to '.config('media.max_mb').' MB.']);

        $extension = strtolower(pathinfo($data['name'], PATHINFO_EXTENSION));
        $folder = collect(config('media.types'))->search(fn ($list) => in_array($extension, $list, true));
        abort_if($folder === false, 422, 'That file type is not allowed.');

        $parts = storage_path('app/chunks');
        File::ensureDirectoryExists($parts);
        $part = $parts.'/'.$request->user()->id.'-'.$data['upload'].'.part';

        if ((int) $data['offset'] === 0) {
            // Clear uploads abandoned more than a day ago.
            foreach (File::files($parts) as $old) {
                if ($old->getMTime() < time() - 86400) {
                    File::delete($old->getPathname());
                }
            }
            File::delete($part);
        }

        clearstatcache();
        abort_unless((File::exists($part) ? filesize($part) : 0) === (int) $data['offset'], 409, 'Upload out of step. Try again.');
        File::append($part, $request->file('chunk')->get());
        clearstatcache();
        $received = filesize($part);

        if ($received < $data['size']) {
            return response()->json(['received' => $received]);
        }

        if ($received > $data['size']) {
            File::delete($part);
            abort(422, 'The file did not arrive intact.');
        }

        $path = config('media.dir').'/'.Str::ulid().'.'.$extension;
        File::ensureDirectoryExists(public_path(config('media.dir')));
        File::move($part, public_path($path));
        Media::create(['name' => $data['name'], 'path' => $path, 'folder' => $folder, 'bytes' => $received]);

        return response()->json(['received' => $received, 'done' => true], 201);
    }

    public function destroy(Media $media)
    {
        File::delete(public_path($media->path));
        $media->delete();

        return response()->noContent();
    }
}
