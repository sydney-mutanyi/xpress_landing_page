@php
    $tabs = ['overview' => ['Overview', 'chart'], 'customers' => ['Customers', 'users'], 'reports' => ['Reports', 'receipt']];
    $stats = [['Today\'s revenue', 'KES 4,350'], ['This month', 'KES 86,200'], ['Active subscriptions', '214'], ['Online now', '97']];
    $week = ['Mon' => 52, 'Tue' => 61, 'Wed' => 48, 'Thu' => 70, 'Fri' => 86, 'Sat' => 100, 'Sun' => 78];
    $customers = [
        ['Customer A', 'Daily', 'Hotspot', 'Online', '18 h left'],
        ['Customer B', 'Home 10', 'PPPoE', 'Online', '12 days left'],
        ['Customer C', '1 Hour', 'Hotspot', 'Online', '23 min left'],
        ['Customer D', 'Home 20', 'PPPoE', 'Expired', 'Sees renewal page'],
        ['Customer E', 'Weekly', 'Hotspot', 'Online', '4 days left'],
    ];
    $reports = [
        'Where the money comes from' => ['Hotspot' => 54, 'PPPoE' => 32, 'Vouchers' => 14],
        'Revenue by site' => ['Town Centre' => 63, 'Estate' => 37],
    ];
@endphp

<section id="product" class="section border-y border-brand-100 bg-gradient-to-b from-brand-50 to-violet-50">
    <div class="container-x">
        <x-section-heading eyebrow="Dashboard" title="Know what is happening right now." description="Sales, connected customers and expiring packages, on a computer or your phone." data-reveal />

        <div class="mt-10 flex justify-center" data-reveal>
            <div class="inline-flex max-w-full gap-1 overflow-x-auto rounded-full border border-zinc-200 bg-white p-1" role="tablist" aria-label="Dashboard screens" data-tabs>
                @foreach ($tabs as $key => [$label, $icon])
                    <button type="button" class="tab-button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}">
                        <x-icon :name="$icon" class="hidden h-4 w-4 sm:block" /> {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="mt-8 overflow-hidden rounded-3xl border border-night-900 bg-night-950 shadow-lift" data-reveal>
            <div class="flex items-center gap-2 border-b border-white/10 px-4 py-3">
                <span class="grid h-7 w-7 place-items-center rounded-lg bg-gradient-to-br from-brand-500 to-violet-600 text-[10px] font-bold text-white">XN</span>
                <span class="text-sm font-semibold text-white">{{ config('site.name') }}</span>
                <span class="ml-auto rounded-full border border-white/15 px-2.5 py-1 text-[11px] text-zinc-400">Sample data</span>
            </div>

            <div class="bg-zinc-100 p-4 sm:p-6 lg:min-h-[28rem]">
                <div id="panel-overview" role="tabpanel" aria-labelledby="tab-overview" tabindex="0">
                    <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                        @foreach ($stats as [$label, $value])
                            <div class="rounded-xl border border-zinc-200 bg-white p-4">
                                <dt class="text-xs text-zinc-500">{{ $label }}</dt>
                                <dd class="mt-1 text-lg font-bold text-zinc-900 sm:text-2xl">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <div class="mt-3 rounded-xl border border-zinc-200 bg-white p-4 sm:p-5">
                        <p class="text-sm font-semibold text-zinc-900">Revenue, last 7 days</p>
                        <div class="mt-5 flex h-48 gap-2 sm:gap-5" role="img" aria-label="Sample bar chart of revenue over seven days, highest on Saturday">
                            @foreach ($week as $day => $height)
                                <div class="flex flex-1 flex-col items-center gap-2">
                                    <div class="flex w-full flex-1 items-end"><span class="w-full rounded-t-lg bg-gradient-to-t from-brand-600 to-violet-400" style="height: {{ $height }}%"></span></div>
                                    <span class="text-[11px] text-zinc-500">{{ $day }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div id="panel-customers" role="tabpanel" aria-labelledby="tab-customers" tabindex="0" hidden>
                    <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white">
                        <table class="w-full min-w-[34rem] text-left text-sm">
                            <thead class="border-b border-zinc-200 text-xs text-zinc-500">
                                <tr>@foreach (['Customer', 'Package', 'Service', 'Status', 'Time left'] as $head)<th scope="col" class="px-4 py-3 font-medium">{{ $head }}</th>@endforeach</tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100">
                                @foreach ($customers as [$name, $package, $service, $status, $left])
                                    <tr>
                                        <td class="px-4 py-3.5 font-semibold text-zinc-900">{{ $name }}</td>
                                        <td class="px-4 py-3.5">{{ $package }}</td>
                                        <td class="px-4 py-3.5">{{ $service }}</td>
                                        <td class="px-4 py-3.5"><span @class(['rounded-md px-2 py-0.5 text-xs font-semibold', 'bg-emerald-50 text-emerald-700' => $status === 'Online', 'bg-rose-50 text-rose-700' => $status !== 'Online'])>{{ $status }}</span></td>
                                        <td class="px-4 py-3.5 text-zinc-500">{{ $left }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="panel-reports" role="tabpanel" aria-labelledby="tab-reports" tabindex="0" hidden>
                    <div class="grid gap-3 lg:grid-cols-2">
                        @foreach ($reports as $title => $rows)
                            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                                <p class="text-sm font-semibold text-zinc-900">{{ $title }}</p>
                                <ul class="mt-5 space-y-4">
                                    @foreach ($rows as $label => $share)
                                        <li>
                                            <div class="flex justify-between text-xs"><span class="text-zinc-600">{{ $label }}</span><span class="font-semibold text-zinc-900">{{ $share }}%</span></div>
                                            <div class="mt-1.5 h-2.5 rounded-full bg-zinc-100"><div class="h-full rounded-full bg-brand-600" style="width: {{ $share }}%"></div></div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
