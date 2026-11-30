@extends('admin.layout')
@section('title', 'Enquiry #'.$enquiry->id)

@section('content')
    <a href="{{ route('admin.enquiries.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-royal hover:underline">
        <x-admin.icon name="arrow-left" class="h-4 w-4" /> All enquiries
    </a>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-extrabold text-navy">{{ $enquiry->name }}</h2>
                    <p class="text-sm text-slate-500">Received {{ $enquiry->created_at->format('d M Y, H:i') }} ({{ $enquiry->created_at->diffForHumans() }})</p>
                </div>
                <x-admin.status-badge :status="$enquiry->status" />
            </div>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach (['Destination' => $enquiry->destination, 'Preferred job' => $enquiry->job ?: '—', 'Service' => $enquiry->service] as $k => $v)
                    <div class="rounded-xl bg-slate-50 p-3"><dt class="text-xs font-semibold text-slate-500">{{ $k }}</dt><dd class="font-semibold text-navy">{{ $v }}</dd></div>
                @endforeach
            </dl>

            <h3 class="mt-6 text-sm font-bold uppercase tracking-wide text-slate-500">Message</h3>
            <p class="mt-2 whitespace-pre-line rounded-xl bg-slate-50 p-4 text-navy">{{ $enquiry->message }}</p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="tel:{{ $enquiry->phone }}" class="inline-flex items-center gap-2 rounded-full bg-navy px-5 py-2.5 text-sm font-semibold text-white hover:bg-royal"><x-admin.icon name="phone" class="h-4 w-4" /> Call {{ $enquiry->phone }}</a>
                @php($wa = preg_replace('/\D/', '', $enquiry->phone))
                @php($wa = str_starts_with($wa, '0') ? '88'.$wa : $wa)
                <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Hello '.$enquiry->name.', this is Bongo Overseas about your enquiry for '.$enquiry->destination.'.') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full bg-[#25D366] px-5 py-2.5 text-sm font-semibold text-white">WhatsApp</a>
                <a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Your enquiry with Bongo Overseas') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 px-5 py-2.5 text-sm font-semibold text-navy hover:border-navy"><x-admin.icon name="mail" class="h-4 w-4" /> {{ $enquiry->email }}</a>
            </div>
        </section>

        <aside class="space-y-6">
            <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                @csrf @method('PUT')
                <h3 class="text-lg font-bold text-navy">Follow-up</h3>
                <label for="status" class="mb-1.5 mt-4 block text-sm font-semibold text-navy">Status</label>
                <select id="status" name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    @foreach ($statuses as $k => $l)<option value="{{ $k }}" @selected(old('status', $enquiry->status) === $k)>{{ $l }}</option>@endforeach
                </select>
                <x-admin.textarea class="mt-4" label="Internal notes" name="admin_notes" :value="$enquiry->admin_notes" rows="5" help="Only visible to admins." />
                <button class="mt-4 w-full rounded-full bg-navy py-2.5 text-sm font-semibold text-white hover:bg-royal">Save</button>
            </form>

            <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this enquiry permanently?')" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                @csrf @method('DELETE')
                <p class="text-sm text-slate-500">Submitted from IP {{ $enquiry->ip_address ?? '—' }}</p>
                <button class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-red-600 hover:underline"><x-admin.icon name="trash" class="h-4 w-4" /> Delete enquiry</button>
            </form>
        </aside>
    </div>
@endsection
