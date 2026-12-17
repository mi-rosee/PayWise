@extends('layouts.management')

@section('title', 'PayWise - Company Code Requests')
@section('page_title', 'Company Code Requests')

@section('content')
<section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
    <p class="text-xs text-slate-400 mb-5">
        Review requests from prospective employees. Issued codes are tied to the requester’s email and can be used once.
        Share the code with the requester directly.
    </p>

    <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3 px-4">Requester</th>
                    <th class="py-3 px-4">Requested</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4">Company code</th>
                    <th class="py-3 px-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/70 text-slate-300">
                @forelse ($requests as $registrationRequest)
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4">
                            <p class="font-semibold text-white">{{ $registrationRequest->first_name }} {{ $registrationRequest->last_name }}</p>
                            <p class="text-slate-400">{{ $registrationRequest->work_email }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-slate-400">{{ $registrationRequest->created_at->format('M j, Y g:i A') }}</td>
                        <td class="py-3.5 px-4">
                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $registrationRequest->status === 'Pending' ? 'bg-amber-500/10 text-amber-300' : ($registrationRequest->status === 'Issued' ? 'bg-emerald-500/10 text-emerald-300' : 'bg-slate-700 text-slate-300') }}">
                                {{ $registrationRequest->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-mono font-bold text-emerald-300">{{ $registrationRequest->company_code ?? '—' }}</td>
                        <td class="py-3.5 px-4 text-right">
                            @if ($registrationRequest->status === 'Pending')
                                <form method="POST" action="{{ route('management.registration-code-requests.issue', $registrationRequest) }}">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-[11px] font-bold">
                                        Generate code
                                    </button>
                                </form>
                            @elseif ($registrationRequest->status === 'Issued')
                                <span class="text-slate-500">Share with requester</span>
                            @else
                                <span class="text-slate-500">Completed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 px-4 text-center text-slate-500">No registration code requests yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $requests->links() }}</div>
</section>
@endsection
