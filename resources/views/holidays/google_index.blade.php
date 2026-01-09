<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Holidays - Global Holiday Finder</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Select2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4285f4;
            --secondary-color: #34a853;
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
            background: linear-gradient(135deg, #4285f4 0%, #34a853 100%);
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
            color: #60a5fa;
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
            box-shadow: 0 10px 30px rgba(66, 133, 244, 0.4);
            transition: all 0.3s ease;
        }

        .btn-fetch:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(66, 133, 244, 0.6);
        }

        .search-box {
            position: relative;
            margin-bottom: 20px;
        }

        .search-input {
            width: 100%;
            padding: 12px 45px 12px 15px;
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

        .search-input::placeholder {
            color: #94a3b8;
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }

        .results-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        body.dark-mode .results-card {
            background: rgba(30, 41, 59, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .holiday-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        body.dark-mode .holiday-item {
            background: #334155;
            border-color: #475569;
        }

        .holiday-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        body.dark-mode .holiday-item:hover {
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .holiday-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        body.dark-mode .holiday-name {
            color: #60a5fa;
        }

        .holiday-date {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }

        body.dark-mode .holiday-date {
            color: #4ade80;
        }

        .holiday-type {
            background: rgba(66, 133, 244, 0.1);
            color: var(--primary-color);
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 10px;
        }

        body.dark-mode .holiday-type {
            background: rgba(96, 165, 250, 0.2);
            color: #60a5fa;
        }

        .holiday-description {
            color: #64748b;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        body.dark-mode .holiday-description {
            color: #94a3b8;
        }

        .holiday-details {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            font-size: 0.9rem;
        }

        .detail-item {
            background: rgba(148, 163, 184, 0.1);
            padding: 8px 12px;
            border-radius: 8px;
            color: #475569;
        }

        body.dark-mode .detail-item {
            background: rgba(148, 163, 184, 0.2);
            color: #cbd5e1;
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 50px;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
            border-color: var(--primary-color);
            border-right-color: transparent;
        }

        .error-message {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
        }

        body.dark-mode .error-message {
            background: #450a0a;
            border-color: #7f1d1d;
            color: #fca5a5;
        }

        .results-summary {
            background: rgba(66, 133, 244, 0.1);
            border: 1px solid rgba(66, 133, 244, 0.2);
            color: var(--primary-color);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 600;
        }

        body.dark-mode .results-summary {
            background: rgba(96, 165, 250, 0.1);
            border-color: rgba(96, 165, 250, 0.2);
            color: #60a5fa;
        }

        @media (max-width: 768px) {
            .header-title {
                font-size: 2rem;
                flex-direction: column;
                gap: 10px;
            }
            
            .holiday-details {
                flex-direction: column;
                gap: 10px;
            }
            
            .control-card .row {
                gap: 15px;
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
                        <i class="fab fa-google"></i>
                        Google Holiday Finder
                    </h1>
                    <p class="header-subtitle">Discover holidays from Google Calendar</p>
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
                        <option value="us">United States</option>
                        <option value="gb">United Kingdom</option>
                        <option value="ca">Canada</option>
                        <option value="au">Australia</option>
                        <option value="de">Germany</option>
                        <option value="fr">France</option>
                        <option value="jp">Japan</option>
                        <option value="cn">China</option>
                        <option value="br">Brazil</option>
                        <option value="mx">Mexico</option>
                        <option value="it">Italy</option>
                        <option value="es">Spain</option>
                        <option value="kr">South Korea</option>
                        <option value="in">India</option>
                        <option value="sg">Singapore</option>
                        <option value="my">Malaysia</option>
                        <option value="th">Thailand</option>
                        <option value="ph">Philippines</option>
                        <option value="id">Indonesia</option>
                        <option value="vn">Vietnam</option>
                        <option value="tw">Taiwan</option>
                        <option value="hk">Hong Kong</option>
                        <option value="nz">New Zealand</option>
                        <option value="za">South Africa</option>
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

        <!-- Results -->
        <div class="results-card" id="resultsContainer" style="display: none;">
            <div class="search-box">
                <input type="text" class="search-input" id="searchInput" placeholder="Search holidays...">
                <i class="fas fa-search search-icon"></i>
            </div>
            
            <div class="loading-spinner" id="loadingSpinner">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3">Fetching holidays from Google Calendar...</p>
            </div>

            <div id="resultsContent"></div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('#countrySelect, #yearSelect').select2({
                theme: 'default'
            });

            // Populate years
            const currentYear = new Date().getFullYear();
            for (let year = currentYear - 1; year <= currentYear + 10; year++) {
                $('#yearSelect').append(`<option value="${year}">${year}</option>`);
            }
            $('#yearSelect').val(currentYear).trigger('change');

            // Theme toggle
            $('#themeToggle').click(function() {
                $('body').toggleClass('dark-mode light-mode');
                const isDark = $('body').hasClass('dark-mode');
                const icon = isDark ? 'fa-moon' : 'fa-sun';
                $('.theme-toggle-slider i').attr('class', `fas ${icon}`);
            });

            // Fetch holidays
            $('#fetchBtn').click(function() {
                const country = $('#countrySelect').val();
                const year = $('#yearSelect').val();

                if (!country || !year) {
                    alert('Please select both country and year');
                    return;
                }

                fetchHolidays(country, year);
            });

            // Search functionality
            $('#searchInput').on('input', function() {
                const searchTerm = $(this).val().toLowerCase();
                $('.holiday-item').each(function() {
                    const holidayText = $(this).text().toLowerCase();
                    if (holidayText.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            function fetchHolidays(country, year) {
                $('#resultsContainer').show();
                $('#loadingSpinner').show();
                $('#resultsContent').html('');

                $.ajax({
                    url: '/get-google-holidays',
                    method: 'GET',
                    data: {
                        country: country,
                        year: year
                    },
                    success: function(response) {
                        $('#loadingSpinner').hide();
                        
                        if (response.success === false) {
                            $('#resultsContent').html(`
                                <div class="error-message">
                                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Error</h5>
                                    <p>${response.error}</p>
                                </div>
                            `);
                            return;
                        }

                        if (!response || response.length === 0) {
                            $('#resultsContent').html(`
                                <div class="error-message">
                                    <h5><i class="fas fa-info-circle me-2"></i>No Holidays Found</h5>
                                    <p>No holidays found for the selected country and year.</p>
                                </div>
                            `);
                            return;
                        }

                        displayHolidays(response, country, year);
                    },
                    error: function(xhr, status, error) {
                        $('#loadingSpinner').hide();
                        $('#resultsContent').html(`
                            <div class="error-message">
                                <h5><i class="fas fa-exclamation-triangle me-2"></i>Error</h5>
                                <p>Failed to fetch holidays. Please try again later.</p>
                                <p class="small">Error: ${error}</p>
                            </div>
                        `);
                    }
                });
            }

            function displayHolidays(holidays, country, year) {
                const countryName = $('#countrySelect option:selected').text();
                
                let html = `
                    <div class="results-summary">
                        <i class="fab fa-google me-2"></i>
                        Found ${holidays.length} holidays for ${countryName} in ${year}
                    </div>
                `;

                holidays.forEach(function(holiday) {
                    // Handle Google Calendar API response structure
                    const holidayName = holiday.summary || holiday.name || 'N/A';
                    const holidayDate = holiday.start?.date || holiday.date;
                    const date = new Date(holidayDate);
                    const formattedDate = date.toLocaleDateString('en-US', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });

                    // Extract holiday type from description or use default
                    let holidayType = 'Holiday';
                    if (holiday.description && holiday.description.includes('Observance')) {
                        holidayType = 'Observance';
                    } else if (holiday.description && holiday.description.includes('Public')) {
                        holidayType = 'Public Holiday';
                    }

                    // Clean up description (remove "To hide observances..." text)
                    let description = holiday.description || '';
                    if (description.includes('To hide observances')) {
                        description = description.split('To hide observances')[0].replace('Observance\n', '').trim();
                    }

                    const creatorName = holiday.creator?.displayName || holiday.organizer?.displayName || '';
                    const googleLink = holiday.htmlLink || '';
                    const endDate = holiday.end?.date;
                    const createdDate = holiday.created ? new Date(holiday.created).toLocaleDateString() : '';
                    const updatedDate = holiday.updated ? new Date(holiday.updated).toLocaleDateString() : '';

                    html += `
                        <div class="holiday-item">
                            <h3 class="holiday-name">${holidayName}</h3>
                            <div class="holiday-date">
                                <i class="fas fa-calendar-day me-2"></i>${formattedDate}
                                ${endDate && endDate !== holidayDate ? ` - ${new Date(endDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric' })}` : ''}
                            </div>
                            <span class="holiday-type">${holidayType}</span>
                            ${description ? `<p class="holiday-description">${description}</p>` : ''}
                            
                            <div class="holiday-details">
                                <span class="detail-item">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    Country: ${countryName}
                                </span>
                                ${creatorName ? `<span class="detail-item">
                                    <i class="fas fa-building me-1"></i>
                                    Source: ${creatorName}
                                </span>` : ''}
                                <span class="detail-item">
                                    <i class="fas fa-eye me-1"></i>
                                    Visibility: ${holiday.visibility || 'Public'}
                                </span>
                                <span class="detail-item">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Status: ${holiday.status || 'Confirmed'}
                                </span>
                                ${holiday.eventType ? `<span class="detail-item">
                                    <i class="fas fa-tag me-1"></i>
                                    Type: ${holiday.eventType}
                                </span>` : ''}
                                ${holiday.transparency ? `<span class="detail-item">
                                    <i class="fas fa-layer-group me-1"></i>
                                    Transparency: ${holiday.transparency}
                                </span>` : ''}
                            </div>

                            ${holiday.id || createdDate || updatedDate || holiday.iCalUID ? `
                                <div class="holiday-metadata" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(148, 163, 184, 0.2);">
                                    <small class="text-muted">
                                        ${holiday.id ? `<div><strong>Event ID:</strong> ${holiday.id}</div>` : ''}
                                        ${createdDate ? `<div><strong>Created:</strong> ${createdDate}</div>` : ''}
                                        ${updatedDate ? `<div><strong>Updated:</strong> ${updatedDate}</div>` : ''}
                                        ${holiday.iCalUID ? `<div><strong>iCal UID:</strong> ${holiday.iCalUID}</div>` : ''}
                                        ${holiday.etag ? `<div><strong>ETag:</strong> ${holiday.etag}</div>` : ''}
                                        ${holiday.sequence !== undefined ? `<div><strong>Sequence:</strong> ${holiday.sequence}</div>` : ''}
                                        ${holiday.kind ? `<div><strong>Kind:</strong> ${holiday.kind}</div>` : ''}
                                    </small>
                                </div>
                            ` : ''}

                            ${googleLink ? `
                                <div class="holiday-actions" style="margin-top: 15px;">
                                    <a href="${googleLink}" target="_blank" class="btn btn-sm" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; text-decoration: none; padding: 8px 16px; border-radius: 8px; font-size: 0.9rem;">
                                        <i class="fab fa-google me-2"></i>View in Google Calendar
                                    </a>
                                </div>
                            ` : ''}
                        </div>
                    `;
                });

                $('#resultsContent').html(html);
            }
        });
    </script>
</body>
</html>