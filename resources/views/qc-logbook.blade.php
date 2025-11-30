<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Digital QC Logbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        .title-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .title-icon {
            font-size: 32px;
            color: #2196F3;
        }
        .main-title {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
        }
        .sub-title {
            font-size: 14px;
            color: #6c757d;
            margin: 0;
        }
        .operator-box {
            background: #f8f9fa;
            padding: 15px 20px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        .operator-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .operator-name {
            font-size: 16px;
            font-weight: 600;
            color: #1a1a1a;
            margin: 0;
        }
        .form-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        .form-title {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        .form-control {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #2196F3;
            box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.15);
        }
        .btn-submit {
            background: #2196F3;
            color: white;
            padding: 12px 40px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            background: #1976D2;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(33, 150, 243, 0.3);
        }
        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px 20px;
            border-radius: 8px;
            margin-top: 15px;
            display: none;
            align-items: center;
            gap: 10px;
        }
        .stats-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .stat-label {
            font-size: 13px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 36px;
            font-weight: 700;
            margin: 0;
        }
        .stat-total .stat-value { color: #6c757d; }
        .stat-passed .stat-value { color: #28a745; }
        .stat-rejected .stat-value { color: #dc3545; }
        .history-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .history-title {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a1a;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }
        .live-update {
            background: #e3f2fd;
            color: #1976D2;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }
        .table {
            margin-bottom: 0;
        }
        .table thead th {
            background: #f8f9fa;
            color: #495057;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            padding: 14px;
            border-bottom: 2px solid #dee2e6;
        }
        .table tbody td {
            padding: 16px 14px;
            vertical-align: middle;
            font-size: 14px;
        }
        .badge-passed {
            background: #d4edda;
            color: #155724;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
        }
        .badge-rejected {
            background: #f8d7da;
            color: #721c24;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
        }
        .kecerahan-reject {
            color: #dc3545;
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .stats-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Header -->
        <div class="header-section">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="title-box">
                        <i class="bi bi-clipboard-data title-icon"></i>
                        <div>
                            <h1 class="main-title">Digital QC Logbook</h1>
                            <p class="sub-title">Sistem Pencatatan Kualitas Kertas - RAPP Simulation</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="operator-box text-end">
                        <div class="operator-label">Operator</div>
                        <p class="operator-name">{{ $operator }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Input -->
        <div class="form-section">
            <h2 class="form-title">
                <i class="bi bi-journal-text"></i>
                Input Hasil Lab
            </h2>
            <form id="qcForm">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Batch ID / No. Roll</label>
                        <input type="text" class="form-control" name="batch_id" id="batch_id" required 
                               placeholder="Contoh: roll-94 atau BATCH-001">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Kecerahan (90-100)</label>
                        <input type="number" class="form-control" name="kecerahan" id="kecerahan" 
                               step="0.01" min="0" max="100" required placeholder="90">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kekuatan Tarik (> 15)</label>
                        <input type="number" class="form-control" name="kekuatan_tarik" id="kekuatan_tarik" 
                               step="0.01" min="0" required placeholder="20.0">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Kadar Air (4% - 7%)</label>
                        <input type="number" class="form-control" name="kadar_air" id="kadar_air" 
                               step="0.01" min="0" max="100" required placeholder="5.5">
                    </div>
                </div>
                <input type="hidden" name="operator" value="{{ $operator }}">
                <button type="submit" class="btn btn-submit">
                    Simpan & Validasi
                </button>
                <div class="alert-success" id="successAlert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span id="successMessage">Data berhasil disimpan!</span>
                </div>
            </form>
        </div>

        <!-- Stats -->
        <div class="stats-section">
            <div class="stat-card stat-total">
                <div class="stat-label">Total Sample</div>
                <p class="stat-value" id="totalSample">{{ $totalSample }}</p>
            </div>
            <div class="stat-card stat-passed">
                <div class="stat-label">Passed</div>
                <p class="stat-value" id="passedCount">{{ $passed }}</p>
            </div>
            <div class="stat-card stat-rejected">
                <div class="stat-label">Rejected</div>
                <p class="stat-value" id="rejectedCount">{{ $rejected }}</p>
            </div>
        </div>

        <!-- History -->
        <div class="history-section">
            <div class="history-header">
                <h2 class="history-title">
                    <i class="bi bi-clock-history"></i>
                    Riwayat Batch Hari Ini
                </h2>
                <span class="live-update">Live Update</span>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Batch ID</th>
                            <th>Kecerahan</th>
                            <th>Moisture</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="logTableBody">
                        @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('H:i') }}</td>
                            <td>{{ $log->batch_id }}</td>
                            <td class="{{ $log->kecerahan < 90 ? 'kecerahan-reject' : '' }}">
                                {{ $log->kecerahan }}%
                            </td>
                            <td>{{ $log->kadar_air }}%</td>
                            <td>
                                <span class="badge-{{ $log->status === 'PASSED' ? 'passed' : 'rejected' }}">
                                    {{ $log->status === 'PASSED' ? 'PASSED' : 'REJECT' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data hari ini</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('qcForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('{{ route("qc.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Show success message
                    const alert = document.getElementById('successAlert');
                    document.getElementById('successMessage').textContent = result.message;
                    alert.style.display = 'flex';
                    
                    // Reset form
                    this.reset();
                    
                    // Hide alert after 3 seconds
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 3000);
                    
                    // Reload logs
                    loadLogs();
                } else {
                    // Show error message
                    alert('Error: ' + (result.message || 'Terjadi kesalahan saat menyimpan data'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan data. Silakan cek console untuk detail.');
            }
        });
        
        async function loadLogs() {
            try {
                const response = await fetch('{{ route("qc.logs") }}');
                const data = await response.json();
                
                // Update stats
                document.getElementById('totalSample').textContent = data.stats.total;
                document.getElementById('passedCount').textContent = data.stats.passed;
                document.getElementById('rejectedCount').textContent = data.stats.rejected;
                
                // Update table
                const tbody = document.getElementById('logTableBody');
                if (data.logs.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Belum ada data hari ini</td></tr>';
                } else {
                    tbody.innerHTML = data.logs.map(log => {
                        const date = new Date(log.created_at);
                        const time = date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                        const statusClass = log.status === 'PASSED' ? 'passed' : 'rejected';
                        const statusText = log.status === 'PASSED' ? 'PASSED' : 'REJECT';
                        const kecerahanClass = log.kecerahan < 90 ? 'kecerahan-reject' : '';
                        
                        return `
                            <tr>
                                <td>${time}</td>
                                <td>${log.batch_id}</td>
                                <td class="${kecerahanClass}">${log.kecerahan}%</td>
                                <td>${log.kadar_air}%</td>
                                <td><span class="badge-${statusClass}">${statusText}</span></td>
                            </tr>
                        `;
                    }).join('');
                }
            } catch (error) {
                console.error('Error loading logs:', error);
            }
        }
        
        // Auto refresh every 10 seconds
        setInterval(loadLogs, 10000);
    </script>
</body>
</html>