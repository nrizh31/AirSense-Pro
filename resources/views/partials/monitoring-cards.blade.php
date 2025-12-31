{{-- Monitoring Cards: Hero IAQ, Temperature, Humidity, Motion --}}

<!-- Hero AQI full width -->
<div class="mb-5 fade-in liquid-effect" id="hero-container">
    <div class="status-good rounded-3xl p-6 md:p-7 text-white text-center relative z-10" id="main-aqi-card" style="animation: liquid-morph 6s ease-in-out infinite;">
        <p class="text-base md:text-lg opacity-90 mb-1">Indoor Air Quality (IAQ)</p>
        <div class="text-5xl md:text-6xl font-bold mb-2 drop-shadow-lg" id="aqi-value">
            {{ $latest->aqi ?? '---' }}
        </div>
        <p class="text-lg md:text-xl font-semibold mb-2" id="aqi-status">
            {{ $latest->air_status ?? 'No Data' }}
        </p>
        <p class="text-sm md:text-base opacity-80">Tingkat kualitas udara saat ini</p>
        <div class="mt-4 flex justify-center space-x-4 md:space-x-6 text-xs md:text-sm opacity-90">
            <div>
                <div class="text-xl mb-1">🌡️</div>
                <div id="hero-temp">{{ $latest->temperature ?? '---' }}°C</div>
            </div>
            <div>
                <div class="text-xl mb-1">💧</div>
                <div id="hero-humidity">{{ $latest->humidity ?? '---' }}%</div>
            </div>
            <div>
                <div class="text-xl mb-1">👁️</div>
                <div id="hero-motion">{{ $latest && $latest->motion_detected ? 'Active' : 'Inactive' }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Cards Grid - Temperature, Humidity, Motion -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-12 fade-in">
    
    <!-- Card Temperature -->
    <div class="glass-card rounded-2xl shadow-xl p-6 md:p-7 liquid-effect" style="animation-delay: 0.2s;">
        <div class="flex flex-col items-center relative z-10">
            <div class="text-5xl md:text-6xl mb-3">🌡️</div>
            <p class="text-xs md:text-sm text-gray-300 uppercase tracking-wider mb-2">Temperature</p>
            <p class="text-4xl md:text-5xl font-bold text-white mb-1" id="temp-value">
                {{ $latest->temperature ?? '---' }}<span class="text-2xl md:text-3xl">°C</span>
            </p>
        </div>
    </div>

    <!-- Card Humidity -->
    <div class="glass-card rounded-2xl shadow-xl p-6 md:p-7 liquid-effect" style="animation-delay: 0.4s;">
        <div class="flex flex-col items-center relative z-10">
            <div class="text-5xl md:text-6xl mb-3">💧</div>
            <p class="text-xs md:text-sm text-gray-300 uppercase tracking-wider mb-2">Humidity</p>
            <p class="text-4xl md:text-5xl font-bold text-white mb-1" id="humidity-value">
                {{ $latest->humidity ?? '---' }}<span class="text-2xl md:text-3xl">%</span>
            </p>
        </div>
    </div>

    <!-- Card Motion -->
    <div class="glass-card rounded-2xl shadow-xl p-6 md:p-7 liquid-effect" style="animation-delay: 0.6s;">
        <div class="flex flex-col items-center relative z-10">
            <div class="text-5xl md:text-6xl mb-3">👁️</div>
            <p class="text-xs md:text-sm text-gray-300 uppercase tracking-wider mb-2">Motion Sensor</p>
            <p class="text-3xl md:text-4xl font-bold text-white mb-1" id="motion-value">
                {{ $latest && $latest->motion_detected ? 'Detected' : 'Clear' }}
            </p>
            <div class="mt-3">
                <span class="px-3 py-2 rounded-full text-xs md:text-sm font-semibold bg-purple-500/20 text-purple-300 border border-purple-400/30" id="motion-badge">
                    {{ $latest && $latest->motion_detected ? '🟢 Active' : '⚪ Inactive' }}
                </span>
            </div>
        </div>
    </div>

</div>

<!-- Scroll Indicator -->
<div class="text-center mb-8 opacity-60">
    <p class="text-white text-sm mb-2">Scroll untuk melihat detail</p>
    <svg class="w-6 h-6 mx-auto text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
    </svg>
</div>

