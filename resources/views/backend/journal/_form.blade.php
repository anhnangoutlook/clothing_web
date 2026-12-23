<form method="POST" action="{{ $post ? route('admin.journal.update', $post) : route('admin.journal.store') }}" enctype="multipart/form-data" class="max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
    @csrf
    @if ($post) @method('PUT') @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="text-sm font-medium">{{ __('admin.journal.title_label') }}<input name="title" value="{{ old('title', $post?->title) }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium">{{ __('admin.journal.slug') }}<input name="slug" value="{{ old('slug', $post?->slug) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"><span class="mt-1 block text-xs font-normal text-slate-500">{{ __('admin.journal.slug_help') }}</span></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.journal.excerpt') }}<textarea name="excerpt" rows="2" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('excerpt', $post?->excerpt) }}</textarea></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.journal.body') }}<textarea name="body" rows="12" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('body', $post?->body) }}</textarea></label>
        <label class="text-sm font-medium">{{ __('admin.journal.image_url') }}<input type="url" name="image_url" value="{{ old('image_url', $post?->image_url && str_starts_with($post->image_url, 'http') ? $post->image_url : '') }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium">{{ __('admin.journal.upload_image') }}<input type="file" name="image_upload" accept="image/*" class="mt-2 block w-full rounded-xl border border-slate-200 p-3"></label>
        <label class="text-sm font-medium">{{ __('admin.journal.publish_date') }}<input type="datetime-local" name="published_at" value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="flex items-center gap-3 self-end rounded-xl bg-slate-50 px-4 py-3 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $post?->is_active ?? true)) class="h-4 w-4 accent-emerald-600"> {{ __('admin.journal.published_storefront') }}</label>
    </div>
    <div class="mt-7 flex gap-3"><button class="rounded-xl bg-slate-900 px-6 py-3 font-semibold text-white">{{ __('admin.journal.'.($post ? 'save_post' : 'create_post')) }}</button><a href="{{ route('admin.journal.index') }}" class="rounded-xl border border-slate-200 px-6 py-3 font-semibold">{{ __('admin.journal.cancel') }}</a></div>
</form>
