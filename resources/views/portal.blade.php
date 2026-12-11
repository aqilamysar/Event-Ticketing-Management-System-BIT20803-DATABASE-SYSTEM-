<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BIT20803 Group 7 - Event Ticketing Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans">

    <nav class="bg-indigo-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h1 class="text-xl font-bold tracking-wide">SmartEvent Ticketing Portal</h1>
                <p class="text-xs text-indigo-200">BIT20803 Database System (Group 7) — Integrated Full-Stack Portal</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="switchTab('attendee')" id="btn-attendee" class="tab-btn bg-indigo-600 px-3 py-1.5 rounded text-sm font-medium">1. Attendee Checkout</button>
                <button type="button" onclick="switchTab('organizer')" id="btn-organizer" class="tab-btn bg-indigo-800 hover:bg-indigo-700 px-3 py-1.5 rounded text-sm font-medium">2. Organizer Event</button>
                <button type="button" onclick="switchTab('gate')" id="btn-gate" class="tab-btn bg-indigo-800 hover:bg-indigo-700 px-3 py-1.5 rounded text-sm font-medium">3. Gate Staff QR</button>
                <button type="button" onclick="switchTab('admin')" id="btn-admin" class="tab-btn bg-indigo-800 hover:bg-indigo-700 px-3 py-1.5 rounded text-sm font-medium">4. Admin Approval</button>
                <button type="button" onclick="switchTab('reports')" id="btn-reports" class="tab-btn bg-indigo-800 hover:bg-indigo-700 px-3 py-1.5 rounded text-sm font-medium">5. Live Reports</button>
                <button type="button" onclick="location.reload()" class="bg-emerald-600 hover:bg-emerald-500 px-3 py-1.5 rounded text-xs font-semibold ml-1" title="Sync latest database state">Sync DB &#8635;</button>
            </div>
        </div>
    </nav>
    <!-- ACTIVE USER SESSION BAR (LINKED TO USER TABLE) -->
    <div class="bg-indigo-950 text-indigo-100 border-b border-indigo-800">
        <div class="max-w-7xl mx-auto px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 px-2 py-0.5 rounded font-semibold">USER Table Session</span>
                <span id="active-user-display">Active Account: <strong class="text-white">#2 — Demo Attendee</strong> (Synced to Checkout &amp; Gate IDs)</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select onchange="quickSwitchUser(this)" class="bg-indigo-900 border border-indigo-700 text-white rounded px-2 py-1 text-xs">
                    <option value="">-- Quick Switch DB User --</option>
                    @foreach($users ?? [] as $u)
                    <option value="{{ $u->user_id }}" data-name="{{ $u->full_name }}" data-email="{{ $u->email }}" data-role="{{ $u->role ?? 'Verified' }}">#{{ $u->user_id }} — {{ $u->full_name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
                <button type="button" onclick="openAuthModal('login')" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-3 py-1 rounded">Login</button>
                <button type="button" onclick="openAuthModal('register')" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-3 py-1 rounded">Register Account</button>
            </div>
        </div>
    </div>

    <!-- LOGIN & REGISTER MODAL -->
    <div id="auth-modal" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl border max-w-md w-full p-6 relative">
            <button type="button" onclick="closeAuthModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 font-bold text-lg">&times;</button>

            <div class="flex gap-2 mb-4 border-b pb-3">
                <button type="button" id="auth-tab-login" onclick="openAuthModal('login')" class="px-3 py-1.5 rounded text-xs font-bold bg-indigo-600 text-white">User Login</button>
                <button type="button" id="auth-tab-register" onclick="openAuthModal('register')" class="px-3 py-1.5 rounded text-xs font-bold bg-slate-100 text-slate-700">Register New User</button>
            </div>

            <!-- Login Form -->
            <form id="form-user-login" onsubmit="submitUserLogin(event)" class="space-y-3 text-sm">
                <div>
                    <label class="block font-medium mb-1">Registered Email</label>
                    <input type="email" id="login_email" placeholder="e.g. attendee@uthm.edu.my" required class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium mb-1">Password</label>
                    <input type="password" id="login_password" placeholder="Enter password" required class="w-full border rounded p-2">
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg">Sign In &amp; Bind User ID</button>
            </form>

            <!-- Register Form -->
            <form id="form-user-register" onsubmit="submitUserRegister(event)" class="hidden space-y-3 text-sm">
                <div>
                    <label class="block font-medium mb-1">Full Name</label>
                    <input type="text" id="reg_name" placeholder="e.g. Ahmad Daniel bin Razak" required class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium mb-1">Email Address</label>
                    <input type="email" id="reg_email" placeholder="e.g. daniel@student.uthm.edu.my" required class="w-full border rounded p-2">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium mb-1">Phone Number</label>
                        <input type="text" id="reg_phone" placeholder="011-23456789" required class="w-full border rounded p-2">
                    </div>
                   <div>
                        <label class="block font-medium mb-1">User Role</label>
                        <select id="reg_role" class="w-full border rounded p-2">
                            <option value="Attendee">Attendee</option>
                            <option value="Organizer">Organizer</option>
                            <option value="Gate Staff">Gate Staff</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-medium mb-1">Password</label>
                    <input type="password" id="reg_password" placeholder="Create password" required class="w-full border rounded p-2">
                </div>
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 rounded-lg">Create User in Database</button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-6">

        <div id="response-box" class="hidden mb-6">
            <div id="response-title"></div>
            <div id="response-body"></div>
        </div>

        <!-- MODULE 1: ATTENDEE CATALOG & ATOMIC CHECKOUT -->
        <div id="tab-attendee" class="tab-content grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-indigo-900">Published Events & Live Ticket Quotas</h2>
                    <span class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-full font-medium">BR-04 Filtered: Published Only</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 border-b text-slate-600">
                                <th class="p-2.5">Event Title</th>
                                <th class="p-2.5">Tier</th>
                                <th class="p-2.5">Price (RM)</th>
                                <th class="p-2.5">Available Quota</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets ?? [] as $t)
                            <tr class="border-b hover:bg-slate-50">
                                <td class="p-2.5 font-medium">{{ $t->event_title ?? 'Event' }}</td>
                                <td class="p-2.5"><span class="bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded text-xs">{{ $t->tier_name ?? 'Standard' }}</span></td>
                                <td class="p-2.5">{{ number_format($t->price ?? 0, 2) }}</td>
                                <td class="p-2.5 font-bold {{ ($t->available_quota ?? 0) > 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ $t->available_quota ?? 0 }} / {{ $t->total_quota ?? 0 }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="p-4 text-center text-slate-400">No published events with ticket tiers available. Create in Tab 2 and approve in Tab 4.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h3 class="text-md font-bold text-slate-700 mt-6 mb-2">Recent Issued QR Tokens (Live from BOOKING_DETAIL)</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 border-b">
                                <th class="p-2">Detail ID</th>
                                <th class="p-2">Tier</th>
                                <th class="p-2">Seat ID</th>
                                <th class="p-2">QR Code Token</th>
                                <th class="p-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBookings ?? [] as $b)
                            <tr class="border-b">
                                <td class="p-2">#{{ $b->booking_detail_id ?? '-' }}</td>
                                <td class="p-2">{{ $b->tier_name ?? 'Ticket' }}</td>
                                <td class="p-2">{{ $b->seat_id ?? 'General' }}</td>
                                <td class="p-2 font-mono text-indigo-700 select-all">{{ $b->qr_code_token ?? '-' }}</td>
                                <td class="p-2">
                                    @php $tStatus = $b->ticket_status ?? 'Valid'; @endphp
                                    <span class="px-2 py-0.5 rounded text-white {{ $tStatus === 'Valid' ? 'bg-emerald-600' : 'bg-amber-600' }}">{{ $tStatus }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="p-3 text-center text-slate-400">No tickets issued yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Checkout Form -->
            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <h2 class="text-lg font-bold text-indigo-900 mb-4">Atomic Ticket Checkout</h2>
                <form onsubmit="submitCheckout(event)" class="space-y-3 text-sm">
                    <div>
                        <label class="block font-medium mb-1">Attendee User ID</label>
                        <input type="number" id="co_user_id" value="2" required class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Select Ticket Tier</label>
                        <select id="co_ticket_type_id" class="w-full border rounded p-2">
                            @foreach($tickets ?? [] as $t)
                            <option value="{{ $t->ticket_type_id }}">{{ $t->event_title ?? 'Event' }} - {{ $t->tier_name ?? 'Tier' }} (RM {{ number_format($t->price ?? 0, 2) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Quantity</label>
                        <input type="number" id="co_quantity" value="1" min="1" max="5" required class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Assign Seat ID (Optional, comma-separated)</label>
                        <input type="text" id="co_seat_ids" placeholder="e.g. 1 (Leave blank if general)" class="w-full border rounded p-2">
                        <p class="text-xs text-slate-500 mt-1">Available Seat IDs: @foreach($seats ?? [] as $s) [{{ $s->seat_id }}: {{ $s->seat_label ?? $s->seat_number ?? 'Seat' }}] @endforeach</p>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Promo Code (Optional)</label>
                        <input type="text" id="co_promo" placeholder="e.g. EARLYBIRD20" class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Payment Method</label>
                        <select id="co_payment" class="w-full border rounded p-2">
                            <option value="FPX Online Banking">FPX Online Banking</option>
                            <option value="Credit/Debit Card">Credit/Debit Card</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg mt-2">Confirm & Pay (Atomic Transaction)</button>
                </form>
            </div>
        </div>

        <!-- MODULE 2: ORGANIZER CREATE EVENT & LIVE APPROVAL TRACKER -->
        <div id="tab-organizer" class="tab-content hidden space-y-6 max-w-4xl mx-auto">
            @php
                $pendingCount = collect($events ?? [])->where('event_status', 'Pending')->count();
                $publishedCount = collect($events ?? [])->where('event_status', 'Published')->count();
            @endphp

            <!-- Organizer Live Status Notification Banner -->
            @if($pendingCount > 0)
            <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-xl shadow-sm flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-amber-500 text-white flex items-center justify-center font-bold text-sm shrink-0">!</span>
                    <div>
                        <p class="text-sm font-bold text-amber-900">Admin Governance Notice (BR-04): {{ $pendingCount }} Event(s) Awaiting Approval</p>
                        <p class="text-xs text-amber-800">Submitted events remain hidden from Attendee Checkout until an Admin approves and publishes them in Tab 4.</p>
                    </div>
                </div>
                <button type="button" onclick="switchTab('admin')" class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shrink-0">Go to Admin Approval &rarr;</button>
            </div>
            @else
            <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-xl shadow-sm flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shrink-0">&#10003;</span>
                <div>
                    <p class="text-sm font-bold text-emerald-900">All Organizer Events Reviewed ({{ $publishedCount }} Published)</p>
                    <p class="text-xs text-emerald-800">Your approved events are live and available for ticket booking in Tab 1.</p>
                </div>
            </div>
            @endif

            <!-- Create New Event Form -->
            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <h2 class="text-lg font-bold text-indigo-900 mb-4">Organizer Portal — Create New Event (BR-02, BR-03 & BR-04)</h2>
                <form onsubmit="submitEvent(event)" class="space-y-3 text-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium mb-1">Organizer Name</label>
                            <input type="text" id="ev_org_name" list="org-suggestions" placeholder="Type organizer name (e.g. UTHM Robotics Club)" required class="w-full border rounded p-2">
                            <datalist id="org-suggestions">
                                @foreach($organizers ?? [] as $o)
                                <option value="{{ $o->org_name ?? '' }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="block font-medium mb-1">Venue Name</label>
                            <input type="text" id="ev_venue_name" list="venue-suggestions" placeholder="Type venue name (e.g. Dewan Tunku Mahkota Ismail)" required class="w-full border rounded p-2">
                            <datalist id="venue-suggestions">
                                @foreach($venues ?? [] as $v)
                                <option value="{{ $v->venue_name ?? '' }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Event Title</label>
                        <input type="text" id="ev_title" placeholder="e.g. UTHM AI & Cloud Hackathon 2026" required class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Description</label>
                        <textarea id="ev_desc" rows="2" required class="w-full border rounded p-2">Annual university software engineering and database innovation showcase.</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium mb-1">Category</label>
                            <select id="ev_cat" class="w-full border rounded p-2">
                                <option value="Conference">Conference</option>
                                <option value="Workshop">Workshop</option>
                                <option value="Concert">Concert</option>
                                <option value="Sports">Sports</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium mb-1">Event Date</label>
                            <input type="date" id="ev_date" value="2026-12-28" required class="w-full border rounded p-2">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium mb-1">Start Time</label>
                            <input type="time" id="ev_start" value="09:00" required class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block font-medium mb-1">End Time</label>
                            <input type="time" id="ev_end" value="17:00" required class="w-full border rounded p-2">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                        <div>
                            <label class="block font-medium mb-1">Ticket Tier Name</label>
                            <input type="text" id="ev_tier" value="General Entry" required class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block font-medium mb-1">Ticket Price (RM)</label>
                            <input type="number" id="ev_price" value="15.00" step="0.01" min="0" required class="w-full border rounded p-2">
                        </div>
                        <div>
                            <label class="block font-medium mb-1">Total Ticket Quota</label>
                            <input type="number" id="ev_quota" value="50" min="1" required class="w-full border rounded p-2">
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg">Submit Event & Ticket Tier for Approval</button>
                </form>
            </div>

            <!-- Live Submitted Events & Admin Approval Tracker -->
            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-indigo-900">Submitted Events — Live Admin Approval Status</h3>
                        <p class="text-xs text-slate-500">Real-time view synced with EVENT.event_status governed by Admin (BR-04).</p>
                    </div>
                    <button type="button" onclick="location.reload()" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-3 py-1.5 rounded border">Refresh Status &#8635;</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 border-b text-slate-600">
                                <th class="p-2.5">ID</th>
                                <th class="p-2.5">Event Title</th>
                                <th class="p-2.5">Organizer</th>
                                <th class="p-2.5">Event Date</th>
                                <th class="p-2.5">Admin Approval Status</th>
                                <th class="p-2.5">Visibility & Next Step</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($events ?? [] as $e)
                            @php $orgEvStatus = $e->event_status ?? 'Pending'; @endphp
                            <tr class="border-b hover:bg-slate-50">
                                <td class="p-2.5">#{{ $e->event_id }}</td>
                                <td class="p-2.5 font-medium">{{ $e->title ?? 'Event' }}</td>
                                <td class="p-2.5">{{ $e->org_name ?? 'Organizer' }}</td>
                                <td class="p-2.5">{{ $e->event_date ?? '-' }}</td>
                                <td class="p-2.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $orgEvStatus === 'Published' ? 'bg-emerald-100 text-emerald-800' : ($orgEvStatus === 'Pending' ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-700') }}">
                                        {{ $orgEvStatus }}
                                    </span>
                                </td>
                                <td class="p-2.5 text-xs">
                                    @if($orgEvStatus === 'Published')
                                        <span class="text-emerald-700 font-medium">&#10003; Approved by Admin — Live in Attendee Checkout</span>
                                    @elseif($orgEvStatus === 'Pending')
                                        <span class="text-amber-700 font-medium">&#9203; Waiting for Admin Review (Hidden from Public)</span>
                                    @else
                                        <span class="text-slate-500">Archived by Admin — Ticket Sales Closed</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="p-4 text-center text-slate-400">No events submitted yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODULE 3: GATE STAFF QR CHECK-IN -->
        <div id="tab-gate" class="tab-content hidden bg-white p-6 rounded-xl shadow-sm border max-w-xl mx-auto">
            <h2 class="text-lg font-bold text-indigo-900 mb-2">Gate Staff — Single-Use QR Scanner & Audit Log (BR-09)</h2>
            <p class="text-xs text-slate-500 mb-4">Select an issued QR token below or paste from an Attendee E-Ticket. Scanning twice triggers a Duplicate rejection in CHECK_IN_LOG.</p>
            <form onsubmit="submitCheckIn(event)" class="space-y-3 text-sm">
                <div>
                    <label class="block font-medium mb-1">Select Issued QR Ticket Token (or Paste Below)</label>
                    <select onchange="document.getElementById('qr_token').value = this.value" class="w-full border rounded p-2 text-xs font-mono mb-2 bg-slate-50">
                        <option value="">-- Choose an active ticket token from database --</option>
                        @foreach($recentBookings ?? [] as $b)
                        <option value="{{ $b->qr_code_token ?? '' }}">#{{ $b->booking_detail_id ?? '' }} — {{ $b->qr_code_token ?? '' }} ({{ $b->ticket_status ?? 'Valid' }})</option>
                        @endforeach
                    </select>
                    <input type="text" id="qr_token" placeholder="TKT-XXXXXXXXXXXXXXXX" required class="w-full border rounded p-2 font-mono">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium mb-1">Gate Staff User ID</label>
                        <input type="number" id="qr_staff_id" value="3" required class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Gate Checkpoint</label>
                        <input type="text" id="qr_gate" value="Main Entrance Gate A" required class="w-full border rounded p-2">
                    </div>
                </div>
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-lg">Verify & Admit Attendee</button>
            </form>
        </div>

        <!-- MODULE 4: ADMIN APPROVAL & GOVERNANCE -->
        <div id="tab-admin" class="tab-content hidden bg-white p-6 rounded-xl shadow-sm border">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-indigo-900">Admin Governance — Event Status Control (BR-04)</h2>
                <button type="button" onclick="location.reload()" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-3 py-1.5 rounded border">Refresh Table &#8635;</button>
            </div>
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-b">
                        <th class="p-2.5">ID</th>
                        <th class="p-2.5">Event Title</th>
                        <th class="p-2.5">Organizer</th>
                        <th class="p-2.5">Date</th>
                        <th class="p-2.5">Current Status</th>
                        <th class="p-2.5">Admin Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events ?? [] as $e)
                    <tr class="border-b">
                        <td class="p-2.5">#{{ $e->event_id }}</td>
                        <td class="p-2.5 font-medium">{{ $e->title ?? 'Event' }}</td>
                        <td class="p-2.5">{{ $e->org_name ?? 'Organizer' }}</td>
                        <td class="p-2.5">{{ $e->event_date ?? '-' }}</td>
                        <td class="p-2.5">
                            @php $eStatus = $e->event_status ?? 'Pending'; @endphp
                            <span id="status-badge-{{ $e->event_id }}" class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $eStatus === 'Published' ? 'bg-emerald-100 text-emerald-800' : ($eStatus === 'Pending' ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-700') }}">{{ $eStatus }}</span>
                        </td>
                        <td class="p-2.5 space-x-1">
                            <button type="button" onclick="updateEventStatus({{ $e->event_id }}, 'Published')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1 rounded text-xs font-medium">Approve (Publish)</button>
                            <button type="button" onclick="updateEventStatus({{ $e->event_id }}, 'Archived')" class="bg-slate-600 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-medium">Archive</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- MODULE 5: LIVE REPORTS -->
        <div id="tab-reports" class="tab-content hidden bg-white p-6 rounded-xl shadow-sm border max-w-3xl mx-auto">
            <h2 class="text-lg font-bold text-indigo-900 mb-4">Organizer & Admin Real-Time Event Analytics</h2>
            <div class="flex gap-3 mb-5">
                <select id="rep_event_id" class="border rounded-lg p-2.5 text-sm flex-1 bg-slate-50">
                    @foreach($events ?? [] as $e)
                    <option value="{{ $e->event_id }}">#{{ $e->event_id }} — {{ $e->title ?? 'Event' }}</option>
                    @endforeach
                </select>
                <button type="button" onclick="loadReport()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold">Generate Report</button>
            </div>
            <div id="report-output" class="bg-slate-50 border border-slate-200 rounded-xl p-6 text-sm text-slate-600 text-center">
                Select an event above and click <strong>Generate Report</strong> to view live ticket sales, revenue, and attendance analytics.
            </div>
        </div>

    </div>

    <script>
        var csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function translateBackendMessage(msg) {
            if (!msg) return 'Please verify your input details and try again.';
            var lower = msg.toLowerCase();
            if (lower.indexOf('diimbas') !== -1 || lower.indexOf('duplicate') !== -1) {
                return 'BR-09 Violation: Duplicate Scan Alert — This QR ticket has already been scanned and admitted.';
            }
            if (lower.indexOf('kerusi') !== -1 || lower.indexOf('seat') !== -1) {
                return 'BR-08 Violation: Seat Conflict — The selected seat is already reserved or invalid for this venue.';
            }
            if (lower.indexOf('promo') !== -1) {
                return 'BR-07 Violation: Invalid Promo Code — The code entered is expired, invalid, or has reached its redemption limit.';
            }
            if (lower.indexOf('kuota') !== -1 || lower.indexOf('quota') !== -1) {
                return 'BR-06 Violation: Insufficient Quota — Not enough tickets remaining for the selected tier.';
            }
            if (lower.indexOf('tidak sah') !== -1 || lower.indexOf('not found') !== -1) {
                return 'Invalid Ticket: The QR code token does not exist in the system.';
            }
            if (lower.indexOf('berjaya') !== -1 || lower.indexOf('admitted') !== -1) {
                return 'Gate Check-In Verified: Attendee admitted and entry logged in CHECK_IN_LOG.';
            }
            return msg;
        }

        function switchTab(tab) {
            document.getElementById('response-box').classList.add('hidden');
            var contents = document.querySelectorAll('.tab-content');
            for (var i = 0; i < contents.length; i++) {
                contents[i].classList.add('hidden');
            }
            document.getElementById('tab-' + tab).classList.remove('hidden');

            var btns = document.querySelectorAll('.tab-btn');
            for (var j = 0; j < btns.length; j++) {
                btns[j].classList.remove('bg-indigo-600');
                btns[j].classList.add('bg-indigo-800');
            }
            var activeBtn = document.getElementById('btn-' + tab);
            activeBtn.classList.remove('bg-indigo-800');
            activeBtn.classList.add('bg-indigo-600');
        }

        function jumpToGate(token) {
            document.getElementById('qr_token').value = token;
            switchTab('gate');
        }

        function showResponse(ok, title, data) {
            var box = document.getElementById('response-box');
            box.className = 'mb-6';
            var bodyEl = document.getElementById('response-body');
            document.getElementById('response-title').textContent = '';

            if (ok && data && data.data && data.data.qr_tokens) {
                var eventSelect = document.getElementById('co_ticket_type_id');
                var selectedText = eventSelect.options[eventSelect.selectedIndex].text.split(' (RM')[0];
                var qty = document.getElementById('co_quantity').value;
                var seatVal = document.getElementById('co_seat_ids').value.trim() || 'General Admission';
                var payMethod = document.getElementById('co_payment').value;
                var mainToken = data.data.qr_tokens[0];
                var qrImgUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=110x110&data=' + encodeURIComponent(mainToken);

                bodyEl.innerHTML =
                    '<div class="max-w-2xl mx-auto bg-white border-2 border-emerald-500 rounded-xl p-4 shadow-sm">' +
                        '<div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">' +
                            '<div class="flex items-center gap-2.5">' +
                                '<div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-base">&#10003;</div>' +
                                '<div>' +
                                    '<h3 class="text-sm font-bold text-slate-900">Booking #' + data.data.booking_id + ' &mdash; ' + selectedText + '</h3>' +
                                    '<p class="text-xs text-slate-500">Official Digital E-Ticket Receipt</p>' +
                                '</div>' +
                            '</div>' +
                            '<span class="bg-emerald-600 text-white text-xs font-bold px-2.5 py-0.5 rounded-full">&#10003; CONFIRMED</span>' +
                        '</div>' +
                        '<div class="flex flex-col sm:flex-row items-center gap-4 py-3">' +
                            '<img src="' + qrImgUrl + '" alt="Ticket QR Code" class="w-24 h-24 border rounded-lg p-1 bg-white shrink-0">' +
                            '<div class="grid grid-cols-2 gap-3 flex-1 text-xs w-full">' +
                                '<div><p class="text-slate-400">Booking Ref</p><p class="text-sm font-bold text-slate-800">#' + data.data.booking_id + '</p></div>' +
                                '<div><p class="text-slate-400">Quantity &amp; Seat</p><p class="text-sm font-bold text-slate-800">' + qty + ' (' + seatVal + ')</p></div>' +
                                '<div><p class="text-slate-400">Payment</p><p class="text-sm font-bold text-slate-800">' + payMethod + '</p></div>' +
                                '<div><p class="text-slate-400">Gate QR Token</p><p class="text-xs font-mono font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded select-all inline-block">' + data.data.qr_tokens.join(', ') + '</p></div>' +
                            '</div>' +
                        '</div>' +
                        '<div class="pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">' +
                            '<span class="text-slate-500">Present this QR code at the venue entrance gate for verification.</span>' +
                            '<div class="flex gap-2">' +
                                '<button type="button" onclick="jumpToGate(\'' + mainToken + '\')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-2.5 py-1 rounded">Test Gate Scan &rarr;</button>' +
                                '<button type="button" onclick="location.reload()" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold px-2.5 py-1 rounded border border-emerald-200">Sync Quota &#8635;</button>' +
                            '</div>' +
                        '</div>' +
                    '</div>';
            } else if (ok) {
                var successMsg = (data && data.message) ? translateBackendMessage(data.message) : 'Record successfully updated in database.';
                bodyEl.innerHTML =
                    '<div class="max-w-2xl mx-auto bg-white border-2 border-emerald-500 rounded-xl p-3.5 shadow-sm flex items-center justify-between gap-3">' +
                        '<div class="flex items-center gap-2.5">' +
                            '<span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-sm shrink-0">&#10003;</span>' +
                            '<div>' +
                                '<p class="font-bold text-slate-800 text-sm">' + title + '</p>' +
                                '<p class="text-xs text-slate-600">' + successMsg + '</p>' +
                            '</div>' +
                        '</div>' +
                        '<button type="button" onclick="location.reload()" class="bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-xs font-semibold px-3 py-1 rounded-full shrink-0">Sync DB &#8635;</button>' +
                    '</div>';
            } else {
                var errMsg = (data && data.message) ? translateBackendMessage(data.message) : 'Please check your input details and try again.';
                bodyEl.innerHTML =
                    '<div class="max-w-2xl mx-auto bg-white border-2 border-red-400 rounded-xl p-3.5 shadow-sm flex items-center justify-between gap-3">' +
                        '<div class="flex items-center gap-2.5">' +
                            '<span class="w-7 h-7 rounded-lg bg-red-600 text-white flex items-center justify-center font-bold text-sm shrink-0">!</span>' +
                            '<div>' +
                                '<p class="font-bold text-red-800 text-sm">' + title + '</p>' +
                                '<p class="text-xs text-slate-600">' + errMsg + '</p>' +
                            '</div>' +
                        '</div>' +
                        '<span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded-full shrink-0">Declined</span>' +
                    '</div>';
            }
        }

        async function submitCheckout(e) {
            e.preventDefault();
            var seatStr = document.getElementById('co_seat_ids').value.trim();
            var seatIds = seatStr ? seatStr.split(',').map(function(s) { return parseInt(s.trim(), 10); }) : [];
            var payload = {
                user_id: parseInt(document.getElementById('co_user_id').value, 10),
                ticket_type_id: parseInt(document.getElementById('co_ticket_type_id').value, 10),
                quantity: parseInt(document.getElementById('co_quantity').value, 10),
                seat_ids: seatIds,
                promo_code: document.getElementById('co_promo').value.trim() || null,
                payment_method: document.getElementById('co_payment').value
            };
            var res = await fetch('/checkout', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(payload)
            });
            var data = await res.json();
            showResponse(res.ok, res.ok ? 'Checkout Confirmed' : 'Transaction Rejected by Business Rule', data);
        }

        async function submitEvent(e) {
            e.preventDefault();
            var payload = {
                organizer_name: document.getElementById('ev_org_name').value.trim(),
                venue_name: document.getElementById('ev_venue_name').value.trim(),
                title: document.getElementById('ev_title').value,
                description: document.getElementById('ev_desc').value,
                category: document.getElementById('ev_cat').value,
                event_date: document.getElementById('ev_date').value,
                start_time: document.getElementById('ev_start').value,
                end_time: document.getElementById('ev_end').value,
                tier_name: document.getElementById('ev_tier').value,
                price: parseFloat(document.getElementById('ev_price').value),
                total_quota: parseInt(document.getElementById('ev_quota').value, 10)
            };
            var res = await fetch('/organizer/events', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(payload)
            });
            var data = await res.json();
            showResponse(res.ok, res.ok ? 'Event & Ticket Tier Created' : 'Event Creation Rejected', data);
        }

        async function submitCheckIn(e) {
            e.preventDefault();
            var payload = {
                qr_code_token: document.getElementById('qr_token').value.trim(),
                scanned_by_user_id: parseInt(document.getElementById('qr_staff_id').value, 10),
                gate_name: document.getElementById('qr_gate').value
            };
            var res = await fetch('/gate/check-in', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(payload)
            });
            var data = await res.json();
            showResponse(res.ok, res.ok ? 'Attendee Admitted at Gate' : 'Gate Check-In Rejected (BR-09)', data);
        }

        async function updateEventStatus(id, status) {
            var res = await fetch('/events/' + id + '/status', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ event_status: status })
            });
            var data = await res.json();
            if (res.ok) {
                var badge = document.getElementById('status-badge-' + id);
                if (badge) {
                    badge.textContent = status;
                    badge.className = 'px-2.5 py-0.5 rounded-full text-xs font-bold ' + (status === 'Published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700');
                }
            }
            showResponse(res.ok, 'Event #' + id + ' Status Updated to ' + status, data);
        }

        async function loadReport() {
            var id = document.getElementById('rep_event_id').value;
            var res = await fetch('/reports/events/' + id, { headers: { 'Accept': 'application/json' } });
            var data = await res.json();
            var out = document.getElementById('report-output');
            out.className = 'text-left space-y-4';

            var ticketsSold = (data.sales && data.sales.tickets_sold) ? data.sales.tickets_sold : 0;
            var grossRev = (data.sales && data.sales.gross_revenue) ? data.sales.gross_revenue : '0.00';
            var checkedIn = (data.attendance && data.attendance.checked_in_count) ? data.attendance.checked_in_count : 0;
            var tiers = data.tiers || [];

            var rowsHtml = '';
            for (var i = 0; i < tiers.length; i++) {
                var t = tiers[i];
                var sold = (t.total_quota || 0) - (t.available_quota || 0);
                rowsHtml +=
                    '<tr class="border-b last:border-0 hover:bg-slate-50">' +
                        '<td class="p-3 font-medium text-slate-800">' + t.tier_name + '</td>' +
                        '<td class="p-3 text-slate-600">RM ' + parseFloat(t.price).toFixed(2) + '</td>' +
                        '<td class="p-3 font-semibold text-indigo-700">' + sold + ' / ' + t.total_quota + ' sold</td>' +
                        '<td class="p-3 font-bold text-emerald-600">' + t.available_quota + ' remaining</td>' +
                    '</tr>';
            }

            if (!rowsHtml) {
                rowsHtml = '<tr><td colspan="4" class="p-3 text-center text-slate-400">No ticket tiers configured for this event.</td></tr>';
            }

            out.innerHTML =
                '<div class="grid grid-cols-1 sm:grid-cols-3 gap-3">' +
                    '<div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4">' +
                        '<p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Total Tickets Sold</p>' +
                        '<p class="text-2xl font-bold text-indigo-950 mt-1">' + ticketsSold + ' <span class="text-xs font-normal text-slate-500">tickets</span></p>' +
                    '</div>' +
                    '<div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">' +
                        '<p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Gross Revenue</p>' +
                        '<p class="text-2xl font-bold text-emerald-950 mt-1">RM ' + parseFloat(grossRev).toFixed(2) + '</p>' +
                    '</div>' +
                    '<div class="bg-amber-50 border border-amber-200 rounded-xl p-4">' +
                        '<p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Checked-In Attendance</p>' +
                        '<p class="text-2xl font-bold text-amber-950 mt-1">' + checkedIn + ' <span class="text-xs font-normal text-slate-500">admitted</span></p>' +
                    '</div>' +
                '</div>' +
                '<div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">' +
                    '<div class="bg-slate-100 px-3.5 py-2.5 text-xs font-bold text-slate-700 border-b">Ticket Tier Sales &amp; Quota Breakdown</div>' +
                    '<table class="w-full text-xs text-left border-collapse">' +
                        '<thead><tr class="border-b bg-slate-50 text-slate-500"><th class="p-3">Tier Name</th><th class="p-3">Unit Price</th><th class="p-3">Sold / Total Quota</th><th class="p-3">Availability</th></tr></thead>' +
                        '<tbody>' + rowsHtml + '</tbody>' +
                    '</table>' +
                '</div>';
        }
        function openAuthModal(mode) {
            document.getElementById('auth-modal').classList.remove('hidden');
            var isLogin = (mode === 'login');
            document.getElementById('form-user-login').classList.toggle('hidden', !isLogin);
            document.getElementById('form-user-register').classList.toggle('hidden', isLogin);
            document.getElementById('auth-tab-login').className = isLogin
                ? 'px-3 py-1.5 rounded text-xs font-bold bg-indigo-600 text-white'
                : 'px-3 py-1.5 rounded text-xs font-bold bg-slate-100 text-slate-700';
            document.getElementById('auth-tab-register').className = !isLogin
                ? 'px-3 py-1.5 rounded text-xs font-bold bg-emerald-600 text-white'
                : 'px-3 py-1.5 rounded text-xs font-bold bg-slate-100 text-slate-700';
        }

        function closeAuthModal() {
            document.getElementById('auth-modal').classList.add('hidden');
        }

        function applyActiveUser(user) {
            document.getElementById('active-user-display').innerHTML =
                'Active Account: <strong class="text-white">#' + user.user_id + ' — ' + user.full_name + '</strong> (' + user.email + ' | ' + user.role + ')';
            var coInput = document.getElementById('co_user_id');
            var qrInput = document.getElementById('qr_staff_id');
            if (coInput) coInput.value = user.user_id;
            if (qrInput) qrInput.value = user.user_id;
        }

        function quickSwitchUser(sel) {
            var opt = sel.options[sel.selectedIndex];
            if (!opt || !opt.value) return;
            applyActiveUser({
                user_id: opt.value,
                full_name: opt.getAttribute('data-name'),
                email: opt.getAttribute('data-email'),
                role: opt.getAttribute('data-role')
            });
        }

        async function submitUserLogin(e) {
            e.preventDefault();
            var res = await fetch('/users/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({
                    email: document.getElementById('login_email').value.trim(),
                    password: document.getElementById('login_password').value
                })
            });
            var data = await res.json();
            if (res.ok && data.user) {
                applyActiveUser(data.user);
                closeAuthModal();
            }
            showResponse(res.ok, res.ok ? 'User Authenticated' : 'Login Failed', data);
        }

        async function submitUserRegister(e) {
            e.preventDefault();
            var res = await fetch('/users/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({
                    full_name: document.getElementById('reg_name').value.trim(),
                    email: document.getElementById('reg_email').value.trim(),
                    phone_no: document.getElementById('reg_phone').value.trim(),
                    role: document.getElementById('reg_role').value,
                    password: document.getElementById('reg_password').value
                })
            });
            var data = await res.json();
            if (res.ok && data.user) {
                applyActiveUser(data.user);
                closeAuthModal();
            }
            showResponse(res.ok, res.ok ? 'New Account Registered in USER Table' : 'Registration Rejected', data);
        }
    </script>
</body>
</html>
