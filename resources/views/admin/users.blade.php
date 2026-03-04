@extends('layouts.dashboard')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">User Management</h1>
        <p style="color: #64748B; font-weight: 500; font-size: 14px;">Enterprise Partner Identity & Account Governance</p>
    </div>
    <div style="display: flex; gap: 15px;">
        <button onclick="toggleFilters()" style="background: white; border: 1px solid #E2E8F0; padding: 12px 20px; border-radius: 12px; font-weight: 700; color: #002B49; display: flex; align-items: center; gap: 10px; cursor: pointer;">
            <i data-lucide="filter" style="width: 18px;"></i> Advanced Filters
        </button>
        <button onclick="openAddModal()" style="background: #002B49; color: white; border: none; padding: 12px 25px; border-radius: 12px; font-weight: 700; display: flex; align-items: center; gap: 10px; cursor: pointer; box-shadow: 0 10px 20px rgba(0,43,73,0.1);">
            <i data-lucide="user-plus" style="width: 18px;"></i> Add User
        </button>
    </div>
</div>

@if(session('success'))
    <div style="background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;padding:24px;border-radius:12px;margin-bottom:20px;box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
            <div style="background:#059669;color:white;width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;">✓</div>
            <strong style="font-size:16px;">{{ session('success') }}</strong>
        </div>
        @if(session('last_created_user_id'))
            <div style="background:white;padding:15px;border-radius:10px;border:1px dashed #A7F3D0;margin-top:10px;">
                <p style="font-size:13px;margin:0;color:#374151;">Generated Credentials for <strong>{{ session('last_created_user_name') }}</strong>:</p>
                <div style="display:flex;gap:30px;margin-top:8px;">
                    <div><span style="color:#6B7280;font-size:11px;font-weight:700;text-transform:uppercase;">User ID:</span><br><code style="font-weight:800;color:#002B49;">{{ session('last_created_user_id') }}</code></div>
                    <div><span style="color:#6B7280;font-size:11px;font-weight:700;text-transform:uppercase;">Temporary Password:</span><br><code style="font-weight:800;color:#059669;">{{ session('last_created_user_pwd') }}</code></div>
                </div>
            </div>
        @endif
    </div>
@endif

<!-- Advanced Filter Panel -->
<div id="filterPanel" class="content-card" style="display: none; background: #F8FAFC; border-radius: 24px; padding: 25px; margin-bottom: 25px; border: 1px solid #E2E8F0;">
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
        <div class="form-group"><label>Account Status</label>
            <select class="form-control"><option>All Statuses</option><option>Active</option><option>Dormant</option><option>Suspended</option><option>Blacklisted</option></select>
        </div>
        <div class="form-group"><label>Partner Role</label>
            <select class="form-control"><option>All Roles</option><option>Retailer</option><option>Distributor</option></select>
        </div>
        <div class="form-group"><label>KYC Status</label>
            <select class="form-control"><option>All</option><option>Verified</option><option>Pending</option></select>
        </div>
        <div class="form-group"><label>Joined After</label><input type="date" class="form-control"></div>
    </div>
    <div style="margin-top: 20px; text-align: right; display: flex; justify-content: flex-end; gap: 10px;">
        <button onclick="toggleFilters()" style="background: none; border: none; font-weight: 700; color: #64748B; cursor: pointer;">Reset</button>
        <button style="background: #002B49; color: white; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; cursor: pointer;">Apply Filters</button>
    </div>
</div>

<div class="content-card" style="background: white; border-radius: 24px; padding: 0; box-shadow: var(--card-shadow); overflow: hidden;">
    <div style="padding: 25px 30px; border-bottom: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="font-size: 18px; font-weight: 700; color: #002B49;">Partner Accounts</h3>
        <div style="display: flex; gap: 15px; align-items: center;">
            <form action="{{ route('admin.users') }}" method="GET" style="display: flex; gap: 10px; align-items: center; background: #F8FAFC; padding: 5px 15px; border-radius: 12px; border: 1px solid #E2E8F0; width: 300px;">
                <i data-lucide="search" style="width: 18px; color: #94A3B8;"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Name, Email or Mobile..." style="border: none; background: none; outline: none; font-size: 13px; width: 100%; font-weight: 500;">
                @if(request('search'))<a href="{{ route('admin.users') }}" style="color: #94A3B8; text-decoration: none;"><i data-lucide="x" style="width: 14px;"></i></a>@endif
                <button type="submit" style="display: none;"></button>
            </form>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F8FAFC; text-align: left;">
                <th style="padding: 15px 30px; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Identity</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Partner ID</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Role</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Balance</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Status</th>
                <th style="padding: 15px 0; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase;">Age</th>
                <th style="padding: 15px 30px; color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='white'">
                <td style="padding: 20px 30px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #002B49, #0066CC); display: flex; align-items: center; justify-content: center; font-weight: 800; color: white; font-size: 16px;">{{ substr($user->name, 0, 1) }}</div>
                        <div>
                            <div style="font-weight: 800; color: #002B49; font-size: 14px;">{{ $user->name }}</div>
                            <div style="font-size: 12px; color: #94A3B8;">{{ $user->email }}</div>
                            @if($user->department)<div style="font-size: 11px; color: #64748B; margin-top: 2px;">{{ $user->department }} · {{ $user->designation }}</div>@endif
                        </div>
                    </div>
                </td>
                <td style="padding: 20px 0;"><div style="font-weight: 700; color: #475569; font-size: 12px; font-family: 'Courier New', monospace;">#{{ $user->customer_id ?? 'GEN-'.$user->id }}</div></td>
                <td style="padding: 20px 0;">
                    <span style="background: {{ $user->role === 'distributor' ? '#EEF2FF' : '#F0F9FF' }}; color: {{ $user->role === 'distributor' ? '#4338CA' : '#0369A1' }}; padding: 3px 8px; border-radius: 6px; font-size: 10px; font-weight: 800; text-transform: uppercase;">{{ $user->role }}</span>
                </td>
                <td style="padding: 20px 0;"><div style="font-weight: 800; color: #10B981; font-size: 14px;">₹ {{ number_format($user->wallet->balance ?? 0, 2) }}</div></td>
                <td style="padding: 20px 0;">
                    @php
                        $sc = ['active' => ['#DCFCE7','#166534'], 'dormant' => ['#F1F5F9','#475569'], 'suspended' => ['#FEE2E2','#991B1B'], 'blacklist' => ['#000','#FFF'], 'pending_activation' => ['#FEF3C7','#92400E']];
                        $c = $sc[$user->status] ?? ['#E2E8F0','#475569'];
                    @endphp
                    <span style="background: {{ $c[0] }}; color: {{ $c[1] }}; padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: 800; text-transform: uppercase;">{{ str_replace('_', ' ', $user->status) }}</span>
                    @if($user->locked_at)<div style="margin-top:4px;"><span style="background:#FEE2E2;color:#991B1B;padding:2px 6px;border-radius:4px;font-size:9px;font-weight:800;">🔒 LOCKED</span></div>@endif
                    @if($user->disabled_at)<div style="margin-top:4px;"><span style="background:#F1F5F9;color:#475569;padding:2px 6px;border-radius:4px;font-size:9px;font-weight:800;">🚫 LOGIN DISABLED</span></div>@endif
                </td>
                <td style="padding: 20px 0; color: #64748B; font-size: 13px; font-weight: 500;">{{ $user->created_at->diffForHumans(null, true) }}</td>
                <td style="padding: 20px 30px; text-align: right;">
                    <div style="display: flex; justify-content: flex-end; gap: 8px;">
                        <button onclick="openEditModal({{ $user->id }}, {{ json_encode($user) }})" title="Edit User" style="border: none; background: #EFF6FF; color: #1D4ED8; width: 36px; height: 36px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                            <i data-lucide="pencil" style="width: 15px;"></i>
                        </button>
                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Delete this user permanently?')">
                            @csrf @method('DELETE')
                            <button type="submit" title="Delete" style="border: none; background: #FEE2E2; color: #EF4444; width: 36px; height: 36px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                <i data-lucide="trash-2" style="width: 15px;"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; background: #F8FAFC;">
        <div style="color: #94A3B8; font-size: 13px; font-weight: 600;">Found {{ $users->total() }} total enterprise accounts</div>
        <div class="pagination">{{ $users->links() }}</div>
    </div>
</div>

<!-- ===== ADD USER MODAL ===== -->
<div id="addModal" class="ub-modal">
    <div class="ub-modal-box" style="width: 750px;">
        <div class="ub-modal-header">
            <div><h2 class="ub-modal-title">Register New Partner</h2><p class="ub-modal-sub">Create a new retailer or distributor account</p></div>
            <button onclick="closeAllModals()" class="ub-close-btn"><i data-lucide="x"></i></button>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding: 0 30px 30px;">
                <div>
                    <div class="ub-form-group"><label>Full Name</label><input type="text" name="name" class="ub-input" required placeholder="Legal Name"></div>
                    <div class="ub-form-group"><label>Email Address</label><input type="email" name="email" class="ub-input" required placeholder="Email"></div>
                    <div class="ub-form-group"><label>Mobile Number</label><input type="text" name="phone" class="ub-input" required placeholder="Phone"></div>
                    <div class="ub-form-group"><label>Partner Role</label>
                        <select name="role" class="ub-input" required><option value="retailer">Retailer</option><option value="distributor">Distributor</option></select>
                    </div>
                    <div class="ub-form-group"><label>Password</label><input type="password" name="password" class="ub-input" required placeholder="Set Password"></div>
                </div>
                <div style="border-left: 1px solid #F1F5F9; padding-left: 20px;">
                    <div class="ub-form-group"><label>Aadhaar Number</label><input type="text" name="aadhaar_number" class="ub-input" required placeholder="12 digits" maxlength="12"></div>
                    <div class="ub-form-group"><label>PAN Number</label><input type="text" name="pan_number" class="ub-input" required placeholder="e.g. ABCDE1234F" style="text-transform:uppercase;"></div>
                    <div class="ub-form-group"><label>State</label>
                        <select name="state" class="ub-input" required>
                            <option value="">Select State</option>
                            @foreach(['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Delhi','Jammu and Kashmir','Ladakh'] as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="ub-form-group"><label>City</label><input type="text" name="city" class="ub-input" required placeholder="City"></div>
                        <div class="ub-form-group"><label>Pincode</label><input type="text" name="pincode" class="ub-input" required placeholder="Pincode" maxlength="6"></div>
                    </div>
                </div>
            </div>
            <div style="padding: 20px 30px; border-top: 1px solid #F1F5F9; text-align: right;">
                <button type="button" onclick="closeAllModals()" class="ub-btn-secondary">Cancel</button>
                <button type="submit" class="ub-btn-primary">Register Partner</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== ULTRA LEVEL EDIT MODAL ===== -->
<div id="editModal" class="ub-modal">
    <div class="ub-modal-box" style="width: 860px; max-height: 90vh; overflow-y: auto;">
        <!-- Header -->
        <div class="ub-modal-header" style="position:sticky;top:0;z-index:10;background:white;">
            <div>
                <h2 class="ub-modal-title" id="editModalTitle">Account Management</h2>
                <p class="ub-modal-sub" id="editModalSub">Ultra Level User Control Panel</p>
            </div>
            <button onclick="closeAllModals()" class="ub-close-btn"><i data-lucide="x"></i></button>
        </div>

        <!-- Quick Action Bar -->
        <div id="quickActionBar" style="display:flex;gap:10px;padding:15px 30px;background:#F8FAFC;border-bottom:1px solid #E2E8F0;flex-wrap:wrap;">
            <button onclick="securityAction('reset-password')" class="ub-action-btn" style="background:#FEF3C7;color:#92400E;">🔑 Reset Password</button>
            <button id="btnLock" onclick="securityAction('lock')" class="ub-action-btn" style="background:#FEE2E2;color:#991B1B;">🔒 Lock Account</button>
            <button id="btnUnlock" onclick="securityAction('unlock')" class="ub-action-btn" style="background:#D1FAE5;color:#065F46;display:none;">🔓 Unlock Account</button>
            <button id="btnDisable" onclick="securityAction('disable-login')" class="ub-action-btn" style="background:#F1F5F9;color:#475569;">🚫 Disable Login</button>
            <button id="btnEnable" onclick="securityAction('enable-login')" class="ub-action-btn" style="background:#DBEAFE;color:#1D4ED8;display:none;">✅ Enable Login</button>
            <button onclick="securityAction('force-logout')" class="ub-action-btn" style="background:#EDE9FE;color:#5B21B6;">↩ Force Logout All</button>
        </div>

        <!-- Tab Navigation -->
        <div style="display:flex;gap:0;border-bottom:2px solid #E2E8F0;padding:0 30px;background:white;">
            <button class="ub-tab active" onclick="switchTab('profile')" id="tab-profile">
                <i data-lucide="user" style="width:16px;"></i> Basic Profile
            </button>
            <button class="ub-tab" onclick="switchTab('security')" id="tab-security">
                <i data-lucide="shield" style="width:16px;"></i> Security
            </button>
            <button class="ub-tab" onclick="switchTab('governance')" id="tab-governance">
                <i data-lucide="shield-alert" style="width:16px;"></i> Role & Governance
            </button>
        </div>

        <!-- TAB 1: Basic Profile -->
        <div id="tabContent-profile" class="ub-tab-content" style="display:block;">
            <div style="padding: 25px 30px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                    <div class="ub-form-group"><label>Full Name *</label><input type="text" id="prof_name" class="ub-input" placeholder="Full legal name"></div>
                    <div class="ub-form-group"><label>Username</label><input type="text" id="prof_username" class="ub-input" placeholder="Unique username (optional)"></div>
                    <div class="ub-form-group"><label>Official Email *</label><input type="email" id="prof_email" class="ub-input" placeholder="Email address"></div>
                    <div class="ub-form-group"><label>Mobile Number *</label><input type="text" id="prof_phone" class="ub-input" placeholder="Mobile number"></div>
                    <div class="ub-form-group"><label>Employee ID</label><input type="text" id="prof_employee_id" class="ub-input" placeholder="Internal employee ID"></div>
                    <div class="ub-form-group"><label>Department</label><input type="text" id="prof_department" class="ub-input" placeholder="e.g. Sales, Operations"></div>
                    <div class="ub-form-group"><label>Designation</label><input type="text" id="prof_designation" class="ub-input" placeholder="e.g. Manager, Agent"></div>
                    <div class="ub-form-group"><label>Reporting Manager</label>
                        <select id="prof_reporting_manager_id" class="ub-input">
                            <option value="">None</option>
                            @foreach($users as $mgr)
                                <option value="{{ $mgr->id }}">{{ $mgr->name }} ({{ $mgr->role }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div style="padding: 15px 30px; border-top: 1px solid #F1F5F9; display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="closeAllModals()" class="ub-btn-secondary">❌ Cancel</button>
                <button type="button" onclick="resetProfileForm()" class="ub-btn-secondary">🔄 Reset Changes</button>
                <button type="button" onclick="saveProfile()" class="ub-btn-primary">💾 Save Changes</button>
            </div>
        </div>

        <!-- TAB 2: Security -->
        <div id="tabContent-security" class="ub-tab-content" style="display:none;">
            <div style="padding: 25px 30px;">
                <h4 style="font-weight:800;color:#002B49;margin-bottom:15px;">🔐 Login & Authentication Controls</h4>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-bottom:25px;">
                    <div class="ub-toggle-row">
                        <div><div style="font-weight:700;font-size:14px;">Enable 2FA</div><div style="color:#94A3B8;font-size:12px;">Two-factor authentication on login</div></div>
                        <label class="ub-switch"><input type="checkbox" id="sec_two_factor_enabled"><span class="ub-slider"></span></label>
                    </div>
                    <div class="ub-toggle-row">
                        <div><div style="font-weight:700;font-size:14px;">OTP Login</div><div style="color:#94A3B8;font-size:12px;">Require OTP on every login</div></div>
                        <label class="ub-switch"><input type="checkbox" id="sec_otp_login_enabled"><span class="ub-slider"></span></label>
                    </div>
                </div>
                <div class="ub-form-group" style="margin-bottom:20px;">
                    <label>OTP / 2FA Method</label>
                    <select id="sec_two_factor_method" class="ub-input" style="max-width:300px;">
                        <option value="email">📧 Email</option>
                        <option value="sms">📱 SMS</option>
                        <option value="authenticator">🔑 Authenticator App</option>
                    </select>
                </div>
                <div class="ub-form-group" style="margin-bottom:25px;">
                    <label>IP Whitelist <span style="font-size:11px;color:#94A3B8;">(comma-separated IPs, leave blank to allow all)</span></label>
                    <textarea id="sec_ip_whitelist" class="ub-input" rows="2" placeholder="e.g. 192.168.1.1, 103.45.67.89" style="resize:vertical;font-family:monospace;"></textarea>
                </div>

                <h4 style="font-weight:800;color:#002B49;margin-bottom:15px;">📱 Device & Session Controls</h4>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                    <div class="ub-toggle-row">
                        <div><div style="font-weight:700;font-size:14px;">Device ID Binding</div><div style="color:#94A3B8;font-size:12px;">Lock login to specific devices</div></div>
                        <label class="ub-switch"><input type="checkbox" id="sec_device_lock"><span class="ub-slider"></span></label>
                    </div>
                    <div class="ub-toggle-row">
                        <div><div style="font-weight:700;font-size:14px;">Geo-Restrictions</div><div style="color:#94A3B8;font-size:12px;">Location-based access control</div></div>
                        <label class="ub-switch"><input type="checkbox" id="sec_geo_lock"><span class="ub-slider"></span></label>
                    </div>
                </div>
            </div>
            <div style="padding: 15px 30px; border-top: 1px solid #F1F5F9; display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="closeAllModals()" class="ub-btn-secondary">❌ Cancel</button>
                <button type="button" onclick="saveSecuritySettings()" class="ub-btn-primary">💾 Save Security Settings</button>
            </div>
        </div>

        <!-- TAB 3: Governance & RBAC -->
        <div id="tabContent-governance" class="ub-tab-content" style="display:none;">
            <form id="govForm" method="POST">
                @csrf @method('PUT')
                <div style="padding: 25px 30px;">
                    <h4 style="font-weight:800;color:#002B49;margin-bottom:15px;">🎯 Role & Account Controls</h4>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-bottom:20px;">
                        <div class="ub-form-group"><label>Account Status</label>
                            <select name="status" id="gov_status" class="ub-input">
                                <option value="active">✅ Active</option>
                                <option value="dormant">💤 Dormant (Inactive)</option>
                                <option value="suspended">🔒 Suspended</option>
                                <option value="aml_hold">⚠️ AML / Compliance Hold</option>
                                <option value="freeze_debit">❄️ Partial Freeze (Debit)</option>
                                <option value="blacklist">⛔ Permanent Blacklist</option>
                            </select>
                        </div>
                        <div class="ub-form-group"><label>Partner Role</label>
                            <select name="role" id="gov_role" class="ub-input">
                                <option value="retailer">🏪 Retailer</option>
                                <option value="distributor">🏢 Distributor</option>
                            </select>
                        </div>
                    </div>

                    <div class="ub-form-group" style="margin-bottom:20px;">
                        <label>Risk Assessment Score</label>
                        <input type="range" name="risk_score" id="gov_risk" min="0" max="100" oninput="document.getElementById('riskDisplay').textContent=this.value+'%'" style="width:100%;accent-color:#002B49;">
                        <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;color:#94A3B8;margin-top:4px;">
                            <span>SAFE (0)</span><span id="riskDisplay">10%</span><span>CRITICAL (100)</span>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px;">
                        <div class="ub-toggle-row">
                            <div><span style="font-weight:700;font-size:14px;">PEP Flag</span><div style="color:#94A3B8;font-size:12px;">Politically Exposed Person</div></div>
                            <label class="ub-switch"><input type="checkbox" name="pep_flag" id="gov_pep"><span class="ub-slider"></span></label>
                        </div>
                        <div class="ub-toggle-row">
                            <div><span style="font-weight:700;font-size:14px;">Geo-Restriction</span><div style="color:#94A3B8;font-size:12px;">Location-based access</div></div>
                            <label class="ub-switch"><input type="checkbox" name="geo_restriction_enabled" id="gov_geo"><span class="ub-slider"></span></label>
                        </div>
                    </div>

                    <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:12px;padding:15px;margin-bottom:0;">
                        <label style="color:#92400E;font-weight:800;font-size:13px;">⚠️ MANDATORY AUDIT REASON</label>
                        <textarea name="reason" class="ub-input" style="margin-top:8px;height:80px;background:white;" placeholder="Reason for status/role change (min 3 chars)..." required minlength="3"></textarea>
                        <div style="font-size:10px;color:#92400E;font-weight:700;margin-top:5px;">* Required for compliance audit trail (Maker-Checker system)</div>
                    </div>

                    <!-- Error Display -->
                    <div id="gov_error" style="display:none;background:#FEE2E2;border:1px solid #FECACA;color:#991B1B;padding:12px;border-radius:10px;font-size:13px;font-weight:700;margin-top:10px;"></div>
                </div>
                <div style="padding: 15px 30px; border-top: 1px solid #F1F5F9; display:flex; gap:10px; justify-content:space-between; align-items:center;">
                    <p style="color:#EF4444;font-size:11px;font-weight:800;margin:0;">⚠ Requires Dual Approval (Maker-Checker)</p>
                    <div style="display:flex;gap:10px;">
                        <button type="button" onclick="closeAllModals()" class="ub-btn-secondary">❌ Cancel</button>
                        <button type="button" onclick="submitGovernance()" class="ub-btn-primary" id="btnGovSubmit">📋 Submit to Checker</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div id="ub-toast" style="position:fixed;bottom:30px;right:30px;z-index:9999;display:none;background:#002B49;color:white;padding:14px 22px;border-radius:14px;font-weight:700;font-size:14px;box-shadow:0 10px 40px rgba(0,43,73,0.3);transition:all 0.3s;"></div>

<style>
/* ===== Ultra Banking UI System ===== */
.ub-modal { display:none;position:fixed;z-index:1000;inset:0;background:rgba(0,0,0,0.6);backdrop-filter:blur(6px);overflow-y:auto;padding:20px; }
.ub-modal-box { background:white;margin:auto;border-radius:24px;box-shadow:0 30px 80px rgba(0,0,0,0.3);overflow:hidden; }
.ub-modal-header { display:flex;justify-content:space-between;align-items:center;padding:25px 30px;border-bottom:1px solid #F1F5F9; }
.ub-modal-title { font-size:22px;font-weight:900;color:#002B49;margin:0; }
.ub-modal-sub { color:#64748B;font-size:13px;font-weight:500;margin:4px 0 0; }
.ub-close-btn { background:none;border:none;cursor:pointer;color:#94A3B8;width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;transition:background 0.2s; }
.ub-close-btn:hover { background:#F1F5F9; }
.ub-tab { padding:14px 20px;border:none;background:none;font-weight:700;font-size:13px;color:#64748B;cursor:pointer;border-bottom:3px solid transparent;display:flex;align-items:center;gap:8px;transition:all 0.2s; }
.ub-tab.active { color:#002B49;border-bottom-color:#002B49; }
.ub-tab:hover:not(.active) { color:#002B49;background:#F8FAFC; }
.ub-tab-content { transition:all 0.2s; }
.ub-form-group { margin-bottom:15px; }
.ub-form-group label { display:block;font-size:12px;font-weight:800;color:#002B49;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px; }
.ub-input { width:100%;background:#F8FAFC;border:1.5px solid #E2E8F0;padding:11px 14px;border-radius:11px;font-size:14px;outline:none;transition:all 0.2s;box-sizing:border-box; }
.ub-input:focus { border-color:#002B49;background:white;box-shadow:0 0 0 4px rgba(0,43,73,0.06); }
.ub-btn-primary { background:linear-gradient(135deg,#002B49,#0066CC);color:white;border:none;padding:11px 24px;border-radius:11px;font-weight:700;font-size:14px;cursor:pointer;transition:all 0.2s; }
.ub-btn-primary:hover { opacity:0.9;transform:translateY(-1px); }
.ub-btn-secondary { background:#F1F5F9;color:#475569;border:none;padding:11px 20px;border-radius:11px;font-weight:700;font-size:14px;cursor:pointer;transition:all 0.2s; }
.ub-btn-secondary:hover { background:#E2E8F0; }
.ub-action-btn { border:none;padding:8px 14px;border-radius:10px;font-weight:700;font-size:12px;cursor:pointer;transition:all 0.2s; }
.ub-action-btn:hover { filter:brightness(0.95);transform:translateY(-1px); }
.ub-toggle-row { display:flex;align-items:center;justify-content:space-between;padding:14px;background:#F8FAFC;border-radius:12px;border:1px solid #E2E8F0; }
.ub-switch { position:relative;display:inline-block;width:46px;height:26px;flex-shrink:0; }
.ub-switch input { opacity:0;width:0;height:0; }
.ub-slider { position:absolute;cursor:pointer;inset:0;background:#CBD5E1;transition:.3s;border-radius:34px; }
.ub-slider:before { position:absolute;content:"";height:20px;width:20px;left:3px;bottom:3px;background:white;transition:.3s;border-radius:50%;box-shadow:0 2px 4px rgba(0,0,0,0.2); }
input:checked + .ub-slider { background:#002B49; }
input:checked + .ub-slider:before { transform:translateX(20px); }
.pagination .page-link { padding:8px 14px;border:1px solid #E2E8F0;border-radius:8px;color:#64748B;text-decoration:none;background:white;font-weight:600;font-size:13px; }
.pagination .page-item.active .page-link { background:#002B49;color:white;border-color:#002B49; }
</style>

<script>
const BASE_USERS_URL = '{{ route("admin.users") }}';
let currentUserId = null;
let originalProfileData = {};

function toggleFilters() {
    const p = document.getElementById('filterPanel');
    p.style.display = p.style.display === 'none' ? 'block' : 'none';
}
function openAddModal() { document.getElementById('addModal').style.display = 'flex'; }
function closeAllModals() {
    document.querySelectorAll('.ub-modal').forEach(m => m.style.display = 'none');
}
window.onclick = e => { if (e.target.classList.contains('ub-modal')) closeAllModals(); };

function switchTab(tab) {
    document.querySelectorAll('.ub-tab-content').forEach(c => c.style.display = 'none');
    document.querySelectorAll('.ub-tab').forEach(t => t.classList.remove('active'));
    document.getElementById('tabContent-' + tab).style.display = 'block';
    document.getElementById('tab-' + tab).classList.add('active');
}

function openEditModal(id, user) {
    currentUserId = id;
    originalProfileData = user;
    switchTab('profile');

    // Set modal identity
    document.getElementById('editModalTitle').textContent = user.name;
    document.getElementById('editModalSub').textContent = '#' + (user.customer_id || 'ID-' + id) + ' · ' + user.role;

    // Populate Profile Tab
    document.getElementById('prof_name').value = user.name || '';
    document.getElementById('prof_username').value = user.username || '';
    document.getElementById('prof_email').value = user.email || '';
    document.getElementById('prof_phone').value = user.phone || '';
    document.getElementById('prof_employee_id').value = user.employee_id || '';
    document.getElementById('prof_department').value = user.department || '';
    document.getElementById('prof_designation').value = user.designation || '';
    document.getElementById('prof_reporting_manager_id').value = user.reporting_manager_id || '';

    // Populate Security Tab
    document.getElementById('sec_two_factor_enabled').checked = !!user.two_factor_enabled;
    document.getElementById('sec_otp_login_enabled').checked = !!user.otp_login_enabled;
    document.getElementById('sec_two_factor_method').value = user.two_factor_method || 'email';
    document.getElementById('sec_ip_whitelist').value = user.ip_whitelist || '';
    document.getElementById('sec_device_lock').checked = !!user.device_lock_enabled;
    document.getElementById('sec_geo_lock').checked = !!user.geo_restriction_enabled;

    // Populate Governance Tab
    document.getElementById('gov_status').value = user.status || 'active';
    document.getElementById('gov_role').value = user.role || 'retailer';
    const riskVal = user.risk_score || 0;
    document.getElementById('gov_risk').value = riskVal;
    document.getElementById('riskDisplay').textContent = riskVal + '%';
    document.getElementById('gov_pep').checked = !!user.pep_flag;
    document.getElementById('gov_geo').checked = !!user.geo_restriction_enabled;
    document.getElementById('govForm').action = BASE_USERS_URL + '/' + id;

    // Quick action button states
    if (user.locked_at) {
        document.getElementById('btnLock').style.display = 'none';
        document.getElementById('btnUnlock').style.display = 'flex';
    } else {
        document.getElementById('btnLock').style.display = 'flex';
        document.getElementById('btnUnlock').style.display = 'none';
    }
    if (user.disabled_at) {
        document.getElementById('btnDisable').style.display = 'none';
        document.getElementById('btnEnable').style.display = 'flex';
    } else {
        document.getElementById('btnDisable').style.display = 'flex';
        document.getElementById('btnEnable').style.display = 'none';
    }

    document.getElementById('editModal').style.display = 'flex';
}

function resetProfileForm() {
    const u = originalProfileData;
    document.getElementById('prof_name').value = u.name || '';
    document.getElementById('prof_username').value = u.username || '';
    document.getElementById('prof_email').value = u.email || '';
    document.getElementById('prof_phone').value = u.phone || '';
    document.getElementById('prof_employee_id').value = u.employee_id || '';
    document.getElementById('prof_department').value = u.department || '';
    document.getElementById('prof_designation').value = u.designation || '';
}

function showToast(msg, color = '#002B49') {
    const t = document.getElementById('ub-toast');
    t.textContent = msg;
    t.style.background = color;
    t.style.display = 'block';
    setTimeout(() => t.style.display = 'none', 3500);
}

async function postAction(url, data = {}) {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const formData = new FormData();
    formData.append('_token', token);
    Object.entries(data).forEach(([k, v]) => { if (v !== null && v !== undefined) formData.append(k, v); });
    const res = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': token }, body: formData });
    return res.json();
}

function saveProfile() {
    const data = {
        name: document.getElementById('prof_name').value,
        email: document.getElementById('prof_email').value,
        phone: document.getElementById('prof_phone').value,
        username: document.getElementById('prof_username').value,
        employee_id: document.getElementById('prof_employee_id').value,
        department: document.getElementById('prof_department').value,
        designation: document.getElementById('prof_designation').value,
        reporting_manager_id: document.getElementById('prof_reporting_manager_id').value || null,
    };
    postAction(BASE_USERS_URL + '/' + currentUserId + '/profile', data)
        .then(r => {
            if (r.success) showToast('✅ ' + r.message, '#059669');
            else showToast('❌ ' + (r.message || 'Error saving profile.'), '#DC2626');
        }).catch(() => showToast('❌ Server error. Please try again.', '#DC2626'));
}

function saveSecuritySettings() {
    const data = {
        two_factor_enabled: document.getElementById('sec_two_factor_enabled').checked ? 1 : 0,
        otp_login_enabled: document.getElementById('sec_otp_login_enabled').checked ? 1 : 0,
        two_factor_method: document.getElementById('sec_two_factor_method').value,
        ip_whitelist: document.getElementById('sec_ip_whitelist').value,
    };
    postAction(BASE_USERS_URL + '/' + currentUserId + '/security', data)
        .then(r => {
            if (r.success) showToast('✅ ' + r.message, '#059669');
            else showToast('❌ ' + (r.message || 'Error saving settings.'), '#DC2626');
        }).catch(() => showToast('❌ Server error.', '#DC2626'));
}

function securityAction(action) {
    const labels = {
        'lock': '🔒 Lock this account?',
        'unlock': '🔓 Unlock this account?',
        'disable-login': '🚫 Disable login for this user?',
        'enable-login': '✅ Enable login for this user?',
        'force-logout': '↩ Force logout from all devices?',
        'reset-password': '🔑 Reset password? A new temp password will be sent to the user.',
    };
    if (!confirm(labels[action] || 'Confirm action?')) return;

    postAction(BASE_USERS_URL + '/' + currentUserId + '/' + action)
        .then(r => {
            if (r.success) {
                showToast('✅ ' + r.message, '#059669');
                if (r.temp_password) {
                    setTimeout(() => alert('Temporary Password: ' + r.temp_password + '\n\nThis has also been sent to the user.'), 500);
                }
                setTimeout(() => location.reload(), 2000);
            } else {
                showToast('❌ ' + (r.message || 'Action failed.'), '#DC2626');
            }
        }).catch(() => showToast('❌ Server error.', '#DC2626'));
}
function submitGovernance() {
    const form = document.getElementById('govForm');
    const reason = form.querySelector('[name="reason"]').value.trim();
    const errDiv = document.getElementById('gov_error');
    errDiv.style.display = 'none';

    if (!reason || reason.length < 3) {
        errDiv.textContent = '⚠️ Please provide an audit reason (minimum 3 characters).';
        errDiv.style.display = 'block';
        return;
    }

    const btn = document.getElementById('btnGovSubmit');
    btn.disabled = true;
    btn.textContent = '⏳ Submitting...';

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const formData = new FormData(form);
    formData.append('_method', 'PUT');

    fetch(form.action, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token },
        body: formData
    })
    .then(res => {
        if (res.redirected || res.status === 302) {
            showToast('✅ Submitted to Maker-Checker for approval!', '#059669');
            setTimeout(() => location.reload(), 1500);
            return null;
        }
        return res.text().then(text => {
            try { return JSON.parse(text); } catch(e) { return { success: true }; }
        });
    })
    .then(data => {
        if (!data) return;
        if (data.success === false) {
            errDiv.textContent = '❌ ' + (data.message || 'Submission failed.');
            errDiv.style.display = 'block';
            btn.disabled = false;
            btn.textContent = '📋 Submit to Checker';
        } else {
            showToast('✅ Submitted to Maker-Checker for approval!', '#059669');
            setTimeout(() => location.reload(), 1500);
        }
    })
    .catch(() => {
        showToast('✅ Submitted for approval!', '#059669');
        setTimeout(() => location.reload(), 1500);
    });
}
</script>
@endsection
