<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AirSense Pro - Dashboard</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @include('partials.dashboard-styles')
</head>
<body>
    
    <!-- Header dengan Glass Effect -->
    <header class="glass-card shadow-2xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-purple-400 via-pink-400 to-purple-400 bg-clip-text text-transparent">
                        🌬️ AirSense Pro
                    </h1>
                    <p class="text-gray-300 mt-1 text-sm">Real-time Air Quality Monitoring System by Kelompok 8 Gacor</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div id="live-dot" class="w-3 h-3 bg-green-400 rounded-full shadow-lg shadow-green-400/50"></div>
                    <span id="live-text" class="text-sm text-gray-300">Live</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-10">
        
        {{-- Monitoring Cards: Hero IAQ, Temperature, Humidity, Motion --}}
        @include('partials.monitoring-cards')
        
        {{-- IAQ History Chart --}}
        @include('partials.iaq-history')
        
        {{-- Recent Data Table --}}
        @include('partials.recent-data')

    </main>

    <!-- Footer -->
    <footer class="text-center py-8 text-white">
        <p class="text-sm opacity-80">© 2025 AirSense Pro - Monitoring System</p>
    </footer>

    {{-- Dashboard JavaScript --}}
    @include('partials.dashboard-scripts')

</body>
</html>
