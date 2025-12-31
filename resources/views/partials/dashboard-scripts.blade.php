{{-- Dashboard JavaScript --}}

<script>
    const timeOptsWIB = { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit' };
    const dateTimeOptsWIB = { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit' };

    // Liquid effect dengan mouse tracking untuk hero card (throttled untuk performa)
    const heroContainer = document.getElementById('hero-container');
    let mouseMoveTimeout;
    if (heroContainer) {
        heroContainer.addEventListener('mousemove', (e) => {
            if (mouseMoveTimeout) return;
            mouseMoveTimeout = setTimeout(() => {
                const rect = heroContainer.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                heroContainer.style.setProperty('--mouse-x', x + '%');
                heroContainer.style.setProperty('--mouse-y', y + '%');
                mouseMoveTimeout = null;
            }, 50); // Throttle to 20fps max
        });
    }

    // Update data setiap 5 detik (top metrics) - menggunakan requestAnimationFrame untuk smooth update
    let isUpdatingData = false;
    let isUpdatingHistory = false;
    
    updateData();
    setInterval(() => {
        if (!isUpdatingData && document.visibilityState === 'visible') {
            requestAnimationFrame(updateData);
        }
    }, 5000);

    // Update history (tabel + chart) setiap 8 detik - lebih jarang untuk performa
    // Jangan panggil updateHistory() di sini, tunggu chart selesai diinisialisasi
    setInterval(() => {
        if (!isUpdatingHistory && document.visibilityState === 'visible' && typeof myChart !== 'undefined') {
            requestAnimationFrame(updateHistory);
        }
    }, 10000); // Increased from 8s to 10s

    function updateData() {
        if (isUpdatingData) return;
        isUpdatingData = true;
        
        fetch('/api/sensor/latest')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data) {
                    setLiveStatus(true);
                    // Batch DOM updates untuk performa lebih baik
                    requestAnimationFrame(() => {
                        // Update main AQI
                        const aqiValue = document.getElementById('aqi-value');
                        const aqiStatus = document.getElementById('aqi-status');
                        if (aqiValue && data.data.aqi !== null && data.data.aqi !== undefined) {
                            aqiValue.textContent = Number(data.data.aqi).toFixed(1);
                        }
                        if (aqiStatus && data.data.air_status) {
                            aqiStatus.textContent = data.data.air_status;
                        }
                        
                        // Update hero section
                        const heroTemp = document.getElementById('hero-temp');
                        const heroHumidity = document.getElementById('hero-humidity');
                        const heroMotion = document.getElementById('hero-motion');
                        if (heroTemp && data.data.temperature !== null && data.data.temperature !== undefined) {
                            heroTemp.textContent = Number(data.data.temperature).toFixed(1) + '°C';
                        }
                        if (heroHumidity && data.data.humidity !== null && data.data.humidity !== undefined) {
                            heroHumidity.textContent = Number(data.data.humidity).toFixed(1) + '%';
                        }
                        if (heroMotion) {
                            heroMotion.textContent = data.data.motion_detected ? 'Active' : 'Inactive';
                        }
                        
                        // Update cards
                        const tempValue = document.getElementById('temp-value');
                        const humidityValue = document.getElementById('humidity-value');
                        const motionValue = document.getElementById('motion-value');
                        const motionBadge = document.getElementById('motion-badge');
                        if (tempValue && data.data.temperature !== null && data.data.temperature !== undefined) {
                            tempValue.innerHTML = Number(data.data.temperature).toFixed(1) + '<span class="text-2xl md:text-3xl">°C</span>';
                        }
                        if (humidityValue && data.data.humidity !== null && data.data.humidity !== undefined) {
                            humidityValue.innerHTML = Number(data.data.humidity).toFixed(1) + '<span class="text-2xl md:text-3xl">%</span>';
                        }
                        if (motionValue) {
                            motionValue.textContent = data.data.motion_detected ? 'Detected' : 'Clear';
                        }
                        if (motionBadge) {
                            motionBadge.textContent = data.data.motion_detected ? '🟢 Active' : '⚪ Inactive';
                        }
                        
                        // Update card color berdasarkan status IAQ baru (hanya jika berubah)
                        const card = document.getElementById('main-aqi-card');
                        if (card) {
                            const status = data.data.air_status;
                            const currentStatus = card.classList.contains('status-good') ? 'Good' :
                                                card.classList.contains('status-moderate') ? 'Moderate' :
                                                card.classList.contains('status-poor') ? 'Poor' :
                                                card.classList.contains('status-hazardous') ? 'Hazardous' : '';
                            
                            if (currentStatus !== status) {
                                card.className = 'rounded-3xl p-6 md:p-7 text-white text-center relative z-10';
                                if (status === 'Excellent' || status === 'Good') {
                                    card.classList.add('status-good');
                                } else if (status === 'Lightly Poll.' || status === 'Mod. Poll.' || status === 'Moderate') {
                                    card.classList.add('status-moderate');
                                } else if (status === 'Heavily Poll.' || status === 'Poor') {
                                    card.classList.add('status-poor');
                                } else if (status === 'Severe Poll.' || status === 'Hazardous') {
                                    card.classList.add('status-hazardous');
                                } else {
                                    card.classList.add('status-good');
                                }
                            }
                        }
                    });
                } else {
                    setLiveStatus(false);
                }
                isUpdatingData = false;
            })
            .catch(error => {
                console.error('Error updating data:', error);
                setLiveStatus(false);
                isUpdatingData = false;
            });
    }

    function updateHistory() {
        if (isUpdatingHistory) return;
        if (typeof myChart === 'undefined') {
            console.warn('Chart belum diinisialisasi, skip update');
            return;
        }
        isUpdatingHistory = true;
        
        fetch('/api/sensor/history')
            .then(response => response.json())
            .then(res => {
                if (!res.success) {
                    setLiveStatus(false);
                    isUpdatingHistory = false;
                    return;
                }
                const data = res.data || [];

                // Batch DOM updates untuk performa lebih baik
                requestAnimationFrame(() => {
                    // Update tabel (top 10 terbaru)
                    const tbody = document.getElementById('data-table-body');
                    if (tbody) {
                        if (data.length === 0) {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                                        <div class="text-4xl mb-2">📭</div>
                                        Belum ada data hari ini
                                    </td>
                                </tr>
                            `;
                        } else {
                            const rows = data
                                .slice(0, 10)
                                .map(d => {
                                    const t = new Date(d.created_at).toLocaleTimeString('id-ID', timeOptsWIB);
                                    const status = d.air_status || '';
                                    // Match status classes dengan Blade template: Good, Moderate, Poor
                                    let statusClass = 'bg-gray-500/20 text-gray-300 border border-gray-400/30';
                                    if (status === 'Good' || status === 'Excellent') {
                                        statusClass = 'bg-green-500/20 text-green-300 border border-green-400/30';
                                    } else if (status === 'Moderate' || status === 'Lightly Poll.' || status === 'Mod. Poll.') {
                                        statusClass = 'bg-yellow-500/20 text-yellow-300 border border-yellow-400/30';
                                    } else if (status === 'Poor' || status === 'Heavily Poll.') {
                                        statusClass = 'bg-orange-500/20 text-orange-300 border border-orange-400/30';
                                    } else if (status === 'Hazardous' || status === 'Severe Poll.') {
                                        statusClass = 'bg-red-500/20 text-red-300 border border-red-400/30';
                                    }
                                    
                                    const aqi = (d.aqi !== null && d.aqi !== undefined) ? Number(d.aqi).toFixed(1) : '---';
                                    const temp = (d.temperature !== null && d.temperature !== undefined) ? Number(d.temperature).toFixed(1) + '°C' : '---';
                                    const humidity = (d.humidity !== null && d.humidity !== undefined) ? Number(d.humidity).toFixed(1) + '%' : '---';
                                    
                                    return `
                                        <tr class="transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-200">${t}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-purple-400">${aqi}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">${temp}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-200">${humidity}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 text-xs font-bold rounded-full shadow-sm ${statusClass}">
                                                    ${d.air_status || '---'}
                                                </span>
                                            </td>
                                        </tr>
                                    `;
                                })
                                .join('');
                            tbody.innerHTML = rows;
                        }
                    }

                    // Update chart (urut kronologis) - dengan optimasi performa
                    if (data.length > 0) {
                        const chrono = [...data].reverse();
                        const labels = chrono.map(d => new Date(d.created_at).toLocaleTimeString('id-ID', timeOptsWIB));
                        const values = chrono.map(d => (d.aqi !== null && d.aqi !== undefined) ? Number(d.aqi) : null);
                        
                        // Update chart dengan mode 'none' untuk animasi lebih cepat
                        if (typeof myChart !== 'undefined') {
                            myChart.data.labels = labels;
                            myChart.data.datasets[0].data = values;
                            myChart.update('none'); // 'none' mode = no animation, faster
                        }
                    }
                });
                isUpdatingHistory = false;
            })
            .catch(err => {
                console.error('Error updating history:', err);
                setLiveStatus(false);
                isUpdatingHistory = false;
            });
    }

    function setLiveStatus(isOnline) {
        const dot = document.getElementById('live-dot');
        const text = document.getElementById('live-text');
        if (!dot || !text) return;

        if (isOnline) {
            dot.className = 'w-3 h-3 bg-green-400 rounded-full shadow-lg shadow-green-400/50';
            text.className = 'text-sm text-gray-300';
            text.textContent = 'Live';
        } else {
            dot.className = 'w-3 h-3 bg-red-400 rounded-full blink-red shadow-lg shadow-red-400/50';
            text.className = 'text-sm text-red-400 font-semibold';
            text.textContent = 'Lost Connection';
        }
    }

    // Chart
    const ctx = document.getElementById('aqiChart').getContext('2d');
    const chartData = @json($todayChart ?? $today ?? []);
    
    const myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: (chartData && chartData.length > 0) ? chartData.map(d => new Date(d.created_at).toLocaleTimeString('id-ID', { ...timeOptsWIB })) : [],
            datasets: [{
                label: 'IAQ',
                data: (chartData && chartData.length > 0) ? chartData.map(d => d.aqi) : [],
                borderColor: 'rgba(196, 181, 253, 0.9)',
                backgroundColor: 'rgba(139, 92, 246, 0.2)',
                tension: 0.4,
                fill: true,
                borderWidth: 2,
                pointRadius: 3,
                pointBackgroundColor: 'rgba(196, 181, 253, 1)',
                pointBorderColor: 'rgba(139, 92, 246, 1)',
                pointBorderWidth: 1,
                pointHoverRadius: 4,
                pointHoverBackgroundColor: 'rgba(196, 181, 253, 1)',
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            animation: {
                duration: 0 // Disable animation untuk performa lebih baik
            },
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: 'rgba(229, 231, 235, 0.9)',
                        font: {
                            size: 14,
                            weight: 'bold'
                        },
                        usePointStyle: true,
                        padding: 15
                    }
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: 'rgba(30, 30, 46, 0.9)',
                    titleColor: 'rgba(229, 231, 235, 0.9)',
                    bodyColor: 'rgba(229, 231, 235, 0.9)',
                    borderColor: 'rgba(139, 92, 246, 0.5)',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            return 'IAQ: ' + context.parsed.y.toFixed(1);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'IAQ Value',
                        color: 'rgba(229, 231, 235, 0.9)',
                        font: {
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    ticks: {
                        color: 'rgba(229, 231, 235, 0.7)',
                        maxTicksLimit: 8
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)',
                        drawBorder: false
                    }
                },
                x: {
                    ticks: {
                        color: 'rgba(229, 231, 235, 0.7)',
                        maxTicksLimit: 10
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)',
                        drawBorder: false
                    }
                }
            }
        }
    });
    
    // Panggil updateHistory setelah chart selesai diinisialisasi
    setTimeout(() => {
        updateHistory();
    }, 500);
</script>

