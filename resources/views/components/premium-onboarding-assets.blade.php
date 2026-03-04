<!-- Premium Loading Overlay -->
<div id="premium-loading" style="display: none; position: fixed; inset: 0; background: rgba(11, 14, 20, 0.9); backdrop-filter: blur(15px); align-items: center; justify-content: center; z-index: 10000; flex-direction: column; color: white; animation: fadeIn 0.3s ease-out;">
    <div style="width: 350px; text-align: center;">
        <div style="width: 80px; height: 80px; border-radius: 20px; background: linear-gradient(135deg, #8B5CF6, #6D28D9); display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; box-shadow: 0 20px 40px rgba(139, 92, 246, 0.4); animation: iconPulse 2s infinite;">
            <i data-lucide="shield-check" style="width: 40px; height: 40px; color: white;"></i>
        </div>
        <div style="font-size: 18px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 20px; background: linear-gradient(90deg, #fff, #94A3B8); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Securing Request</div>
        <div class="lining-loader" style="width: 100%; height: 6px; background: rgba(255, 255, 255, 0.05); border-radius: 10px; overflow: hidden; margin-bottom: 15px; border: 1px solid rgba(255,255,255,0.1);">
            <div class="lining-progress" style="width: 40%; height: 100%; background: linear-gradient(90deg, #8B5CF6, #F59E0B); border-radius: 10px; position: relative; animation: lining-move 1.5s infinite cubic-bezier(0.65, 0, 0.35, 1);"></div>
        </div>
        <p style="font-size: 14px; color: #94A3B8; font-weight: 500;">Validating KYC & Processing Wallet Deduction</p>
    </div>
</div>

<!-- Ultra Success Modal -->
<div id="success-modal" style="display: none; position: fixed; inset: 0; background: rgba(11, 14, 20, 0.7); backdrop-filter: blur(10px); align-items: center; justify-content: center; z-index: 10001; animation: fadeIn 0.5s ease-out;">
    <div style="background: white; width: 100%; max-width: 550px; padding: 60px; border-radius: 40px; text-align: center; position: relative; box-shadow: 0 50px 100px rgba(0, 0, 0, 0.4); transform: scale(0.9); animation: modalIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; border: 1px solid rgba(255,255,255,0.2);">
        <div style="width: 100px; height: 100px; background: #10B981; color: white; border-radius: 30px; display: flex; align-items: center; justify-content: center; margin: 0 auto 35px; box-shadow: 0 25px 50px rgba(16, 185, 129, 0.4); transform: rotate(-5deg); animation: iconPop 0.8s 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;">
            <i data-lucide="check-circle-2" style="width: 50px; height: 50px; stroke-width: 2.5px;"></i>
        </div>
        <h3 style="font-size: 28px; font-weight: 900; color: #0F172A; margin-bottom: 15px; letter-spacing: -1px;">Request Submitted!</h3>
        <p style="font-size: 17px; color: #64748B; line-height: 1.6; margin-bottom: 40px; font-weight: 600;">
            Your Retailer Create Request Submited. <br>
            <span style="color: #0F172A; display: block; margin-top: 5px;">Wait for Admin Approval.</span>
        </p>
        <div style="display: flex; gap: 15px; justify-content: center;">
            <a href="{{ route('distributor.retailer.index') }}" style="background: #F1F5F9; color: #0F172A; padding: 18px 30px; border-radius: 16px; font-weight: 800; text-decoration: none; transition: 0.3s; font-size: 15px;">My Requests</a>
            <a href="javascript:void(0)" onclick="closeSuccessModal()" style="background: #0F172A; color: white; padding: 18px 40px; border-radius: 16px; font-weight: 800; text-decoration: none; transition: 0.3s; font-size: 15px; box-shadow: 0 15px 30px rgba(15, 23, 42, 0.2);">Create Another</a>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes modalIn { to { transform: scale(1); opacity: 1; } }
    @keyframes iconPop { 0% { transform: scale(0) rotate(-45deg); opacity: 0; } 100% { transform: scale(1) rotate(-5deg); opacity: 1; } }
    @keyframes iconPulse { 0% { transform: scale(1); box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3); } 50% { transform: scale(1.05); box-shadow: 0 25px 50px rgba(139, 92, 246, 0.5); } 100% { transform: scale(1); box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3); } }
    @keyframes lining-move { 0% { left: -40%; } 100% { left: 110%; } }
</style>

<script>
    function showPremiumLoading() {
        document.getElementById('premium-loading').style.display = 'flex';
    }

    function showUltraSuccess() {
        document.getElementById('success-modal').style.display = 'flex';
        lucide.createIcons();
    }

    function closeSuccessModal() {
        document.getElementById('success-modal').style.opacity = '0';
        setTimeout(() => {
            document.getElementById('success-modal').style.display = 'none';
        }, 300);
    }
</script>
