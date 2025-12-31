{{-- Recent Data Table --}}

<!-- Data Table -->
<div class="glass-card rounded-2xl shadow-2xl p-8 fade-in liquid-effect" style="animation-delay: 1s;">
    <h2 class="text-2xl font-bold text-white mb-6 relative z-10">📋 Recent Data</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full dark-table">
            <thead>
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Time</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">IAQ</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Temp</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Humidity</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-200 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody id="data-table-body">
                @forelse($today->take(10) as $data)
                <tr class="transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">
                        {{ $data->created_at->timezone('Asia/Jakarta')->format('H:i:s') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-purple-400">
                        @if(isset($data->aqi) && $data->aqi !== null)
                            {{ number_format((float)$data->aqi, 1) }}
                        @else
                            ---
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">
                        @if(isset($data->temperature) && $data->temperature !== null)
                            {{ number_format((float)$data->temperature, 1) }}°C
                        @else
                            ---
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">
                        @if(isset($data->humidity) && $data->humidity !== null)
                            {{ number_format((float)$data->humidity, 1) }}%
                        @else
                            ---
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 text-xs font-bold rounded-full shadow-sm
                            @if($data->air_status == 'Good') bg-green-500/20 text-green-300 border border-green-400/30
                            @elseif($data->air_status == 'Moderate') bg-yellow-500/20 text-yellow-300 border border-yellow-400/30
                            @elseif($data->air_status == 'Poor') bg-orange-500/20 text-orange-300 border border-orange-400/30
                            @else bg-red-500/20 text-red-300 border border-red-400/30
                            @endif">
                            {{ $data->air_status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                        <div class="text-4xl mb-2">📭</div>
                        Belum ada data hari ini
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

