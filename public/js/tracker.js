// Счётчик посещений
(function() {
        console.log('📡 Tracker.js loaded!', {
        url: window.location.href,
        time: new Date().toISOString()
    });
    function getDeviceType() {
        const ua = navigator.userAgent || '';
        if (/mobi|android|iphone|ipod|blackberry|iemobile|opera mini/i.test(ua)) {
            return 'mobile';
        }
        if (/tablet|ipad|playbook|silk|(android(?!.*mobi))/i.test(ua)) {
            return 'tablet';
        }
        return 'desktop';
    }

    const data = {
        url: window.location.href.substring(0, 500),
        user_agent: navigator.userAgent.substring(0, 255),  
        device_type: getDeviceType(),                        
        timestamp: new Date().toISOString() 
    };
    
    if (navigator.sendBeacon) {
        navigator.sendBeacon('/api/track', JSON.stringify(data));
    } else {
        fetch('/api/track', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(data),
            keepalive: true
        }).catch(function() {});
    }
})();