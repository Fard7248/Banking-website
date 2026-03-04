<div class="dynamic-clock-card" style="
    background: #0f172a; 
    padding: 10px 20px; 
    border-radius: 16px; 
    display: flex; 
    flex-direction: column; 
    align-items: center; 
    gap: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    border: 1px solid rgba(255,255,255,0.05);
    min-width: 280px;
    margin-top: 50px;
">
    <!-- Date Header -->
    <div id="clock-date" style="
        font-size: 18px; 
        font-weight: 800; 
        background: linear-gradient(90deg, #22d3ee 0%, #a855f7 50%, #ec4899 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.5px;
        line-height: 1;
    ">
        {{ now()->format('j F Y') }}
    </div>

    <!-- Time Grid -->
    <div style="display: flex; gap: 8px; align-items: center;">
        <!-- Hour -->
        <div class="time-box">
            <div class="time-value" id="hours">00</div>
            <div class="time-label">hour</div>
            <div class="glow-border top-left"></div>
        </div>
        
        <!-- Minute -->
        <div class="time-box">
            <div class="time-value" id="minutes">00</div>
            <div class="time-label">minutes</div>
            <div class="glow-border top-left"></div>
        </div>

        <!-- Second -->
        <div class="time-box">
            <div class="time-value" id="seconds">00</div>
            <div class="time-label">seconds</div>
            <div class="glow-border bottom-right"></div>
        </div>
    </div>
</div>

<style>
    .time-box {
        background: #1e293b;
        width: 60px;
        height: 60px;
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        border: 1px solid rgba(255,255,255,0.03);
    }

    .time-value {
        font-size: 24px;
        font-weight: 700;
        color: white;
        line-height: 1;
    }

    .time-label {
        font-size: 10px;
        color: #94a3b8;
        font-weight: 500;
        margin-top: 4px;
    }

    /* Gradient Glowing Borders based on screenshot */
    .glow-border {
        position: absolute;
        width: 15px;
        height: 15px;
        border: 2px solid transparent;
        pointer-events: none;
    }

    .top-left {
        top: -1px;
        left: -1px;
        border-top-color: #a855f7;
        border-left-color: #a855f7;
        border-top-left-radius: 12px;
        filter: drop-shadow(0 0 5px #a855f7);
    }

    .bottom-right {
        bottom: -1px;
        right: -1px;
        border-bottom-color: #3b82f6;
        border-right-color: #3b82f6;
        border-bottom-right-radius: 12px;
        filter: drop-shadow(0 0 5px #3b82f6);
    }
</style>

<script>
    function updateDashboardClock() {
        const now = new Date();
        
        // Time elements
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        
        document.getElementById('hours').innerText = hours;
        document.getElementById('minutes').innerText = minutes;
        document.getElementById('seconds').innerText = seconds;

        // Date element (updates every execution but only visible change daily)
        const options = { day: 'numeric', month: 'long', year: 'numeric' };
        const dateStr = now.toLocaleDateString('en-GB', options);
        document.getElementById('clock-date').innerText = dateStr;
    }

    // Start ticking
    setInterval(updateDashboardClock, 1000);
    updateDashboardClock(); // Initial call
</script>
