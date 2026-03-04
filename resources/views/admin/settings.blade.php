@extends('layouts.dashboard')

@section('content')
<div class="page-header" style="margin-bottom: 30px;">
    <h1 style="font-size: 28px; font-weight: 800; color: #002B49;">Enterprise Command Center</h1>
    <p style="color: #64748B; font-weight: 500; font-size: 14px;">Master control for system parameters, security hardening, and zero-trust policies</p>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div style="display: flex; flex-direction: column; gap: 30px;">
        
        <!-- Tab Navigation -->
        <div style="display: flex; gap: 15px; overflow-x: auto; padding-bottom: 10px; border-bottom: 1px solid #F1F5F9;">
            <button type="button" onclick="switchTab('general')" class="tab-btn active" id="btn-general">General Configuration</button>
            <button type="button" onclick="switchTab('auth')" class="tab-btn" id="btn-auth">Authentication Policy</button>
            <button type="button" onclick="switchTab('admin')" class="tab-btn" id="btn-admin">Admin Security</button>
            <button type="button" onclick="switchTab('zero')" class="tab-btn" id="btn-zero">Zero-Trust Controls</button>
            <button type="button" onclick="switchTab('revenue')" class="tab-btn" id="btn-revenue">💎 Service & Revenue</button>
        </div>

        <div style="min-height: 500px;">
            <!-- General Settings -->
            <div id="tab-general" class="tab-content" style="display: block;">

                <!-- Logo & Brand Identity Card -->
                <div class="content-card" style="background: white; border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9; max-width: 800px; margin-bottom: 24px;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #002B49; margin-bottom: 8px; display: flex; align-items: center; gap: 12px;">
                        <i data-lucide="image" style="width: 20px; color: #64748B;"></i> Brand Identity
                    </h3>
                    <p style="color:#94a3b8;font-size:13px;margin-bottom:28px;">Upload your site logo and set the brand name displayed across the platform.</p>

                    <div style="display: flex; flex-direction: column; gap: 28px;">

                        <!-- Logo Upload -->
                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">🖼️ Site Logo</div>
                                <div class="setting-desc">Upload your logo (PNG or SVG recommended, max 2MB). Displayed in header and footer.</div>
                                @php $existingLogo = \App\Models\SystemSetting::get('site_logo', ''); @endphp
                                @if($existingLogo && file_exists(public_path($existingLogo)))
                                <div style="margin-top:10px;">
                                    <img id="logo-preview" src="{{ asset($existingLogo) }}" alt="Current Logo" style="height:50px;border-radius:8px;border:1px solid #e2e8f0;padding:6px;background:#f8fafc;">
                                </div>
                                @else
                                <div id="logo-preview-wrap" style="margin-top:10px;display:none;">
                                    <img id="logo-preview" src="" alt="Preview" style="height:50px;border-radius:8px;border:1px solid #e2e8f0;padding:6px;background:#f8fafc;">
                                </div>
                                @endif
                            </div>
                            <div class="setting-field" style="width:220px;">
                                <label style="display:flex;flex-direction:column;gap:8px;cursor:pointer;width:100%;">
                                    <div style="border:2px dashed #e2e8f0;border-radius:12px;padding:16px;text-align:center;transition:all 0.2s;background:#f8fafc;" onmouseover="this.style.borderColor='#009999'" onmouseout="this.style.borderColor='#e2e8f0'">
                                        <i data-lucide="upload-cloud" style="width:24px;height:24px;color:#009999;margin:0 auto 6px;display:block;"></i>
                                        <span style="font-size:12px;color:#64748b;font-weight:600;">Click to upload</span>
                                    </div>
                                    <input type="file" name="site_logo" accept="image/*" style="display:none;" onchange="previewLogo(this)">
                                </label>
                            </div>
                        </div>

                        <!-- Header Tagline -->
                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">🏷️ Header Tagline</div>
                                <div class="setting-desc">Short text displayed below the brand name in the header.</div>
                            </div>
                            <div class="setting-field" style="width:240px;">
                                <input type="text" name="header_tagline" 
                                    value="{{ \App\Models\SystemSetting::get('header_tagline', 'Premium Banking Services') }}"
                                    class="form-control">
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Other General Settings -->
                <div class="content-card" style="background: white; border-radius: 24px; padding: 35px; box-shadow: var(--card-shadow); border: 1px solid #F1F5F9; max-width: 800px;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #002B49; margin-bottom: 30px; display: flex; align-items: center; gap: 12px;">
                        <i data-lucide="settings" style="width: 20px; color: #64748B;"></i> Platform Identity & Core
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 25px;">
                        @foreach($settings['general'] ?? [] as $s)
                            @include('admin.settings.field', ['s' => $s])
                        @endforeach

                        <div style="height:1px;background:#F1F5F9;margin:15px 0;"></div>
                        <h4 style="font-size:14px;font-weight:700;color:#002B49;margin-bottom:15px;text-transform:uppercase;letter-spacing:0.5px;">Hero Section Customization</h4>

                        <!-- Hero Title Text -->
                        <div class="setting-item">
                            <div class="setting-info">
                                <div class="setting-label">📝 Hero Title Text</div>
                                <div class="setting-desc">The main headline on the home page. You can use &lt;br&gt; for line breaks.</div>
                            </div>
                            <div class="setting-field" style="width:300px;">
                                <textarea name="hero_title_text" 
                                    class="form-control" 
                                    style="height: 100px; resize: vertical; font-family: inherit;">{{ \App\Models\SystemSetting::get('hero_title_text') }}</textarea>
                            </div>
                        </div>

                        <!-- Hero Title Color & Size -->
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-label">🎨 Title Color</div>
                                    <div class="setting-desc">Pick a premium color for the hero title.</div>
                                </div>
                                <div class="setting-field" style="width:100px;">
                                    <input type="color" name="hero_title_color" 
                                        value="{{ \App\Models\SystemSetting::get('hero_title_color', '#FFFFFF') }}"
                                        style="width:50px;height:40px;border-radius:8px;border:1px solid #E2E8F0;padding:2px;cursor:pointer;">
                                </div>
                            </div>
                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-label">📏 Title Size (px)</div>
                                    <div class="setting-desc">Adjust the font size for the hero title.</div>
                                </div>
                                <div class="setting-field" style="width:120px;">
                                    <input type="number" name="hero_title_size" 
                                        value="{{ \App\Models\SystemSetting::get('hero_title_size', 72) }}"
                                        class="form-control" style="width:100px;">
                                </div>
                            </div>
                        </div>

                        <!-- 3D Effect & Position -->
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:10px;">
                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-label">✨ 3D Text Effect</div>
                                    <div class="setting-desc">Enable premium depth effect.</div>
                                </div>
                                <div class="setting-field">
                                    <label class="switch">
                                        <input type="checkbox" name="hero_text_3d" value="true" {{ \App\Models\SystemSetting::get('hero_text_3d') == 'true' ? 'checked' : '' }}>
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-label">📐 Vertical Position</div>
                                    <div class="setting-desc">From top (e.g. 35% or 45%).</div>
                                </div>
                                <div class="setting-field">
                                    <input type="text" name="hero_top_position" 
                                        value="{{ \App\Models\SystemSetting::get('hero_top_position', '45%') }}"
                                        class="form-control" style="width:100px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Authentication Settings -->
            <div id="tab-auth" class="tab-content" style="display: none;">
                <div class="content-card" style="background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border: 1px solid rgba(255,255,255,0.7); max-width: 900px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px;">
                        <div>
                            <h3 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 8px; display: flex; align-items: center; gap: 12px;">
                                <i data-lucide="fingerprint" style="width: 24px; color: #10B981;"></i> Identity & Access Policy
                            </h3>
                            <p style="color:#64748B;font-size:14px;font-weight:500;">Configure modern authentication standards and session security.</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; gap: 0;">
                        @foreach($settings['auth'] ?? [] as $s)
                            <div style="padding: 25px 0; border-bottom: 1px solid #F1F5F9;">
                                @include('admin.settings.field', ['s' => $s])
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top: 35px; padding: 25px; background: #F8FAFC; border-radius: 20px; border: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-weight: 800; color: #002B49; font-size: 14px;">Active Session Management</div>
                            <div style="font-size: 12px; color: #94A3B8; font-weight: 500;">Forcefully terminate all active administrative sessions globally.</div>
                        </div>
                        <button type="button" onclick="triggerAction('terminate_sessions')" class="btn-action-premium" style="background: #EF4444; color: white; border: none; padding: 10px 20px; border-radius: 12px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                            <i data-lucide="log-out" style="width: 14px;"></i> Terminate All Sessions
                        </button>
                    </div>
                </div>
            </div>

            <!-- Admin Security -->
            <div id="tab-admin" class="tab-content" style="display: none;">
                <div class="content-card" style="background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border: 1px solid rgba(255,255,255,0.7); max-width: 900px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px;">
                        <div>
                            <h3 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 8px; display: flex; align-items: center; gap: 12px;">
                                <i data-lucide="shield-alert" style="width: 24px; color: #EF4444;"></i> Protocol Hardening
                            </h3>
                            <p style="color:#64748B;font-size:14px;font-weight:500;">Advanced system protection and administrator access controls.</p>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0;">
                        @foreach($settings['admin'] ?? [] as $s)
                            <div style="padding: 25px 0; border-bottom: 1px solid #F1F5F9;">
                                @include('admin.settings.field', ['s' => $s])
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top: 35px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div style="padding: 20px; background: #F8FAFC; border-radius: 20px; border: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
                            <span style="font-weight: 700; color: #002B49; font-size: 13px;">Rotate Security Keys</span>
                            <button type="button" onclick="triggerAction('rotate_keys')" class="btn-action-premium" style="background: #002B49; color: white; border: none; padding: 8px 16px; border-radius: 10px; font-size: 11px; font-weight: 700; cursor: pointer;">Execute Rotation</button>
                        </div>
                        <div style="padding: 20px; background: #F8FAFC; border-radius: 20px; border: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between;">
                            <span style="font-weight: 700; color: #002B49; font-size: 13px;">Clear System Logs</span>
                            <button type="button" onclick="triggerAction('wipe_logs')" class="btn-action-premium" style="background: #FFF1F2; color: #E11D48; border: 1px solid #FECDD3; padding: 8px 16px; border-radius: 10px; font-size: 11px; font-weight: 700; cursor: pointer;">Wipe Logs</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Zero-Trust Controls -->
            <div id="tab-zero" class="tab-content" style="display: none;">
                <div class="content-card" style="background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(15px); border-radius: 30px; padding: 40px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border: 1px solid rgba(255,255,255,0.7); max-width: 900px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px;">
                        <div>
                            <h3 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 8px; display: flex; align-items: center; gap: 12px;">
                                <i data-lucide="scan-eye" style="width: 24px; color: #6366F1;"></i> Defensive Architecture
                            </h3>
                            <p style="color:#64748B;font-size:14px;font-weight:500;">Zero-trust framework for verifying every request and identity.</p>
                        </div>
                        <div style="background: #EEF2FF; padding: 10px 20px; border-radius: 15px; border: 1px solid #E0E7FF; color: #4F46E5; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
                            Quantum-Safe Enabled
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0;">
                        @foreach($settings['zero_trust'] ?? [] as $s)
                            <div style="padding: 25px 0; border-bottom: 1px solid #F1F5F9;">
                                @include('admin.settings.field', ['s' => $s])
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top: 35px; display: flex; gap: 20px;">
                        <button type="button" onclick="triggerAction('resync_security')" class="btn-action-premium" style="flex: 1; background: #6366F1; color: white; border: none; padding: 15px; border-radius: 15px; font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <i data-lucide="refresh-cw" style="width: 16px;"></i> Full Security State Resync
                        </button>
                        <button type="button" onclick="triggerAction('vulnerability_report')" class="btn-action-premium" style="flex: 1; background: #F1F5F9; color: #002B49; border: 1px solid #E2E8F0; padding: 15px; border-radius: 15px; font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <i data-lucide="file-text" style="width: 16px;"></i> Download Vulnerability Report
                        </button>
                    </div>
                </div>
            </div>

            <!-- Service & Revenue Control Tab -->
            <div id="tab-revenue" class="tab-content" style="display: none;">
                <div style="display: flex; flex-direction: column; gap: 35px;">
                    
                    <!-- Global Activation Charges -->
                    <div class="content-card" style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); border-radius: 30px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.04); border: 1px solid rgba(255,255,255,0.8); max-width: 900px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 35px;">
                            <div>
                                <h3 style="font-size: 20px; font-weight: 800; color: #002B49; margin-bottom: 8px; display: flex; align-items: center; gap: 12px;">
                                    <i data-lucide="zap" style="width: 24px; color: #F59E0B;"></i> Global Activation Charges
                                </h3>
                                <p style="color:#64748B;font-size:14px;font-weight:500;">Set premium entry barriers for new network partners.</p>
                            </div>
                            <div style="background: #FFFBEB; padding: 10px 20px; border-radius: 15px; border: 1px solid #FEF3C7; color: #D97706; font-size: 12px; font-weight: 700;">
                                <i data-lucide="info" style="width: 14px; vertical-align: middle; margin-right: 5px;"></i> Immediate Update
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                            <!-- Retailer -->
                            <div style="background: #F8FAFC; padding: 25px; border-radius: 20px; border: 1px solid #F1F5F9; transition: all 0.3s;" onmouseover="this.style.background='white'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.02)';" onmouseout="this.style.background='#F8FAFC'; this.style.boxShadow='none';">
                                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                                    <div style="width: 40px; height: 40px; background: #EEF2FF; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                        <i data-lucide="store" style="width: 20px; color: #6366F1;"></i>
                                    </div>
                                    <span style="font-weight: 700; color: #002B49; font-size: 15px;">Retailer ID Fee</span>
                                </div>
                                <div style="position:relative;display:flex;align-items:center;">
                                    <span style="position:absolute;left:15px;color:#94A3B8;font-weight:800;font-size:18px;">₹</span>
                                    <input type="number" name="reg_retailer_charge" min="0" step="1"
                                        value="{{ \App\Models\SystemSetting::get('reg_retailer_charge', 500) }}"
                                        class="form-control" style="padding-left:35px; height: 55px; font-size: 18px; border-radius: 15px;">
                                </div>
                                <p style="font-size: 11px; color: #94A3B8; margin-top: 10px; font-weight: 600;">Charged during signup payment gateway session.</p>
                            </div>

                            <!-- Distributor -->
                            <div style="background: #F8FAFC; padding: 25px; border-radius: 20px; border: 1px solid #F1F5F9; transition: all 0.3s;" onmouseover="this.style.background='white'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.02)';" onmouseout="this.style.background='#F8FAFC'; this.style.boxShadow='none';">
                                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                                    <div style="width: 40px; height: 40px; background: #F5F3FF; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                        <i data-lucide="building-2" style="width: 20px; color: #8B5CF6;"></i>
                                    </div>
                                    <span style="font-weight: 700; color: #002B49; font-size: 15px;">Distributor ID Fee</span>
                                </div>
                                <div style="position:relative;display:flex;align-items:center;">
                                    <span style="position:absolute;left:15px;color:#94A3B8;font-weight:800;font-size:18px;">₹</span>
                                    <input type="number" name="reg_distributor_charge" min="0" step="1"
                                        value="{{ \App\Models\SystemSetting::get('reg_distributor_charge', 1000) }}"
                                        class="form-control" style="padding-left:35px; height: 55px; font-size: 18px; border-radius: 15px;">
                                </div>
                                <p style="font-size: 11px; color: #94A3B8; margin-top: 10px; font-weight: 600;">Standard fee for corporate distribution access.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Banking Services Grid -->
                    @foreach($services as $category => $items)
                    <div class="content-card" style="background: white; border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); border: 1px solid #F1F5F9;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 35px;">
                            <div style="width: 45px; height: 45px; background: #F8FAFC; border-radius: 15px; display: flex; align-items: center; justify-content: center; border: 1px solid #F1F5F9;">
                                <i data-lucide="cpu" style="width: 22px; color: #002B49;"></i>
                            </div>
                            <h3 style="font-size: 18px; font-weight: 800; color: #002B49; text-transform: uppercase; letter-spacing: 1px;">{{ $category }}</h3>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); gap: 25px;">
                            @foreach($items as $srv)
                            <div class="service-management-card" style="padding: 25px; border-radius: 25px; border: 1px solid #F1F5F9; background: #FDFDFD;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <div class="service-icon-bg" style="width: 45px; height: 45px; border-radius: 15px; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
                                            <i data-lucide="{{ $srv->icon ?? 'box' }}" style="width: 20px; color: #002B49;"></i>
                                        </div>
                                        <div>
                                            <div style="font-weight: 800; color: #002B49; font-size: 15px;">{{ $srv->name }}</div>
                                            <div style="font-size: 11px; color: #94A3B8; font-weight: 600;">ACTIVE PIPELINE</div>
                                        </div>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="service_{{ $srv->id }}_enabled" {{ $srv->is_enabled ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                    <div style="background: white; padding: 12px; border-radius: 15px; border: 1px solid #F1F5F9;">
                                        <label style="font-size: 10px; font-weight: 800; color: #94A3B8; display: block; margin-bottom: 8px; text-transform: uppercase;">Retailer Charge</label>
                                        <div style="position:relative;display:flex;align-items:center;">
                                            <span style="position:absolute;left:0;color:#002B49;font-weight:800;font-size:14px;">₹</span>
                                            <input type="number" name="service_{{ $srv->id }}_retailer_charge" step="0.01" 
                                                value="{{ $srv->retailer_charge }}" class="form-control srv-input" style="border:none; padding-left:15px; font-size:15px; background: transparent; box-shadow: none;">
                                        </div>
                                    </div>
                                    <div style="background: white; padding: 12px; border-radius: 15px; border: 1px solid #F1F5F9;">
                                        <label style="font-size: 10px; font-weight: 800; color: #94A3B8; display: block; margin-bottom: 8px; text-transform: uppercase;">Dist. Charge</label>
                                        <div style="position:relative;display:flex;align-items:center;">
                                            <span style="position:absolute;left:0;color:#002B49;font-weight:800;font-size:14px;">₹</span>
                                            <input type="number" name="service_{{ $srv->id }}_distributor_charge" step="0.01" 
                                                value="{{ $srv->distributor_charge }}" class="form-control srv-input" style="border:none; padding-left:15px; font-size:15px; background: transparent; box-shadow: none;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        <div style="position: sticky; bottom: 30px; display: flex; justify-content: flex-end; z-index: 10;">
            <button type="submit" style="background: #002B49; color: white; border: none; padding: 15px 40px; border-radius: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 10px; box-shadow: 0 15px 25px -5px rgba(0, 43, 73, 0.2), 0 10px 10px -5px rgba(0, 43, 73, 0.1);">
                <i data-lucide="save" style="width: 18px;"></i> Save Global Configuration
            </button>
        </div>
    </div>
</form>

<!-- Hidden Action Form for Administrative Tasks -->
<form id="action-form" action="{{ route('admin.settings.action') }}" method="POST" style="display:none;">
    @csrf
    <input type="hidden" name="action" id="action-input">
</form>

<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
        document.getElementById('tab-' + tabId).style.display = 'block';
        document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
        document.getElementById('btn-' + tabId).classList.add('active');
        history.replaceState(null, null, '#' + tabId);
    }

    window.addEventListener('load', () => {
        const hash = window.location.hash.replace('#', '');
        if (hash && document.getElementById('tab-' + hash)) {
            switchTab(hash);
        }
    });

    function previewLogo(input) {
        // ... previous code ...
    }

    function triggerAction(actionName) {
        if (confirm('Are you sure you want to execute this administrative protocol? This action may have immediate system-wide effects.')) {
            document.getElementById('action-input').value = actionName;
            document.getElementById('action-form').submit();
        }
    }
</script>

<style>
    .tab-btn { padding: 12px 24px; background: transparent; border: none; border-bottom: 3px solid transparent; font-size: 14px; font-weight: 700; color: #94A3B8; cursor: pointer; transition: all 0.3s; white-space: nowrap; }
    .tab-btn:hover { color: #002B49; }
    .tab-btn.active { color: #002B49; border-bottom-color: #002B49; }
    
    .content-card { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    .setting-item { display: flex; justify-content: space-between; align-items: flex-start; gap: 30px; padding: 20px; border-radius: 16px; border: 1px solid #F8FAFC; transition: all 0.2s; }
    .setting-item:hover { background: #F8FAFC; border-color: #F1F5F9; }
    
    .setting-info { flex: 1; }
    .setting-label { font-weight: 700; color: #002B49; font-size: 14px; margin-bottom: 4px; }
    .setting-desc { font-size: 12px; color: #94A3B8; font-weight: 500; line-height: 1.4; }
    .setting-field { width: 140px; display: flex; justify-content: flex-end; }

    .form-control { width: 100%; background: white; border: 1px solid #E2E8F0; padding: 10px 14px; border-radius: 10px; font-size: 13px; color: #002B49; outline: none; transition: border-color 0.3s; font-weight: 700; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .form-control:focus { border-color: #002B49; box-shadow: 0 0 0 4px rgba(0, 43, 73, 0.05); }

    .switch { position: relative; display: inline-block; width: 48px; height: 26px; }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #E2E8F0; transition: .4s; border-radius: 34px; border: 1px solid #CBD5E1; }
    .slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 2px; bottom: 2px; background-color: white; transition: .4s; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .service-management-card { background: #F8FAFC; border: 1px solid #E2E8F0; padding: 20px; border-radius: 20px; transition: all 0.3s ease; }
    .service-management-card:hover { background: white; border-color: var(--accent); box-shadow: 0 10px 20px rgba(0,0,0,0.05); transform: translateY(-2px); }
    
    .service-icon-bg { width: 40px; height: 40px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
    
    .srv-input { padding-left: 20px !important; font-size: 12px !important; height: 38px !important; }

    input:checked + .slider { background-color: #10B981; border-color: #059669; }
    input:checked + .slider:before { transform: translateX(22px); }

    .btn-action-premium { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .btn-action-premium:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); filter: brightness(1.1); }
    .btn-action-premium:active { transform: translateY(0); filter: brightness(0.9); }
</style>
@endsection
