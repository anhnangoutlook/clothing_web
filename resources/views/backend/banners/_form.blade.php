<form method="POST" action="{{ $banner ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" enctype="multipart/form-data" class="max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
    @csrf
    @if ($banner) @method('PUT') @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="text-sm font-medium">{{ __('admin.banners.eyebrow') }}<input name="eyebrow" value="{{ old('eyebrow', $banner?->eyebrow) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium">{{ __('admin.banners.headline') }}<input name="title" value="{{ old('title', $banner?->title) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.banners.subtitle') }}<textarea name="subtitle" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('subtitle', $banner?->subtitle) }}</textarea></label>
        <label class="text-sm font-medium">{{ __('admin.banners.button_text') }}<input name="button_text" value="{{ old('button_text', $banner?->button_text) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium">{{ __('admin.banners.link_url') }}<input name="link_url" value="{{ old('link_url', $banner?->link_url) }}" placeholder="/shop" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium">{{ __('admin.banners.sort_order') }}<input type="number" min="0" max="65535" name="sort_order" value="{{ old('sort_order', $banner?->sort_order ?? 0) }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="flex items-center gap-3 self-end rounded-xl bg-slate-50 px-4 py-3 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner?->is_active ?? true)) class="h-4 w-4 accent-emerald-600"> {{ __('admin.banners.active_homepage') }}</label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.banners.background_image_url') }}<input type="url" name="image_url" value="{{ old('image_url', $banner && str_starts_with($banner->image_url, 'http') ? $banner->image_url : '') }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.banners.upload_background_image') }}<input type="file" name="image_upload" accept="image/*" class="mt-2 block w-full rounded-xl border border-slate-200 p-3"></label>
    </div>
    <div class="mt-7 flex gap-3"><button class="rounded-xl bg-slate-900 px-6 py-3 font-semibold text-white">{{ __('admin.banners.'.($banner ? 'save' : 'create')) }}</button><a href="{{ route('admin.banners.index') }}" class="rounded-xl border border-slate-200 px-6 py-3 font-semibold">{{ __('admin.banners.cancel') }}</a></div>
</form>
