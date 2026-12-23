@extends('backend.layouts.app')

@section('title', __('admin.cashier.title'))
@section('heading', __('admin.cashier.heading'))

@section('content')
<div x-data="posWorkspace()" class="space-y-6">
    @if ($receiptOrder)
        <section id="receipt-preview" class="rounded-2xl border border-slate-200 bg-white p-7">
            <div class="mx-auto max-w-sm text-center"><p class="text-xl font-black tracking-[.2em]">FASHION</p><p class="mt-1 text-xs text-slate-500">{{ __('admin.cashier.receipt') }}</p><div class="my-4 border-y border-dashed border-slate-300 py-3 text-left text-xs"><p>{{ __('admin.cashier.receipt_number', ['number' => $receiptOrder->order_number]) }}</p><p>{{ __('admin.cashier.date', ['date' => $receiptOrder->created_at->format('M d, Y H:i')]) }}</p><p>{{ __('admin.cashier.payment', ['method' => __('admin.cashier.method_'.$receiptOrder->payment_method), 'status' => __('admin.cashier.payment_'.$receiptOrder->payment_status)]) }}</p></div>
                <div class="divide-y divide-slate-100 text-left">@foreach ($receiptOrder->items as $item)<div class="flex justify-between gap-3 py-2 text-sm"><span>{{ $item->product_name }} × {{ $item->quantity }}<span class="block text-xs text-slate-500">{{ $item->size }} {{ $item->color }}</span></span><span>${{ number_format($item->unit_price * $item->quantity, 2) }}</span></div>@endforeach</div><div class="mt-3 flex justify-between border-t border-dashed border-slate-300 pt-3 font-bold"><span>{{ __('admin.cashier.total') }}</span><span>${{ number_format($receiptOrder->total, 2) }}</span></div><p class="mt-5 text-xs text-slate-500">{{ __('admin.cashier.thank_you') }}</p>
            </div>
            <button type="button" onclick="window.print()" class="mt-5 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white print:hidden">{{ __('admin.cashier.print_receipt') }}</button>
        </section>
    @endif
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl bg-emerald-500 p-5 text-white"><p class="text-sm text-white/80">{{ __('admin.cashier.shift_sales') }}</p><p class="mt-2 text-3xl font-bold">${{ number_format(\App\Models\Order::where('payment_status', 'paid')->whereDate('created_at', today())->sum('total'), 2) }}</p></div>
        <div class="rounded-2xl bg-sky-500 p-5 text-white"><p class="text-sm text-white/80">{{ __('admin.cashier.online_ordered') }}</p><p class="mt-2 text-3xl font-bold">{{ $orders->count() }}</p></div>
        <div class="rounded-2xl bg-amber-500 p-5 text-white"><p class="text-sm text-white/80">{{ __('admin.cashier.products_available') }}</p><p class="mt-2 text-3xl font-bold">{{ $products->count() }}</p></div>
    </div>
    <div class="grid items-start gap-6 xl:grid-cols-[1.4fr_1fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3"><div><h2 class="text-lg font-semibold">{{ __('admin.cashier.walk_in_checkout') }}</h2><p class="text-sm text-slate-500">{{ __('admin.cashier.choose_products') }}</p></div><input x-model="search" placeholder="{{ __('admin.cashier.search_products') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm"></div>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ($products as $product)
                    <button type="button" x-show="!search || @js(strtolower($product->name)).includes(search.toLowerCase())" @click="add({{ $product->id }})" class="overflow-hidden rounded-xl border border-slate-200 text-left transition hover:border-emerald-400 hover:shadow-sm">
                        @if ($product->image)<img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image) }}" alt="" class="aspect-[4/3] w-full object-cover">@else<div class="grid aspect-[4/3] place-items-center bg-slate-100 text-4xl text-slate-400">♧</div>@endif
                        <span class="block p-3"><span class="block truncate text-sm font-semibold">{{ $product->name }}</span><span class="mt-1 flex justify-between text-xs text-slate-500"><span>${{ number_format($product->effectivePrice(), 2) }}</span><span>{{ __('admin.cashier.units_left', ['count' => $product->stock]) }}</span></span></span>
                    </button>
                @endforeach
            </div>
            @if ($products->isEmpty())<p class="rounded-xl bg-slate-50 p-8 text-center text-sm text-slate-500">{{ __('admin.cashier.no_available_products') }}</p>@endif
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
            <div class="flex items-center justify-between"><div><h2 class="text-lg font-semibold">{{ __('admin.cashier.current_sale') }}</h2><p class="text-sm text-slate-500">{{ __('admin.cashier.walk_in_customer') }}</p></div><button type="button" @click="cart = []" class="text-sm text-rose-600">{{ __('admin.cashier.clear') }}</button></div>
            <div class="mt-4 divide-y divide-slate-100">
                <template x-for="(item, index) in cart" :key="`${item.product_id}:${item.variant_id}`">
                    <div class="flex items-start justify-between gap-3 py-3"><div class="min-w-0"><p class="truncate text-sm font-semibold" x-text="item.name"></p><p class="text-xs text-slate-500" x-text="`${item.size} ${item.color}`"></p><div class="mt-2 flex items-center gap-2"><button type="button" @click="item.quantity = Math.max(1, item.quantity - 1)" class="grid h-7 w-7 place-items-center rounded-full bg-slate-100">−</button><span class="text-xs" x-text="item.quantity"></span><button type="button" @click="item.quantity++" class="grid h-7 w-7 place-items-center rounded-full bg-slate-100">+</button><button type="button" @click="cart.splice(index, 1)" class="ml-1 text-xs text-rose-500">{{ __('admin.cashier.remove') }}</button></div></div><span class="shrink-0 text-sm font-semibold" x-text="`$${(item.price * item.quantity).toFixed(2)}`"></span></div>
                </template>
                <p x-show="cart.length === 0" class="py-9 text-center text-sm text-slate-400">{{ __('admin.cashier.select_products') }}</p>
            </div>
            <div class="mt-4 border-t border-slate-200 pt-4"><div class="flex justify-between font-semibold"><span>{{ __('admin.cashier.total') }}</span><span x-text="`$${total.toFixed(2)}`"></span></div><button type="button" @click="paymentOpen = true" :disabled="cart.length === 0" class="mt-5 w-full rounded-xl bg-emerald-500 px-5 py-3 font-semibold text-white disabled:cursor-not-allowed disabled:opacity-40">{{ __('admin.cashier.continue_payment') }}</button></div>
        </section>
    </div>
    <section class="grid gap-6 xl:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7"><h2 class="text-lg font-semibold">{{ __('admin.cashier.online_orders') }}</h2><div class="mt-4 divide-y divide-slate-100">@forelse ($orders as $order)<div class="flex items-center justify-between gap-3 py-3 text-sm"><div><p class="font-semibold">{{ $order->order_number }}</p><p class="text-xs text-slate-500">{{ __('admin.cashier.order_items_age', ['count' => $order->items->sum('quantity'), 'time' => $order->created_at->diffForHumans()]) }}</p></div><span class="rounded-full bg-amber-50 px-3 py-1 text-xs text-amber-700">{{ __('admin.orders.'.$order->status) }}</span></div>@empty<p class="py-5 text-sm text-slate-500">{{ __('admin.cashier.no_orders_fulfillment') }}</p>@endforelse</div></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7"><h2 class="text-lg font-semibold">{{ __('admin.cashier.refund_exchange_lookup') }}</h2><form method="GET" action="{{ route('cashier.index') }}" class="mt-4 flex gap-2"><input name="lookup" value="{{ $lookup }}" placeholder="{{ __('admin.cashier.enter_order_number') }}" class="min-w-0 flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm"><button class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">{{ __('admin.cashier.find_order') }}</button></form>
            @if ($lookup)@if ($lookupOrder)<div class="mt-4 rounded-xl bg-slate-50 p-4"><p class="font-semibold">{{ $lookupOrder->order_number }} · ${{ number_format($lookupOrder->total, 2) }}</p><p class="mt-1 text-xs text-slate-500">{{ __('admin.cashier.payment_status', ['payment' => __('admin.cashier.payment_'.$lookupOrder->payment_status), 'status' => __('admin.orders.'.$lookupOrder->status)]) }}</p>@if($lookupOrder->payment_status === 'paid' && $lookupOrder->status !== 'refunded')<form method="POST" action="{{ route('cashier.exchange') }}" class="mt-3">@csrf<input type="hidden" name="order_number" value="{{ $lookupOrder->order_number }}"><button class="rounded-lg bg-rose-500 px-4 py-2 text-xs font-semibold text-white">{{ __('admin.cashier.mark_refund_exchange') }}</button></form>@endif</div>@else<p class="mt-4 text-sm text-rose-600">{{ __('admin.cashier.order_not_found') }}</p>@endif @endif
        </div>
    </section>
    <div x-cloak x-show="paymentOpen" class="fixed inset-0 z-50 grid place-items-center bg-slate-950/50 p-4">
        <div @click.outside="paymentOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
            <div class="flex items-center justify-between"><h2 class="text-xl font-semibold">{{ __('admin.cashier.payment_method') }}</h2><button @click="paymentOpen = false" class="text-2xl text-slate-400">×</button></div>
            <p class="mt-2 text-sm text-slate-500">{{ __('admin.cashier.total_due') }} <strong class="text-slate-900" x-text="`$${total.toFixed(2)}`"></strong></p>
            <form method="POST" action="{{ route('cashier.checkout') }}" class="mt-5">@csrf
                <template x-for="(item, index) in cart" :key="`${item.product_id}:${item.variant_id}`"><span><input type="hidden" :name="`items[${index}][product_id]`" :value="item.product_id"><input type="hidden" :name="`items[${index}][variant_id]`" :value="item.variant_id || ''"><input type="hidden" :name="`items[${index}][quantity]`" :value="item.quantity"></span></template>
                <label class="flex items-center gap-3 rounded-xl border border-slate-200 p-4"><input type="radio" name="payment_method" value="cash" checked class="accent-emerald-500"><span><strong class="text-sm">{{ __('admin.cashier.cash') }}</strong><span class="block text-xs text-slate-500">{{ __('admin.cashier.payment_received_checkout') }}</span></span></label>
                <label class="mt-3 flex items-center gap-3 rounded-xl border border-slate-200 p-4"><input type="radio" name="payment_method" value="online" class="accent-emerald-500"><span><strong class="text-sm">{{ __('admin.cashier.scan_qr_khqr') }}</strong><span class="block text-xs text-slate-500">{{ __('admin.cashier.awaiting_verification') }}</span></span></label>
                <p class="mt-3 rounded-lg bg-amber-50 p-3 text-xs leading-5 text-amber-800">{{ __('admin.cashier.khqr_notice') }}</p>
                <button class="mt-5 w-full rounded-xl bg-emerald-500 px-5 py-3 font-semibold text-white">{{ __('admin.cashier.confirm_payment') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function posWorkspace() {
    const products = @js($products->map(fn ($product) => ['id' => $product->id, 'name' => $product->name, 'price' => $product->effectivePrice(), 'stock' => $product->stock, 'variants' => $product->variants->map(fn ($variant) => ['id' => $variant->id, 'size' => $variant->size, 'color' => $variant->color, 'stock' => $variant->stock, 'price' => $variant->price === null ? null : max(0, (float) $variant->price)])])->values());

    return {
        products,
        cart: [],
        search: '',
        paymentOpen: false,
        get total() {
            return this.cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
        },
        add(productId) {
            const product = this.products.find((item) => item.id === productId);
            if (!product) return;
            const variant = product.variants.find((item) => item.stock > 0) || null;
            const key = `${product.id}:${variant?.id || 0}`;
            const existing = this.cart.find((item) => item.key === key);
            if (existing) {
                existing.quantity++;
                return;
            }
            this.cart.push({ key, product_id: product.id, variant_id: variant?.id || '', name: product.name, size: variant?.size || '', color: variant?.color || '', price: variant?.price ?? product.price, quantity: 1 });
        },
    };
}
</script>
@endsection
