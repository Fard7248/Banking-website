@extends('layouts.dashboard')

@section('title', 'Broadcast Notification - ' . \App\Models\SystemSetting::get('gen_app_name', 'Bharat Banking'))

@section('styles')
<style>
    .premium-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0, 43, 73, 0.05);
        padding: 40px;
        transition: all 0.3s ease;
    }

    .glass-input {
        background: #F8FAFC;
        border: 2px solid #E2E8F0;
        border-radius: 16px;
        padding: 15px 20px;
        font-size: 15px;
        color: #002B49;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        outline: none;
    }

    .glass-input:focus {
        border-color: #002B49;
        background: white;
        box-shadow: 0 0 0 4px rgba(0, 43, 73, 0.05);
    }

    .form-label-premium {
        font-size: 13px;
        font-weight: 800;
        color: #94A3B8;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 12px;
        display: block;
    }

    .target-pill {
        display: none;
    }

    .target-label {
        padding: 12px 24px;
        border-radius: 12px;
        background: #F1F5F9;
        color: #64748B;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        font-size: 14px;
    }

    .target-pill:checked + .target-label {
        background: #002B49;
        color: white;
        transform: scale(1.05);
        box-shadow: 0 10px 15px rgba(0, 43, 73, 0.2);
    }

    .channel-box {
        background: #F1F5F9;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        flex: 1;
    }

    .channel-box input { display: none; }

    .channel-box.active {
        background: white;
        border-color: #002B49;
        box-shadow: var(--card-shadow);
    }

    .channel-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748B;
        transition: all 0.3s ease;
    }

    .channel-box.active .channel-icon {
        background: #002B49;
        color: white;
    }

    .quill-premium {
        border-radius: 20px !important;
        overflow: hidden;
        border: 2px solid #E2E8F0 !important;
        background: white;
    }

    .ql-toolbar {
        border: none !important;
        border-bottom: 2px solid #E2E8F0 !important;
        background: #F8FAFC !important;
        padding: 12px !important;
    }

    .ql-container {
        border: none !important;
        height: 350px !important;
        font-size: 16px !important;
    }

    .btn-ultra {
        background: linear-gradient(135deg, #002B49 0%, #001A2C 100%);
        color: white;
        padding: 18px 40px;
        border-radius: 18px;
        font-weight: 800;
        font-size: 16px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 15px 30px rgba(0, 43, 73, 0.2);
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }

    .btn-ultra:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 43, 73, 0.3);
    }

    .page-header-premium {
        margin-bottom: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-tag {
        background: rgba(255, 92, 0, 0.1);
        color: #FF5C00;
        padding: 6px 16px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
        display: inline-block;
    }
</style>
@endsection

@section('content')
<div class="page-header-premium">
    <div>
        <span class="header-tag">Communication Hub</span>
        <h1 style="font-size: 32px; font-weight: 800; color: #002B49; margin: 0;">Broadcast Notification</h1>
        <p style="color: #64748B; font-size: 15px; margin-top: 5px;">Dispatch ultra-rich alerts to your users instantly</p>
    </div>
    <a href="{{ route('admin.notifications.history') }}" style="background: white; color: #002B49; padding: 12px 25px; border-radius: 14px; text-decoration: none; font-weight: 700; font-size: 14px; border: 1px solid #E2E8F0; box-shadow: var(--card-shadow); display: flex; align-items: center; gap: 8px;">
        <i data-lucide="history" style="width: 18px;"></i> View History
    </a>
</div>

<div class="premium-card">
    <form action="{{ route('admin.notifications.send') }}" method="POST" enctype="multipart/form-data" id="broadcastForm">
        @csrf
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px; margin-bottom: 40px;">
            <!-- Left Side: Basic Info -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <div>
                    <label class="form-label-premium">Notification Title</label>
                    <input type="text" name="title" class="glass-input" placeholder="e.g. Major Platform Update incoming!" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label class="form-label-premium">Alert Style</label>
                        <select name="type" class="glass-input">
                            <option value="info">💡 Information (Standard)</option>
                            <option value="success">✅ Success (Positive)</option>
                            <option value="warning">⚠️ Warning (Needs Attention)</option>
                            <option value="error">🚨 Error (Critical Alert)</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label-premium">Category</label>
                        <select name="category" class="glass-input">
                            <option value="info">General Update</option>
                            <option value="alert">System Alert</option>
                            <option value="offer">Marketing Offer</option>
                            <option value="transaction">Transaction Notice</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="form-label-premium">Target Audience</label>
                    <div style="display: flex; gap: 15px;">
                        <input type="radio" name="target" id="target_all" value="all" class="target-pill" checked>
                        <label for="target_all" class="target-label">All Users</label>

                        <input type="radio" name="target" id="target_retailer" value="retailer" class="target-pill">
                        <label for="target_retailer" class="target-label">Retailers Only</label>

                        <input type="radio" name="target" id="target_distributor" value="distributor" class="target-pill">
                        <label for="target_distributor" class="target-label">Distributors Only</label>
                    </div>
                </div>
            </div>

            <!-- Right Side: Secondary Info -->
            <div style="display: flex; flex-direction: column; gap: 30px; background: #F8FAFC; padding: 30px; border-radius: 20px;">
                <div>
                    <label class="form-label-premium">Featured Image</label>
                    <div style="border: 2px dashed #CBD5E1; border-radius: 16px; padding: 20px; text-align: center; cursor: pointer; transition: all 0.3s ease;" onclick="document.getElementById('imageInput').click()">
                        <i data-lucide="image-plus" style="width: 32px; height: 32px; color: #94A3B8; margin-bottom: 10px;"></i>
                        <p style="font-size: 13px; color: #64748B; margin: 0; font-weight: 600;">Click to upload banner</p>
                        <p style="font-size: 11px; color: #94A3B8; margin-top: 5px;">PNG, JPG up to 2MB</p>
                        <input type="file" name="image" id="imageInput" style="display: none;" accept="image/*" onchange="previewImage(this)">
                    </div>
                    <div id="imagePreview" style="margin-top: 15px; display: none;">
                        <img id="preview" style="width: 100%; border-radius: 12px; border: 1px solid #E2E8F0;">
                    </div>
                </div>

                <div>
                    <label class="form-label-premium">Delivery Channels</label>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <label class="channel-box active">
                            <input type="checkbox" name="channels[]" value="push" checked>
                            <div class="channel-icon"><i data-lucide="bell" style="width: 20px;"></i></div>
                            <div>
                                <div style="font-weight: 800; color: #002B49; font-size: 14px;">Web Push</div>
                                <div style="font-size: 11px; color: #64748B; font-weight: 600;">Browser Notification</div>
                            </div>
                        </label>
                        <label class="channel-box">
                            <input type="checkbox" name="channels[]" value="email">
                            <div class="channel-icon"><i data-lucide="mail" style="width: 20px;"></i></div>
                            <div>
                                <div style="font-weight: 800; color: #002B49; font-size: 14px;">Email Alert</div>
                                <div style="font-size: 11px; color: #64748B; font-weight: 600;">Send to Inbox</div>
                            </div>
                        </label>
                        <label class="channel-box">
                            <input type="checkbox" name="channels[]" value="sms">
                            <div class="channel-icon"><i data-lucide="smartphone" style="width: 20px;"></i></div>
                            <div>
                                <div style="font-weight: 800; color: #002B49; font-size: 14px;">SMS Text</div>
                                <div style="font-size: 11px; color: #64748B; font-weight: 600;">Mobile Message</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <label class="form-label-premium">Master Message Content</label>
            <div id="editor" class="quill-premium"></div>
            <input type="hidden" name="message" id="message">
        </div>

        <div style="margin-top: 50px; display: flex; justify-content: flex-end; gap: 20px; align-items: center;">
            <p style="margin: 0; color: #94A3B8; font-size: 13px; font-weight: 600;">
                <i data-lucide="shield-check" style="width: 16px; vertical-align: middle; margin-right: 5px;"></i> All broadcasts are logged for security
            </p>
            <button type="submit" class="btn-ultra">
                <i data-lucide="send" style="width: 20px;"></i> Dispatch Notification
            </button>
        </div>
    </form>
</div>

<!-- Quill.js CSS & JS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Type your message here with rich formatting...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });

        // Set initial value if old content exists
        @if(old('message'))
            quill.root.innerHTML = {!! json_encode(old('message')) !!};
        @endif

        // Dynamic Channel Highlight
        document.querySelectorAll('.channel-box input').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                if(this.checked) {
                    this.parentElement.classList.add('active');
                } else {
                    this.parentElement.classList.remove('active');
                }
            });
        });

        var form = document.querySelector('#broadcastForm');
        form.onsubmit = function() {
            var message = document.querySelector('input[name=message]');
            message.value = quill.root.innerHTML;
            
            if (quill.getText().trim().length === 0 && quill.root.innerHTML.indexOf('<img') === -1) {
                alert('Please enter a message content.');
                return false;
            }
            return true;
        };
    });

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('preview').setAttribute('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Ensure loader is hidden on this page load
    if (typeof hideGlobalLoader === 'function') {
        hideGlobalLoader();
    }
</script>
@endsection
