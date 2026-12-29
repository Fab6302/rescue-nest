# Optional second pet image · live coding exercise

The shipped form supports a single photo. Use a practice copy for this extension. Keep the second image out of public/ and check visibility for every request.

1. In resources/views/editor.blade.php put a second file input inside the multipart form.

~~~blade
@if($kind === 'pet')
    <label>Second photo
        <input type="file" name="photo2" accept="image/jpeg,image/png,image/webp">
    </label>
@endif
~~~

2. In CommunityController::input before validation, add the rule below. Include 'photo2' in the existing except list so the uploaded object itself never goes into the JSON.

~~~php
if ($kind === 'pet') {
    $rules['photo2'] = ['nullable','file','image','mimes:jpg,jpeg,png,webp','max:4096'];
}
~~~

3. In update() before fill(), preserve the existing key when editing the profile.

~~~php
if ($entry->kind === 'pet' && isset($entry->details['second_photo'])) {
    $data['details']['second_photo'] = $entry->details['second_photo'];
}
~~~

4. At the **start** of photo(), before the return for an empty primary input, handle the optional image. The application's setup creates this directory.

~~~php
if ($entry->kind === 'pet' && $request->hasFile('photo2')) {
    $file = $request->file('photo2');
    $name = $file->hashName();
    $folder = storage_path('app/community-photos/');
    abort_unless(move_uploaded_file($file->getPathname(), $folder.$name), 500);
    $previous = $entry->details['second_photo'] ?? null;
    $entry->details = array_merge($entry->details ?? [], ['second_photo' => $name]);
    if ($previous) {
        DB::afterCommit(fn () => \Illuminate\Support\Facades\File::delete($folder.basename($previous)));
    }
}
~~~

5. Inside media(), immediately after canView(), return the second file when requested.

~~~php
if ($request->query('slot') === 'second') {
    $name = $entry->details['second_photo'] ?? '';
    abort_unless($entry->kind === 'pet' && $name, 404);
    $path = storage_path('app/community-photos/'.basename($name));
    abort_unless(is_file($path), 404);
    return response()->file($path, ['Cache-Control'=>'private, no-store']);
}
~~~

6. In entry.blade.php add 'second_photo' to except('rescuer_id', 'second_photo') and add this next to the primary image.

~~~blade
@if($entry->kind === 'pet' && !empty($entry->details['second_photo']))
    <img class="detail-photo" src="/entry/{{ $entry->id }}/photo?slot=second" alt="Second pet photo">
@endif
~~~

Test a new pet with two files, an existing pet with only the second file changed, an edit with neither changed, a non-image rejection and another member's edit attempt. For a larger gallery use a dedicated photo table and a cleanup strategy for failed transactions.
