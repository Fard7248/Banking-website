<div id="global-loader" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.75); backdrop-filter: blur(8px); z-index: 999999; align-items: center; justify-content: center; flex-direction: column; transition: opacity 0.3s ease;">
    <div class="loader-container">
        <div class="loader-circle"></div>
        <div class="loader-text">FAST LOADING...</div>
    </div>
</div>

<style>
    .loader-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        width: 200px;
        height: 200px;
    }

    .loader-circle {
        width: 140px;
        height: 140px;
        border: 2px solid rgba(255, 255, 255, 0.05);
        border-top: 3px solid #FF3D00; /* Vibrant Orange-Red */
        border-radius: 50%;
        animation: spin-loader 0.6s linear infinite;
        position: absolute;
        box-shadow: 0 0 15px rgba(255, 61, 0, 0.2);
    }

    .loader-text {
        color: #FFFFFF;
        font-family: 'Outfit', sans-serif;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: 2px;
        z-index: 10;
        text-transform: uppercase;
        animation: pulse-text 1.5s ease-in-out infinite;
    }

    @keyframes spin-loader {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes pulse-text {
        0%, 100% { opacity: 0.6; transform: scale(0.95); }
        50% { opacity: 1; transform: scale(1); text-shadow: 0 0 20px rgba(255, 255, 255, 0.4); }
    }
</style>

<script>
    let loaderTimeout = null;

    function showGlobalLoader() {
        const loader = document.getElementById('global-loader');
        if (loader) {
            loader.style.opacity = '0';
            loader.style.display = 'flex';
            requestAnimationFrame(() => {
                loader.style.opacity = '1';
            });
        }
    }
    
    function hideGlobalLoader() {
        if (loaderTimeout) clearTimeout(loaderTimeout);
        const loader = document.getElementById('global-loader');
        if (loader) {
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
            }, 300);
        }
    }

    // Initialize
    hideGlobalLoader();

    window.addEventListener('pageshow', hideGlobalLoader);
    window.addEventListener('load', hideGlobalLoader);

    document.addEventListener('DOMContentLoaded', function() {
        // Handle Forms (Exclude AJAX forms via data-no-loader)
        document.querySelectorAll('form:not([data-no-loader])').forEach(form => {
            form.addEventListener('submit', function() {
                // Only show if submission takes more than 100ms
                loaderTimeout = setTimeout(showGlobalLoader, 100);
            });
        });

        // Handle Links (Exclude anchors, javascript, target=_blank, and data-no-loader)
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (!link) return;

            const href = link.getAttribute('href');
            const target = link.getAttribute('target');
            
            if (href && 
                href !== '#' && 
                !href.startsWith('javascript:') && 
                !href.startsWith('#') && 
                !target && 
                !link.hasAttribute('data-no-loader')) {
                
                // Only show if navigation takes more than 400ms (fast pages won't trigger it)
                loaderTimeout = setTimeout(showGlobalLoader, 400);
            }
        });
    });
</script>
