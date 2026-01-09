<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendarific - Global Holiday Finder</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Select2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #8b5cf6;
            --bg-light: #f8f9fa;
            --bg-dark: #0f172a;
            --card-light: #ffffff;
            --card-dark: #1e293b;
            --text-light: #1e293b;
            --text-dark: #f1f5f9;
            --border-light: #e2e8f0;
            --border-dark: #334155;
        }

        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            padding: 20px 0;
        }

        body.light-mode {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .header-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        body.dark-mode .header-card {
            background: rgba(30, 41, 59, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .header-title {
            color: var(--primary-color);
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        body.dark-mode .header-title {
            color: #818cf8;
        }

        .header-subtitle {
            color: #64748b;
            margin-top: 10px;
            font-size: 1.1rem;
        }

        body.dark-mode .header-subtitle {
            color: #94a3b8;
        }

        .theme-toggle {
            position: relative;
            width: 60px;
            height: 30px;
            background: #cbd5e1;
            border-radius: 50px;
            cursor: pointer;
            border: none;
            padding: 0;
        }

        body.dark-mode .theme-toggle {
            background: #475569;
        }

        .theme-toggle-slider {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 24px;
            height: 24px;
            background: white;
            border-radius: 50%;
            transition: transform 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        body.dark-mode .theme-toggle-slider {
            transform: translateX(30px);
            background: #1e293b;
        }

        .control-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        body.dark-mode .control-card {
            background: rgba(30, 41, 59, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .select2-container--default .select2-selection--single {
            height: 50px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 8px 15px;
            font-size: 1rem;
        }

        body.dark-mode .select2-container--default .select2-selection--single {
            background: #1e293b;
            border-color: #334155;
            color: #f1f5f9;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px;
            color: inherit;
        }

        .select2-dropdown {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
        }

        body.dark-mode .select2-dropdown {
            background: #1e293b;
            border-color: #334155;
        }

        body.dark-mode .select2-results__option {
            background: #1e293b;
            color: #f1f5f9;
        }

        body.dark-mode .select2-results__option--highlighted {
            background: #334155 !important;
        }

        .btn-fetch {
            height: 50px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 0 30px;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
            transition: all 0.3s ease;
        }

        .btn-fetch:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(99, 102, 241, 0.6);
        }

        .search-box {
            position: relative;
            margin-bottom: 20px;
        }

        .search-input {
            width: 100%;
            padding: 12px 45px 12px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            background: white;
        }

        body.dark-mode .search-input {
            background: #1e293b;
            border-color: #334155;
            color: #f1f5f9;
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .table-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
        }

        body.dark-mode .table-card {
            background: rgba(30, 41, 59, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

        .table.holiday-table {
            margin: 0;
            background-color: transparent !important;
        }

        body.dark-mode .table.holiday-table {
            background-color: rgba(30, 41, 59, 0.8) !important;
            color: #f1f5f9 !important;
        }

        .table.holiday-table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
            color: white !important;
        }

        .table.holiday-table thead th {
            padding: 15px;
            font-weight: 600;
            border: none !important;
            white-space: nowrap;
            color: white !important;
            background: transparent !important;
        }

        /* Light mode specific styles for table headers */
        body:not(.dark-mode) .table.holiday-table thead {
            background: linear-gradient(135deg, #6366f1, #8b5cf6) !important;
        }

        body:not(.dark-mode) .table.holiday-table thead th {
            color: white !important;
            background: transparent !important;
        }

        .table.holiday-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #e2e8f0 !important;
            background-color: transparent !important;
        }

        /* Light mode table styling */
        body:not(.dark-mode) .table.holiday-table tbody tr {
            background-color: rgba(255, 255, 255, 0.9) !important;
        }

        body:not(.dark-mode) .table.holiday-table tbody tr td {
            color: #1e293b !important; /* Dark text for light mode */
            background-color: transparent !important;
        }

        .table.holiday-table tbody tr td {
            color: #1e293b !important; /* Dark text for light mode */
        }

        body.dark-mode .table.holiday-table tbody tr {
            border-bottom-color: #334155 !important;
            background-color: rgba(30, 41, 59, 0.6) !important;
        }

        body.dark-mode .table.holiday-table tbody tr td {
            color: #f1f5f9 !important; /* Light text for dark mode */
        }

        .table.holiday-table tbody tr:hover {
            background: rgba(99, 102, 241, 0.1) !important;
            transform: scale(1.01);
        }

        body.dark-mode .table.holiday-table tbody tr:hover {
            background: rgba(129, 140, 248, 0.2) !important;
        }

        .table.holiday-table tbody td {
            padding: 15px;
            vertical-align: middle;
            color: #1e293b !important;
            border: none !important;
        }

        body.dark-mode .table.holiday-table tbody td {
            color: #f1f5f9 !important;
        }

        body.dark-mode .table.holiday-table tbody td strong {
            color: #f1f5f9 !important;
        }

        /* Override Bootstrap table defaults in dark mode */
        body.dark-mode .table {
            color: #f1f5f9 !important;
            background-color: transparent !important;
        }

        body.dark-mode .table td,
        body.dark-mode .table th {
            border-color: #334155 !important;
            background-color: transparent !important;
        }

        body.dark-mode .table tbody {
            background-color: transparent !important;
        }

        body.dark-mode .table thead {
            background-color: transparent !important;
        }

        body.dark-mode .table-responsive {
            background-color: transparent !important;
        }

        /* Force dark background for entire table area */
        body.dark-mode .table-responsive .table {
            background: rgba(30, 41, 59, 0.5) !important;
        }

        body.dark-mode .table-responsive .table tbody tr {
            background-color: rgba(30, 41, 59, 0.3) !important;
        }
        }

        .badge-type {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-observance {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            color: white;
        }

        .badge-holiday {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .badge-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .badge-info {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
        }

        .badge-other {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            color: white;
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 50px;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
            border-width: 4px;
        }

        .no-data {
            text-align: center;
            padding: 50px;
            color: #94a3b8;
            font-size: 1.2rem;
        }

        /* Form label styling for dark mode */
        .form-label {
            color: #1e293b;
        }

        body.dark-mode .form-label {
            color: #f1f5f9 !important;
        }

        @media (max-width: 768px) {
            .header-title {
                font-size: 1.8rem;
            }
            
            .header-card, .control-card, .table-card {
                padding: 20px;
            }

            .btn-fetch {
                width: 100%;
                margin-top: 15px;
            }
        }
    </style>
</head>
<body class="dark-mode">
    <div class="main-container">
        <!-- Header -->
        <div class="header-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1 class="header-title">
                        <i class="fas fa-calendar-alt"></i>
                        Calendarific Holiday Finder
                    </h1>
                    <p class="header-subtitle">Discover holidays around the world</p>
                </div>
                <button class="theme-toggle" id="themeToggle">
                    <div class="theme-toggle-slider">
                        <i class="fas fa-moon" style="font-size: 14px; color: #64748b;"></i>
                    </div>
                </button>
            </div>
        </div>

        <!-- Controls -->
        <div class="control-card">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold">
                        <i class="fas fa-globe me-2"></i>Select Country
                    </label>
                    <select id="countrySelect" class="form-select" style="width: 100%;">
                        <option value="">Choose a country...</option>
                        <option value="US">United States</option>
                        <option value="GB">United Kingdom</option>
                        <option value="IN">India</option>
                        <option value="CA">Canada</option>
                        <option value="AU">Australia</option>
                        <option value="DE">Germany</option>
                        <option value="FR">France</option>
                        <option value="JP">Japan</option>
                        <option value="CN">China</option>
                        <option value="BR">Brazil</option>
                        <option value="MX">Mexico</option>
                        <option value="IT">Italy</option>
                        <option value="ES">Spain</option>
                        <option value="KR">South Korea</option>
                        <option value="RU">Russia</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">
                        <i class="fas fa-calendar me-2"></i>Select Year
                    </label>
                    <select id="yearSelect" class="form-select" style="width: 100%;">
                        <option value="">Choose a year...</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-fetch w-100" id="fetchBtn">
                        <i class="fas fa-search me-2"></i>Find Holidays
                    </button>
                </div>
            </div>
        </div>

        <!-- Search Box -->
        <div class="table-card" id="resultsSection" style="display: none;">
            <div class="search-box">
                <input type="text" class="search-input" id="searchInput" placeholder="Search holidays by name, type, or date...">
                <i class="fas fa-search search-icon"></i>
            </div>

            <!-- Loading Spinner -->
            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-3">Loading holidays...</p>
            </div>

            <!-- Results Table -->
            <div class="table-responsive" id="tableContainer" style="display: none;">
                <table class="table holiday-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Holiday Name</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Primary Type</th>
                            <th>Locations</th>
                            <th>Description</th>
                            <th>More Info</th>
                        </tr>
                    </thead>
                    <tbody id="holidayTableBody">
                    </tbody>
                </table>
            </div>

            <!-- No Data Message -->
            <div class="no-data" id="noDataMsg" style="display: none;">
                <i class="fas fa-calendar-times fa-3x mb-3"></i>
                <p>No holidays found. Try different search criteria.</p>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    
    <!-- Select2 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script>
        let allHolidays = [];

        $(document).ready(function() {
            // Initialize Select2
            $('#countrySelect').select2({
                placeholder: 'Choose a country...',
                allowClear: true
            });

            $('#yearSelect').select2({
                placeholder: 'Choose a year...',
                allowClear: true
            });

            // Populate years (2020-2035)
            const currentYear = new Date().getFullYear();
            for (let year = currentYear - 5; year <= currentYear + 10; year++) {
                $('#yearSelect').append(new Option(year, year));
            }

            // Theme Toggle
            $('#themeToggle').click(function() {
                $('body').toggleClass('dark-mode light-mode');
                const icon = $(this).find('i');
                if ($('body').hasClass('dark-mode')) {
                    icon.removeClass('fa-sun').addClass('fa-moon');
                } else {
                    icon.removeClass('fa-moon').addClass('fa-sun');
                }
            });

            // Fetch Holidays
            $('#fetchBtn').click(function() {
                const country = $('#countrySelect').val();
                const year = $('#yearSelect').val();

                if (!country || !year) {
                    alert('Please select both country and year!');
                    return;
                }

                fetchHolidays(country, year);
            });

            // Search Functionality
            $('#searchInput').on('keyup', function() {
                const searchTerm = $(this).val().toLowerCase();
                filterHolidays(searchTerm);
            });
        });

        function fetchHolidays(country, year) {
            const apiUrl = `{{ url('/get-calendarific-holidays') }}?country=${country}&year=${year}`;

            $('#resultsSection').show();
            $('#loadingSpinner').show();
            $('#tableContainer').hide();
            $('#noDataMsg').hide();

            $.ajax({
                url: apiUrl,
                method: 'GET',
                success: function(response) {
                    $('#loadingSpinner').hide();
                    
                    if (response && response.length > 0) {
                        allHolidays = response;
                        displayHolidays(allHolidays);
                        $('#tableContainer').show();
                    } else if (response && response.error) {
                        $('#noDataMsg').html(`
                            <i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
                            <p>Error: ${response.error}</p>
                            <small class="text-muted">Please check your API configuration</small>
                        `).show();
                    } else {
                        $('#noDataMsg').show();
                    }
                },
                error: function(xhr, status, error) {
                    $('#loadingSpinner').hide();
                    $('#noDataMsg').html(`
                        <i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
                        <p>Error loading holidays. Please try again.</p>
                        <small class="text-muted">${error}</small>
                    `).show();
                }
            });
        }

        function displayHolidays(holidays) {
            const tbody = $('#holidayTableBody');
            tbody.empty();

            holidays.forEach((holiday, index) => {
                const badgeClass = getBadgeClass(holiday.type);
                const primaryTypeClass = getBadgeClass(holiday.primary_type);
                const description = holiday.description && holiday.description !== 'undefined' 
                    ? holiday.description 
                    : 'No description available';
                const locations = holiday.locations || 'All';
                const primaryType = holiday.primary_type || 'General Holiday';
                const canonicalUrl = holiday.canonical_url || '';
                const urlColumn = canonicalUrl ? 
                    `<a href="${canonicalUrl}" target="_blank" class="btn btn-sm btn-outline-primary" title="View more details">
                        <i class="fas fa-external-link-alt"></i> Details
                    </a>` : 
                    '<span class="text-muted">N/A</span>';

                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td><strong>${holiday.name}</strong></td>
                        <td>${formatDate(holiday.date)}</td>
                        <td><span class="badge ${badgeClass}">${holiday.type}</span></td>
                        <td><span class="badge ${primaryTypeClass}">${primaryType}</span></td>
                        <td><span class="badge">${locations}</span></td>
                        <td>${description}</td>
                        <td>${urlColumn}</td>
                    </tr>
                `;
                tbody.append(row);
            });
        }

        function filterHolidays(searchTerm) {
            if (!searchTerm) {
                displayHolidays(allHolidays);
                return;
            }

            const filtered = allHolidays.filter(holiday => {
                return holiday.name.toLowerCase().includes(searchTerm) ||
                       holiday.type.toLowerCase().includes(searchTerm) ||
                       holiday.date.includes(searchTerm) ||
                       (holiday.primary_type && holiday.primary_type.toLowerCase().includes(searchTerm)) ||
                       (holiday.locations && holiday.locations.toLowerCase().includes(searchTerm)) ||
                       (holiday.description && holiday.description.toLowerCase().includes(searchTerm)) ||
                       (holiday.canonical_url && holiday.canonical_url.toLowerCase().includes(searchTerm));
            });

            displayHolidays(filtered);

            if (filtered.length === 0) {
                $('#tableContainer').hide();
                $('#noDataMsg').html(`
                    <i class="fas fa-search fa-3x mb-3"></i>
                    <p>No holidays match your search: "${searchTerm}"</p>
                `).show();
            } else {
                $('#noDataMsg').hide();
                $('#tableContainer').show();
            }
        }

        function getBadgeClass(type) {
            if (!type) {
                return 'badge-other';
            }
            const lowerType = type.toLowerCase();
            if (lowerType.includes('observance')) {
                return 'badge-observance';
            } else if (lowerType.includes('national') || lowerType.includes('public')) {
                return 'badge-holiday';
            } else if (lowerType.includes('restricted') || lowerType.includes('optional')) {
                return 'badge-warning';
            } else if (lowerType.includes('hinduism') || lowerType.includes('christianity') || lowerType.includes('islam')) {
                return 'badge-info';
            }
            return 'badge-other';
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            const formattedDate = date.toLocaleDateString('en-US', options);
            
            // Get day name
            const dayOptions = { weekday: 'long' };
            const dayName = date.toLocaleDateString('en-US', dayOptions);
            
            return `${dayName}, ${formattedDate}`;
        }
    </script>
</body>
</html>