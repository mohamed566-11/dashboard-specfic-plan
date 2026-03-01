<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - طلبات الخطة الاستراتيجية</title>
    <link rel="icon" type="image/png" href="/file.png">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-50: #f0fdf4;
            --primary-100: #dcfce7;
            --primary-200: #bbf7d0;
            --primary-300: #86efac;
            --primary-400: #4ade80;
            --primary-500: #22c55e;
            --primary-600: #16a34a;
            --primary-700: #15803d;
            --primary-800: #166534;
            --primary-900: #14532d;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #f8fafc 50%, #f0f9ff 100%);
            min-height: 100vh;
            color: var(--gray-800);
        }

        /* ═══════ HEADER ═══════ */
        .header {
            background: linear-gradient(135deg, var(--primary-700) 0%, var(--primary-600) 100%);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(22, 163, 74, 0.3);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-logo img {
            height: 50px;
            object-fit: contain;
        }

        .header-title {
            color: white;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .header-subtitle {
            color: rgba(255,255,255,0.7);
            font-size: 0.8rem;
            font-weight: 400;
        }

        .header-actions {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            font-family: 'Cairo', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            border: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .btn-primary {
            background: white;
            color: var(--primary-700);
        }

        .btn-primary:hover {
            background: var(--primary-50);
        }

        .btn-success {
            background: linear-gradient(135deg, #059669, #10b981);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: white;
        }

        .btn-outline {
            background: rgba(255,255,255,0.15);
            color: white;
            border: 1.5px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(10px);
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.25);
            border-color: rgba(255,255,255,0.5);
        }

        /* ═══════ STATS CARDS ═══════ */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid var(--gray-100);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            border-radius: 0 20px 0 80px;
            opacity: 0.08;
        }

        .stat-card:nth-child(1)::before { background: var(--primary-500); }
        .stat-card:nth-child(2)::before { background: #3b82f6; }
        .stat-card:nth-child(3)::before { background: #f59e0b; }
        .stat-card:nth-child(4)::before { background: #8b5cf6; }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .stat-card:nth-child(1) .stat-icon { background: var(--primary-100); color: var(--primary-600); }
        .stat-card:nth-child(2) .stat-icon { background: #dbeafe; color: #2563eb; }
        .stat-card:nth-child(3) .stat-icon { background: #fef3c7; color: #d97706; }
        .stat-card:nth-child(4) .stat-icon { background: #ede9fe; color: #7c3aed; }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--gray-900);
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.85rem;
            color: var(--gray-500);
            font-weight: 500;
        }

        /* ═══════ SEARCH & FILTER BAR ═══════ */
        .toolbar {
            background: white;
            border-radius: 20px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid var(--gray-100);
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border: 2px solid var(--gray-200);
            border-radius: 14px;
            font-family: 'Cairo', sans-serif;
            font-size: 0.9rem;
            color: var(--gray-800);
            transition: all 0.2s;
            background: var(--gray-50);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-400);
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.15);
            background: white;
        }

        .search-box .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 1rem;
        }

        .results-count {
            font-size: 0.85rem;
            color: var(--gray-500);
            font-weight: 500;
            padding: 0.5rem 1rem;
            background: var(--gray-50);
            border-radius: 10px;
            white-space: nowrap;
        }

        /* ═══════ TABLE ═══════ */
        .table-wrapper {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid var(--gray-100);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .table-scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        thead {
            background: linear-gradient(135deg, var(--primary-600) 0%, var(--primary-500) 100%);
        }

        thead th {
            color: white;
            padding: 1rem 1.25rem;
            text-align: right;
            font-weight: 600;
            font-size: 0.85rem;
            white-space: nowrap;
            letter-spacing: 0.02em;
        }

        tbody tr {
            border-bottom: 1px solid var(--gray-100);
            transition: all 0.2s;
            cursor: pointer;
        }

        tbody tr:hover {
            background: var(--primary-50);
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody td {
            padding: 0.9rem 1.25rem;
            font-size: 0.88rem;
            color: var(--gray-700);
            vertical-align: middle;
        }

        .td-company {
            font-weight: 700;
            color: var(--gray-900);
        }

        .td-sector {
            display: inline-flex;
            padding: 0.25rem 0.75rem;
            background: var(--primary-50);
            color: var(--primary-700);
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .td-date {
            color: var(--gray-500);
            font-size: 0.82rem;
            direction: ltr;
            text-align: right;
        }

        .td-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .badge-new {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .td-actions {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .action-view {
            background: var(--primary-50);
            color: var(--primary-600);
        }

        .action-view:hover {
            background: var(--primary-100);
            transform: scale(1.1);
        }

        .action-delete {
            background: #fef2f2;
            color: #dc2626;
        }

        .action-delete:hover {
            background: #fee2e2;
            transform: scale(1.1);
        }

        /* ═══════ PAGINATION ═══════ */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            padding: 1.25rem;
            background: var(--gray-50);
            border-top: 1px solid var(--gray-100);
        }

        .page-btn {
            min-width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 2px solid var(--gray-200);
            background: white;
            color: var(--gray-600);
            font-family: 'Cairo', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-btn:hover {
            border-color: var(--primary-400);
            color: var(--primary-600);
            background: var(--primary-50);
        }

        .page-btn.active {
            background: var(--primary-600);
            color: white;
            border-color: var(--primary-600);
        }

        .page-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* ═══════ MODAL ═══════ */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
            z-index: 1000;
            justify-content: center;
            align-items: flex-start;
            padding: 2rem;
            overflow-y: auto;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 24px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 25px 60px rgba(0,0,0,0.2);
            animation: modalSlideIn 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            margin: auto;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-500));
            padding: 1.5rem 2rem;
            border-radius: 24px 24px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            color: white;
            font-size: 1.15rem;
            font-weight: 700;
        }

        .modal-close {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            background: rgba(255,255,255,0.2);
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .modal-close:hover {
            background: rgba(255,255,255,0.35);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 2rem;
            max-height: 70vh;
            overflow-y: auto;
        }

        .detail-section {
            margin-bottom: 1.75rem;
        }

        .detail-section-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--primary-700);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-100);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 0.75rem;
        }

        .detail-field {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 0.85rem 1rem;
            border: 1px solid var(--gray-100);
        }

        .detail-field-label {
            font-size: 0.75rem;
            color: var(--gray-500);
            font-weight: 600;
            margin-bottom: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .detail-field-value {
            font-size: 0.9rem;
            color: var(--gray-800);
            font-weight: 500;
            word-break: break-word;
        }

        .detail-field-value.empty {
            color: var(--gray-400);
            font-style: italic;
        }

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .tag {
            display: inline-flex;
            padding: 0.2rem 0.65rem;
            background: var(--primary-100);
            color: var(--primary-700);
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        /* ═══════ EMPTY STATE ═══════ */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.25rem;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--gray-500);
            font-size: 0.9rem;
        }

        /* ═══════ LOADING ═══════ */
        .loading-spinner {
            display: inline-block;
            width: 24px;
            height: 24px;
            border: 3px solid var(--primary-200);
            border-radius: 50%;
            border-top-color: var(--primary-600);
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading-row td {
            text-align: center;
            padding: 3rem !important;
        }

        /* ═══════ SCROLLBAR ═══════ */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: var(--primary-500); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary-700); }

        /* ═══════ RESPONSIVE ═══════ */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }
            .header-actions {
                width: 100%;
                justify-content: center;
            }
            .toolbar {
                flex-direction: column;
            }
            .search-box {
                min-width: 100%;
            }
            .container {
                padding: 1rem;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .modal {
                margin: 1rem;
            }
            .modal-body {
                padding: 1.25rem;
            }
            .detail-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ═══════ ANIMATION ═══════ */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: fadeInUp 0.5s ease-out forwards;
        }

        .animate-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-2 { animation-delay: 0.2s; opacity: 0; }
        .animate-delay-3 { animation-delay: 0.3s; opacity: 0; }
        .animate-delay-4 { animation-delay: 0.4s; opacity: 0; }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <div class="header-logo">
            <img src="/specfic-plan/file.png" alt="Mashroo3k Logo">
            <div>
                <div class="header-title">لوحة التحكم</div>
                <div class="header-subtitle">إدارة طلبات الخطة الاستراتيجية</div>
            </div>
        </div>
        <div class="header-actions">
            <a href="/specfic-plan/" class="btn btn-outline">
                🏠 الصفحة الرئيسية
            </a>
            <button class="btn btn-primary" onclick="exportCSV()">
                📥 تصدير CSV
            </button>
            <button class="btn btn-outline" onclick="refreshData()">
                🔄 تحديث
            </button>
        </div>
    </header>

    <div class="container">
        <!-- STATS CARDS -->
        <div class="stats-grid">
            <div class="stat-card animate-in animate-delay-1">
                <div class="stat-icon">📊</div>
                <div class="stat-value" id="totalRequests">—</div>
                <div class="stat-label">إجمالي الطلبات</div>
            </div>
            <div class="stat-card animate-in animate-delay-2">
                <div class="stat-icon">🏢</div>
                <div class="stat-value" id="totalCompanies">—</div>
                <div class="stat-label">عدد الشركات</div>
            </div>
            <div class="stat-card animate-in animate-delay-3">
                <div class="stat-icon">📅</div>
                <div class="stat-value" id="todayRequests">—</div>
                <div class="stat-label">طلبات اليوم</div>
            </div>
            <div class="stat-card animate-in animate-delay-4">
                <div class="stat-icon">📈</div>
                <div class="stat-value" id="weekRequests">—</div>
                <div class="stat-label">طلبات الأسبوع</div>
            </div>
        </div>

        <!-- TOOLBAR -->
        <div class="toolbar animate-in" style="animation-delay: 0.3s; opacity: 0;">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="ابحث بالاسم، الشركة، البريد، الجوال أو القطاع..." oninput="debounceSearch()">
            </div>
            <div class="results-count" id="resultsCount">جاري التحميل...</div>
            <button class="btn btn-success" onclick="exportCSV()" style="font-size:0.82rem; padding: 0.5rem 1rem;">
                📥 تصدير الكل CSV
            </button>
        </div>

        <!-- TABLE -->
        <div class="table-wrapper animate-in" style="animation-delay: 0.4s; opacity: 0;">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الشركة</th>
                            <th>القطاع</th>
                            <th>مقدم الطلب</th>
                            <th>الجوال</th>
                            <th>البريد</th>
                            <th>الدولة/المدينة</th>
                            <th>تاريخ الطلب</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr class="loading-row">
                            <td colspan="9">
                                <div class="loading-spinner"></div>
                                <div style="margin-top: 0.75rem; color: var(--gray-500);">جاري تحميل البيانات...</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="pagination" id="pagination"></div>
        </div>
    </div>

    <!-- DETAIL MODAL -->
    <div class="modal-overlay" id="detailModal">
        <div class="modal">
            <div class="modal-header">
                <h2 id="modalTitle">تفاصيل الطلب</h2>
                <button class="modal-close" onclick="closeModal()">✕</button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Dynamic content -->
            </div>
        </div>
    </div>

    <script>
        // ═══════ CONFIG ═══════
        const API_BASE = '/dashboard-specfic-plan/api';

        let currentPage = 1;
        let searchTimeout = null;
        let allData = [];

        // ═══════ INIT ═══════
        document.addEventListener('DOMContentLoaded', () => {
            loadData();
        });

        // ═══════ LOAD DATA ═══════
        async function loadData(page = 1, search = '') {
            currentPage = page;
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = `<tr class="loading-row"><td colspan="9"><div class="loading-spinner"></div><div style="margin-top:0.75rem;color:var(--gray-500);">جاري تحميل البيانات...</div></td></tr>`;

            try {
                const params = new URLSearchParams({ page, per_page: 20 });
                if (search) params.append('search', search);

                const response = await fetch(`${API_BASE}/get_submissions.php?${params}`);
                const result = await response.json();

                if (result.success) {
                    allData = result.data;
                    renderTable(result.data);
                    renderPagination(result.pagination);
                    updateStats(result.data, result.pagination.total);
                    document.getElementById('resultsCount').textContent = `${result.pagination.total} نتيجة`;
                } else {
                    showEmpty('حدث خطأ أثناء تحميل البيانات');
                }
            } catch (error) {
                console.error('Error loading data:', error);
                showEmpty('تعذر الاتصال بالخادم');
            }
        }

        // ═══════ RENDER TABLE ═══════
        function renderTable(data) {
            const tbody = document.getElementById('tableBody');

            if (!data || data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <div class="empty-icon">📭</div>
                                <h3>لا توجد طلبات بعد</h3>
                                <p>ستظهر الطلبات هنا بمجرد إرسالها من النموذج</p>
                            </div>
                        </td>
                    </tr>`;
                return;
            }

            tbody.innerHTML = data.map((row, idx) => {
                const date = new Date(row.created_at);
                const formattedDate = date.toLocaleDateString('ar-EG', {
                    year: 'numeric', month: 'short', day: 'numeric',
                    hour: '2-digit', minute: '2-digit'
                });

                return `
                    <tr onclick="viewDetails(${row.id})" style="animation: fadeInUp 0.3s ease-out ${idx * 0.05}s both;">
                        <td style="font-weight:600; color: var(--gray-400);">${row.id}</td>
                        <td class="td-company">${escapeHtml(row.company_name || '—')}</td>
                        <td>${row.sector ? `<span class="td-sector">${escapeHtml(row.sector)}</span>` : '<span style="color:var(--gray-400)">—</span>'}</td>
                        <td>${escapeHtml(row.applicant_name || '—')}</td>
                        <td style="direction:ltr; text-align:right;">${escapeHtml(row.mobile || '—')}</td>
                        <td style="direction:ltr; text-align:right; font-size:0.82rem;">${escapeHtml(row.email || '—')}</td>
                        <td>${escapeHtml(row.country_city || '—')}</td>
                        <td class="td-date">${formattedDate}</td>
                        <td>
                            <div class="td-actions" onclick="event.stopPropagation()">
                                <button class="action-btn action-view" title="عرض التفاصيل" onclick="viewDetails(${row.id})">👁️</button>
                                <button class="action-btn action-delete" title="حذف" onclick="deleteRecord(${row.id})">🗑️</button>
                            </div>
                        </td>
                    </tr>`;
            }).join('');
        }

        // ═══════ RENDER PAGINATION ═══════
        function renderPagination(pagination) {
            const container = document.getElementById('pagination');
            if (pagination.total_pages <= 1) {
                container.innerHTML = '';
                return;
            }

            let html = '';
            html += `<button class="page-btn" onclick="loadData(${pagination.page - 1}, getSearch())" ${pagination.page <= 1 ? 'disabled' : ''}>‹</button>`;

            for (let i = 1; i <= pagination.total_pages; i++) {
                if (i === 1 || i === pagination.total_pages || Math.abs(i - pagination.page) <= 2) {
                    html += `<button class="page-btn ${i === pagination.page ? 'active' : ''}" onclick="loadData(${i}, getSearch())">${i}</button>`;
                } else if (Math.abs(i - pagination.page) === 3) {
                    html += `<span style="color: var(--gray-400);">…</span>`;
                }
            }

            html += `<button class="page-btn" onclick="loadData(${pagination.page + 1}, getSearch())" ${pagination.page >= pagination.total_pages ? 'disabled' : ''}>›</button>`;
            container.innerHTML = html;
        }

        // ═══════ UPDATE STATS ═══════
        function updateStats(data, total) {
            document.getElementById('totalRequests').textContent = total;

            // Unique companies
            const companies = new Set(data.map(d => d.company_name).filter(Boolean));
            document.getElementById('totalCompanies').textContent = companies.size;

            // Today
            const today = new Date().toISOString().split('T')[0];
            const todayCount = data.filter(d => d.created_at && d.created_at.startsWith(today)).length;
            document.getElementById('todayRequests').textContent = todayCount;

            // This week
            const now = new Date();
            const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
            const weekCount = data.filter(d => d.created_at && new Date(d.created_at) >= weekAgo).length;
            document.getElementById('weekRequests').textContent = weekCount;
        }

        // ═══════ VIEW DETAILS ═══════
        async function viewDetails(id) {
            const modal = document.getElementById('detailModal');
            const body = document.getElementById('modalBody');
            const title = document.getElementById('modalTitle');

            body.innerHTML = '<div style="text-align:center;padding:3rem;"><div class="loading-spinner"></div></div>';
            modal.classList.add('active');

            try {
                const response = await fetch(`${API_BASE}/get_submissions.php?id=${id}`);
                const result = await response.json();

                if (result.success) {
                    const d = result.data;
                    title.textContent = `طلب #${d.id} - ${d.company_name || 'بدون اسم'}`;

                    body.innerHTML = `
                        <!-- Step 1: Company Data -->
                        <div class="detail-section">
                            <div class="detail-section-title">🏢 بيانات الشركة</div>
                            <div class="detail-grid">
                                ${detailField('الاسم التجاري', d.company_name)}
                                ${detailField('القطاع', d.sector)}
                                ${detailField('سنة التأسيس', d.founded_year)}
                                ${detailField('الدولة/المدينة', d.country_city)}
                                ${detailField('الموقع الإلكتروني', d.website)}
                                ${detailField('عدد الفروع', d.branch_count)}
                                ${detailField('عدد الموظفين', d.employee_count)}
                            </div>
                        </div>

                        <!-- Applicant Info -->
                        <div class="detail-section">
                            <div class="detail-section-title">👤 بيانات مقدم الطلب</div>
                            <div class="detail-grid">
                                ${detailField('اسم مقدم الطلب', d.applicant_name)}
                                ${detailField('المسمى الوظيفي', d.job_title)}
                                ${detailField('الجوال', d.mobile)}
                                ${detailField('البريد الإلكتروني', d.email)}
                            </div>
                        </div>

                        <!-- Step 2: Reasons -->
                        <div class="detail-section">
                            <div class="detail-section-title">🎯 سبب طلب الخطة الاستراتيجية</div>
                            <div class="detail-grid" style="grid-template-columns: 1fr;">
                                ${detailTags('الأهداف', d.request_reasons)}
                                ${detailField('سبب آخر', d.other_request_reason)}
                                ${detailField('وصف التحدي', d.challenge_description)}
                            </div>
                        </div>

                        <!-- Step 3: Current Situation -->
                        <div class="detail-section">
                            <div class="detail-section-title">📋 الوضع الحالي</div>
                            <div class="detail-grid" style="grid-template-columns: 1fr;">
                                ${detailTags('التحديات', d.challenges)}
                                ${detailTags('نقاط القوة', d.strengths)}
                            </div>
                        </div>

                        <!-- Step 4: Scope -->
                        <div class="detail-section">
                            <div class="detail-section-title">🧭 نطاق الخطة</div>
                            <div class="detail-grid" style="grid-template-columns: 1fr;">
                                ${detailTags('النطاق المطلوب', d.scope_options)}
                                ${detailField('نطاق آخر', d.other_scope_option)}
                            </div>
                        </div>

                        <!-- Step 5: Markets -->
                        <div class="detail-section">
                            <div class="detail-section-title">🌍 الأسواق والعملاء</div>
                            <div class="detail-grid">
                                ${detailField('العملاء المستهدفون', d.current_clients)}
                                ${detailField('شرائح العملاء', d.client_segments)}
                                ${detailField('المناطق الحالية', d.current_regions)}
                                ${detailField('الأسواق المستهدفة', d.target_markets)}
                            </div>
                            ${detailTags('المنافسون', d.competitors)}
                        </div>

                        <!-- Step 6: Performance -->
                        <div class="detail-section">
                            <div class="detail-section-title">📈 الأداء والمؤشرات</div>
                            <div class="detail-grid">
                                ${detailField('الإيرادات السنوية', d.annual_revenue)}
                                ${detailField('نسبة النمو', d.growth_rate)}
                                ${detailField('هامش الربحية', d.profit_margin)}
                            </div>
                        </div>

                        <!-- Step 7: Expected Outputs -->
                        <div class="detail-section">
                            <div class="detail-section-title">📋 المخرجات المتوقعة</div>
                            <div class="detail-grid" style="grid-template-columns: 1fr;">
                                ${detailTags('المخرجات', d.expected_outputs)}
                                ${detailField('مخرجات أخرى', d.other_expected_output)}
                            </div>
                        </div>

                        <!-- Step 8: Timeline -->
                        <div class="detail-section">
                            <div class="detail-section-title">⏰ الإطار الزمني</div>
                            <div class="detail-grid">
                                ${detailField('تاريخ البدء المقترح', d.proposed_start_date)}
                                ${detailField('مدى السرعة', d.urgency)}
                            </div>
                        </div>

                        <!-- Step 9: Attachments -->
                        <div class="detail-section">
                            <div class="detail-section-title">📎 المرفقات</div>
                            <div class="detail-grid" style="grid-template-columns: 1fr;">
                                ${detailTags('أنواع المرفقات', d.attachment_types)}
                                ${detailFileLinks('ملفات مرفقة', d.file_urls)}
                            </div>
                        </div>

                        <!-- Metadata -->
                        <div class="detail-section" style="margin-bottom: 0;">
                            <div class="detail-section-title">🕐 معلومات النظام</div>
                            <div class="detail-grid">
                                ${detailField('تاريخ الإنشاء', d.created_at ? new Date(d.created_at).toLocaleString('ar-EG') : null)}
                                ${detailField('آخر تحديث', d.updated_at ? new Date(d.updated_at).toLocaleString('ar-EG') : null)}
                            </div>
                        </div>
                    `;
                }
            } catch (error) {
                body.innerHTML = '<div style="text-align:center;padding:2rem;color:var(--gray-500);">حدث خطأ أثناء تحميل التفاصيل</div>';
            }
        }

        // ═══════ HELPERS ═══════
        function detailField(label, value) {
            const display = value ? escapeHtml(String(value)) : '—';
            const cls = value ? '' : ' empty';
            return `
                <div class="detail-field">
                    <div class="detail-field-label">${label}</div>
                    <div class="detail-field-value${cls}">${display}</div>
                </div>`;
        }

        function detailTags(label, arr) {
            if (!arr || !Array.isArray(arr) || arr.filter(Boolean).length === 0) {
                return detailField(label, null);
            }
            const tags = arr.filter(Boolean).map(v => `<span class="tag">${escapeHtml(v)}</span>`).join('');
            return `
                <div class="detail-field">
                    <div class="detail-field-label">${label}</div>
                    <div class="tag-list">${tags}</div>
                </div>`;
        }

        function detailFileLinks(label, urls) {
            if (!urls || !Array.isArray(urls) || urls.length === 0) {
                return detailField(label, null);
            }
            const links = urls.map((u, i) => `<a href="${escapeHtml(u)}" target="_blank" class="tag" style="text-decoration:none;">📄 ملف ${i + 1}</a>`).join('');
            return `
                <div class="detail-field">
                    <div class="detail-field-label">${label}</div>
                    <div class="tag-list">${links}</div>
                </div>`;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function getSearch() {
            return document.getElementById('searchInput').value.trim();
        }

        // ═══════ SEARCH ═══════
        function debounceSearch() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadData(1, getSearch());
            }, 400);
        }

        // ═══════ EXPORT CSV ═══════
        function exportCSV() {
            window.open(`${API_BASE}/export_csv.php`, '_blank');
        }

        // ═══════ REFRESH ═══════
        function refreshData() {
            loadData(currentPage, getSearch());
        }

        // ═══════ DELETE ═══════
        async function deleteRecord(id) {
            if (!confirm('هل أنت متأكد من حذف هذا الطلب؟ لا يمكن التراجع عن هذا الإجراء.')) return;

            try {
                const response = await fetch(`${API_BASE}/delete_submission.php?id=${id}`, { method: 'DELETE' });
                const result = await response.json();
                if (result.success) {
                    refreshData();
                } else {
                    alert('حدث خطأ أثناء الحذف');
                }
            } catch (error) {
                alert('تعذر الاتصال بالخادم');
            }
        }

        // ═══════ MODAL ═══════
        function closeModal() {
            document.getElementById('detailModal').classList.remove('active');
        }

        document.getElementById('detailModal').addEventListener('click', function (e) {
            if (e.target === this) closeModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeModal();
        });

        // ═══════ EMPTY STATE ═══════
        function showEmpty(msg) {
            document.getElementById('tableBody').innerHTML = `
                <tr><td colspan="9">
                    <div class="empty-state">
                        <div class="empty-icon">⚠️</div>
                        <h3>${msg}</h3>
                    </div>
                </td></tr>`;
        }
    </script>
</body>
</html>
