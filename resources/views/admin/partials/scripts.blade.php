    <!-- JAVASCRIPT: interaksi desain asli + data dinamis dari Laravel -->
    <!-- Grafik menampilkan data tersimpan; polling di bawah memperbarui status perangkat. -->
    <script>
        function updateClock() {
            const now = new Date();
            document.getElementById('header-clock').innerText = now.toTimeString().split(' ')[0];
            document.getElementById('header-date').innerText = now.toLocaleDateString('id-ID', {weekday:'long', day:'numeric', month:'short', year:'numeric'});
        }
        updateClock(); setInterval(updateClock, 1000);

        function switchTab(tabName, btnElement) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            const target = document.getElementById('tab-' + tabName);
            if (target) target.classList.add('active');
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.className = 'nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-xs transition text-left cursor-pointer';
                const icon = btn.querySelector('i'); if (icon) icon.classList.add('text-slate-400');
            });
            const activeBtn = btnElement || [...document.querySelectorAll('.nav-btn')].find(btn => (btn.getAttribute('onclick') || '').includes("'" + tabName + "'"));
            if (activeBtn) {
                activeBtn.className = 'nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#EA580C] text-white font-semibold text-xs shadow-sm transition text-left cursor-pointer';
                const icon = activeBtn.querySelector('i'); if (icon) icon.classList.remove('text-slate-400');
            }
            setTimeout(() => [dashChart, gunungChart, getaranChart].forEach(chart => chart && chart.resize()), 80);
        }

        const asapLabels = @json($asapChart->map(fn($item) => \Carbon\Carbon::parse($item->waktu_cek)->format('H:i:s'))->values());
        const asapValues = @json($asapChart->pluck('nilai_ppm')->values());
        const getaranLabels = @json($getaranChart->map(fn($item) => \Carbon\Carbon::parse($item->waktu_cek)->format('H:i:s'))->values());
        const getaranValues = @json($getaranChart->pluck('sumbu_z')->values());
        const chartOptions = {responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{font:{size:10},color:'#94a3b8'},grid:{color:'#e2e8f0'}},x:{ticks:{font:{size:10},color:'#94a3b8'},grid:{display:false}}}};
        let dashChart = null, gunungChart = null, getaranChart = null;
        const asapDataset = [{label:'MQ-2 (ADC)',data:asapValues,borderColor:'#EA580C',backgroundColor:'rgba(234,88,12,.12)',borderWidth:2,pointRadius:3,fill:true,tension:.25}];
        dashChart = new Chart(document.getElementById('chartDashboard').getContext('2d'), {type:'line',data:{labels:asapLabels,datasets:asapDataset},options:chartOptions});
        gunungChart = new Chart(document.getElementById('chartGunungTab').getContext('2d'), {type:'line',data:{labels:asapLabels,datasets:asapDataset},options:chartOptions});
        getaranChart = new Chart(document.getElementById('chartGetaranBar').getContext('2d'), {type:'bar',data:{labels:getaranLabels,datasets:[{label:'Magnitudo (SR estimasi)',data:getaranValues,backgroundColor:'#EA580C',borderRadius:4}]},options:chartOptions});

        function setConnectionLabel(id, connected, activeText, inactiveText) {
            const element = document.getElementById(id);
            if (!element) return;

            element.textContent = connected === null ? 'Tidak diketahui' : (connected ? activeText : inactiveText);
            element.classList.remove('text-emerald-600', 'text-red-600', 'text-slate-500', 'text-amber-600');
            element.classList.add(connected === null ? 'text-amber-600' : (connected ? 'text-emerald-600' : 'text-red-600'));
        }

        function setDeviceDot(connected) {
            const element = document.getElementById('sidebar-device-dot');
            if (!element) return;

            element.classList.remove('bg-emerald-500', 'bg-red-500', 'bg-amber-500', 'animate-pulse');
            element.classList.add(connected === null ? 'bg-amber-500' : (connected ? 'bg-emerald-500' : 'bg-red-500'));
            if (connected) element.classList.add('animate-pulse');
        }

        function setSensorBadge(id, status) {
            const element = document.getElementById(id);
            if (!element) return;

            const level = String(status || '').toUpperCase();
            const colors = level === 'BAHAYA'
                ? ['bg-red-100', 'text-red-700']
                : (level === 'WASPADA'
                    ? ['bg-amber-100', 'text-amber-800']
                    : ['bg-emerald-100', 'text-emerald-700']);

            element.textContent = level || 'AMAN';
            element.classList.remove('bg-red-100', 'text-red-700', 'bg-amber-100', 'text-amber-800', 'bg-emerald-100', 'text-emerald-700');
            element.classList.add(...colors);
        }

        function setStatusHeading(id, status) {
            const element = document.getElementById(id);
            if (!element) return;

            const level = String(status || '').toUpperCase();
            const color = level === 'BAHAYA' ? 'text-red-600' : (level === 'WASPADA' ? 'text-amber-600' : 'text-emerald-600');
            element.textContent = level || 'AMAN';
            element.classList.remove('text-red-600', 'text-amber-600', 'text-emerald-600');
            element.classList.add(color);
        }

        function setSystemStatus(status) {
            const level = String(status || 'AMAN').toUpperCase();
            const danger = level === 'BAHAYA';
            const warning = level === 'WASPADA';
            const textColor = danger ? 'text-red-600' : (warning ? 'text-amber-600' : 'text-emerald-600');
            const badgeColors = danger ? ['bg-red-100', 'text-red-700'] : (warning ? ['bg-amber-100', 'text-amber-800'] : ['bg-emerald-100', 'text-emerald-700']);
            const iconColors = danger ? ['bg-red-50', 'text-red-500'] : (warning ? ['bg-amber-50', 'text-amber-500'] : ['bg-emerald-50', 'text-emerald-500']);

            const statusText = document.getElementById('dashboard-status');
            if (statusText) {
                statusText.textContent = level;
                statusText.classList.remove('text-red-600', 'text-amber-600', 'text-emerald-600');
                statusText.classList.add(textColor);
            }

            const statusDescription = document.getElementById('dashboard-status-description');
            if (statusDescription) {
                statusDescription.textContent = danger ? 'Bahaya terdeteksi' : (warning ? 'Perlu perhatian' : 'Lingkungan stabil');
            }

            const badge = document.getElementById('global-status-badge');
            if (badge) {
                badge.textContent = 'STATUS: ' + level;
                badge.classList.remove('bg-red-100', 'text-red-700', 'bg-amber-100', 'text-amber-800', 'bg-emerald-100', 'text-emerald-700', 'animate-pulse');
                badge.classList.add(...badgeColors);
                if (danger) badge.classList.add('animate-pulse');
            }

            const iconBox = document.getElementById('dashboard-status-icon-box');
            if (iconBox) {
                iconBox.classList.remove('bg-red-50', 'text-red-500', 'bg-amber-50', 'text-amber-500', 'bg-emerald-50', 'text-emerald-500');
                iconBox.classList.add(...iconColors);
            }

            const icon = document.getElementById('dashboard-status-icon');
            if (icon) {
                icon.classList.remove('fa-shield-check', 'fa-triangle-exclamation');
                icon.classList.add(level === 'AMAN' ? 'fa-shield-check' : 'fa-triangle-exclamation');
            }

            const ledText = danger ? 'BAHAYA (MERAH)' : (warning ? 'WASPADA (KUNING)' : 'AMAN (HIJAU)');
            const ledColor = danger ? 'text-red-600' : (warning ? 'text-amber-600' : 'text-emerald-600');
            for (const id of ['sidebar-led', 'gunung-led']) {
                const led = document.getElementById(id);
                if (!led) continue;

                led.textContent = id === 'gunung-led' ? (danger ? 'Merah' : (warning ? 'Kuning' : 'Hijau')) : ledText;
                led.classList.remove('text-red-600', 'text-amber-600', 'text-emerald-600');
                led.classList.add(ledColor);
            }

            const incidentTitle = document.getElementById('incident-title');
            if (incidentTitle) {
                incidentTitle.textContent = danger ? 'Peringatan Bahaya Terdeteksi' : (warning ? 'Sistem dalam Status Waspada' : 'Sistem Berjalan Aman');
            }

            const incidentIconBox = document.getElementById('incident-icon-box');
            if (incidentIconBox) {
                incidentIconBox.classList.remove('bg-red-100', 'text-red-600', 'bg-amber-100', 'text-amber-600', 'bg-emerald-100', 'text-emerald-600');
                incidentIconBox.classList.add(...(danger
                    ? ['bg-red-100', 'text-red-600']
                    : (warning ? ['bg-amber-100', 'text-amber-600'] : ['bg-emerald-100', 'text-emerald-600'])));
            }

            const incidentIcon = document.getElementById('incident-icon');
            if (incidentIcon) {
                incidentIcon.classList.remove('fa-check', 'fa-triangle-exclamation');
                incidentIcon.classList.add(danger || warning ? 'fa-triangle-exclamation' : 'fa-check');
            }
            setSensorBadge('incident-badge', level);
        }

        function refreshDashboardData(data) {
            setSystemStatus(data.status);
            setSensorBadge('dashboard-asap-status', data.asap_status);
            setSensorBadge('dashboard-vibration-status', data.getaran_status);
            setSensorBadge('gunung-mq2-badge', data.asap_status);
            setStatusHeading('getaran-status-text', data.getaran_status);

            const values = {
                'dashboard-asap-value': data.gas_adc,
                'dashboard-vibration-value': `${data.getaran_sr} SR (estimasi)`,
                'gunung-mq2-val': data.gas_adc,
                'dashboard-last-update': data.waktu,
                'gunung-mq2-time': `Update terakhir: ${data.waktu}`,
                'getaran-status-sub': `SR (estimasi): ${data.getaran_sr} | X: ${data.getaran_x} | Y: ${data.getaran_y}`,
            };
            for (const [id, value] of Object.entries(values)) {
                const element = document.getElementById(id);
                if (element) element.textContent = value;
            }

            const vibrationDescription = document.getElementById('dashboard-vibration-description');
            if (vibrationDescription) {
                vibrationDescription.textContent = data.getaran_status === 'Bahaya'
                    ? '(Getaran Aktif)'
                    : (data.getaran_status === 'Waspada' ? '(Getaran meningkat)' : '(Tidak ada guncangan)');
            }

            const incidentDescription = document.getElementById('incident-desc');
            if (incidentDescription) {
                incidentDescription.textContent = `Data terbaru: gas ${data.gas_adc} ADC, getaran ${data.getaran_sr} SR.`;
            }

            const alarmLabel = data.alarm_active ? 'AKTIF / MENYALA' : 'MATI / STANDBY';
            for (const id of ['sidebar-buzzer', 'gunung-buzzer']) {
                const element = document.getElementById(id);
                if (!element) continue;

                element.textContent = id === 'sidebar-buzzer'
                    ? (data.alarm_active ? 'ON (AKTIF)' : 'OFF')
                    : alarmLabel;
                element.classList.remove('text-red-600', 'text-emerald-600');
                element.classList.add(data.alarm_active ? 'text-red-600' : 'text-emerald-600');
            }

            const updateChart = (chart, history) => {
                if (!chart || !Array.isArray(history)) return;

                chart.data.labels = history.map(reading => String(reading.waktu).slice(11, 19));
                chart.data.datasets[0].data = history.map(reading => Number(reading.nilai));
                chart.update('none');
            };

            updateChart(dashChart, data.asap_history);
            updateChart(gunungChart, data.asap_history);
            updateChart(getaranChart, data.getaran_history);
        }

        async function refreshDeviceStatus() {
            try {
                const response = await fetch(@json(route('api.latest')), {headers: {'Accept': 'application/json'}, cache: 'no-store'});
                if (!response.ok) throw new Error('HTTP ' + response.status);

                const data = await response.json();
                refreshDashboardData(data);
                setConnectionLabel('sidebar-device-status', data.device_connected, 'TERHUBUNG', 'TERPUTUS');
                setConnectionLabel('gunung-device-status', data.device_connected, 'Terhubung', 'Terputus');
                setConnectionLabel('sidebar-mq2-status', data.asap_connected, 'Aktif', 'Tidak aktif');
                setConnectionLabel('gunung-mq2-status', data.asap_connected, 'Aktif', 'Tidak aktif');
                setConnectionLabel('sidebar-vibration-status', data.getaran_connected, 'Aktif', 'Tidak aktif');
                setConnectionLabel('gunung-vibration-status', data.getaran_connected, 'Aktif', 'Tidak aktif');
                const activeSensorCount = document.getElementById('dashboard-sensor-active-count');
                if (activeSensorCount) {
                    activeSensorCount.textContent = Number(data.asap_connected) + Number(data.getaran_connected);
                }
                setDeviceDot(data.device_connected);
            } catch (error) {
                console.error('Gagal memeriksa koneksi ESP32:', error);
                setConnectionLabel('sidebar-device-status', null);
                setConnectionLabel('gunung-device-status', null);
                setConnectionLabel('sidebar-mq2-status', null);
                setConnectionLabel('gunung-mq2-status', null);
                setConnectionLabel('sidebar-vibration-status', null);
                setConnectionLabel('gunung-vibration-status', null);
                const activeSensorCount = document.getElementById('dashboard-sensor-active-count');
                if (activeSensorCount) {
                    activeSensorCount.textContent = '—';
                }
                setDeviceDot(null);
            } finally {
                window.setTimeout(refreshDeviceStatus, 5000);
            }
        }

        refreshDeviceStatus();

        function filterTable() {
            const search = document.getElementById('filter-search').value.toLowerCase();
            const sensor = document.getElementById('filter-sensor').value;
            const status = document.getElementById('filter-status').value;
            document.querySelectorAll('.log-row').forEach(row => {
                const text = row.innerText.toLowerCase();
                const rowSensor = row.dataset.sensor || row.children[3]?.innerText;
                const rowStatus = row.dataset.status || row.children[5]?.innerText;
                row.style.display = (text.includes(search) && (sensor === 'ALL' || rowSensor === sensor) && (status === 'ALL' || rowStatus === status)) ? '' : 'none';
            });
        }
        function exportCSV() {
            const rows = [...document.querySelectorAll('#history-table tr')].filter(row => row.style.display !== 'none');
            const csv = rows.map(row => [...row.querySelectorAll('td,th')].map(cell => '"' + cell.innerText.replaceAll('"','""') + '"').join(',')).join('\r\n');
            const blob = new Blob(['\ufeff' + csv], {type:'text/csv;charset=utf-8;'});
            const url = URL.createObjectURL(blob); const a = document.createElement('a');
            a.href = url; a.download = 'riwayat_monitoring_volcano.csv'; document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(url);
        }
    </script>
