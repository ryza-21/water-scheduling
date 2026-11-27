<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Water Access - Water Seeker</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <link rel="stylesheet" href="{{ asset('assets/user/all-user.css') }}">
</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div>
            <div class="brand">
                <i class="fa-solid fa-tint brand-icon"></i>
                <div class="brand-text">
                    <span>WATER</span>
                    <span>SEEKER</span>
                </div>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ route('user.dashboard') }}">
                        <i class="fa-solid fa-house"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.water-sources') }}">
                        <i class="fa-solid fa-faucet-drip"></i> Water Sources
                    </a>
                </li>

                <li class="nav-item active">
                    <a href="{{ route('user.request-access') }}">
                        <i class="fa-solid fa-file-circle-plus"></i> Request Water Access
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.my-requests') }}">
                        <i class="fa-solid fa-clipboard-list"></i> My Requests
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.my-schedule') }}">
                        <i class="fa-solid fa-calendar-days"></i> My Schedule
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.access-history') }}">
                        <i class="fa-solid fa-folder-open"></i> Access History
                    </a>
                </li>
            </ul>
        </div>

        <div style="padding: 20px;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    style="width:100%; background:rgba(255,255,255,0.1);
                    border:none; color:#fff; padding:10px; border-radius:8px;
                    cursor:pointer; display:flex; align-items:center;
                    justify-content:center; gap:8px; font-size:13px;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- TOP NAVBAR -->
        <header class="top-navbar">
            <h1 class="page-title">WATER ACCESS REQUEST</h1>

            <div class="navbar-right" style="position:relative;">

                <div class="search-box">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" id="searchInput"
                           placeholder="Search water sources...">
                </div>

                <!-- NOTIFICATIONS -->
                <div class="notification-container"
                     style="position:relative; cursor:pointer;">

                    <i class="fa-solid fa-bell notification-icon"
                       id="notificationBtn"
                       style="font-size:18px; color:#FFFFFF;"></i>

                    <span id="notifBadge"
                          style="position:absolute; top:-5px; right:-5px;
                          background:#e74c3c; color:white; font-size:10px;
                          padding:2px 5px; border-radius:50%;">
                        2
                    </span>

                    <div id="notificationDropdown"
                         style="display:none; position:absolute; right:0;
                         top:35px; width:280px; background:white;
                         box-shadow:0 4px 12px rgba(0,0,0,0.15);
                         border-radius:8px; z-index:1100;
                         overflow:hidden; border:1px solid #CFD8DC;">

                        <div style="background:#0d4c5c; color:white;
                             padding:10px 15px; font-size:13px;
                             font-weight:bold;">
                            Notifications
                        </div>

                        <div style="padding:10px 15px; font-size:12px;">
                            <strong>Request Updates</strong>
                            <p>Your request notifications will appear here.</p>
                        </div>
                    </div>
                </div>

                <!-- PROFILE -->
                <div class="user-profile-container"
                     style="position:relative; cursor:pointer; display:inline-block;">

                    <div class="user-profile" id="profileBtn"
                         style="display:flex; align-items:center; gap:8px;">

                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100"
                             alt="User Profile"
                             style="width:35px; height:35px;
                             border-radius:50%; object-fit:cover;">

                        <i class="fa-solid fa-chevron-down"
                           style="font-size:10px; color:white;"></i>
                    </div>

                    <div id="profileDropdown"
                         style="display:none; position:absolute; right:0;
                         top:45px; width:220px; background:white;
                         box-shadow:0 4px 12px rgba(0,0,0,0.15);
                         border-radius:8px; z-index:1100; overflow:hidden;
                         border:1px solid #CFD8DC;">

                        <div style="background:#0d4c5c; color:white; padding:12px 15px;">
                            <p style="font-size:13px; font-weight:bold; margin:0;">
                                {{ Auth::user()->name }}
                            </p>

                            <p style="font-size:11px; color:#2ADED4; margin:2px 0 0;">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <div style="padding:5px 0;">
                            <a href="{{ route('user.dashboard') }}"
                               style="display:block; padding:10px 15px;
                               font-size:13px; color:#333; text-decoration:none;">
                                <i class="fa-solid fa-user"></i> My Dashboard
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    style="width:100%; background:none; border:none;
                                    display:flex; align-items:center; gap:10px;
                                    padding:10px 15px; font-size:13px;
                                    color:#e74c3c; cursor:pointer;">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        <!-- CONTENT -->
        <div class="dashboard-grid">

            <!-- PURPOSE BANNER -->
            <div class="card"
                 style="background:linear-gradient(135deg,#0d4c5c,#0c6a7a);
                 color:white;">

                <h2 style="font-size:18px; margin-bottom:5px; color:#2ADED4;">
                    Submit Formal Water Access Request
                </h2>

                <p style="font-size:13px; color:#E0F7FA;">
                    Select a community water source, provide the required
                    information, and submit your request. Your request will
                    be saved with a Pending status for admin review.
                </p>
            </div>

            <!-- REQUEST FORM -->
            <div class="request-form-card">

                <!-- SUCCESS ALERT -->
                @if(session('success'))
                    <div style="background:#d4edda; color:#155724;
                        padding:15px; border-radius:8px; margin-bottom:20px;">
                        <i class="fa-solid fa-circle-check"></i>
                        <strong>Success!</strong>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- VALIDATION ERRORS -->
                @if($errors->any())
                    <div style="background:#f8d7da; color:#721c24;
                        padding:15px; border-radius:8px; margin-bottom:20px;">

                        <strong>Please correct the following errors:</strong>

                        <ul style="margin:8px 0 0 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- REQUEST FORM -->
                <form action="{{ route('user.request-access.store') }}"
                      method="POST">

                    @csrf

                    <div class="form-group">
                        <label for="waterSource">
                            Select Water Source
                            <span style="color:#c0392b;">*</span>
                        </label>

                        <select id="waterSource"
                                name="water_source_id"
                                required>

                            <option value="">-- Choose Community Water Source --</option>

                            @foreach($waterSources as $source)
                                <option value="{{ $source->id }}"
                                    {{ old('water_source_id') == $source->id ? 'selected' : '' }}>
                                    {{ $source->source_name }}
                                    ({{ $source->location }})
                                </option>
                            @endforeach

                        </select>

                        @error('water_source_id')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="preferredDate">
                            Preferred Access Date
                            <span style="color:#c0392b;">*</span>
                        </label>

                        <div style="position:relative;">
                            <input type="text"
                                   id="preferredDate"
                                   name="preferred_date"
                                   value="{{ old('preferred_date') }}"
                                   placeholder="Select date..."
                                   required
                                   style="width:100%; padding-right:35px;">

                            <i class="fa-solid fa-calendar-days"
                               style="position:absolute; right:12px; top:50%;
                               transform:translateY(-50%); color:#78909c;
                               pointer-events:none;"></i>
                        </div>

                        @error('preferred_date')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="purpose">
                            Purpose of Access / Details
                            <span style="color:#c0392b;">*</span>
                        </label>

                        <textarea id="purpose"
                                  name="purpose"
                                  rows="4"
                                  required
                                  placeholder="State your purpose...">{{ old('purpose') }}</textarea>

                        @error('purpose')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="estimatedVolume">
                            Estimated Volume / Needs (Optional)
                        </label>

                        <input type="text"
                               id="estimatedVolume"
                               name="estimated_volume"
                               value="{{ old('estimated_volume') }}"
                               placeholder="e.g., 200 Liters">

                        @error('estimated_volume')
                            <small style="color:red;">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit-request">
                        <i class="fa-solid fa-paper-plane"></i>
                        Submit Formal Request
                    </button>

                </form>
            </div>

            <!-- FOOTER -->
            <footer class="dashboard-footer">
                <span>Powered by Water Seeker Community Portal</span>
                <span>Water Seeker</span>
            </footer>

        </div>
    </div>
</div>

<!-- SUCCESS MODAL -->
@if(session('success'))
    <div id="successModal"
         style="position:fixed; inset:0; background:rgba(0,0,0,0.55);
         display:flex; align-items:center; justify-content:center;
         z-index:9999;">

        <div style="background:white; padding:30px; border-radius:12px;
             width:90%; max-width:400px; text-align:center;">

            <div style="font-size:50px; color:#28a745; margin-bottom:10px;">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h2 style="color:#155724; margin-bottom:10px;">
                Request Submitted!
            </h2>

            <p style="color:#555;">
                {{ session('success') }}
            </p>

            @if(session('request_code'))
                <p style="margin-top:12px; font-weight:bold;">
                    Request Code: {{ session('request_code') }}
                </p>
            @endif

            <a href="{{ route('user.my-requests') }}"
               style="background:#0d6a70; color:white; border:none;
               padding:12px 25px; border-radius:7px;
               cursor:pointer; margin-top:15px; display:inline-block;
               text-decoration:none;">

                View My Requests
            </a>
        </div>
    </div>
@endif

<!-- FLATPICKR -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Date Picker
    if (typeof flatpickr !== 'undefined') {
        flatpickr("#preferredDate", {
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "F j, Y",
            allowInput: true,
            minDate: "today"
        });
    }

    // Search
    const searchInput = document.getElementById('searchInput');

    if (searchInput) {
        searchInput.addEventListener('keyup', function (e) {
            const term = e.target.value.toLowerCase().trim();

            document.querySelectorAll('.card').forEach(item => {
                const text = item.innerText.toLowerCase();

                item.style.display =
                    text.includes(term) || term === '' ? '' : 'none';
            });
        });
    }

    // Notification Dropdown
    const notificationBtn = document.getElementById('notificationBtn');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notifBadge = document.getElementById('notifBadge');

    if (notificationBtn && notificationDropdown) {
        notificationBtn.addEventListener('click', function (e) {
            e.stopPropagation();

            const isHidden = notificationDropdown.style.display === 'none';

            notificationDropdown.style.display = isHidden ? 'block' : 'none';

            if (notifBadge && isHidden) {
                notifBadge.style.display = 'none';
            }
        });
    }

    // Profile Dropdown
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileBtn && profileDropdown) {
        profileBtn.addEventListener('click', function (e) {
            e.stopPropagation();

            profileDropdown.style.display =
                profileDropdown.style.display === 'none' ? 'block' : 'none';
        });
    }

    // Close Dropdowns
    document.addEventListener('click', function (e) {
        if (notificationDropdown &&
            !notificationDropdown.contains(e.target) &&
            e.target !== notificationBtn) {
            notificationDropdown.style.display = 'none';
        }

        if (profileDropdown &&
            !profileDropdown.contains(e.target) &&
            !profileBtn.contains(e.target)) {
            profileDropdown.style.display = 'none';
        }
    });

});
</script>

</body>
</html>